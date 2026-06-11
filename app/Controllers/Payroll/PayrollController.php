<?php
namespace App\Controllers\Payroll;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class PayrollController extends BaseController
{
    public function components(): string
    {
        $components = $this->db->table('salary_components')
            ->where('company_id', $this->companyId)
            ->orderBy('type, name')
            ->get()->getResultArray();
        return view('payroll/components', $this->viewData([
            'pageTitle'  => 'Salary Components',
            'components' => $components,
        ]));
    }

    public function storeComponent(): ResponseInterface
    {
        $this->db->table('salary_components')->insert([
            'company_id'       => $this->companyId,
            'name'             => $this->request->getPost('name'),
            'code'             => strtoupper($this->request->getPost('code')),
            'type'             => $this->request->getPost('type'),
            'calculation_type' => $this->request->getPost('calculation_type'),
            'calculation_value'=> $this->request->getPost('value') ?: 0,
            'is_taxable'       => $this->request->getPost('is_taxable') ?: 0,
            'is_active'        => 1,
        ]);
        return $this->jsonSuccess('Component created.');
    }

    public function updateComponent(int $id): ResponseInterface
    {
        $this->db->table('salary_components')->where('id', $id)->update([
            'name'             => $this->request->getPost('name'),
            'code'             => strtoupper($this->request->getPost('code')),
            'type'             => $this->request->getPost('type'),
            'calculation_type' => $this->request->getPost('calculation_type'),
            'calculation_value'=> $this->request->getPost('value') ?: 0,
            'is_taxable'       => $this->request->getPost('is_taxable') ?: 0,
        ]);
        return $this->jsonSuccess('Component updated.');
    }

    public function runs(): string
    {
        $runs = $this->db->table('payroll_runs')
            ->where('company_id', $this->companyId)
            ->orderBy('year DESC, month DESC')
            ->get()->getResultArray();
        return view('payroll/runs', $this->viewData([
            'pageTitle' => 'Payroll Runs',
            'runs'      => $runs,
        ]));
    }

    public function process(): string
    {
        return view('payroll/process', $this->viewData(['pageTitle' => 'Process Payroll']));
    }

    public function doProcess(): ResponseInterface
    {
        $month = (int) $this->request->getPost('month');
        $year  = (int) $this->request->getPost('year');

        $existing = $this->db->table('payroll_runs')
            ->where('company_id', $this->companyId)
            ->where('month', $month)
            ->where('year', $year)
            ->get()->getRowArray();

        if ($existing && $existing['status'] === 'Completed') {
            return $this->jsonError("Payroll for {$month}/{$year} is already completed and locked.");
        }

        $empSalaries = $this->db->table('employee_salaries es')
            ->select('es.*, e.id AS emp_id, CONCAT(e.first_name," ",e.last_name) AS emp_name, e.employee_code')
            ->join('employees e', 'e.id = es.employee_id')
            ->where('e.company_id', $this->companyId)
            ->where('e.is_active', 1)
            ->where('es.is_current', 1)
            ->get()->getResultArray();

        if (empty($empSalaries)) {
            return $this->jsonError('No active employees with salary assigned.');
        }

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $periodFrom  = sprintf('%04d-%02d-01', $year, $month);
        $periodTo    = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

        if ($existing) {
            $runId = $existing['id'];
            $this->db->table('payroll_runs')->where('id', $runId)->update([
                'status'       => 'Processing',
                'processed_at' => date('Y-m-d H:i:s'),
            ]);
            $this->db->table('payroll_details')->where('payroll_run_id', $runId)->delete();
        } else {
            $this->db->table('payroll_runs')->insert([
                'company_id'   => $this->companyId,
                'month'        => $month,
                'year'         => $year,
                'period_from'  => $periodFrom,
                'period_to'    => $periodTo,
                'status'       => 'Processing',
                'processed_at' => date('Y-m-d H:i:s'),
                'processed_by' => session()->get('user_id'),
            ]);
            $runId = $this->db->insertID();
        }

        $totalGross = $totalDeductions = $totalNet = 0;

        foreach ($empSalaries as $es) {
            $empId       = $es['emp_id'];
            $grossSalary = (float) $es['gross_salary'];
            $basic       = round($grossSalary * 0.5, 2);

            $attCount = $this->db->table('attendance')
                ->where('employee_id', $empId)
                ->where('attendance_date >=', $periodFrom)
                ->where('attendance_date <=', $periodTo)
                ->whereIn('status', ['Present', 'Half Day', 'Work From Home'])
                ->countAllResults();

            $lopRow = $this->db->query(
                "SELECT COALESCE(SUM(lr.total_days),0) AS lop_days
                 FROM leave_requests lr
                 JOIN leave_types lt ON lt.id = lr.leave_type_id
                 WHERE lr.employee_id = ? AND lr.status = 'Approved'
                   AND lr.from_date >= ? AND lr.to_date <= ? AND lt.is_paid = 0",
                [$empId, $periodFrom, $periodTo]
            )->getRowArray();
            $unpaidLeaveDays = (float) ($lopRow['lop_days'] ?? 0);

            $workingDays = $daysInMonth;
            $paidDays    = min((float) $attCount + $unpaidLeaveDays, $workingDays);
            $lopDays     = max(0, $workingDays - $paidDays);

            $lopAmount     = round(($grossSalary / $workingDays) * $lopDays, 2);
            $grossEarnings = round($grossSalary - $lopAmount, 2);
            $earnedBasic   = round($basic * ($paidDays / $workingDays), 2);

            $pfEmployee  = round($earnedBasic * 0.12, 2);
            $pfEmployer  = round($earnedBasic * 0.12, 2);
            $esiEmployee = $grossSalary <= 21000 ? round($grossEarnings * 0.0075, 2) : 0;
            $esiEmployer = $grossSalary <= 21000 ? round($grossEarnings * 0.0325, 2) : 0;

            $totalDeduct  = round($pfEmployee + $esiEmployee, 2);
            $netPay       = round($grossEarnings - $totalDeduct, 2);

            $totalGross      += $grossEarnings;
            $totalDeductions += $totalDeduct;
            $totalNet        += $netPay;

            $this->db->table('payroll_details')->insert([
                'payroll_run_id'  => $runId,
                'employee_id'     => $empId,
                'working_days'    => $workingDays,
                'paid_days'       => $paidDays,
                'lop_days'        => $lopDays,
                'gross_earnings'  => $grossEarnings,
                'total_deductions'=> $totalDeduct,
                'net_pay'         => $netPay,
                'pf_employee'     => $pfEmployee,
                'pf_employer'     => $pfEmployer,
                'esi_employee'    => $esiEmployee,
                'esi_employer'    => $esiEmployer,
                'status'          => 'Pending',
            ]);
        }

        $this->db->table('payroll_runs')->where('id', $runId)->update([
            'total_employees' => count($empSalaries),
            'total_gross'     => round($totalGross, 2),
            'total_deductions'=> round($totalDeductions, 2),
            'total_net'       => round($totalNet, 2),
            'status'          => 'Draft',
        ]);

        return $this->jsonSuccess(
            "Payroll processed for " . count($empSalaries) . " employees. Gross: ₹" . number_format($totalGross, 2)
        );
    }

    public function viewRun(int $id): string
    {
        $run = $this->db->table('payroll_runs')
            ->where('id', $id)
            ->where('company_id', $this->companyId)
            ->get()->getRowArray();
        if (!$run) return redirect()->to('payroll/runs')->with('error', 'Payroll run not found.');

        $details = $this->db->table('payroll_details pd')
            ->select('pd.*, CONCAT(e.first_name," ",e.last_name) AS emp_name, e.employee_code, d.name AS dept_name, dg.name AS designation_name')
            ->join('employees e', 'e.id=pd.employee_id')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->join('designations dg', 'dg.id=e.designation_id', 'left')
            ->where('pd.payroll_run_id', $id)
            ->orderBy('e.first_name')
            ->get()->getResultArray();

        return view('payroll/run_detail', $this->viewData([
            'pageTitle' => 'Payroll Run Details',
            'run'       => $run,
            'details'   => $details,
        ]));
    }

    public function approveRun(int $id): ResponseInterface
    {
        $run = $this->db->table('payroll_runs')
            ->where('id', $id)
            ->where('company_id', $this->companyId)
            ->get()->getRowArray();
        if (!$run) return $this->jsonError('Not found.');

        $this->db->table('payroll_runs')->where('id', $id)->update([
            'status'     => 'Completed',
            'remarks'    => $this->request->getPost('remarks'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->table('payroll_details')->where('payroll_run_id', $id)->update(['status' => 'Paid']);
        return $this->jsonSuccess('Payroll approved and marked as Completed.');
    }

    public function employeeSalary(): string
    {
        $salaries = $this->db->table('employee_salaries es')
            ->select('es.*, CONCAT(e.first_name," ",e.last_name) AS emp_name, e.employee_code, ss.name AS structure_name')
            ->join('employees e', 'e.id=es.employee_id')
            ->join('salary_structures ss', 'ss.id=es.salary_structure_id', 'left')
            ->where('e.company_id', $this->companyId)
            ->orderBy('e.first_name')
            ->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $structures = $this->db->table('salary_structures')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->get()->getResultArray();

        return view('payroll/employee_salary', $this->viewData([
            'pageTitle'  => 'Employee Salary',
            'salaries'   => $salaries,
            'employees'  => $employees,
            'structures' => $structures,
        ]));
    }

    public function storeEmployeeSalary(): ResponseInterface
    {
        $empId = $this->request->getPost('employee_id');
        $existing = $this->db->table('employee_salaries')
            ->where('employee_id', $empId)
            ->where('is_current', 1)
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('employee_salaries')->where('id', $existing['id'])->update([
                'is_current' => 0,
                'effective_to' => date('Y-m-d'),
            ]);
        }

        $ctc         = (float) $this->request->getPost('ctc') ?: 0;
        $grossSalary = (float) $this->request->getPost('gross_salary') ?: 0;
        $effectiveFrom = $this->request->getPost('effective_from') ?: date('Y-m-d');

        $this->db->table('employee_salaries')->insert([
            'employee_id'        => $empId,
            'salary_structure_id'=> $this->request->getPost('salary_structure_id') ?: null,
            'ctc'                => $ctc,
            'gross_salary'       => $grossSalary,
            'net_salary'         => round($grossSalary * 0.88, 2),
            'effective_from'     => $effectiveFrom,
            'is_current'         => 1,
            'created_by'         => session()->get('user_id'),
        ]);
        return $this->jsonSuccess('Employee salary saved.');
    }

    public function payslip(int $empId, int $runId): string
    {
        $run    = $this->db->table('payroll_runs')->where('id', $runId)->get()->getRowArray();
        $detail = $this->db->table('payroll_details')->where('payroll_run_id', $runId)->where('employee_id', $empId)->get()->getRowArray();
        $emp    = $this->db->table('employees e')
            ->select('e.*, d.name AS dept_name, dg.name AS designation_name, b.name AS branch_name,
                      CONCAT(m.first_name," ",m.last_name) AS manager_name')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->join('designations dg', 'dg.id=e.designation_id', 'left')
            ->join('branches b', 'b.id=e.branch_id', 'left')
            ->join('employees m', 'm.id=e.reporting_manager_id', 'left')
            ->where('e.id', $empId)
            ->get()->getRowArray();
        $company = $this->db->table('companies')->where('id', $this->companyId)->get()->getRowArray();
        $bank    = $this->db->table('employee_bank_details')
            ->where('employee_id', $empId)
            ->where('is_primary', 1)
            ->get()->getRowArray();

        if (!$run || !$detail || !$emp) {
            return redirect()->to('payroll/runs')->with('error', 'Payslip data not found.');
        }
        return view('payroll/payslip', $this->viewData([
            'pageTitle' => 'Payslip',
            'run'       => $run,
            'detail'    => $detail,
            'employee'  => $emp,
            'company'   => $company,
            'bank'      => $bank,
        ]));
    }
}
