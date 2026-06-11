<?php
namespace App\Controllers\Leave;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class LeaveTypeController extends BaseController {
    public function index(): string {
        $types = $this->db->table('leave_types')->where('company_id', $this->companyId)->orderBy('name')->get()->getResultArray();
        return view('leave/types', $this->viewData(['pageTitle'=>'Leave Types','leave_types'=>$types]));
    }
    public function store(): ResponseInterface {
        $this->db->table('leave_types')->insert([
            'company_id'=>$this->companyId,
            'name'=>$this->request->getPost('name'),
            'code'=>strtoupper($this->request->getPost('code')),
            'color'=>$this->request->getPost('color') ?: '#3b82f6',
            'days_per_year'=>$this->request->getPost('days_per_year') ?: 0,
            'is_paid'=>$this->request->getPost('is_paid') ?: 0,
            'is_carry_forward'=>$this->request->getPost('is_carry_forward') ?: 0,
            'max_carry_forward'=>$this->request->getPost('max_carry_forward') ?: 0,
            'gender_applicable'=>$this->request->getPost('gender_applicable') ?: 'All',
            'requires_document'=>$this->request->getPost('requires_document') ?: 0,
            'min_notice_days'=>$this->request->getPost('min_notice_days') ?: 0,
            'is_active'=>1,
        ]);
        return $this->jsonSuccess('Leave type created.');
    }
    public function update(int $id): ResponseInterface {
        $this->db->table('leave_types')->where('id',$id)->update([
            'name'=>$this->request->getPost('name'),
            'code'=>strtoupper($this->request->getPost('code')),
            'color'=>$this->request->getPost('color') ?: '#3b82f6',
            'days_per_year'=>$this->request->getPost('days_per_year') ?: 0,
            'is_paid'=>$this->request->getPost('is_paid') ?: 0,
            'is_carry_forward'=>$this->request->getPost('is_carry_forward') ?: 0,
            'max_carry_forward'=>$this->request->getPost('max_carry_forward') ?: 0,
            'gender_applicable'=>$this->request->getPost('gender_applicable') ?: 'All',
            'requires_document'=>$this->request->getPost('requires_document') ?: 0,
            'min_notice_days'=>$this->request->getPost('min_notice_days') ?: 0,
            'is_active'=>$this->request->getPost('is_active') ?: 1,
        ]);
        return $this->jsonSuccess('Leave type updated.');
    }
    public function delete(int $id): ResponseInterface {
        $this->db->table('leave_types')->where('id',$id)->update(['is_active'=>0]);
        return $this->jsonSuccess('Leave type deactivated.');
    }
}
