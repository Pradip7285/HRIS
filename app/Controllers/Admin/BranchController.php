<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class BranchController extends BaseController {
    public function index(): string {
        $branches = $this->db->table('branches b')
            ->select('b.*, COUNT(e.id) AS employee_count')
            ->join('employees e','e.branch_id=b.id AND e.is_active=1','left')
            ->where('b.company_id',$this->companyId)->groupBy('b.id')->orderBy('b.name')->get()->getResultArray();
        return view('admin/branches', $this->viewData(['pageTitle'=>'Branch Management','branches'=>$branches]));
    }
    public function store(): ResponseInterface {
        $this->db->table('branches')->insert(['company_id'=>$this->companyId,'name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'address'=>$this->request->getPost('address'),'city'=>$this->request->getPost('city'),'state'=>$this->request->getPost('state'),'country'=>$this->request->getPost('country')?:'India','phone'=>$this->request->getPost('phone'),'email'=>$this->request->getPost('email'),'is_active'=>1]);
        return $this->jsonSuccess('Branch created.');
    }
    public function edit(int $id): ResponseInterface { return $this->response->setJSON($this->db->table('branches')->where('id',$id)->get()->getRowArray()); }
    public function update(int $id): ResponseInterface {
        $this->db->table('branches')->where('id',$id)->update(['name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'address'=>$this->request->getPost('address'),'city'=>$this->request->getPost('city'),'state'=>$this->request->getPost('state'),'phone'=>$this->request->getPost('phone'),'email'=>$this->request->getPost('email'),'is_active'=>$this->request->getPost('is_active')?:1]);
        return $this->jsonSuccess('Branch updated.');
    }
    public function delete(int $id): ResponseInterface {
        $c = $this->db->table('employees')->where('branch_id',$id)->where('is_active',1)->countAllResults();
        if ($c > 0) return $this->jsonError("{$c} employees are at this branch.");
        $this->db->table('branches')->where('id',$id)->update(['is_active'=>0]);
        return $this->jsonSuccess('Branch deactivated.');
    }
}
