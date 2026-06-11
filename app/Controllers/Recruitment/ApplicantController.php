<?php
namespace App\Controllers\Recruitment;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApplicantController extends BaseController
{
    public function index(): string
    {
        $applicants = $this->db->table('applicants ap')
            ->select('ap.*, COUNT(app.id) AS application_count')
            ->join('applications app', 'app.applicant_id=ap.id', 'left')
            ->groupBy('ap.id')
            ->orderBy('ap.created_at', 'DESC')
            ->get()->getResultArray();

        $requisitions = $this->db->table('job_requisitions jr')
            ->select('jr.id, CONCAT(d.name," - ",dg.name) AS title')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->where('jr.company_id', $this->companyId)
            ->whereIn('jr.status', ['Approved', 'On Hold'])
            ->get()->getResultArray();

        return view('recruitment/applicants', $this->viewData([
            'pageTitle'    => 'Applicants',
            'applicants'   => $applicants,
            'requisitions' => $requisitions,
        ]));
    }

    public function store(): ResponseInterface
    {
        $email = $this->request->getPost('email');
        $existing = $this->db->table('applicants')->where('email', $email)->get()->getRowArray();

        if ($existing) {
            $applicantId = $existing['id'];
        } else {
            $this->db->table('applicants')->insert([
                'first_name'        => $this->request->getPost('first_name'),
                'last_name'         => $this->request->getPost('last_name'),
                'email'             => $email,
                'mobile'            => $this->request->getPost('mobile'),
                'gender'            => $this->request->getPost('gender') ?: null,
                'current_location'  => $this->request->getPost('current_location'),
                'current_ctc'       => $this->request->getPost('current_ctc') ?: null,
                'expected_ctc'      => $this->request->getPost('expected_ctc') ?: null,
                'total_experience'  => $this->request->getPost('total_experience') ?: 0,
                'notice_period'     => $this->request->getPost('notice_period') ?: 0,
                'source'            => $this->request->getPost('source'),
            ]);
            $applicantId = $this->db->insertID();
        }

        if ($reqId = $this->request->getPost('job_requisition_id')) {
            $exists = $this->db->table('applications')
                ->where('applicant_id', $applicantId)
                ->where('job_requisition_id', $reqId)
                ->countAllResults();
            if (!$exists) {
                $this->db->table('applications')->insert([
                    'job_requisition_id' => $reqId,
                    'applicant_id'       => $applicantId,
                    'applied_date'       => date('Y-m-d'),
                    'stage'              => 'Applied',
                ]);
            }
        }
        return $this->jsonSuccess('Applicant added successfully.');
    }

    public function view(int $id): string
    {
        $applicant = $this->db->table('applicants')->where('id', $id)->get()->getRowArray();
        if (!$applicant) return redirect()->to('recruitment/applicants')->with('error', 'Not found.');

        $applications = $this->db->table('applications app')
            ->select('app.*, jr.id AS req_id, d.name AS dept_name, dg.name AS designation_name')
            ->join('job_requisitions jr', 'jr.id=app.job_requisition_id')
            ->join('departments d', 'd.id=jr.department_id', 'left')
            ->join('designations dg', 'dg.id=jr.designation_id', 'left')
            ->where('app.applicant_id', $id)
            ->orderBy('app.applied_date', 'DESC')
            ->get()->getResultArray();

        $interviews = $this->db->table('interviews i')
            ->select('i.*, app.stage, CONCAT(e.first_name," ",e.last_name) AS interviewer_name')
            ->join('applications app', 'app.id=i.application_id')
            ->join('employees e', 'e.id=i.interviewer_id', 'left')
            ->where('app.applicant_id', $id)
            ->orderBy('i.scheduled_date', 'DESC')
            ->get()->getResultArray();

        return view('recruitment/applicant_detail', $this->viewData([
            'pageTitle'    => 'Applicant Profile',
            'applicant'    => $applicant,
            'applications' => $applications,
            'interviews'   => $interviews,
        ]));
    }
}
