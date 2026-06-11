<?php
namespace App\Controllers\Employee;
use App\Controllers\BaseController;

class PromotionController extends BaseController
{
    public function index(): string
    {
        $promotions = $this->db->query("
            SELECT ep.*,
                   CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code,
                   fd.name AS from_designation, td.name AS to_designation,
                   fg.name AS from_grade, tg.name AS to_grade
            FROM employee_promotions ep
            JOIN employees e ON e.id = ep.employee_id
            LEFT JOIN designations fd ON fd.id = ep.from_designation_id
            LEFT JOIN designations td ON td.id = ep.to_designation_id
            LEFT JOIN grades fg ON fg.id = ep.from_grade_id
            LEFT JOIN grades tg ON tg.id = ep.to_grade_id
            WHERE e.company_id = ?
            ORDER BY ep.effective_date DESC
        ", [$this->companyId])->getResultArray();

        $employees    = $this->db->table('employees')->select('id, CONCAT(first_name," ",last_name) AS name, employee_code, designation_id, grade_id')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('first_name')->get()->getResultArray();
        $designations = $this->db->table('designations')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();
        $grades       = $this->db->table('grades')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();

        return view('employees/promotions', $this->viewData([
            'pageTitle'    => 'Employee Promotions',
            'promotions'   => $promotions,
            'employees'    => $employees,
            'designations' => $designations,
            'grades'       => $grades,
        ]));
    }

    public function store(): \CodeIgniter\HTTP\ResponseInterface
    {
        $post = $this->request->getPost();

        $fromEmp = $this->db->table('employees')->where('id', $post['employee_id'])->get()->getRowArray();
        if (!$fromEmp) return $this->jsonError('Employee not found.');

        $this->db->table('employee_promotions')->insert([
            'employee_id'         => $post['employee_id'],
            'from_designation_id' => $fromEmp['designation_id'] ?? null,
            'to_designation_id'   => $post['to_designation_id'] ?: null,
            'from_grade_id'       => $fromEmp['grade_id'] ?? null,
            'to_grade_id'         => $post['to_grade_id'] ?: null,
            'from_salary'         => $post['from_salary'] ?: null,
            'to_salary'           => $post['to_salary'] ?: null,
            'effective_date'      => $post['effective_date'],
            'reason'              => $post['reason'] ?? null,
            'created_by'          => session()->get('user_id'),
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        // Immediately apply changes to employee record
        $updates = [];
        if ($post['to_designation_id']) $updates['designation_id'] = $post['to_designation_id'];
        if ($post['to_grade_id'])       $updates['grade_id']       = $post['to_grade_id'];
        if (!empty($updates)) {
            $this->db->table('employees')->where('id', $post['employee_id'])->update($updates);
        }

        return $this->jsonSuccess('Promotion recorded and employee record updated.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->db->table('employee_promotions')->where('id', $id)->delete();
        return $this->jsonSuccess('Deleted.');
    }
}
