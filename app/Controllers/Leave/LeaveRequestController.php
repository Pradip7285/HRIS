<?php
namespace App\Controllers\Leave;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class LeaveRequestController extends BaseController
{
    public function index(): string
    {
        $status = $this->request->getGet('status') ?: '';
        $empId  = $this->request->getGet('employee_id') ?: '';
        $year   = $this->request->getGet('year') ?: date('Y');

        $q = $this->db->table('leave_requests lr')
            ->select('lr.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code,
                      lt.name AS leave_type_name, lt.color, lt.code AS leave_code,
                      u.full_name AS approved_by_name')
            ->join('employees e', 'e.id = lr.employee_id')
            ->join('leave_types lt', 'lt.id = lr.leave_type_id')
            ->join('users u', 'u.id = lr.approved_by', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('YEAR(lr.from_date)', $year)
            ->orderBy('lr.created_at', 'DESC');

        if ($status) $q->where('lr.status', $status);
        if ($empId)  $q->where('lr.employee_id', $empId);
        $requests = $q->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $leaveTypes = $this->db->table('leave_types')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->get()->getResultArray();

        $stats = [
            'pending'  => $this->db->table('leave_requests lr')
                ->join('employees e', 'e.id=lr.employee_id')
                ->where('e.company_id', $this->companyId)
                ->where('lr.status', 'Pending')
                ->countAllResults(),
            'approved' => $this->db->table('leave_requests lr')
                ->join('employees e', 'e.id=lr.employee_id')
                ->where('e.company_id', $this->companyId)
                ->where('lr.status', 'Approved')
                ->where('YEAR(lr.from_date)', $year)
                ->countAllResults(),
            'rejected' => $this->db->table('leave_requests lr')
                ->join('employees e', 'e.id=lr.employee_id')
                ->where('e.company_id', $this->companyId)
                ->where('lr.status', 'Rejected')
                ->where('YEAR(lr.from_date)', $year)
                ->countAllResults(),
        ];

        return view('leave/requests', $this->viewData([
            'pageTitle'     => 'Leave Requests',
            'requests'      => $requests,
            'employees'     => $employees,
            'leave_types'   => $leaveTypes,
            'stats'         => $stats,
            'year'          => $year,
            'status_filter' => $status,
        ]));
    }

    public function apply(): string
    {
        $userId = session()->get('user_id');
        $user   = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (!$user || !$user['employee_id']) {
            return redirect()->to('dashboard')->with('error', 'No employee profile linked to your account.');
        }
        $emp = $this->db->table('employees')->where('id', $user['employee_id'])->get()->getRowArray();
        if (!$emp) {
            return redirect()->to('dashboard')->with('error', 'Employee profile not found.');
        }

        $leaveTypes = $this->db->table('leave_types lt')
            ->select('lt.*, COALESCE(la.allocated_days,0) AS allocated, COALESCE(la.used_days,0) AS used,
                      (COALESCE(la.allocated_days,0) - COALESCE(la.used_days,0)) AS balance')
            ->join('leave_allocations la', "la.leave_type_id=lt.id AND la.employee_id={$emp['id']} AND la.year=YEAR(NOW())", 'left')
            ->where('lt.company_id', $this->companyId)
            ->where('lt.is_active', 1)
            ->get()->getResultArray();

        return view('leave/apply', $this->viewData([
            'pageTitle'  => 'Apply for Leave',
            'employee'   => $emp,
            'leave_types'=> $leaveTypes,
        ]));
    }

    public function store(): ResponseInterface
    {
        $userId = session()->get('user_id');
        $user   = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (!$user || !$user['employee_id']) {
            return $this->jsonError('No employee profile linked.');
        }
        $emp = $this->db->table('employees')->where('id', $user['employee_id'])->get()->getRowArray();
        if (!$emp) return $this->jsonError('Employee profile not found.');

        $ltId = $this->request->getPost('leave_type_id');
        $from = $this->request->getPost('from_date');
        $to   = $this->request->getPost('to_date');
        $days = $this->request->getPost('total_days') ?: $this->calcDays($from, $to);

        $existing = $this->db->table('leave_requests')
            ->where('employee_id', $emp['id'])
            ->whereIn('status', ['Pending', 'Approved'])
            ->groupStart()
                ->where('from_date <=', $to)
                ->where('to_date >=', $from)
            ->groupEnd()
            ->countAllResults();
        if ($existing > 0) return $this->jsonError('You already have a leave request overlapping these dates.');

        $alloc = $this->db->table('leave_allocations')
            ->where('employee_id', $emp['id'])
            ->where('leave_type_id', $ltId)
            ->where('year', date('Y'))
            ->get()->getRowArray();
        if ($alloc) {
            $balance = ($alloc['allocated_days'] + $alloc['carried_forward']) - $alloc['used_days'];
            if ($days > $balance) return $this->jsonError("Insufficient balance. Available: {$balance} days.");
        }

        $this->db->table('leave_requests')->insert([
            'employee_id'   => $emp['id'],
            'leave_type_id' => $ltId,
            'from_date'     => $from,
            'to_date'       => $to,
            'total_days'    => $days,
            'reason'        => $this->request->getPost('reason'),
            'status'        => 'Pending',
        ]);
        $reqId = $this->db->insertID();
        $this->audit('leave', 'apply', $reqId);
        return $this->jsonSuccess('Leave application submitted successfully.');
    }

    public function approve(int $id): ResponseInterface
    {
        $req = $this->db->table('leave_requests')->where('id', $id)->get()->getRowArray();
        if (!$req || $req['status'] !== 'Pending') return $this->jsonError('Invalid request.');

        $this->db->table('leave_requests')->where('id', $id)->update([
            'status'           => 'Approved',
            'approved_by'      => session()->get('user_id'),
            'approved_at'      => date('Y-m-d H:i:s'),
            'rejection_reason' => $this->request->getPost('remarks'),
        ]);

        $this->db->table('leave_allocations')
            ->where('employee_id', $req['employee_id'])
            ->where('leave_type_id', $req['leave_type_id'])
            ->where('year', date('Y', strtotime($req['from_date'])))
            ->set('used_days', 'used_days + ' . $req['total_days'], false)
            ->update();

        $this->audit('leave', 'approve', $id);
        return $this->jsonSuccess('Leave approved.');
    }

    public function reject(int $id): ResponseInterface
    {
        $req = $this->db->table('leave_requests')->where('id', $id)->get()->getRowArray();
        if (!$req || $req['status'] !== 'Pending') return $this->jsonError('Invalid request.');

        $this->db->table('leave_requests')->where('id', $id)->update([
            'status'           => 'Rejected',
            'approved_by'      => session()->get('user_id'),
            'approved_at'      => date('Y-m-d H:i:s'),
            'rejection_reason' => $this->request->getPost('remarks'),
        ]);
        $this->audit('leave', 'reject', $id);
        return $this->jsonSuccess('Leave rejected.');
    }

    public function cancel(int $id): ResponseInterface
    {
        $userId = session()->get('user_id');
        $user   = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        $req    = $this->db->table('leave_requests')->where('id', $id)->get()->getRowArray();
        if (!$req || !$user) return $this->jsonError('Request not found.');
        if ((int)$req['employee_id'] !== (int)$user['employee_id'] && !($this->currentUser['is_super_admin'] ?? false)) {
            return $this->jsonError('Access denied.');
        }
        if ($req['status'] === 'Approved') {
            $this->db->table('leave_allocations')
                ->where('employee_id', $req['employee_id'])
                ->where('leave_type_id', $req['leave_type_id'])
                ->where('year', date('Y', strtotime($req['from_date'])))
                ->set('used_days', 'used_days - ' . $req['total_days'], false)
                ->update();
        }
        $this->db->table('leave_requests')->where('id', $id)->update(['status' => 'Cancelled']);
        return $this->jsonSuccess('Leave request cancelled.');
    }

    public function calendar(): string
    {
        $month = $this->request->getGet('month') ?: date('Y-m');
        $start = $month . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $approved = $this->db->table('leave_requests lr')
            ->select('lr.from_date, lr.to_date, lr.total_days, CONCAT(e.first_name," ",e.last_name) AS name, lt.name AS leave_type, lt.color')
            ->join('employees e', 'e.id=lr.employee_id')
            ->join('leave_types lt', 'lt.id=lr.leave_type_id')
            ->where('e.company_id', $this->companyId)
            ->where('lr.status', 'Approved')
            ->where('lr.from_date <=', $end)
            ->where('lr.to_date >=', $start)
            ->get()->getResultArray();

        $holidays = $this->db->table('holiday_calendar')
            ->where('company_id', $this->companyId)
            ->where('holiday_date >=', $start)
            ->where('holiday_date <=', $end)
            ->get()->getResultArray();

        return view('leave/calendar', $this->viewData([
            'pageTitle' => 'Leave Calendar',
            'approved'  => $approved,
            'holidays'  => $holidays,
            'month'     => $month,
        ]));
    }

    public function balance(): string
    {
        $year  = $this->request->getGet('year') ?: date('Y');
        $empId = $this->request->getGet('employee_id') ?: '';

        $q = $this->db->table('leave_allocations la')
            ->select('la.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code,
                      lt.name AS leave_type_name, lt.color, lt.code AS leave_code,
                      (la.allocated_days + la.carried_forward - la.used_days) AS balance')
            ->join('employees e', 'e.id=la.employee_id')
            ->join('leave_types lt', 'lt.id=la.leave_type_id')
            ->where('e.company_id', $this->companyId)
            ->where('la.year', $year)
            ->orderBy('e.first_name');
        if ($empId) $q->where('la.employee_id', $empId);
        $balances = $q->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        return view('leave/balance', $this->viewData([
            'pageTitle' => 'Leave Balance',
            'balances'  => $balances,
            'employees' => $employees,
            'year'      => $year,
        ]));
    }

    private function calcDays(string $from, string $to): float
    {
        $d1 = new \DateTime($from);
        $d2 = new \DateTime($to);
        return (float)($d2->diff($d1)->days + 1);
    }
}
