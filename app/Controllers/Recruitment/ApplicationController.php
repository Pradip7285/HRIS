<?php
namespace App\Controllers\Recruitment;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApplicationController extends BaseController
{
    public function index(): string
    {
        $stage  = $this->request->getGet('stage') ?: '';
        $reqId  = $this->request->getGet('req_id') ?: '';

        $q = $this->db->table('applications app')
            ->select('app.*, CONCAT(ap.first_name," ",ap.last_name) AS applicant_name,
                      ap.email, ap.mobile, ap.total_experience, ap.expected_ctc,
                      d.name AS dept_name, dg.name AS designation_name, jr.no_of_positions')
            ->join('applicants ap', 'ap.id=app.applicant_id')
            ->join('job_requisitions jr', 'jr.id=app.job_requisition_id')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->orderBy('app.applied_date', 'DESC');
        if ($stage) $q->where('app.stage', $stage);
        if ($reqId) $q->where('app.job_requisition_id', $reqId);
        $applications = $q->get()->getResultArray();

        $requisitions = $this->db->table('job_requisitions jr')
            ->select('jr.id, CONCAT(d.name," — ",dg.name) AS title')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->get()->getResultArray();

        return view('recruitment/applications', $this->viewData([
            'pageTitle'    => 'Applications Pipeline',
            'applications' => $applications,
            'requisitions' => $requisitions,
            'stage_filter' => $stage,
            'req_filter'   => $reqId,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('applications')->insert([
            'job_requisition_id' => $this->request->getPost('job_requisition_id'),
            'applicant_id'       => $this->request->getPost('applicant_id'),
            'applied_date'       => date('Y-m-d'),
            'stage'              => 'Applied',
            'notes'              => $this->request->getPost('notes'),
        ]);
        return $this->jsonSuccess('Application added.');
    }

    public function moveStage(int $id): ResponseInterface
    {
        $stage = $this->request->getPost('stage');
        $data  = ['stage' => $stage];
        if (in_array($stage, ['Rejected', 'Withdrawn'])) {
            $data['rejection_reason'] = $this->request->getPost('reason');
        }
        $this->db->table('applications')->where('id', $id)->update($data);
        return $this->jsonSuccess('Stage updated to ' . $stage);
    }
}
