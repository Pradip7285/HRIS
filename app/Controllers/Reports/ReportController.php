<?php
namespace App\Controllers\Reports;
use App\Controllers\BaseController;

class ReportController extends BaseController
{
    public function index(): string
    {
        return view('reports/index', $this->viewData(['pageTitle' => 'Reports & Analytics']));
    }

    public function headcount(): string
    {
        $byDept = $this->db->query("
            SELECT d.name AS dept_name, COUNT(e.id) AS total,
                   SUM(e.status='Active') AS active,
                   SUM(e.status='Probation') AS probation,
                   SUM(e.status IN ('Resigned','Terminated','Absconded')) AS exited
            FROM employees e
            LEFT JOIN departments d ON d.id = e.department_id
            WHERE e.company_id = ?
            GROUP BY d.id, d.name
            ORDER BY d.name
        ", [$this->companyId])->getResultArray();

        $byGrade = $this->db->query("
            SELECT g.name AS grade_name, COUNT(e.id) AS total
            FROM employees e
            LEFT JOIN grades g ON g.id = e.grade_id
            WHERE e.company_id = ?
            GROUP BY g.id, g.name
            ORDER BY g.name
        ", [$this->companyId])->getResultArray();

        $byGender = $this->db->query("
            SELECT gender, COUNT(*) AS total
            FROM employees
            WHERE company_id = ? AND is_active = 1
            GROUP BY gender
        ", [$this->companyId])->getResultArray();

        $byType = $this->db->query("
            SELECT et.name AS type_name, COUNT(e.id) AS total
            FROM employees e
            LEFT JOIN employment_types et ON et.id = e.employment_type_id
            WHERE e.company_id = ?
            GROUP BY et.id, et.name
        ", [$this->companyId])->getResultArray();

        $totalActive    = array_sum(array_column($byDept, 'active'));
        $totalExited    = array_sum(array_column($byDept, 'exited'));
        $totalHeadcount = array_sum(array_column($byDept, 'total'));

        return view('reports/headcount', $this->viewData([
            'pageTitle'      => 'Headcount Report',
            'byDept'         => $byDept,
            'byGrade'        => $byGrade,
            'byGender'       => $byGender,
            'byType'         => $byType,
            'totalActive'    => $totalActive,
            'totalExited'    => $totalExited,
            'totalHeadcount' => $totalHeadcount,
        ]));
    }

    public function attendance(): string
    {
        $month = $this->request->getGet('month') ?: date('Y-m');
        $start = $month . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $summary = $this->db->query("
            SELECT d.name AS dept_name,
                   COUNT(DISTINCT e.id) AS employees,
                   SUM(a.status='Present') AS present,
                   SUM(a.status='Absent') AS absent,
                   SUM(a.status='Half Day') AS halfday,
                   SUM(a.status='On Leave') AS on_leave,
                   SUM(a.status='Work From Home') AS wfh,
                   ROUND(SUM(a.status='Present')*100 / NULLIF(COUNT(a.id),0),1) AS attendance_pct
            FROM employees e
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN attendance a ON a.employee_id = e.id
                AND a.attendance_date BETWEEN ? AND ?
            WHERE e.company_id = ? AND e.is_active = 1
            GROUP BY d.id, d.name
            ORDER BY d.name
        ", [$start, $end, $this->companyId])->getResultArray();

        return view('reports/attendance', $this->viewData([
            'pageTitle' => 'Attendance Report',
            'summary'   => $summary,
            'month'     => $month,
        ]));
    }

    public function leave(): string
    {
        $year = $this->request->getGet('year') ?: date('Y');

        $summary = $this->db->query("
            SELECT lt.name AS leave_type, COUNT(lr.id) AS total_requests,
                   SUM(lr.total_days) AS total_days,
                   SUM(lr.status='Approved') AS approved,
                   SUM(lr.status='Rejected') AS rejected,
                   SUM(lr.status='Pending') AS pending
            FROM leave_requests lr
            JOIN employees e ON e.id = lr.employee_id
            JOIN leave_types lt ON lt.id = lr.leave_type_id
            WHERE e.company_id = ? AND YEAR(lr.from_date) = ?
            GROUP BY lt.id, lt.name
            ORDER BY total_requests DESC
        ", [$this->companyId, $year])->getResultArray();

        $deptSummary = $this->db->query("
            SELECT d.name AS dept_name,
                   COUNT(lr.id) AS total_requests,
                   SUM(lr.total_days) AS total_days
            FROM leave_requests lr
            JOIN employees e ON e.id = lr.employee_id
            JOIN departments d ON d.id = e.department_id
            WHERE e.company_id = ? AND YEAR(lr.from_date) = ? AND lr.status = 'Approved'
            GROUP BY d.id, d.name
            ORDER BY total_days DESC
        ", [$this->companyId, $year])->getResultArray();

        return view('reports/leave', $this->viewData([
            'pageTitle'   => 'Leave Report',
            'summary'     => $summary,
            'deptSummary' => $deptSummary,
            'year'        => $year,
        ]));
    }

    public function payroll(): string
    {
        $year = $this->request->getGet('year') ?: date('Y');

        $runs = $this->db->query("
            SELECT pr.month, pr.year, pr.total_employees,
                   pr.total_gross, pr.total_deductions, pr.total_net, pr.status
            FROM payroll_runs pr
            WHERE pr.company_id = ? AND pr.year = ?
            ORDER BY pr.month
        ", [$this->companyId, $year])->getResultArray();

        return view('reports/payroll', $this->viewData([
            'pageTitle' => 'Payroll Report',
            'runs'      => $runs,
            'year'      => $year,
        ]));
    }

    public function turnover(): string
    {
        $year = $this->request->getGet('year') ?: date('Y');

        $monthly = $this->db->query("
            SELECT MONTH(date_of_leaving) AS mon, COUNT(*) AS exits
            FROM employees
            WHERE company_id = ? AND YEAR(date_of_leaving) = ?
              AND status IN ('Resigned','Terminated','Absconded')
            GROUP BY MONTH(date_of_leaving)
            ORDER BY mon
        ", [$this->companyId, $year])->getResultArray();

        $byDept = $this->db->query("
            SELECT d.name AS dept_name, COUNT(e.id) AS exits
            FROM employees e
            LEFT JOIN departments d ON d.id = e.department_id
            WHERE e.company_id = ? AND YEAR(e.date_of_leaving) = ?
              AND e.status IN ('Resigned','Terminated','Absconded')
            GROUP BY d.id, d.name
            ORDER BY exits DESC
        ", [$this->companyId, $year])->getResultArray();

        $totalExit  = array_sum(array_column($monthly, 'exits'));
        $avgHeadcount = $this->db->table('employees')->where('company_id', $this->companyId)->where('is_active', 1)->countAllResults();
        $turnoverRate = $avgHeadcount > 0 ? round($totalExit / $avgHeadcount * 100, 1) : 0;

        return view('reports/turnover', $this->viewData([
            'pageTitle'    => 'Turnover Report',
            'monthly'      => $monthly,
            'byDept'       => $byDept,
            'totalExit'    => $totalExit,
            'avgHeadcount' => $avgHeadcount,
            'turnoverRate' => $turnoverRate,
            'year'         => $year,
        ]));
    }

    public function performance(): string
    {
        $cycleId = $this->request->getGet('cycle_id') ?: '';

        $cycles = $this->db->table('performance_cycles')
            ->where('company_id', $this->companyId)
            ->orderBy('from_date', 'DESC')
            ->get()->getResultArray();

        $summary = [];
        if ($cycleId) {
            $summary = $this->db->query("
                SELECT d.name AS dept_name,
                       COUNT(pr.id) AS total,
                       SUM(pr.status='Completed') AS completed,
                       ROUND(AVG(pr.final_rating),2) AS avg_rating
                FROM performance_reviews pr
                JOIN employees e ON e.id = pr.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                WHERE pr.cycle_id = ?
                GROUP BY d.id, d.name
                ORDER BY d.name
            ", [$cycleId])->getResultArray();
        }

        return view('reports/performance', $this->viewData([
            'pageTitle'    => 'Performance Report',
            'cycles'       => $cycles,
            'cycle_filter' => $cycleId,
            'summary'      => $summary,
        ]));
    }

    public function export(string $type, string $format): string
    {
        return view('partials/coming_soon', $this->viewData(['pageTitle' => 'Export']));
    }
}
