<?php
namespace App\Controllers\Performance;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ReviewController extends BaseController
{
    public function index(): string
    {
        $cycleId = $this->request->getGet('cycle_id') ?: '';
        $status  = $this->request->getGet('status') ?: '';

        $cycles = $this->db->table('performance_cycles')
            ->where('company_id', $this->companyId)
            ->orderBy('from_date', 'DESC')
            ->get()->getResultArray();

        $q = $this->db->table('performance_reviews pr')
            ->select('pr.*, CONCAT(e.first_name," ",e.last_name) AS employee_name,
                      e.employee_code, d.name AS dept_name,
                      CONCAT(m.first_name," ",m.last_name) AS reviewer_name,
                      pc.name AS cycle_name')
            ->join('employees e', 'e.id=pr.employee_id')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->join('employees m', 'm.id=pr.reviewer_id', 'left')
            ->join('performance_cycles pc', 'pc.id=pr.cycle_id')
            ->where('pc.company_id', $this->companyId)
            ->orderBy('pc.from_date DESC, e.first_name');
        if ($cycleId) $q->where('pr.cycle_id', $cycleId);
        if ($status)  $q->where('pr.status', $status);
        $reviews = $q->get()->getResultArray();

        return view('performance/reviews', $this->viewData([
            'pageTitle'    => 'Performance Reviews',
            'reviews'      => $reviews,
            'cycles'       => $cycles,
            'cycle_filter' => $cycleId,
            'status_filter'=> $status,
        ]));
    }

    public function view(int $id): string
    {
        $review = $this->db->table('performance_reviews pr')
            ->select('pr.*, CONCAT(e.first_name," ",e.last_name) AS employee_name,
                      e.employee_code, dg.name AS designation_name, d.name AS dept_name,
                      CONCAT(m.first_name," ",m.last_name) AS reviewer_name,
                      pc.name AS cycle_name, pc.from_date, pc.to_date')
            ->join('employees e', 'e.id=pr.employee_id')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->join('designations dg', 'dg.id=e.designation_id', 'left')
            ->join('employees m', 'm.id=pr.reviewer_id', 'left')
            ->join('performance_cycles pc', 'pc.id=pr.cycle_id')
            ->where('pr.id', $id)
            ->get()->getRowArray();

        if (!$review) return redirect()->to('performance/reviews')->with('error', 'Review not found.');

        $kpiDetails = $this->db->table('performance_review_kpis prk')
            ->select('prk.*, k.name AS kpi_name, k.weightage, k.measurement_unit, k.target_value AS kpi_target')
            ->join('kpis k', 'k.id=prk.kpi_id')
            ->where('prk.review_id', $id)
            ->get()->getResultArray();

        $availableKpis = $this->db->table('kpis')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        return view('performance/review_detail', $this->viewData([
            'pageTitle'     => 'Performance Review',
            'review'        => $review,
            'kpi_details'   => $kpiDetails,
            'available_kpis'=> $availableKpis,
        ]));
    }

    public function submitSelf(int $id): ResponseInterface
    {
        $review = $this->db->table('performance_reviews')->where('id', $id)->get()->getRowArray();
        if (!$review) return $this->jsonError('Review not found.');

        $this->db->table('performance_reviews')->where('id', $id)->update([
            'self_rating'   => $this->request->getPost('self_rating'),
            'self_comments' => $this->request->getPost('self_comments'),
            'status'        => 'Manager Review',
            'submitted_at'  => date('Y-m-d H:i:s'),
        ]);

        $kpiData = $this->request->getPost('kpis') ?: [];
        foreach ($kpiData as $kpiId => $vals) {
            $exists = $this->db->table('performance_review_kpis')
                ->where('review_id', $id)->where('kpi_id', $kpiId)->get()->getRowArray();
            $row = [
                'achieved_value' => $vals['achieved_value'] ?? null,
                'self_rating'    => $vals['self_rating'] ?? null,
                'comments'       => $vals['comments'] ?? null,
            ];
            if ($exists) {
                $this->db->table('performance_review_kpis')->where('id', $exists['id'])->update($row);
            } else {
                $row['review_id']    = $id;
                $row['kpi_id']       = $kpiId;
                $row['target_value'] = $vals['target_value'] ?? null;
                $this->db->table('performance_review_kpis')->insert($row);
            }
        }
        return $this->jsonSuccess('Self-review submitted.');
    }

    public function submitManager(int $id): ResponseInterface
    {
        $this->db->table('performance_reviews')->where('id', $id)->update([
            'reviewer_rating'   => $this->request->getPost('reviewer_rating'),
            'final_rating'      => $this->request->getPost('reviewer_rating'),
            'reviewer_comments' => $this->request->getPost('reviewer_comments'),
            'status'            => 'Completed',
            'completed_at'      => date('Y-m-d H:i:s'),
        ]);

        $kpiData = $this->request->getPost('kpis') ?: [];
        foreach ($kpiData as $kpiId => $vals) {
            $exists = $this->db->table('performance_review_kpis')
                ->where('review_id', $id)->where('kpi_id', $kpiId)->get()->getRowArray();
            if ($exists) {
                $this->db->table('performance_review_kpis')->where('id', $exists['id'])->update([
                    'reviewer_rating' => $vals['reviewer_rating'] ?? null,
                    'comments'        => $vals['reviewer_comments'] ?? null,
                ]);
            }
        }
        return $this->jsonSuccess('Manager review submitted.');
    }
}
