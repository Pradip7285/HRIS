<?php
namespace App\Controllers\Training;
use App\Controllers\BaseController;

class TrainingController extends BaseController
{
    public function index(): string
    {
        $companyId = $this->companyId;
        $stats = [
            'programs'   => $this->db->table('training_programs')->where('company_id', $companyId)->where('is_active', 1)->countAllResults(),
            'scheduled'  => $this->db->table('training_schedules ts')->join('training_programs tp','tp.id=ts.training_program_id')->where('tp.company_id', $companyId)->where('ts.status','Scheduled')->countAllResults(),
            'ongoing'    => $this->db->table('training_schedules ts')->join('training_programs tp','tp.id=ts.training_program_id')->where('tp.company_id', $companyId)->where('ts.status','In Progress')->countAllResults(),
            'enrollments'=> $this->db->table('training_enrollments te')->join('training_schedules ts','ts.id=te.training_schedule_id')->join('training_programs tp','tp.id=ts.training_program_id')->where('tp.company_id', $companyId)->countAllResults(),
        ];

        $upcoming = $this->db->table('training_schedules ts')
            ->select('ts.*, tp.name AS program_name, tp.training_type, COUNT(te.id) AS enrolled')
            ->join('training_programs tp', 'tp.id=ts.training_program_id')
            ->join('training_enrollments te', 'te.training_schedule_id=ts.id', 'left')
            ->where('tp.company_id', $companyId)
            ->where('ts.start_date >=', date('Y-m-d'))
            ->groupBy('ts.id')
            ->orderBy('ts.start_date')
            ->limit(6)
            ->get()->getResultArray();

        return view('training/index', $this->viewData([
            'pageTitle' => 'Training & Development',
            'stats'     => $stats,
            'upcoming'  => $upcoming,
        ]));
    }
}
