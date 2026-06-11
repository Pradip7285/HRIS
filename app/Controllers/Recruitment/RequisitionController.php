<?php
namespace App\Controllers\Recruitment;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RequisitionController extends BaseController
{
    public function index(): string
    {
        $status = $this->request->getGet('status') ?: '';
        $q = $this->db->table('job_requisitions jr')
            ->select('jr.*, d.name AS dept_name, dg.name AS designation_name,
                      CONCAT(u.first_name," ",u.last_name) AS requested_by_name,
                      COUNT(a.id) AS application_count')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->join('employees u', 'u.id=jr.requested_by', 'left')
            ->join('applications a', 'a.job_requisition_id=jr.id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->groupBy('jr.id')
            ->orderBy('jr.created_at', 'DESC');
        if ($status) $q->where('jr.status', $status);
        $requisitions = $q->get()->getResultArray();

        $depts = $this->db->table('departments')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray();
        $designations = $this->db->table('designations')->where('company_id', $this->companyId)->orderBy('name')->get()->getResultArray();
        $empTypes = $this->db->table('employment_types')->where('company_id', $this->companyId)->get()->getResultArray();

        return view('recruitment/requisitions', $this->viewData([
            'pageTitle'    => 'Job Requisitions',
            'requisitions' => $requisitions,
            'depts'        => $depts,
            'designations' => $designations,
            'empTypes'     => $empTypes,
            'status_filter'=> $status,
        ]));
    }

    public function create(): string
    {
        return $this->index();
    }

    public function store(): ResponseInterface
    {
        $this->db->table('job_requisitions')->insert([
            'company_id'         => $this->companyId,
            'department_id'      => $this->request->getPost('department_id') ?: null,
            'designation_id'     => $this->request->getPost('designation_id') ?: null,
            'no_of_positions'    => $this->request->getPost('no_of_positions') ?: 1,
            'employment_type_id' => $this->request->getPost('employment_type_id') ?: null,
            'experience_min'     => $this->request->getPost('experience_min') ?: 0,
            'experience_max'     => $this->request->getPost('experience_max') ?: 0,
            'salary_min'         => $this->request->getPost('salary_min') ?: null,
            'salary_max'         => $this->request->getPost('salary_max') ?: null,
            'required_by'        => $this->request->getPost('required_by') ?: null,
            'job_description'    => $this->request->getPost('job_description'),
            'skills_required'    => $this->request->getPost('skills_required'),
            'requested_by'       => $this->getEmployeeId(),
            'status'             => 'Pending Approval',
        ]);
        return $this->jsonSuccess('Requisition submitted for approval.');
    }

    public function view(int $id): string
    {
        $req = $this->db->table('job_requisitions jr')
            ->select('jr.*, d.name AS dept_name, dg.name AS designation_name, et.name AS emp_type_name')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->join('employment_types et', 'et.id=jr.employment_type_id', 'left')
            ->where('jr.id', $id)
            ->get()->getRowArray();

        if (!$req) return redirect()->to('recruitment/requisitions')->with('error', 'Not found.');

        $applications = $this->db->table('applications app')
            ->select('app.*, CONCAT(ap.first_name," ",ap.last_name) AS applicant_name, ap.email, ap.mobile, ap.total_experience')
            ->join('applicants ap', 'ap.id=app.applicant_id')
            ->where('app.job_requisition_id', $id)
            ->orderBy('app.applied_date', 'DESC')
            ->get()->getResultArray();

        return view('recruitment/requisition_detail', $this->viewData([
            'pageTitle'    => 'Requisition Details',
            'req'          => $req,
            'applications' => $applications,
        ]));
    }

    public function approve(int $id): ResponseInterface
    {
        $this->db->table('job_requisitions')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => $this->getEmployeeId(),
        ]);
        return $this->jsonSuccess('Requisition approved.');
    }

    private function getEmployeeId(): ?int
    {
        $user = $this->db->table('users')->where('id', session()->get('user_id'))->get()->getRowArray();
        return $user['employee_id'] ?? null;
    }
}
