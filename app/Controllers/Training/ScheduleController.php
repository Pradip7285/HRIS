<?php
namespace App\Controllers\Training;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ScheduleController extends BaseController
{
    public function index(): string
    {
        $status = $this->request->getGet('status') ?: '';
        $q = $this->db->table('training_schedules ts')
            ->select('ts.*, tp.name AS program_name, tp.training_type, tp.is_mandatory,
                      COUNT(te.id) AS enrolled_count')
            ->join('training_programs tp', 'tp.id=ts.training_program_id')
            ->join('training_enrollments te', 'te.training_schedule_id=ts.id', 'left')
            ->where('tp.company_id', $this->companyId)
            ->groupBy('ts.id')
            ->orderBy('ts.start_date', 'DESC');
        if ($status) $q->where('ts.status', $status);
        $schedules = $q->get()->getResultArray();

        $programs = $this->db->table('training_programs')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        return view('training/schedules', $this->viewData([
            'pageTitle'     => 'Training Schedules',
            'schedules'     => $schedules,
            'programs'      => $programs,
            'status_filter' => $status,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('training_schedules')->insert([
            'training_program_id'   => $this->request->getPost('training_program_id'),
            'batch_name'            => $this->request->getPost('batch_name'),
            'trainer_name'          => $this->request->getPost('trainer_name'),
            'venue'                 => $this->request->getPost('venue'),
            'start_date'            => $this->request->getPost('start_date'),
            'end_date'              => $this->request->getPost('end_date'),
            'max_participants'      => $this->request->getPost('max_participants') ?: null,
            'cost_per_participant'  => $this->request->getPost('cost_per_participant') ?: 0,
            'status'                => 'Scheduled',
        ]);
        return $this->jsonSuccess('Training schedule created.');
    }

    public function view(int $id): string
    {
        $schedule = $this->db->table('training_schedules ts')
            ->select('ts.*, tp.name AS program_name, tp.description AS program_desc,
                      tp.duration_hours, tp.training_type, tp.is_mandatory')
            ->join('training_programs tp', 'tp.id=ts.training_program_id')
            ->where('ts.id', $id)
            ->get()->getRowArray();

        if (!$schedule) return redirect()->to('training/schedules')->with('error', 'Not found.');

        $enrollments = $this->db->table('training_enrollments te')
            ->select('te.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code, d.name AS dept_name')
            ->join('employees e', 'e.id=te.employee_id')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->where('te.training_schedule_id', $id)
            ->orderBy('e.first_name')
            ->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $enrolledIds = array_column($enrollments, 'employee_id');

        return view('training/schedule_detail', $this->viewData([
            'pageTitle'   => 'Training Detail',
            'schedule'    => $schedule,
            'enrollments' => $enrollments,
            'employees'   => $employees,
            'enrolledIds' => $enrolledIds,
        ]));
    }

    public function enroll(int $id): ResponseInterface
    {
        $empId = $this->request->getPost('employee_id');
        $exists = $this->db->table('training_enrollments')
            ->where('training_schedule_id', $id)
            ->where('employee_id', $empId)
            ->countAllResults();
        if ($exists) return $this->jsonError('Employee already enrolled.');

        $this->db->table('training_enrollments')->insert([
            'training_schedule_id' => $id,
            'employee_id'          => $empId,
            'enrollment_date'      => date('Y-m-d'),
            'is_completed'         => 0,
        ]);
        return $this->jsonSuccess('Employee enrolled.');
    }

    public function markAttendance(int $id): ResponseInterface
    {
        $enrollmentId = $this->request->getPost('enrollment_id');
        $this->db->table('training_enrollments')->where('id', $enrollmentId)->update([
            'attendance'   => $this->request->getPost('attendance'),
            'score'        => $this->request->getPost('score') ?: null,
            'feedback'     => $this->request->getPost('feedback'),
            'is_completed' => $this->request->getPost('attendance') === 'Present' ? 1 : 0,
        ]);

        $this->db->table('training_schedules')->where('id', $id)->update([
            'status' => 'Completed',
        ]);
        return $this->jsonSuccess('Attendance marked.');
    }
}
