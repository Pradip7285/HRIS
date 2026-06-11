<?php
namespace App\Controllers\Performance;
use App\Controllers\BaseController;

class PerformanceController extends BaseController
{
    public function index(): string
    {
        $activeCycle = $this->db->table('performance_cycles')
            ->where('company_id', $this->companyId)
            ->whereIn('status', ['Active', 'Review'])
            ->orderBy('from_date', 'DESC')
            ->get()->getRowArray();

        $stats = [
            'total_cycles'   => $this->db->table('performance_cycles')->where('company_id', $this->companyId)->countAllResults(),
            'active_cycles'  => $this->db->table('performance_cycles')->where('company_id', $this->companyId)->whereIn('status', ['Active', 'Review'])->countAllResults(),
            'total_kpis'     => $this->db->table('kpis')->where('company_id', $this->companyId)->where('is_active', 1)->countAllResults(),
            'total_reviews'  => 0,
            'completed'      => 0,
            'pending'        => 0,
        ];

        if ($activeCycle) {
            $stats['total_reviews'] = $this->db->table('performance_reviews')->where('cycle_id', $activeCycle['id'])->countAllResults();
            $stats['completed']     = $this->db->table('performance_reviews')->where('cycle_id', $activeCycle['id'])->where('status', 'Completed')->countAllResults();
            $stats['pending']       = $this->db->table('performance_reviews')->where('cycle_id', $activeCycle['id'])->whereIn('status', ['Pending', 'Self Review', 'Manager Review'])->countAllResults();
        }

        $recentReviews = $this->db->table('performance_reviews pr')
            ->select('pr.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, pc.name AS cycle_name')
            ->join('employees e', 'e.id=pr.employee_id')
            ->join('performance_cycles pc', 'pc.id=pr.cycle_id')
            ->where('pc.company_id', $this->companyId)
            ->orderBy('pr.created_at', 'DESC')
            ->limit(8)
            ->get()->getResultArray();

        return view('performance/index', $this->viewData([
            'pageTitle'    => 'Performance Management',
            'stats'        => $stats,
            'activeCycle'  => $activeCycle,
            'recentReviews'=> $recentReviews,
        ]));
    }
}
