<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DepartmentController extends BaseController
{
    public function index(): string
    {
        $departments = $this->db->table('departments d')
            ->select('d.*, p.name AS parent_name, COUNT(e.id) AS employee_count')
            ->join('departments p', 'p.id = d.parent_id', 'left')
            ->join('employees e', 'e.department_id = d.id AND e.is_active = 1', 'left')
            ->where('d.company_id', $this->companyId)
            ->groupBy('d.id')
            ->orderBy('d.name')
            ->get()->getResultArray();

        return view('admin/departments', $this->viewData([
            'pageTitle'   => 'Department Management',
            'departments' => $departments,
        ]));
    }

    public function store(): ResponseInterface
    {
        $data = [
            'company_id'  => $this->companyId,
            'name'        => $this->request->getPost('name'),
            'code'        => $this->request->getPost('code'),
            'parent_id'   => $this->request->getPost('parent_id') ?: null,
            'description' => $this->request->getPost('description'),
            'is_active'   => 1,
        ];
        $this->db->table('departments')->insert($data);
        $this->audit('department', 'create', $this->db->insertID());
        return $this->jsonSuccess('Department created successfully.');
    }

    public function edit(int $id): ResponseInterface
    {
        $dept = $this->db->table('departments')->where('id', $id)->get()->getRowArray();
        return $this->response->setJSON($dept);
    }

    public function update(int $id): ResponseInterface
    {
        $data = [
            'name'        => $this->request->getPost('name'),
            'code'        => $this->request->getPost('code'),
            'parent_id'   => $this->request->getPost('parent_id') ?: null,
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ?? 1,
        ];
        $this->db->table('departments')->where('id', $id)->update($data);
        $this->audit('department', 'update', $id);
        return $this->jsonSuccess('Department updated successfully.');
    }

    public function delete(int $id): ResponseInterface
    {
        $empCount = $this->db->table('employees')->where('department_id', $id)->where('is_active', 1)->countAllResults();
        if ($empCount > 0) {
            return $this->jsonError("Cannot delete: {$empCount} active employee(s) in this department.");
        }
        $this->db->table('departments')->where('id', $id)->update(['is_active' => 0]);
        $this->audit('department', 'delete', $id);
        return $this->jsonSuccess('Department deactivated.');
    }
}
