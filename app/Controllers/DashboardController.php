<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        $companyId = $this->companyId ?: 1;

        $stats = [
            'total_employees'  => $db->table('employees')->where('company_id', $companyId)->where('is_active', 1)->countAllResults(),
            'active_employees' => $db->table('employees')->where('company_id', $companyId)->where('status', 'Active')->countAllResults(),
            'new_joinings'     => $db->table('employees')
                ->where('company_id', $companyId)
                ->where('MONTH(date_of_joining)', date('m'))
                ->where('YEAR(date_of_joining)', date('Y'))
                ->countAllResults(),
            'on_leave_today'   => $db->table('leave_requests lr')
                ->join('employees e', 'e.id = lr.employee_id')
                ->where('e.company_id', $companyId)
                ->where('lr.status', 'Approved')
                ->where('lr.from_date <=', date('Y-m-d'))
                ->where('lr.to_date >=', date('Y-m-d'))
                ->countAllResults(),
            'pending_leaves'   => $db->table('leave_requests lr')
                ->join('employees e', 'e.id = lr.employee_id')
                ->where('e.company_id', $companyId)
                ->where('lr.status', 'Pending')
                ->countAllResults(),
            'pending_overtime' => $db->table('overtime_requests ot')
                ->join('employees e', 'e.id = ot.employee_id')
                ->where('e.company_id', $companyId)
                ->where('ot.status', 'Pending')
                ->countAllResults(),
            'open_positions'   => $db->table('job_requisitions')
                ->where('company_id', $companyId)
                ->whereIn('status', ['Approved'])
                ->countAllResults(),
            'upcoming_birthdays' => (int) $db->query("
                SELECT COUNT(*) AS cnt FROM employees
                WHERE company_id = ? AND is_active = 1
                  AND DATE_FORMAT(date_of_birth, '%m-%d')
                      BETWEEN DATE_FORMAT(NOW(), '%m-%d')
                      AND DATE_FORMAT(DATE_ADD(NOW(), INTERVAL 7 DAY), '%m-%d')
            ", [$companyId])->getRow()->cnt,
        ];

        // Headcount by department
        $deptData = $db->query("
            SELECT d.name as department, COUNT(e.id) as total
            FROM employees e
            JOIN departments d ON d.id = e.department_id
            WHERE e.company_id = ? AND e.is_active = 1
            GROUP BY e.department_id, d.name
            ORDER BY total DESC
            LIMIT 8
        ", [$companyId])->getResultArray();

        // Monthly joining trend (last 6 months)
        $joiningTrend = $db->query("
            SELECT DATE_FORMAT(date_of_joining, '%b %Y') as month,
                   DATE_FORMAT(date_of_joining, '%Y-%m') as sort_key,
                   COUNT(*) as count
            FROM employees
            WHERE company_id = ? AND date_of_joining >= ?
            GROUP BY DATE_FORMAT(date_of_joining, '%Y-%m'), DATE_FORMAT(date_of_joining, '%b %Y')
            ORDER BY sort_key ASC
        ", [$companyId, date('Y-m-01', strtotime('-5 months'))])->getResultArray();

        // Attendance today summary
        $todayAttendance = $db->table('attendance a')
            ->select('a.status, COUNT(*) as count')
            ->join('employees e', 'e.id = a.employee_id')
            ->where('e.company_id', $companyId)
            ->where('a.attendance_date', date('Y-m-d'))
            ->groupBy('a.status')
            ->get()->getResultArray();

        // Recent leave requests
        $recentLeaves = $db->table('leave_requests lr')
            ->select('lr.*, CONCAT(e.first_name, " ", e.last_name) as employee_name, lt.name as leave_type_name')
            ->join('employees e', 'e.id = lr.employee_id')
            ->join('leave_types lt', 'lt.id = lr.leave_type_id')
            ->where('e.company_id', $companyId)
            ->where('lr.status', 'Pending')
            ->orderBy('lr.created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // Upcoming holidays
        $upcomingHolidays = $db->table('holiday_calendar')
            ->where('company_id', $companyId)
            ->where('holiday_date >=', date('Y-m-d'))
            ->where('holiday_date <=', date('Y-m-d', strtotime('+30 days')))
            ->orderBy('holiday_date', 'ASC')
            ->limit(5)
            ->get()->getResultArray();

        // Birthdays this week
        $birthdayEmployees = $db->query("
            SELECT id, first_name, last_name, department_id, photo, date_of_birth
            FROM employees
            WHERE company_id = ? AND is_active = 1
              AND DATE_FORMAT(date_of_birth, '%m-%d')
                  BETWEEN DATE_FORMAT(NOW(), '%m-%d')
                  AND DATE_FORMAT(DATE_ADD(NOW(), INTERVAL 7 DAY), '%m-%d')
            ORDER BY DATE_FORMAT(date_of_birth, '%m-%d') ASC
            LIMIT 5
        ", [$companyId])->getResultArray();

        return view('dashboard/index', $this->viewData([
            'pageTitle'       => 'Dashboard',
            'stats'           => $stats,
            'deptData'        => $deptData,
            'joiningTrend'    => $joiningTrend,
            'todayAttendance' => $todayAttendance,
            'recentLeaves'    => $recentLeaves,
            'upcomingHolidays'=> $upcomingHolidays,
            'birthdayEmployees'=> $birthdayEmployees,
        ]));
    }
}
