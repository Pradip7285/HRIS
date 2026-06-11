<?php
namespace App\Controllers\Employee;
use App\Controllers\BaseController;

class TransferController extends BaseController
{
    public function index(): string
    {
        $transfers = $this->db->query("
            SELECT et.*,
                   CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code,
                   fd.name AS from_dept, td.name AS to_dept,
                   fb.name AS from_branch, tb.name AS to_branch,
                   fdes.name AS from_designation, tdes.name AS to_designation,
                   u.full_name AS approved_by_name
            FROM employee_transfers et
            JOIN employees e ON e.id = et.employee_id
            LEFT JOIN departments fd ON fd.id = et.from_department_id
            LEFT JOIN departments td ON td.id = et.to_department_id
            LEFT JOIN branches fb ON fb.id = et.from_branch_id
            LEFT JOIN branches tb ON tb.id = et.to_branch_id
            LEFT JOIN designations fdes ON fdes.id = et.from_designation_id
            LEFT JOIN designations tdes ON tdes.id = et.to_designation_id
            LEFT JOIN users u ON u.id = et.approved_by
            WHERE e.company_id = ?
            ORDER BY et.created_at DESC
        ", [$this->companyId])->getResultArray();

        $employees    = $this->db->table('employees')->select('id, CONCAT(first_name," ",last_name) AS name, employee_code, department_id, designation_id, branch_id')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('first_name')->get()->getResultArray();
        $departments  = $this->db->table('departments')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();
        $branches     = $this->db->table('branches')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();
        $designations = $this->db->table('designations')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();

        return view('employees/transfers', $this->viewData([
            'pageTitle'    => 'Employee Transfers',
            'transfers'    => $transfers,
            'employees'    => $employees,
            'departments'  => $departments,
            'branches'     => $branches,
            'designations' => $designations,
        ]));
    }

    public function store(): \CodeIgniter\HTTP\ResponseInterface
    {
        $post = $this->request->getPost();

        $fromEmp = $this->db->table('employees')->where('id', $post['employee_id'])->get()->getRowArray();

        $this->db->table('employee_transfers')->insert([
            'employee_id'         => $post['employee_id'],
            'from_department_id'  => $fromEmp['department_id'] ?? null,
            'to_department_id'    => $post['to_department_id'] ?: null,
            'from_branch_id'      => $fromEmp['branch_id'] ?? null,
            'to_branch_id'        => $post['to_branch_id'] ?: null,
            'from_designation_id' => $fromEmp['designation_id'] ?? null,
            'to_designation_id'   => $post['to_designation_id'] ?: null,
            'transfer_date'       => $post['transfer_date'],
            'reason'              => $post['reason'] ?? null,
            'status'              => 'Pending',
            'created_by'          => session()->get('user_id'),
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        return $this->jsonSuccess('Transfer request created successfully.');
    }

    public function approve(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $transfer = $this->db->table('employee_transfers')->where('id', $id)->get()->getRowArray();
        if (!$transfer) return $this->jsonError('Transfer not found.');

        $this->db->table('employee_transfers')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        // Apply changes to employee record
        $updates = [];
        if ($transfer['to_department_id'])  $updates['department_id']  = $transfer['to_department_id'];
        if ($transfer['to_branch_id'])      $updates['branch_id']      = $transfer['to_branch_id'];
        if ($transfer['to_designation_id']) $updates['designation_id'] = $transfer['to_designation_id'];

        if (!empty($updates)) {
            $this->db->table('employees')->where('id', $transfer['employee_id'])->update($updates);
        }

        return $this->jsonSuccess('Transfer approved and employee record updated.');
    }

    public function reject(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('employee_transfers')->where('id', $id)->update(['status' => 'Rejected']);
        return $this->jsonSuccess('Transfer rejected.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('employee_transfers')->where('id', $id)->where('status', 'Pending')->delete();
        return $this->jsonSuccess('Deleted.');
    }
}
