<?php
namespace App\Controllers\Attendance;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AttendanceController extends BaseController
{
    public function daily(): string
    {
        $date = $this->request->getGet('date') ?: date('Y-m-d');
        $dept = $this->request->getGet('dept_id') ?: '';

        $q = $this->db->table('employees e')
            ->select('e.id, e.employee_code, CONCAT(e.first_name," ",e.last_name) AS name,
                      d.name AS dept_name, dg.name AS designation_name, e.photo,
                      a.id AS att_id, a.check_in, a.check_out, a.status,
                      a.working_hours, a.remarks, s.name AS shift_name')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->join('designations dg', 'dg.id=e.designation_id', 'left')
            ->join('attendance a', "a.employee_id=e.id AND a.attendance_date='$date'", 'left')
            ->join('shift_assignments sa', "sa.employee_id=e.id AND sa.from_date<='$date' AND (sa.to_date IS NULL OR sa.to_date>='$date')", 'left')
            ->join('shifts s', 's.id=sa.shift_id', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('e.is_active', 1)
            ->orderBy('d.name, e.first_name');

        if ($dept) $q->where('e.department_id', $dept);
        $employees = $q->get()->getResultArray();

        $depts = $this->db->table('departments')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        $summary = ['present' => 0, 'absent' => 0, 'half_day' => 0, 'on_leave' => 0, 'wfh' => 0, 'unmarked' => 0];
        foreach ($employees as $emp) {
            switch ($emp['status']) {
                case 'Present':        $summary['present']++;  break;
                case 'Absent':         $summary['absent']++;   break;
                case 'Half Day':       $summary['half_day']++; break;
                case 'On Leave':       $summary['on_leave']++; break;
                case 'Work From Home': $summary['wfh']++;      break;
                default:               $summary['unmarked']++; break;
            }
        }

        return view('attendance/daily', $this->viewData([
            'pageTitle'   => 'Daily Attendance',
            'employees'   => $employees,
            'date'        => $date,
            'depts'       => $depts,
            'dept_filter' => $dept,
            'summary'     => $summary,
        ]));
    }

    public function mark(): ResponseInterface
    {
        $empId    = $this->request->getPost('employee_id');
        $date     = $this->request->getPost('date') ?: date('Y-m-d');
        $status   = $this->request->getPost('status');
        $checkIn  = $this->request->getPost('check_in');
        $checkOut = $this->request->getPost('check_out');
        $remarks  = $this->request->getPost('remarks');

        $workHours = 0;
        $checkInDt  = null;
        $checkOutDt = null;
        if ($checkIn) {
            $checkInDt = $date . ' ' . $checkIn . ':00';
        }
        if ($checkOut) {
            $checkOutDt = $date . ' ' . $checkOut . ':00';
        }
        if ($checkInDt && $checkOutDt) {
            $in  = strtotime($checkInDt);
            $out = strtotime($checkOutDt);
            if ($out > $in) $workHours = round(($out - $in) / 3600, 2);
        }

        $existing = $this->db->table('attendance')
            ->where('employee_id', $empId)
            ->where('attendance_date', $date)
            ->get()->getRowArray();

        $data = [
            'status'        => $status,
            'check_in'      => $checkInDt,
            'check_out'     => $checkOutDt,
            'working_hours' => $workHours,
            'remarks'       => $remarks,
        ];

        if ($existing) {
            $this->db->table('attendance')->where('id', $existing['id'])->update($data);
        } else {
            $data['employee_id']    = $empId;
            $data['attendance_date'] = $date;
            $this->db->table('attendance')->insert($data);
        }
        return $this->jsonSuccess('Attendance marked.');
    }

    public function bulkMark(): ResponseInterface
    {
        $date    = $this->request->getPost('date') ?: date('Y-m-d');
        $records = $this->request->getPost('records') ?: [];

        foreach ($records as $rec) {
            $empId  = $rec['employee_id'];
            $status = $rec['status'];
            $existing = $this->db->table('attendance')
                ->where('employee_id', $empId)
                ->where('attendance_date', $date)
                ->get()->getRowArray();

            if ($existing) {
                $this->db->table('attendance')->where('id', $existing['id'])->update(['status' => $status]);
            } else {
                $this->db->table('attendance')->insert(['employee_id' => $empId, 'attendance_date' => $date, 'status' => $status]);
            }
        }
        return $this->jsonSuccess('Bulk attendance marked for ' . count($records) . ' employees.');
    }

    public function monthly(): string
    {
        $month  = $this->request->getGet('month') ?: date('Y-m');
        $empId  = $this->request->getGet('employee_id') ?: '';
        $deptId = $this->request->getGet('dept_id') ?: '';
        $start  = $month . '-01';
        $end    = date('Y-m-t', strtotime($start));

        $q = $this->db->table('attendance a')
            ->select('a.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code, d.name AS dept_name')
            ->join('employees e', 'e.id=a.employee_id')
            ->join('departments d', 'd.id=e.department_id', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('a.attendance_date >=', $start)
            ->where('a.attendance_date <=', $end)
            ->orderBy('e.first_name, a.attendance_date');
        if ($empId)  $q->where('a.employee_id', $empId);
        if ($deptId) $q->where('e.department_id', $deptId);
        $records = $q->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        $depts = $this->db->table('departments')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        $byEmployee = [];
        foreach ($records as $rec) {
            $byEmployee[$rec['employee_name']][$rec['attendance_date']] = $rec;
        }

        return view('attendance/monthly', $this->viewData([
            'pageTitle'   => 'Monthly Attendance',
            'records'     => $byEmployee,
            'employees'   => $employees,
            'depts'       => $depts,
            'month'       => $month,
            'emp_filter'  => $empId,
            'dept_filter' => $deptId,
            'start'       => $start,
            'end'         => $end,
        ]));
    }

    public function holidays(): string
    {
        $year = $this->request->getGet('year') ?: date('Y');
        $holidays = $this->db->table('holiday_calendar')
            ->where('company_id', $this->companyId)
            ->where('YEAR(holiday_date)', $year)
            ->orderBy('holiday_date')
            ->get()->getResultArray();
        return view('attendance/holidays', $this->viewData([
            'pageTitle' => 'Holiday Calendar',
            'holidays'  => $holidays,
            'year'      => $year,
        ]));
    }

    public function storeHoliday(): ResponseInterface
    {
        $this->db->table('holiday_calendar')->insert([
            'company_id'   => $this->companyId,
            'name'         => $this->request->getPost('name'),
            'holiday_date' => $this->request->getPost('holiday_date'),
            'type'         => $this->request->getPost('type') ?: 'Public',
        ]);
        return $this->jsonSuccess('Holiday added.');
    }

    public function deleteHoliday(int $id): ResponseInterface
    {
        $this->db->table('holiday_calendar')
            ->where('id', $id)
            ->where('company_id', $this->companyId)
            ->delete();
        return $this->jsonSuccess('Holiday deleted.');
    }

    public function shifts(): string
    {
        $shifts = $this->db->table('shifts')
            ->where('company_id', $this->companyId)
            ->orderBy('name')
            ->get()->getResultArray();
        return view('attendance/shifts', $this->viewData([
            'pageTitle' => 'Shift Management',
            'shifts'    => $shifts,
        ]));
    }

    public function storeShift(): ResponseInterface
    {
        $id = $this->request->getPost('id');
        $data = [
            'company_id'     => $this->companyId,
            'name'           => $this->request->getPost('name'),
            'start_time'     => $this->request->getPost('start_time'),
            'end_time'       => $this->request->getPost('end_time'),
            'break_duration' => $this->request->getPost('break_duration') ?: 0,
            'is_night_shift' => $this->request->getPost('is_night_shift') ?: 0,
            'is_active'      => 1,
        ];
        if ($id) {
            $this->db->table('shifts')->where('id', $id)->update($data);
            return $this->jsonSuccess('Shift updated.');
        }
        $this->db->table('shifts')->insert($data);
        return $this->jsonSuccess('Shift created.');
    }

    public function updateShift(int $id): ResponseInterface
    {
        $data = [
            'name'           => $this->request->getPost('name'),
            'start_time'     => $this->request->getPost('start_time'),
            'end_time'       => $this->request->getPost('end_time'),
            'break_duration' => $this->request->getPost('break_duration') ?: 0,
            'is_night_shift' => $this->request->getPost('is_night_shift') ?: 0,
        ];
        $this->db->table('shifts')->where('id', $id)->update($data);
        return $this->jsonSuccess('Shift updated.');
    }

    public function overtime(): string
    {
        $status = $this->request->getGet('status') ?: '';
        $q = $this->db->table('overtime_requests ot')
            ->select('ot.*, CONCAT(e.first_name," ",e.last_name) AS employee_name, e.employee_code')
            ->join('employees e', 'e.id=ot.employee_id')
            ->where('e.company_id', $this->companyId)
            ->orderBy('ot.ot_date', 'DESC');
        if ($status) $q->where('ot.status', $status);
        $records = $q->get()->getResultArray();
        return view('attendance/overtime', $this->viewData([
            'pageTitle'     => 'Overtime Requests',
            'records'       => $records,
            'status_filter' => $status,
        ]));
    }

    public function approveOvertime(int $id): ResponseInterface
    {
        $this->db->table('overtime_requests')->where('id', $id)->update([
            'status'      => 'Approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess('Overtime approved.');
    }

    public function rejectOvertime(int $id): ResponseInterface
    {
        $this->db->table('overtime_requests')->where('id', $id)->update([
            'status'      => 'Rejected',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess('Overtime rejected.');
    }
}
