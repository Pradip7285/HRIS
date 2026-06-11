<?php
namespace App\Controllers\Payroll;
use App\Controllers\BaseController;

class LoanController extends BaseController
{
    public function index(): string
    {
        $loans = $this->db->query("
            SELECT l.*,
                   CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code,
                   d.name AS dept_name,
                   u.full_name AS approved_by_name
            FROM loans l
            JOIN employees e ON e.id = l.employee_id
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN users u ON u.id = l.approved_by
            WHERE e.company_id = ?
            ORDER BY l.created_at DESC
        ", [$this->companyId])->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(first_name," ",last_name) AS name, employee_code')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $totalActive   = array_sum(array_column(array_filter($loans, fn($l) => $l['status'] === 'Active'), 'outstanding_amount'));
        $pendingCount  = count(array_filter($loans, fn($l) => $l['status'] === 'Pending Approval'));

        return view('payroll/loans', $this->viewData([
            'pageTitle'    => 'Loans',
            'loans'        => $loans,
            'employees'    => $employees,
            'totalActive'  => $totalActive,
            'pendingCount' => $pendingCount,
        ]));
    }

    public function store(): \CodeIgniter\HTTP\ResponseInterface
    {
        $post = $this->request->getPost();
        $amount = (float)$post['amount'];

        $this->db->table('loans')->insert([
            'employee_id'       => $post['employee_id'],
            'loan_type'         => $post['loan_type'],
            'amount'            => $amount,
            'emi_amount'        => $post['emi_amount'] ?: round($amount / $post['tenure_months'], 2),
            'interest_rate'     => $post['interest_rate'] ?: 0,
            'tenure_months'     => $post['tenure_months'],
            'disbursement_date' => $post['disbursement_date'],
            'outstanding_amount'=> $amount,
            'status'            => 'Pending Approval',
            'remarks'           => $post['remarks'] ?? null,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        return $this->jsonSuccess('Loan request created successfully.');
    }

    public function approve(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('loans')->where('id', $id)->update([
            'status'      => 'Active',
            'approved_by' => session()->get('user_id'),
        ]);
        return $this->jsonSuccess('Loan approved.');
    }

    public function reject(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('loans')->where('id', $id)->update(['status' => 'Closed']);
        return $this->jsonSuccess('Loan rejected/closed.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('loans')->where('id', $id)->where('status', 'Pending Approval')->delete();
        return $this->jsonSuccess('Deleted.');
    }
}
