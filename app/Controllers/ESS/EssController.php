<?php
namespace App\Controllers\ESS;
use App\Controllers\BaseController;

class EssController extends BaseController
{
    private function getEmployee(): ?array
    {
        $userId = session()->get('user_id');
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (!$user || !$user['employee_id']) return null;
        return $this->db->query("
            SELECT e.*, d.name AS dept_name, des.name AS designation_name,
                   g.name AS grade_name, b.name AS branch_name,
                   et.name AS emp_type_name
            FROM employees e
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN designations des ON des.id = e.designation_id
            LEFT JOIN grades g ON g.id = e.grade_id
            LEFT JOIN branches b ON b.id = e.branch_id
            LEFT JOIN employment_types et ON et.id = e.employment_type_id
            WHERE e.id = ?
        ", [$user['employee_id']])->getRowArray();
    }

    public function index(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return view('partials/coming_soon', $this->viewData(['pageTitle' => 'My Dashboard']));

        $month = date('Y-m');
        $start = $month . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $attStats = $this->db->query("
            SELECT SUM(status='Present') AS present, SUM(status='Absent') AS absent,
                   SUM(status='On Leave') AS on_leave, SUM(status='Half Day') AS halfday,
                   SUM(status='Work From Home') AS wfh
            FROM attendance
            WHERE employee_id = ? AND attendance_date BETWEEN ? AND ?
        ", [$emp['id'], $start, $end])->getRowArray();

        $pendingLeaves = $this->db->table('leave_requests')
            ->where('employee_id', $emp['id'])
            ->where('status', 'Pending')
            ->countAllResults();

        $upcomingTraining = $this->db->query("
            SELECT ts.batch_name, tp.name AS program_name, ts.start_date
            FROM training_enrollments te
            JOIN training_schedules ts ON ts.id = te.training_schedule_id
            JOIN training_programs tp ON tp.id = ts.training_program_id
            WHERE te.employee_id = ? AND ts.start_date >= CURDATE() AND ts.status != 'Cancelled'
            ORDER BY ts.start_date LIMIT 3
        ", [$emp['id']])->getResultArray();

        $recentAttendance = $this->db->table('attendance')
            ->where('employee_id', $emp['id'])
            ->orderBy('attendance_date', 'DESC')
            ->limit(7)
            ->get()->getResultArray();

        return view('ess/index', $this->viewData([
            'pageTitle'        => 'My Dashboard',
            'emp'              => $emp,
            'attStats'         => $attStats,
            'pendingLeaves'    => $pendingLeaves,
            'upcomingTraining' => $upcomingTraining,
            'recentAttendance' => $recentAttendance,
        ]));
    }

    public function profile(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $userId = session()->get('user_id');
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();

        $education = $this->db->table('employee_education')
            ->where('employee_id', $emp['id'])
            ->orderBy('year_of_passing', 'DESC')
            ->get()->getResultArray();

        $experience = $this->db->table('employee_experience')
            ->where('employee_id', $emp['id'])
            ->orderBy('from_date', 'DESC')
            ->get()->getResultArray();

        $documents = $this->db->table('employee_documents')
            ->where('employee_id', $emp['id'])
            ->get()->getResultArray();

        $bank = $this->db->table('employee_bank_details')
            ->where('employee_id', $emp['id'])
            ->where('is_primary', 1)
            ->get()->getRowArray();

        return view('ess/profile', $this->viewData([
            'pageTitle'  => 'My Profile',
            'emp'        => $emp,
            'user'       => $user,
            'education'  => $education,
            'experience' => $experience,
            'documents'  => $documents,
            'bank'       => $bank,
        ]));
    }

    public function updateProfile(): \CodeIgniter\HTTP\ResponseInterface
    {
        $emp = $this->getEmployee();
        if (!$emp) return $this->jsonError('Employee not found.');

        $allowed = ['personal_email', 'mobile', 'permanent_address', 'current_address',
                    'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone'];
        $data = [];
        foreach ($allowed as $f) {
            $v = $this->request->getPost($f);
            if ($v !== null) $data[$f] = $v;
        }

        if (!empty($data)) {
            $this->db->table('employees')->where('id', $emp['id'])->update($data);
        }

        $password = $this->request->getPost('password');
        if ($password && strlen($password) >= 6) {
            $this->db->table('users')
                ->where('id', session()->get('user_id'))
                ->update(['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        return $this->jsonSuccess('Profile updated successfully.');
    }

    public function attendance(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $month = $this->request->getGet('month') ?: date('Y-m');
        $start = $month . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $records = $this->db->table('attendance a')
            ->select('a.*, s.name AS shift_name')
            ->join('shifts s', 's.id = a.shift_id', 'left')
            ->where('a.employee_id', $emp['id'])
            ->where('a.attendance_date >=', $start)
            ->where('a.attendance_date <=', $end)
            ->orderBy('a.attendance_date', 'ASC')
            ->get()->getResultArray();

        $stats = ['present' => 0, 'absent' => 0, 'halfday' => 0, 'on_leave' => 0, 'wfh' => 0];
        foreach ($records as $r) {
            if ($r['status'] === 'Present')            $stats['present']++;
            elseif ($r['status'] === 'Absent')         $stats['absent']++;
            elseif ($r['status'] === 'Half Day')       $stats['halfday']++;
            elseif ($r['status'] === 'On Leave')       $stats['on_leave']++;
            elseif ($r['status'] === 'Work From Home') $stats['wfh']++;
        }

        return view('ess/attendance', $this->viewData([
            'pageTitle' => 'My Attendance',
            'emp'       => $emp,
            'records'   => $records,
            'stats'     => $stats,
            'month'     => $month,
        ]));
    }

    public function leave(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $leaveTypes = $this->db->table('leave_types')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->get()->getResultArray();

        $balances = $this->db->query("
            SELECT lt.name AS leave_type, lt.id AS leave_type_id,
                   COALESCE(la.allocated_days, lt.days_per_year) AS allocated,
                   COALESCE(SUM(CASE WHEN lr.status='Approved' THEN lr.total_days ELSE 0 END), 0) AS used
            FROM leave_types lt
            LEFT JOIN leave_allocations la ON la.leave_type_id = lt.id
                AND la.employee_id = ? AND la.year = YEAR(CURDATE())
            LEFT JOIN leave_requests lr ON lr.leave_type_id = lt.id
                AND lr.employee_id = ? AND YEAR(lr.from_date) = YEAR(CURDATE()) AND lr.status = 'Approved'
            WHERE lt.company_id = ? AND lt.is_active = 1
            GROUP BY lt.id, lt.name, la.allocated_days, lt.days_per_year
        ", [$emp['id'], $emp['id'], $this->companyId])->getResultArray();

        $requests = $this->db->query("
            SELECT lr.*, lt.name AS leave_type, u.full_name AS approved_by_name
            FROM leave_requests lr
            JOIN leave_types lt ON lt.id = lr.leave_type_id
            LEFT JOIN users u ON u.id = lr.approved_by
            WHERE lr.employee_id = ?
            ORDER BY lr.created_at DESC
        ", [$emp['id']])->getResultArray();

        return view('ess/leave', $this->viewData([
            'pageTitle'  => 'My Leave',
            'emp'        => $emp,
            'leaveTypes' => $leaveTypes,
            'balances'   => $balances,
            'requests'   => $requests,
        ]));
    }

    public function applyLeave(): \CodeIgniter\HTTP\ResponseInterface
    {
        $emp = $this->getEmployee();
        if (!$emp) return $this->jsonError('Employee not found.');

        $post = $this->request->getPost();
        $from = $post['from_date'];
        $to   = $post['to_date'];
        $days = (strtotime($to) - strtotime($from)) / 86400 + 1;

        $existing = $this->db->table('leave_requests')
            ->where('employee_id', $emp['id'])
            ->where('status !=', 'Rejected')
            ->where('from_date <=', $to)
            ->where('to_date >=', $from)
            ->countAllResults();
        if ($existing > 0) return $this->jsonError('You already have an overlapping leave request for this period.');

        $this->db->table('leave_requests')->insert([
            'employee_id'   => $emp['id'],
            'leave_type_id' => $post['leave_type_id'],
            'from_date'     => $from,
            'to_date'       => $to,
            'total_days'    => $days,
            'reason'        => $post['reason'] ?? null,
            'status'        => 'Pending',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return $this->jsonSuccess('Leave application submitted successfully.');
    }

    public function payslips(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $payslips = $this->db->query("
            SELECT pd.*, pr.month, pr.year, pr.status AS run_status
            FROM payroll_details pd
            JOIN payroll_runs pr ON pr.id = pd.payroll_run_id
            WHERE pd.employee_id = ?
            ORDER BY pr.year DESC, pr.month DESC
        ", [$emp['id']])->getResultArray();

        return view('ess/payslips', $this->viewData([
            'pageTitle' => 'My Payslips',
            'emp'       => $emp,
            'payslips'  => $payslips,
        ]));
    }

    public function downloadPayslip(int $month, int $year): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $run = $this->db->table('payroll_runs')
            ->where('company_id', $this->companyId)
            ->where('month', $month)
            ->where('year', $year)
            ->get()->getRowArray();

        if (!$run) return redirect()->to('ess/payslips')->with('error', 'Payslip not found.');

        $detail = $this->db->table('payroll_details')
            ->where('payroll_run_id', $run['id'])
            ->where('employee_id', $emp['id'])
            ->get()->getRowArray();

        $bank = $this->db->table('employee_bank_details')
            ->where('employee_id', $emp['id'])
            ->where('is_primary', 1)
            ->get()->getRowArray();

        return view('payroll/payslip', $this->viewData([
            'pageTitle' => 'Payslip',
            'employee'  => $emp,
            'run'       => $run,
            'detail'    => $detail,
            'bank'      => $bank,
        ]));
    }

    public function training(): string
    {
        $emp = $this->getEmployee();
        if (!$emp) return redirect()->to('ess');

        $enrollments = $this->db->query("
            SELECT te.*, ts.batch_name, ts.start_date, ts.end_date, ts.venue,
                   ts.status AS schedule_status,
                   tp.name AS program_name, tp.category, tp.training_type
            FROM training_enrollments te
            JOIN training_schedules ts ON ts.id = te.training_schedule_id
            JOIN training_programs tp ON tp.id = ts.training_program_id
            WHERE te.employee_id = ?
            ORDER BY ts.start_date DESC
        ", [$emp['id']])->getResultArray();

        return view('ess/training', $this->viewData([
            'pageTitle'   => 'My Training',
            'emp'         => $emp,
            'enrollments' => $enrollments,
        ]));
    }
}
