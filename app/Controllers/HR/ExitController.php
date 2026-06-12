<?php
namespace App\Controllers\HR;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ExitController extends BaseController
{
    public function index(): string
    {
        $exits = $this->db->query("
            SELECT er.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, d.name AS department_name, dg.name AS designation_name,
                   COALESCE(u.full_name,'') AS approved_by_name
            FROM exit_requests er
            JOIN employees e ON e.id = er.employee_id
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN designations dg ON dg.id = e.designation_id
            LEFT JOIN users u ON u.id = er.approved_by
            WHERE er.company_id = ?
            ORDER BY er.created_at DESC
        ", [$this->companyId])->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)->where('is_active', 1)
            ->orderBy('first_name')->get()->getResultArray();

        return view('hr/exit', $this->viewData([
            'pageTitle' => 'Exit Management',
            'exits'     => $exits,
            'employees' => $employees,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('exit_requests')->insert([
            'employee_id'      => $this->request->getPost('employee_id'),
            'company_id'       => $this->companyId,
            'resignation_date' => $this->request->getPost('resignation_date'),
            'last_working_date'=> $this->request->getPost('last_working_date') ?: null,
            'reason'           => $this->request->getPost('reason'),
            'exit_type'        => $this->request->getPost('exit_type') ?: 'Resignation',
            'status'           => 'Pending',
        ]);
        return $this->jsonSuccess('Exit request recorded.');
    }

    public function accept(int $id): ResponseInterface
    {
        $exit = $this->db->table('exit_requests')->where('id', $id)->get()->getRowArray();
        if (!$exit) return $this->jsonError('Exit request not found.');

        $this->db->table('exit_requests')->where('id', $id)->update([
            'status'           => 'Accepted',
            'approved_by'      => session()->get('user_id'),
            'approved_at'      => date('Y-m-d H:i:s'),
            'last_working_date'=> $this->request->getPost('last_working_date') ?: $exit['last_working_date'],
            'remarks'          => $this->request->getPost('remarks'),
        ]);
        return $this->jsonSuccess('Exit request accepted.');
    }

    public function reject(int $id): ResponseInterface
    {
        $this->db->table('exit_requests')->where('id', $id)->update([
            'status'      => 'Rejected',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
            'remarks'     => $this->request->getPost('remarks'),
        ]);
        return $this->jsonSuccess('Exit request rejected.');
    }

    public function fnf(): string
    {
        $settlements = $this->db->query("
            SELECT fs.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, COALESCE(u.full_name,'') AS approved_by_name
            FROM fnf_settlements fs
            JOIN employees e ON e.id = fs.employee_id
            LEFT JOIN users u ON u.id = fs.approved_by
            WHERE fs.company_id = ?
            ORDER BY fs.created_at DESC
        ", [$this->companyId])->getResultArray();

        $pendingExits = $this->db->query("
            SELECT er.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code
            FROM exit_requests er
            JOIN employees e ON e.id = er.employee_id
            LEFT JOIN fnf_settlements fs ON fs.exit_request_id = er.id
            WHERE er.company_id = ? AND er.status = 'Accepted' AND fs.id IS NULL
        ", [$this->companyId])->getResultArray();

        return view('hr/fnf', $this->viewData([
            'pageTitle'    => 'Full & Final Settlement',
            'settlements'  => $settlements,
            'pendingExits' => $pendingExits,
        ]));
    }

    public function calculateFnf(int $exitId): ResponseInterface
    {
        $exit = $this->db->table('exit_requests')->where('id', $exitId)->get()->getRowArray();
        if (!$exit) return $this->jsonError('Exit request not found.');

        $emp = $this->db->table('employees')->where('id', $exit['employee_id'])->get()->getRowArray();
        $salary = $this->db->table('employee_salaries')
            ->where('employee_id', $exit['employee_id'])
            ->orderBy('effective_date', 'DESC')
            ->get()->getRowArray();

        $basicMonthly = $salary ? ($salary['basic_salary'] ?? 0) : 0;
        $lastDate = $exit['last_working_date'] ?? date('Y-m-d');

        // Days worked in last month
        $daysInMonth = (int)date('t', strtotime($lastDate));
        $dayOfMonth  = (int)date('j', strtotime($lastDate));
        $salaryDays  = $dayOfMonth;
        $salaryAmt   = round($basicMonthly / $daysInMonth * $salaryDays, 2);

        // Gratuity: Basic/26 * 15 * years (if >= 5 years)
        $joiningDate = $emp['joining_date'] ?? date('Y-m-d');
        $years = (strtotime($lastDate) - strtotime($joiningDate)) / (365.25 * 86400);
        $gratuity = $years >= 5 ? round($basicMonthly / 26 * 15 * $years, 2) : 0;

        // Leave encashment: pending EL * Basic/26
        $leaveBalance = $this->db->query("
            SELECT COALESCE(la.allocated_days, lt.days_per_year) -
                   COALESCE((SELECT SUM(lr2.total_days) FROM leave_requests lr2
                    WHERE lr2.employee_id = ? AND lr2.status='Approved' AND YEAR(lr2.from_date)=YEAR(CURDATE())),0) AS balance
            FROM leave_types lt
            LEFT JOIN leave_allocations la ON la.leave_type_id = lt.id AND la.employee_id = ?
            WHERE lt.name LIKE '%Earned%' OR lt.name LIKE '%Annual%'
            LIMIT 1
        ", [$exit['employee_id'], $exit['employee_id']])->getRowArray();

        $elBalance        = $leaveBalance ? max(0, (float)$leaveBalance['balance']) : 0;
        $leaveEncashment  = round($basicMonthly / 26 * $elBalance, 2);

        return $this->response->setJSON([
            'salary_days'      => $salaryDays,
            'salary_amount'    => $salaryAmt,
            'gratuity'         => $gratuity,
            'leave_encashment' => $leaveEncashment,
            'basic_monthly'    => $basicMonthly,
        ]);
    }

    public function storeFnf(): ResponseInterface
    {
        $earnings = (float)$this->request->getPost('salary_amount')
                  + (float)$this->request->getPost('notice_pay')
                  + (float)$this->request->getPost('leave_encashment')
                  + (float)$this->request->getPost('gratuity')
                  + (float)$this->request->getPost('bonus')
                  + (float)$this->request->getPost('other_earnings');

        $deductions = (float)$this->request->getPost('pf_deduction')
                    + (float)$this->request->getPost('tax_deduction')
                    + (float)$this->request->getPost('loan_recovery')
                    + (float)$this->request->getPost('advance_recovery')
                    + (float)$this->request->getPost('other_deductions');

        $net = $earnings - $deductions;

        $this->db->table('fnf_settlements')->insert([
            'employee_id'      => $this->request->getPost('employee_id'),
            'company_id'       => $this->companyId,
            'exit_request_id'  => $this->request->getPost('exit_request_id') ?: null,
            'last_working_date'=> $this->request->getPost('last_working_date'),
            'settlement_date'  => $this->request->getPost('settlement_date') ?: date('Y-m-d'),
            'salary_days'      => $this->request->getPost('salary_days') ?: 0,
            'salary_amount'    => $this->request->getPost('salary_amount') ?: 0,
            'notice_pay'       => $this->request->getPost('notice_pay') ?: 0,
            'leave_encashment' => $this->request->getPost('leave_encashment') ?: 0,
            'gratuity'         => $this->request->getPost('gratuity') ?: 0,
            'bonus'            => $this->request->getPost('bonus') ?: 0,
            'other_earnings'   => $this->request->getPost('other_earnings') ?: 0,
            'total_earnings'   => $earnings,
            'pf_deduction'     => $this->request->getPost('pf_deduction') ?: 0,
            'tax_deduction'    => $this->request->getPost('tax_deduction') ?: 0,
            'loan_recovery'    => $this->request->getPost('loan_recovery') ?: 0,
            'advance_recovery' => $this->request->getPost('advance_recovery') ?: 0,
            'other_deductions' => $this->request->getPost('other_deductions') ?: 0,
            'total_deductions' => $deductions,
            'net_payable'      => $net,
            'status'           => 'Draft',
            'remarks'          => $this->request->getPost('remarks'),
        ]);
        return $this->jsonSuccess('F&F settlement created.');
    }

    public function approveFnf(int $id): ResponseInterface
    {
        $this->db->table('fnf_settlements')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess('Settlement approved.');
    }
}
