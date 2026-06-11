<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class GradeController extends BaseController {
    public function index(): string {
        $grades = $this->db->table('grades g')
            ->select('g.*, COUNT(e.id) AS employee_count')
            ->join('employees e','e.grade_id=g.id AND e.is_active=1','left')
            ->where('g.company_id',$this->companyId)->groupBy('g.id')->orderBy('g.name')->get()->getResultArray();
        return view('admin/grades', $this->viewData(['pageTitle'=>'Grade Management','grades'=>$grades]));
    }
    public function store(): ResponseInterface {
        $this->db->table('grades')->insert(['company_id'=>$this->companyId,'name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'min_salary'=>$this->request->getPost('min_salary')?:0,'max_salary'=>$this->request->getPost('max_salary')?:0,'description'=>$this->request->getPost('description'),'is_active'=>1]);
        return $this->jsonSuccess('Grade created.');
    }
    public function update(int $id): ResponseInterface {
        $this->db->table('grades')->where('id',$id)->update(['name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'min_salary'=>$this->request->getPost('min_salary')?:0,'max_salary'=>$this->request->getPost('max_salary')?:0,'description'=>$this->request->getPost('description'),'is_active'=>$this->request->getPost('is_active')?:1]);
        return $this->jsonSuccess('Grade updated.');
    }
    public function delete(int $id): ResponseInterface {
        $c = $this->db->table('employees')->where('grade_id',$id)->where('is_active',1)->countAllResults();
        if ($c > 0) return $this->jsonError("{$c} active employees are in this grade.");
        $this->db->table('grades')->where('id',$id)->update(['is_active'=>0]);
        return $this->jsonSuccess('Grade deactivated.');
    }
}
