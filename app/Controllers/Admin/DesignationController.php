<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DesignationController extends BaseController
{
    public function index(): string
    {
        $d = $this->db->table('designations des')
            ->select('des.*, d.name AS dept_name, COUNT(e.id) AS employee_count')
            ->join('departments d', 'd.id = des.department_id', 'left')
            ->join('employees e', 'e.designation_id = des.id AND e.is_active = 1', 'left')
            ->where('des.company_id', $this->companyId)
            ->groupBy('des.id')
            ->orderBy('des.name')
            ->get()->getResultArray();

        $depts = $this->db->table('departments')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        return view('admin/designations', $this->viewData([
            'pageTitle'    => 'Designations',
            'designations' => $d,
            'departments'  => $depts,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('designations')->insert([
            'company_id'    => $this->companyId,
            'department_id' => $this->request->getPost('department_id') ?: null,
            'name'          => $this->request->getPost('name'),
            'code'          => $this->request->getPost('code'),
            'description'   => $this->request->getPost('description'),
            'is_active'     => 1,
        ]);
        return $this->jsonSuccess('Designation created.');
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->response->setJSON(
            $this->db->table('designations')->where('id', $id)->get()->getRowArray()
        );
    }

    public function update(int $id): ResponseInterface
    {
        $this->db->table('designations')->where('id', $id)->update([
            'department_id' => $this->request->getPost('department_id') ?: null,
            'name'          => $this->request->getPost('name'),
            'code'          => $this->request->getPost('code'),
            'description'   => $this->request->getPost('description'),
            'is_active'     => $this->request->getPost('is_active') ?? 1,
        ]);
        return $this->jsonSuccess('Designation updated.');
    }

    public function delete(int $id): ResponseInterface
    {
        $c = $this->db->table('employees')
            ->where('designation_id', $id)
            ->where('is_active', 1)
            ->countAllResults();
        if ($c > 0) {
            return $this->jsonError("{$c} employees hold this designation.");
        }
        $this->db->table('designations')->where('id', $id)->update(['is_active' => 0]);
        return $this->jsonSuccess('Designation deactivated.');
    }
}
