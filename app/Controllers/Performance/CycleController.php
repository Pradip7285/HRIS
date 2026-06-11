<?php
namespace App\Controllers\Performance;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CycleController extends BaseController
{
    public function index(): string
    {
        $cycles = $this->db->table('performance_cycles')
            ->where('company_id', $this->companyId)
            ->orderBy('from_date', 'DESC')
            ->get()->getResultArray();

        foreach ($cycles as &$c) {
            $c['review_count'] = $this->db->table('performance_reviews')
                ->where('cycle_id', $c['id'])->countAllResults();
        }

        return view('performance/cycles', $this->viewData([
            'pageTitle' => 'Performance Cycles',
            'cycles'    => $cycles,
        ]));
    }

    public function store(): ResponseInterface
    {
        $id = $this->request->getPost('id');
        $data = [
            'company_id'        => $this->companyId,
            'name'              => $this->request->getPost('name'),
            'from_date'         => $this->request->getPost('from_date'),
            'to_date'           => $this->request->getPost('to_date'),
            'review_start_date' => $this->request->getPost('review_start_date') ?: null,
            'review_end_date'   => $this->request->getPost('review_end_date') ?: null,
            'status'            => $this->request->getPost('status') ?: 'Upcoming',
        ];
        if ($id) {
            $this->db->table('performance_cycles')->where('id', $id)->update($data);
            return $this->jsonSuccess('Cycle updated.');
        }
        $this->db->table('performance_cycles')->insert($data);
        return $this->jsonSuccess('Cycle created.');
    }

    public function update(int $id): ResponseInterface
    {
        $this->db->table('performance_cycles')->where('id', $id)->where('company_id', $this->companyId)->update([
            'status' => $this->request->getPost('status'),
        ]);
        return $this->jsonSuccess('Status updated.');
    }

    public function initiate(int $id): ResponseInterface
    {
        $cycle = $this->db->table('performance_cycles')
            ->where('id', $id)->where('company_id', $this->companyId)
            ->get()->getRowArray();

        if (!$cycle) return $this->jsonError('Cycle not found.');

        $employees = $this->db->table('employees')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->get()->getResultArray();

        $created = 0;
        foreach ($employees as $emp) {
            $exists = $this->db->table('performance_reviews')
                ->where('cycle_id', $id)->where('employee_id', $emp['id'])
                ->countAllResults();
            if (!$exists) {
                $this->db->table('performance_reviews')->insert([
                    'cycle_id'    => $id,
                    'employee_id' => $emp['id'],
                    'reviewer_id' => $emp['reporting_manager_id'],
                    'status'      => 'Pending',
                ]);
                $created++;
            }
        }

        $this->db->table('performance_cycles')->where('id', $id)->update(['status' => 'Active']);
        return $this->jsonSuccess("Cycle activated. {$created} reviews created.");
    }
}
