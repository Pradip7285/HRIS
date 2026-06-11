<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table      = 'employees';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'employee_code', 'company_id', 'branch_id', 'department_id', 'designation_id',
        'grade_id', 'employment_type_id', 'reporting_manager_id',
        'first_name', 'middle_name', 'last_name', 'gender', 'date_of_birth',
        'marital_status', 'blood_group', 'nationality', 'religion', 'caste',
        'photo', 'mobile', 'phone', 'personal_email', 'work_email',
        'present_address', 'permanent_address', 'city', 'state', 'pincode',
        'pan_no', 'aadhar_no', 'pf_no', 'esic_no', 'uan_no',
        'date_of_joining', 'date_of_confirmation', 'date_of_leaving', 'leaving_reason',
        'probation_period', 'notice_period', 'status', 'is_active', 'created_by',
    ];

    // -------------------------------------------------------

    public function getEmployeeList(int $companyId, array $filters = []): array
    {
        $builder = $this->db->table('employees e')
            ->select('e.*, CONCAT(e.first_name," ",IFNULL(e.middle_name,"")," ",e.last_name) AS full_name,
                      d.name AS department_name, des.name AS designation_name,
                      b.name AS branch_name, g.name AS grade_name, et.name AS employment_type_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations des', 'des.id = e.designation_id', 'left')
            ->join('branches b', 'b.id = e.branch_id', 'left')
            ->join('grades g', 'g.id = e.grade_id', 'left')
            ->join('employment_types et', 'et.id = e.employment_type_id', 'left')
            ->where('e.company_id', $companyId)
            ->where('e.is_active', 1);

        if (! empty($filters['department_id'])) {
            $builder->where('e.department_id', $filters['department_id']);
        }
        if (! empty($filters['branch_id'])) {
            $builder->where('e.branch_id', $filters['branch_id']);
        }
        if (! empty($filters['status'])) {
            $builder->where('e.status', $filters['status']);
        }
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $builder->groupStart()
                ->like('e.first_name', $search)
                ->orLike('e.last_name', $search)
                ->orLike('e.employee_code', $search)
                ->orLike('e.mobile', $search)
                ->orLike('e.work_email', $search)
                ->groupEnd();
        }

        return $builder->orderBy('e.first_name', 'ASC')->get()->getResultArray();
    }

    public function getEmployeeDetail(int $id): ?array
    {
        return $this->db->table('employees e')
            ->select('e.*, CONCAT(e.first_name," ",IFNULL(e.middle_name,"")," ",e.last_name) AS full_name,
                      d.name AS department_name, des.name AS designation_name,
                      b.name AS branch_name, g.name AS grade_name,
                      et.name AS employment_type_name,
                      CONCAT(m.first_name," ",m.last_name) AS manager_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations des', 'des.id = e.designation_id', 'left')
            ->join('branches b', 'b.id = e.branch_id', 'left')
            ->join('grades g', 'g.id = e.grade_id', 'left')
            ->join('employment_types et', 'et.id = e.employment_type_id', 'left')
            ->join('employees m', 'm.id = e.reporting_manager_id', 'left')
            ->where('e.id', $id)
            ->get()->getRowArray();
    }

    public function generateEmployeeCode(int $companyId): string
    {
        $db     = $this->db;
        $prefix = $db->table('system_settings')
            ->where('company_id', $companyId)
            ->where('key', 'employee_code_prefix')
            ->get()->getRowArray()['value'] ?? 'EMP';
        $padding = (int) ($db->table('system_settings')
            ->where('company_id', $companyId)
            ->where('key', 'employee_code_padding')
            ->get()->getRowArray()['value'] ?? 4);

        $lastCode = $db->table('employees')
            ->where('company_id', $companyId)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        $nextNum = 1;
        if ($lastCode) {
            $numPart = preg_replace('/[^0-9]/', '', $lastCode['employee_code']);
            $nextNum = ((int) $numPart) + 1;
        }

        return $prefix . str_pad($nextNum, $padding, '0', STR_PAD_LEFT);
    }

    public function getForSelect(int $companyId): array
    {
        return $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $companyId)
            ->where('is_active', 1)
            ->orderBy('first_name', 'ASC')
            ->get()->getResultArray();
    }
}
