<?php
namespace App\Controllers\Leave;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class LeaveAllocationController extends BaseController {
    public function index(): string {
        $year = $this->request->getGet('year') ?: date('Y');
        $allocations = $this->db->table('leave_allocations la')
            ->select('la.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code, lt.name AS leave_type_name, lt.code AS leave_code, lt.color')
            ->join('employees e','e.id=la.employee_id')
            ->join('leave_types lt','lt.id=la.leave_type_id')
            ->join('departments d','d.id=e.department_id','left')
            ->where('e.company_id',$this->companyId)
            ->where('la.year',$year)
            ->orderBy('e.first_name')
            ->get()->getResultArray();
        $employees = $this->db->table('employees')->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id',$this->companyId)->where('is_active',1)->orderBy('first_name')->get()->getResultArray();
        $leaveTypes = $this->db->table('leave_types')->where('company_id',$this->companyId)->where('is_active',1)->get()->getResultArray();
        return view('leave/allocations', $this->viewData(['pageTitle'=>'Leave Allocations','allocations'=>$allocations,'employees'=>$employees,'leave_types'=>$leaveTypes,'year'=>$year]));
    }
    public function store(): ResponseInterface {
        $empId = $this->request->getPost('employee_id');
        $ltId  = $this->request->getPost('leave_type_id');
        $year  = $this->request->getPost('year') ?: date('Y');
        $days  = $this->request->getPost('allocated_days') ?: 0;
        $existing = $this->db->table('leave_allocations')->where('employee_id',$empId)->where('leave_type_id',$ltId)->where('year',$year)->get()->getRowArray();
        if ($existing) {
            $this->db->table('leave_allocations')->where('id',$existing['id'])->update(['allocated_days'=>$days]);
        } else {
            $this->db->table('leave_allocations')->insert(['employee_id'=>$empId,'leave_type_id'=>$ltId,'year'=>$year,'allocated_days'=>$days,'used_days'=>0,'carried_forward'=>0]);
        }
        return $this->jsonSuccess('Leave allocation saved.');
    }
    public function bulkAllocate(): ResponseInterface {
        $ltId  = $this->request->getPost('leave_type_id');
        $year  = $this->request->getPost('year') ?: date('Y');
        $days  = $this->request->getPost('allocated_days') ?: 0;
        $lt    = $this->db->table('leave_types')->where('id',$ltId)->get()->getRowArray();
        $emps  = $this->db->table('employees e')
            ->where('e.company_id',$this->companyId)->where('e.is_active',1);
        if ($lt && $lt['gender_applicable'] !== 'All') {
            $emps->where('e.gender',$lt['gender_applicable']);
        }
        $emps = $emps->get()->getResultArray();
        $count = 0;
        foreach ($emps as $emp) {
            $existing = $this->db->table('leave_allocations')->where('employee_id',$emp['id'])->where('leave_type_id',$ltId)->where('year',$year)->get()->getRowArray();
            if (!$existing) {
                $this->db->table('leave_allocations')->insert(['employee_id'=>$emp['id'],'leave_type_id'=>$ltId,'year'=>$year,'allocated_days'=>$days,'used_days'=>0,'carried_forward'=>0]);
                $count++;
            }
        }
        return $this->jsonSuccess("Allocated {$days} days of {$lt['name']} to {$count} employees for {$year}.");
    }
}
