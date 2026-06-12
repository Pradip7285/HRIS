<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// -------------------------------------------------------
// Auth Routes (public)
// -------------------------------------------------------
$routes->get('/', 'Auth\AuthController::login');
$routes->get('login', 'Auth\AuthController::login');
$routes->post('login', 'Auth\AuthController::doLogin');
$routes->get('logout', 'Auth\AuthController::logout');
$routes->get('forgot-password', 'Auth\AuthController::forgotPassword');
$routes->post('forgot-password', 'Auth\AuthController::doForgotPassword');
$routes->get('reset-password/(:any)', 'Auth\AuthController::resetPassword/$1');
$routes->post('reset-password/(:any)', 'Auth\AuthController::doResetPassword/$1');

// -------------------------------------------------------
// Dashboard
// -------------------------------------------------------
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// -------------------------------------------------------
// System Administration
// -------------------------------------------------------
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('company', 'Admin\CompanyController::index');
    $routes->get('company/edit/(:num)', 'Admin\CompanyController::edit/$1');
    $routes->post('company/update/(:num)', 'Admin\CompanyController::update/$1');

    $routes->get('branches', 'Admin\BranchController::index');
    $routes->post('branches/store', 'Admin\BranchController::store');
    $routes->get('branches/edit/(:num)', 'Admin\BranchController::edit/$1');
    $routes->post('branches/update/(:num)', 'Admin\BranchController::update/$1');
    $routes->delete('branches/(:num)', 'Admin\BranchController::delete/$1');

    $routes->get('departments', 'Admin\DepartmentController::index');
    $routes->post('departments/store', 'Admin\DepartmentController::store');
    $routes->get('departments/edit/(:num)', 'Admin\DepartmentController::edit/$1');
    $routes->post('departments/update/(:num)', 'Admin\DepartmentController::update/$1');
    $routes->delete('departments/(:num)', 'Admin\DepartmentController::delete/$1');

    $routes->get('designations', 'Admin\DesignationController::index');
    $routes->post('designations/store', 'Admin\DesignationController::store');
    $routes->get('designations/edit/(:num)', 'Admin\DesignationController::edit/$1');
    $routes->post('designations/update/(:num)', 'Admin\DesignationController::update/$1');
    $routes->delete('designations/(:num)', 'Admin\DesignationController::delete/$1');

    $routes->get('grades', 'Admin\GradeController::index');
    $routes->post('grades/store', 'Admin\GradeController::store');
    $routes->post('grades/update/(:num)', 'Admin\GradeController::update/$1');
    $routes->delete('grades/(:num)', 'Admin\GradeController::delete/$1');

    $routes->get('employment-types', 'Admin\EmploymentTypeController::index');
    $routes->post('employment-types/store', 'Admin\EmploymentTypeController::store');
    $routes->post('employment-types/update/(:num)', 'Admin\EmploymentTypeController::update/$1');
    $routes->delete('employment-types/(:num)', 'Admin\EmploymentTypeController::delete/$1');

    $routes->get('roles', 'Admin\RoleController::index');
    $routes->post('roles/store', 'Admin\RoleController::store');
    $routes->get('roles/permissions/(:num)', 'Admin\RoleController::permissions/$1');
    $routes->post('roles/permissions/(:num)', 'Admin\RoleController::updatePermissions/$1');
    $routes->delete('roles/(:num)', 'Admin\RoleController::delete/$1');

    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->delete('users/(:num)', 'Admin\UserController::delete/$1');

    $routes->get('settings', 'Admin\SettingController::index');
    $routes->post('settings/update', 'Admin\SettingController::update');

    $routes->get('audit', 'Admin\AuditController::index');
});

// -------------------------------------------------------
// Employee Management
// -------------------------------------------------------
$routes->group('employees', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Employee\EmployeeController::index');
    $routes->get('create', 'Employee\EmployeeController::create');
    $routes->post('store', 'Employee\EmployeeController::store');
    $routes->get('view/(:num)', 'Employee\EmployeeController::view/$1');
    $routes->get('edit/(:num)', 'Employee\EmployeeController::edit/$1');
    $routes->post('update/(:num)', 'Employee\EmployeeController::update/$1');
    $routes->delete('(:num)', 'Employee\EmployeeController::delete/$1');

    $routes->post('(:num)/education/store', 'Employee\EmployeeController::storeEducation/$1');
    $routes->post('(:num)/experience/store', 'Employee\EmployeeController::storeExperience/$1');
    $routes->post('(:num)/documents/store', 'Employee\EmployeeController::storeDocument/$1');
    $routes->post('(:num)/bank/store', 'Employee\EmployeeController::storeBankDetail/$1');
    $routes->post('(:num)/emergency/store', 'Employee\EmployeeController::storeEmergencyContact/$1');

    $routes->get('transfers', 'Employee\TransferController::index');
    $routes->post('transfers/store', 'Employee\TransferController::store');
    $routes->post('transfers/approve/(:num)', 'Employee\TransferController::approve/$1');
    $routes->post('transfers/reject/(:num)', 'Employee\TransferController::reject/$1');
    $routes->delete('transfers/(:num)', 'Employee\TransferController::delete/$1');

    $routes->get('promotions', 'Employee\PromotionController::index');
    $routes->post('promotions/store', 'Employee\PromotionController::store');
    $routes->delete('promotions/(:num)', 'Employee\PromotionController::delete/$1');

    $routes->get('ajax/list', 'Employee\EmployeeController::ajaxList');
    $routes->get('ajax/search', 'Employee\EmployeeController::ajaxSearch');

    $routes->get('orgchart', 'Employee\OrgChartController::index');
    $routes->get('orgchart/data', 'Employee\OrgChartController::data');
});

// -------------------------------------------------------
// Attendance & Shifts
// -------------------------------------------------------
$routes->group('attendance', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Attendance\AttendanceController::daily');
    $routes->get('daily', 'Attendance\AttendanceController::daily');
    $routes->get('monthly', 'Attendance\AttendanceController::monthly');
    $routes->post('mark', 'Attendance\AttendanceController::mark');
    $routes->post('bulk-mark', 'Attendance\AttendanceController::bulkMark');

    $routes->get('shifts', 'Attendance\AttendanceController::shifts');
    $routes->post('shifts/store', 'Attendance\AttendanceController::storeShift');
    $routes->post('shifts/update/(:num)', 'Attendance\AttendanceController::updateShift/$1');

    $routes->get('overtime', 'Attendance\AttendanceController::overtime');
    $routes->post('overtime/approve/(:num)', 'Attendance\AttendanceController::approveOvertime/$1');
    $routes->post('overtime/reject/(:num)', 'Attendance\AttendanceController::rejectOvertime/$1');

    $routes->get('holidays', 'Attendance\AttendanceController::holidays');
    $routes->post('holidays/store', 'Attendance\AttendanceController::storeHoliday');
    $routes->delete('holidays/(:num)', 'Attendance\AttendanceController::deleteHoliday/$1');
    $routes->post('holidays/delete/(:num)', 'Attendance\AttendanceController::deleteHoliday/$1');
});

// -------------------------------------------------------
// Leave Management
// -------------------------------------------------------
$routes->group('leave', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Leave\LeaveRequestController::index');
    $routes->get('types', 'Leave\LeaveTypeController::index');
    $routes->post('types/store', 'Leave\LeaveTypeController::store');
    $routes->post('types/update/(:num)', 'Leave\LeaveTypeController::update/$1');
    $routes->delete('types/(:num)', 'Leave\LeaveTypeController::delete/$1');
    $routes->post('types/delete/(:num)', 'Leave\LeaveTypeController::delete/$1');

    $routes->get('allocations', 'Leave\LeaveAllocationController::index');
    $routes->post('allocations/store', 'Leave\LeaveAllocationController::store');
    $routes->post('allocations/bulk', 'Leave\LeaveAllocationController::bulkAllocate');

    $routes->get('requests', 'Leave\LeaveRequestController::index');
    $routes->get('apply', 'Leave\LeaveRequestController::apply');
    $routes->post('requests/store', 'Leave\LeaveRequestController::store');
    $routes->post('requests/approve/(:num)', 'Leave\LeaveRequestController::approve/$1');
    $routes->post('requests/reject/(:num)', 'Leave\LeaveRequestController::reject/$1');
    $routes->post('requests/cancel/(:num)', 'Leave\LeaveRequestController::cancel/$1');

    $routes->get('calendar', 'Leave\LeaveRequestController::calendar');
    $routes->get('balance', 'Leave\LeaveRequestController::balance');
});

// -------------------------------------------------------
// Payroll
// -------------------------------------------------------
$routes->group('payroll', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Payroll\PayrollController::runs');
    $routes->get('components', 'Payroll\PayrollController::components');
    $routes->post('components/store', 'Payroll\PayrollController::storeComponent');
    $routes->post('components/update/(:num)', 'Payroll\PayrollController::updateComponent/$1');

    $routes->get('employee-salary', 'Payroll\PayrollController::employeeSalary');
    $routes->post('employee-salary/store', 'Payroll\PayrollController::storeEmployeeSalary');

    $routes->get('process', 'Payroll\PayrollController::process');
    $routes->post('process/run', 'Payroll\PayrollController::doProcess');
    $routes->get('runs', 'Payroll\PayrollController::runs');
    $routes->get('runs/(:num)', 'Payroll\PayrollController::viewRun/$1');
    $routes->post('runs/approve/(:num)', 'Payroll\PayrollController::approveRun/$1');
    $routes->get('payslip/(:num)/(:num)', 'Payroll\PayrollController::payslip/$1/$2');

    $routes->get('loans', 'Payroll\LoanController::index');
    $routes->post('loans/store', 'Payroll\LoanController::store');
    $routes->post('loans/approve/(:num)', 'Payroll\LoanController::approve/$1');
    $routes->post('loans/reject/(:num)', 'Payroll\LoanController::reject/$1');
    $routes->delete('loans/(:num)', 'Payroll\LoanController::delete/$1');

    $routes->get('advances', 'Payroll\AdvanceController::index');
    $routes->post('advances/store', 'Payroll\AdvanceController::store');
    $routes->post('advances/approve/(:num)', 'Payroll\AdvanceController::approve/$1');
    $routes->post('advances/reject/(:num)', 'Payroll\AdvanceController::reject/$1');
    $routes->delete('advances/(:num)', 'Payroll\AdvanceController::delete/$1');
});

// -------------------------------------------------------
// Performance Management
// -------------------------------------------------------
$routes->group('performance', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Performance\PerformanceController::index');
    $routes->get('cycles', 'Performance\CycleController::index');
    $routes->post('cycles/store', 'Performance\CycleController::store');
    $routes->post('cycles/update/(:num)', 'Performance\CycleController::update/$1');
    $routes->post('cycles/initiate/(:num)', 'Performance\CycleController::initiate/$1');

    $routes->get('kpis', 'Performance\KpiController::index');
    $routes->post('kpis/store', 'Performance\KpiController::store');
    $routes->post('kpis/update/(:num)', 'Performance\KpiController::update/$1');
    $routes->delete('kpis/(:num)', 'Performance\KpiController::delete/$1');

    $routes->get('reviews', 'Performance\ReviewController::index');
    $routes->get('reviews/view/(:num)', 'Performance\ReviewController::view/$1');
    $routes->post('reviews/submit-self/(:num)', 'Performance\ReviewController::submitSelf/$1');
    $routes->post('reviews/submit-manager/(:num)', 'Performance\ReviewController::submitManager/$1');
});

// -------------------------------------------------------
// Recruitment
// -------------------------------------------------------
$routes->group('recruitment', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Recruitment\RecruitmentController::index');
    $routes->get('requisitions', 'Recruitment\RequisitionController::index');
    $routes->get('requisitions/create', 'Recruitment\RequisitionController::create');
    $routes->post('requisitions/store', 'Recruitment\RequisitionController::store');
    $routes->get('requisitions/view/(:num)', 'Recruitment\RequisitionController::view/$1');
    $routes->post('requisitions/approve/(:num)', 'Recruitment\RequisitionController::approve/$1');

    $routes->get('applicants', 'Recruitment\ApplicantController::index');
    $routes->post('applicants/store', 'Recruitment\ApplicantController::store');
    $routes->get('applicants/view/(:num)', 'Recruitment\ApplicantController::view/$1');

    $routes->get('applications', 'Recruitment\ApplicationController::index');
    $routes->post('applications/store', 'Recruitment\ApplicationController::store');
    $routes->post('applications/move-stage/(:num)', 'Recruitment\ApplicationController::moveStage/$1');

    $routes->get('interviews', 'Recruitment\InterviewController::index');
    $routes->post('interviews/store', 'Recruitment\InterviewController::store');
    $routes->post('interviews/feedback/(:num)', 'Recruitment\InterviewController::saveFeedback/$1');
});

// -------------------------------------------------------
// Training & Development
// -------------------------------------------------------
$routes->group('training', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Training\TrainingController::index');
    $routes->get('programs', 'Training\ProgramController::index');
    $routes->post('programs/store', 'Training\ProgramController::store');
    $routes->post('programs/update/(:num)', 'Training\ProgramController::update/$1');

    $routes->get('schedules', 'Training\ScheduleController::index');
    $routes->post('schedules/store', 'Training\ScheduleController::store');
    $routes->get('schedules/view/(:num)', 'Training\ScheduleController::view/$1');
    $routes->post('schedules/enroll/(:num)', 'Training\ScheduleController::enroll/$1');
    $routes->post('schedules/mark-attendance/(:num)', 'Training\ScheduleController::markAttendance/$1');
});

// -------------------------------------------------------
// HR Operations
// -------------------------------------------------------
$routes->group('hr', ['filter' => 'auth'], function ($routes) {
    // Documents
    $routes->get('documents',                'HR\DocumentController::index');
    $routes->get('document-types',           'HR\DocumentController::types');
    $routes->post('document-types/store',    'HR\DocumentController::storeType');
    $routes->post('document-types/update/(:num)', 'HR\DocumentController::updateType/$1');
    $routes->delete('document-types/(:num)', 'HR\DocumentController::deleteType/$1');
    $routes->post('documents/verify/(:num)', 'HR\DocumentController::verify/$1');

    // Expenses
    $routes->get('expenses',                 'HR\ExpenseController::index');
    $routes->post('expenses/store',          'HR\ExpenseController::store');
    $routes->get('expenses/view/(:num)',     'HR\ExpenseController::view/$1');
    $routes->post('expenses/approve/(:num)', 'HR\ExpenseController::approve/$1');
    $routes->post('expenses/reject/(:num)',  'HR\ExpenseController::reject/$1');
    $routes->post('expenses/paid/(:num)',    'HR\ExpenseController::markPaid/$1');

    // Exit Management
    $routes->get('exit',                     'HR\ExitController::index');
    $routes->post('exit/store',              'HR\ExitController::store');
    $routes->post('exit/accept/(:num)',      'HR\ExitController::accept/$1');
    $routes->post('exit/reject/(:num)',      'HR\ExitController::reject/$1');
    $routes->get('exit/calculate/(:num)',    'HR\ExitController::calculateFnf/$1');
    $routes->get('fnf',                      'HR\ExitController::fnf');
    $routes->post('fnf/store',               'HR\ExitController::storeFnf');
    $routes->post('fnf/approve/(:num)',      'HR\ExitController::approveFnf/$1');

    // Grievances
    $routes->get('grievances',               'HR\GrievanceController::index');
    $routes->post('grievances/store',        'HR\GrievanceController::store');
    $routes->get('grievances/view/(:num)',   'HR\GrievanceController::view/$1');
    $routes->post('grievances/comment/(:num)', 'HR\GrievanceController::addComment/$1');
    $routes->post('grievances/status/(:num)', 'HR\GrievanceController::updateStatus/$1');

    // Onboarding
    $routes->get('onboarding',               'HR\OnboardingController::index');
    $routes->get('onboarding/checklists',    'HR\OnboardingController::checklists');
    $routes->post('onboarding/checklists/store', 'HR\OnboardingController::storeChecklist');
    $routes->get('onboarding/checklists/(:num)', 'HR\OnboardingController::getChecklist/$1');
    $routes->post('onboarding/assign',       'HR\OnboardingController::assign');
    $routes->get('onboarding/view/(:num)',   'HR\OnboardingController::viewEmployee/$1');
    $routes->post('onboarding/task/(:num)',  'HR\OnboardingController::updateTask/$1');
});

// -------------------------------------------------------
// Asset Management
// -------------------------------------------------------
$routes->group('assets', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',                        'Assets\AssetController::index');
    $routes->post('store',                   'Assets\AssetController::store');
    $routes->post('update/(:num)',           'Assets\AssetController::update/$1');
    $routes->post('assign/(:num)',           'Assets\AssetController::assign/$1');
    $routes->post('return/(:num)',           'Assets\AssetController::returnAsset/$1');
    $routes->get('history/(:num)',           'Assets\AssetController::history/$1');
    $routes->delete('(:num)',                'Assets\AssetController::delete/$1');
});

// -------------------------------------------------------
// Expense Claims (shortcut)
// -------------------------------------------------------
$routes->group('expenses', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',                        'HR\ExpenseController::index');
    $routes->post('store',                   'HR\ExpenseController::store');
    $routes->get('view/(:num)',              'HR\ExpenseController::view/$1');
    $routes->post('approve/(:num)',          'HR\ExpenseController::approve/$1');
    $routes->post('reject/(:num)',           'HR\ExpenseController::reject/$1');
    $routes->post('paid/(:num)',             'HR\ExpenseController::markPaid/$1');
});

// -------------------------------------------------------
// Grievances (shortcut)
// -------------------------------------------------------
$routes->group('grievances', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',                        'HR\GrievanceController::index');
    $routes->post('store',                   'HR\GrievanceController::store');
    $routes->get('view/(:num)',              'HR\GrievanceController::view/$1');
    $routes->post('comment/(:num)',          'HR\GrievanceController::addComment/$1');
    $routes->post('status/(:num)',           'HR\GrievanceController::updateStatus/$1');
});

// -------------------------------------------------------
// Reports
// -------------------------------------------------------
$routes->group('reports', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Reports\ReportController::index');
    $routes->get('headcount', 'Reports\ReportController::headcount');
    $routes->get('attendance', 'Reports\ReportController::attendance');
    $routes->get('leave', 'Reports\ReportController::leave');
    $routes->get('payroll', 'Reports\ReportController::payroll');
    $routes->get('turnover', 'Reports\ReportController::turnover');
    $routes->get('performance', 'Reports\ReportController::performance');
    $routes->get('export/(:segment)/(:segment)', 'Reports\ReportController::export/$1/$2');
});

// -------------------------------------------------------
// Employee Self Service
// -------------------------------------------------------
$routes->group('ess', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'ESS\EssController::index');
    $routes->get('profile', 'ESS\EssController::profile');
    $routes->post('profile/update', 'ESS\EssController::updateProfile');
    $routes->get('attendance', 'ESS\EssController::attendance');
    $routes->get('leave', 'ESS\EssController::leave');
    $routes->post('leave/apply', 'ESS\EssController::applyLeave');
    $routes->get('payslips', 'ESS\EssController::payslips');
    $routes->get('payslip/(:num)/(:num)', 'ESS\EssController::downloadPayslip/$1/$2');
    $routes->get('training', 'ESS\EssController::training');
});

// -------------------------------------------------------
// Notifications (AJAX)
// -------------------------------------------------------
$routes->group('notifications', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'NotificationController::index');
    $routes->post('mark-read/(:num)', 'NotificationController::markRead/$1');
    $routes->post('mark-all-read', 'NotificationController::markAllRead');
    $routes->get('count', 'NotificationController::count');
});

// -------------------------------------------------------
// Profile
// -------------------------------------------------------
$routes->group('profile', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'ProfileController::index');
    $routes->post('update', 'ProfileController::update');
    $routes->post('change-password', 'ProfileController::changePassword');
    $routes->post('upload-avatar', 'ProfileController::uploadAvatar');
});
