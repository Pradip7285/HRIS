<?php
namespace App\Controllers\Payroll;
use App\Controllers\BaseController;

class AdvanceController extends BaseController
{
    public function index(): string
    {
        $advances = $this->db->query("
            SELECT sa.*,
                   CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code,
                   d.name AS dept_name,
                   u.full_name AS approved_by_name
            FROM salary_advances sa
            JOIN employees e ON e.id = sa.employee_id
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN users u ON u.id = sa.approved_by
            WHERE e.company_id = ?
            ORDER BY sa.created_at DESC
        ", [$this->companyId])->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(first_name," ",last_name) AS name, employee_code')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $totalApproved = array_sum(array_column(array_filter($advances, fn($a) => $a['status'] === 'Approved'), 'amount'));
        $pendingCount  = count(array_filter($advances, fn($a) => $a['status'] === 'Pending'));

        return view('payroll/advances', $this->viewData([
            'pageTitle'     => 'Salary Advances',
            'advances'      => $advances,
            'employees'     => $employees,
            'totalApproved' => $totalApproved,
            'pendingCount'  => $pendingCount,
        ]));
    }

    public function store(): \CodeIgniter\HTTP\ResponseInterface
    {
        $post = $this->request->getPost();

        $this->db->table('salary_advances')->insert([
            'employee_id'      => $post['employee_id'],
            'amount'           => $post['amount'],
            'request_date'     => $post['request_date'] ?: date('Y-m-d'),
            'reason'           => $post['reason'] ?? null,
            'repayment_months' => $post['repayment_months'] ?: 1,
            'status'           => 'Pending',
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->jsonSuccess('Advance request submitted successfully.');
    }

    public function approve(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('salary_advances')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess('Advance approved.');
    }

    public function reject(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('salary_advances')->where('id', $id)->update(['status' => 'Rejected']);
        return $this->jsonSuccess('Advance rejected.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('salary_advances')->where('id', $id)->where('status', 'Pending')->delete();
        return $this->jsonSuccess('Deleted.');
    }
}
