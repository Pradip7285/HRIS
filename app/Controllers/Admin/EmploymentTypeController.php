<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class EmploymentTypeController extends BaseController {
    public function index(): string {
        $types = $this->db->table('employment_types et')
            ->select('et.*, COUNT(e.id) AS employee_count')
            ->join('employees e','e.employment_type_id=et.id AND e.is_active=1','left')
            ->where('et.company_id',$this->companyId)->groupBy('et.id')->orderBy('et.name')->get()->getResultArray();
        return view('admin/employment_types', $this->viewData(['pageTitle'=>'Employment Types','types'=>$types]));
    }
    public function store(): ResponseInterface {
        $this->db->table('employment_types')->insert(['company_id'=>$this->companyId,'name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'description'=>$this->request->getPost('description'),'is_active'=>1]);
        return $this->jsonSuccess('Employment type created.');
    }
    public function update(int $id): ResponseInterface {
        $this->db->table('employment_types')->where('id',$id)->update(['name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'description'=>$this->request->getPost('description'),'is_active'=>$this->request->getPost('is_active')?:1]);
        return $this->jsonSuccess('Employment type updated.');
    }
    public function delete(int $id): ResponseInterface {
        $c = $this->db->table('employees')->where('employment_type_id',$id)->where('is_active',1)->countAllResults();
        if ($c > 0) return $this->jsonError("{$c} active employees use this employment type.");
        $this->db->table('employment_types')->where('id',$id)->update(['is_active'=>0]);
        return $this->jsonSuccess('Employment type deactivated.');
    }
}
