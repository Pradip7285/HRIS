<?php
namespace App\Controllers\Recruitment;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class InterviewController extends BaseController
{
    public function index(): string
    {
        $q = $this->db->table('interviews i')
            ->select('i.*, CONCAT(ap.first_name," ",ap.last_name) AS applicant_name,
                      ap.email, d.name AS dept_name, dg.name AS designation_name,
                      CONCAT(e.first_name," ",e.last_name) AS interviewer_name, app.stage')
            ->join('applications app', 'app.id=i.application_id')
            ->join('applicants ap', 'ap.id=app.applicant_id')
            ->join('job_requisitions jr', 'jr.id=app.job_requisition_id')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->join('employees e', 'e.id=i.interviewer_id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->orderBy('i.scheduled_date', 'DESC');
        $interviews = $q->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $applications = $this->db->table('applications app')
            ->select('app.id, CONCAT(ap.first_name," ",ap.last_name," — ",d.name) AS label')
            ->join('applicants ap', 'ap.id=app.applicant_id')
            ->join('job_requisitions jr', 'jr.id=app.job_requisition_id')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->whereIn('app.stage', ['Screening', 'Interview', 'Assessment'])
            ->get()->getResultArray();

        return view('recruitment/interviews', $this->viewData([
            'pageTitle'    => 'Interview Schedule',
            'interviews'   => $interviews,
            'employees'    => $employees,
            'applications' => $applications,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('interviews')->insert([
            'application_id'  => $this->request->getPost('application_id'),
            'round_number'    => $this->request->getPost('round_number') ?: 1,
            'interview_type'  => $this->request->getPost('interview_type') ?: 'In-Person',
            'scheduled_date'  => $this->request->getPost('scheduled_date'),
            'interviewer_id'  => $this->request->getPost('interviewer_id') ?: null,
            'location'        => $this->request->getPost('location'),
            'result'          => 'Pending',
        ]);
        $this->db->table('applications')
            ->where('id', $this->request->getPost('application_id'))
            ->update(['stage' => 'Interview']);
        return $this->jsonSuccess('Interview scheduled.');
    }

    public function saveFeedback(int $id): ResponseInterface
    {
        $this->db->table('interviews')->where('id', $id)->update([
            'feedback' => $this->request->getPost('feedback'),
            'rating'   => $this->request->getPost('rating'),
            'result'   => $this->request->getPost('result'),
        ]);
        if ($this->request->getPost('result') === 'Passed') {
            $interview = $this->db->table('interviews')->where('id', $id)->get()->getRowArray();
            $this->db->table('applications')->where('id', $interview['application_id'])->update(['stage' => 'Assessment']);
        }
        return $this->jsonSuccess('Feedback saved.');
    }
}
