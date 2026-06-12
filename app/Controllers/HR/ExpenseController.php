<?php
namespace App\Controllers\HR;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ExpenseController extends BaseController
{
    public function index(): string
    {
        $claims = $this->db->query("
            SELECT ec.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, COALESCE(u.full_name,'') AS approved_by_name
            FROM expense_claims ec
            JOIN employees e ON e.id = ec.employee_id
            LEFT JOIN users u ON u.id = ec.approved_by
            WHERE ec.company_id = ?
            ORDER BY ec.created_at DESC
        ", [$this->companyId])->getResultArray();

        $summary = [
            'pending'  => 0, 'approved' => 0,
            'paid'     => 0, 'total'    => 0,
        ];
        foreach ($claims as $c) {
            if ($c['status'] === 'Submitted') $summary['pending']++;
            if ($c['status'] === 'Approved')  $summary['approved'] += $c['total_amount'];
            if ($c['status'] === 'Paid')       $summary['paid'] += $c['total_amount'];
            $summary['total'] += $c['total_amount'];
        }

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)->where('is_active', 1)
            ->orderBy('first_name')->get()->getResultArray();

        return view('expenses/index', $this->viewData([
            'pageTitle' => 'Expense Claims',
            'claims'    => $claims,
            'summary'   => $summary,
            'employees' => $employees,
        ]));
    }

    public function store(): ResponseInterface
    {
        $empId = $this->request->getPost('employee_id');
        $num = 'EXP-' . date('Ym') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        $this->db->table('expense_claims')->insert([
            'employee_id'  => $empId,
            'company_id'   => $this->companyId,
            'claim_number' => $num,
            'claim_date'   => $this->request->getPost('claim_date') ?: date('Y-m-d'),
            'title'        => $this->request->getPost('title'),
            'total_amount' => 0,
            'status'       => 'Submitted',
        ]);
        $claimId = $this->db->insertID();

        $categories = $this->request->getPost('category') ?: [];
        $amounts    = $this->request->getPost('amount') ?: [];
        $descs      = $this->request->getPost('description') ?: [];
        $dates      = $this->request->getPost('expense_date') ?: [];

        $total = 0;
        foreach ($categories as $i => $cat) {
            if (!$cat || !isset($amounts[$i])) continue;
            $amt = (float)($amounts[$i] ?? 0);
            $total += $amt;
            $this->db->table('expense_items')->insert([
                'claim_id'     => $claimId,
                'category'     => $cat,
                'description'  => $descs[$i] ?? '',
                'amount'       => $amt,
                'expense_date' => $dates[$i] ?? date('Y-m-d'),
            ]);
        }
        $this->db->table('expense_claims')->where('id', $claimId)->update(['total_amount' => $total]);
        return $this->jsonSuccess('Expense claim submitted.');
    }

    public function view(int $id): ResponseInterface
    {
        $claim = $this->db->query("
            SELECT ec.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code
            FROM expense_claims ec JOIN employees e ON e.id = ec.employee_id
            WHERE ec.id = ?
        ", [$id])->getRowArray();

        $items = $this->db->table('expense_items')->where('claim_id', $id)->get()->getResultArray();
        return $this->response->setJSON(['claim' => $claim, 'items' => $items]);
    }

    public function approve(int $id): ResponseInterface
    {
        $this->db->table('expense_claims')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
            'remarks'     => $this->request->getPost('remarks'),
        ]);
        return $this->jsonSuccess('Expense claim approved.');
    }

    public function reject(int $id): ResponseInterface
    {
        $this->db->table('expense_claims')->where('id', $id)->update([
            'status'  => 'Rejected',
            'remarks' => $this->request->getPost('remarks'),
        ]);
        return $this->jsonSuccess('Expense claim rejected.');
    }

    public function markPaid(int $id): ResponseInterface
    {
        $this->db->table('expense_claims')->where('id', $id)->update(['status' => 'Paid']);
        return $this->jsonSuccess('Expense marked as paid.');
    }
}
