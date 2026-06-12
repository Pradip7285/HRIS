<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <title><?= isset($pageTitle) ? esc($pageTitle) . ' — ' : '' ?>MMPL HRIS</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Compiled Tailwind + Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css') ?>">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

  <!-- Select2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

  <!-- Flatpickr -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <?= $this->renderSection('head') ?>
</head>
<body class="h-full bg-gray-50" x-data="{ sidebarOpen: true, darkMode: false }">

<!-- ========================================================
     SIDEBAR
     ======================================================== -->
<aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

  <!-- Brand -->
  <div class="sidebar-brand">
    <div class="h-9 w-9 rounded-lg bg-blue-600 flex items-center justify-center flex-shrink-0">
      <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
      </svg>
    </div>
    <div>
      <span class="block text-white font-bold text-sm leading-tight">MMPL HRIS</span>
      <span class="block text-slate-400 text-xs">Mining HR System</span>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="flex-1 overflow-y-auto py-3 space-y-0.5">

    <!-- Dashboard -->
    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (current_url(true)->getPath() === '/dashboard') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 7h7v7H3V7zM14 7h7v4h-7V7zM14 15h7v2h-7v-2zM3 18h7v2H3v-2z"/>
      </svg>
      Dashboard
    </a>

    <div class="nav-section-label">Organisation</div>

    <!-- Employees -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/employees') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Employees
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('employees') ?>" class="<?= current_url(true)->getPath() === '/employees' ? 'active' : '' ?>">All Employees</a>
        <a href="<?= base_url('employees/create') ?>">Add Employee</a>
        <a href="<?= base_url('employees/transfers') ?>">Transfers</a>
        <a href="<?= base_url('employees/promotions') ?>">Promotions</a>
        <a href="<?= base_url('employees/orgchart') ?>">Org Chart</a>
      </div>
    </div>

    <div class="nav-section-label">Time & Leave</div>

    <!-- Attendance -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/attendance') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          Attendance
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('attendance') ?>">Daily Attendance</a>
        <a href="<?= base_url('attendance/monthly') ?>">Monthly View</a>
        <a href="<?= base_url('attendance/shifts') ?>">Shift Management</a>
        <a href="<?= base_url('attendance/overtime') ?>">Overtime</a>
        <a href="<?= base_url('attendance/holidays') ?>">Holidays</a>
        <a href="<?= base_url('attendance/import') ?>">Import</a>
      </div>
    </div>

    <!-- Leave -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/leave') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          Leave
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('leave/requests') ?>">Leave Requests</a>
        <a href="<?= base_url('leave/allocations') ?>">Allocations</a>
        <a href="<?= base_url('leave/types') ?>">Leave Types</a>
        <a href="<?= base_url('leave/calendar') ?>">Leave Calendar</a>
        <a href="<?= base_url('leave/balance') ?>">Balance Report</a>
      </div>
    </div>

    <div class="nav-section-label">Finance</div>

    <!-- Payroll -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/payroll') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          Payroll
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('payroll') ?>">Dashboard</a>
        <a href="<?= base_url('payroll/process') ?>">Process Payroll</a>
        <a href="<?= base_url('payroll/runs') ?>">Payroll Runs</a>
        <a href="<?= base_url('payroll/components') ?>">Salary Components</a>
        <a href="<?= base_url('payroll/structures') ?>">Salary Structures</a>
        <a href="<?= base_url('payroll/employee-salary') ?>">Employee Salary</a>
        <a href="<?= base_url('payroll/loans') ?>">Loans</a>
        <a href="<?= base_url('payroll/advances') ?>">Advances</a>
      </div>
    </div>

    <div class="nav-section-label">People</div>

    <!-- Performance -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/performance') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          Performance
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('performance') ?>">Overview</a>
        <a href="<?= base_url('performance/cycles') ?>">Review Cycles</a>
        <a href="<?= base_url('performance/kpis') ?>">KPI Master</a>
        <a href="<?= base_url('performance/reviews') ?>">Reviews</a>
      </div>
    </div>

    <!-- Recruitment -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/recruitment') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          Recruitment
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('recruitment') ?>">Overview</a>
        <a href="<?= base_url('recruitment/requisitions') ?>">Job Requisitions</a>
        <a href="<?= base_url('recruitment/applicants') ?>">Applicants</a>
        <a href="<?= base_url('recruitment/applications') ?>">Applications</a>
        <a href="<?= base_url('recruitment/interviews') ?>">Interviews</a>
      </div>
    </div>

    <!-- Training -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/training') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
          Training
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('training') ?>">Overview</a>
        <a href="<?= base_url('training/programs') ?>">Programs</a>
        <a href="<?= base_url('training/schedules') ?>">Schedules</a>
      </div>
    </div>

    <div class="nav-section-label">HR Operations</div>

    <!-- Documents -->
    <a href="<?= base_url('hr/documents') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/hr/documents') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      Documents
    </a>

    <!-- Assets -->
    <a href="<?= base_url('assets') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/assets') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
      </svg>
      Assets
    </a>

    <!-- Expense Claims -->
    <a href="<?= base_url('expenses') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/expenses') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
      </svg>
      Expense Claims
    </a>

    <!-- Onboarding -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/hr/onboarding') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
          </svg>
          Onboarding
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('hr/onboarding') ?>">Active Checklists</a>
        <a href="<?= base_url('hr/onboarding/checklists') ?>">Templates</a>
      </div>
    </div>

    <!-- Exit & F&F -->
    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/hr/exit') || str_starts_with(current_url(true)->getPath(), '/hr/fnf') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          Exit Management
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('hr/exit') ?>">Exit Requests</a>
        <a href="<?= base_url('hr/fnf') ?>">F&F Settlement</a>
      </div>
    </div>

    <!-- Grievances -->
    <a href="<?= base_url('grievances') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/grievances') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
      </svg>
      Grievances
    </a>

    <div class="nav-section-label">Analytics</div>

    <a href="<?= base_url('reports') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/reports') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      Reports
    </a>

    <a href="<?= base_url('ess') ?>" class="nav-link <?= str_starts_with(current_url(true)->getPath(), '/ess') ? 'active' : '' ?>">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
      </svg>
      Self Service
    </a>

    <div class="nav-section-label">Administration</div>

    <div x-data="{ open: <?= str_starts_with(current_url(true)->getPath(), '/admin') ? 'true' : 'false' ?> }">
      <button @click="open = !open" class="nav-group-btn w-full">
        <span class="flex items-center gap-3">
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Administration
        </span>
        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="open" class="nav-submenu open">
        <a href="<?= base_url('admin/company') ?>">Company</a>
        <a href="<?= base_url('admin/branches') ?>">Branches</a>
        <a href="<?= base_url('admin/departments') ?>">Departments</a>
        <a href="<?= base_url('admin/designations') ?>">Designations</a>
        <a href="<?= base_url('admin/grades') ?>">Grades</a>
        <a href="<?= base_url('admin/roles') ?>">Roles & Permissions</a>
        <a href="<?= base_url('admin/users') ?>">Users</a>
        <a href="<?= base_url('admin/settings') ?>">Settings</a>
        <a href="<?= base_url('admin/audit') ?>">Audit Trail</a>
      </div>
    </div>

  </nav>

  <!-- User info at bottom -->
  <div class="border-t border-slate-700 p-4">
    <div class="flex items-center gap-3">
      <div class="avatar-sm bg-blue-600 text-white flex-shrink-0">
        <?= strtoupper(substr($currentUser['full_name'] ?? 'U', 0, 1)) ?>
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-white truncate"><?= esc($currentUser['full_name'] ?? 'User') ?></p>
        <p class="text-xs text-slate-400 truncate"><?= esc($currentUser['email'] ?? '') ?></p>
      </div>
      <a href="<?= base_url('logout') ?>" class="text-slate-400 hover:text-red-400 transition-colors" title="Logout">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
      </a>
    </div>
  </div>

</aside>

<!-- ========================================================
     TOP NAVIGATION BAR
     ======================================================== -->
<header id="topbar">
  <div class="flex items-center gap-3">
    <!-- Sidebar toggle -->
    <button @click="sidebarOpen = !sidebarOpen"
            class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Page title / Breadcrumb -->
    <div>
      <?php if (isset($pageTitle)): ?>
        <h1 class="text-sm font-semibold text-gray-700"><?= esc($pageTitle) ?></h1>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right side -->
  <div class="flex items-center gap-2">

    <!-- Notifications -->
    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
      <button @click="open = !open"
              class="relative p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors"
              id="notif-btn">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span id="notif-badge"
              class="absolute -top-0.5 -right-0.5 h-4 w-4 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hidden">
          0
        </span>
      </button>

      <!-- Notification dropdown -->
      <div x-show="open" x-transition
           class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-200 z-50">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
          <span class="text-sm font-semibold text-gray-700">Notifications</span>
          <button onclick="markAllNotificationsRead()" class="text-xs text-blue-600 hover:underline">Mark all read</button>
        </div>
        <div id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-gray-50">
          <p class="text-center text-sm text-gray-400 py-8">No new notifications</p>
        </div>
        <div class="px-4 py-2 border-t border-gray-100">
          <a href="<?= base_url('notifications') ?>" class="text-xs text-blue-600 hover:underline">View all notifications</a>
        </div>
      </div>
    </div>

    <!-- User menu -->
    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
      <button @click="open = !open"
              class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-100 transition-colors">
        <div class="h-7 w-7 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-semibold">
          <?= strtoupper(substr($currentUser['full_name'] ?? 'U', 0, 1)) ?>
        </div>
        <span class="text-sm font-medium text-gray-700 hidden sm:block">
          <?= esc(explode(' ', $currentUser['full_name'] ?? 'User')[0]) ?>
        </span>
        <svg class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <div x-show="open" x-transition
           class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-200 z-50 py-1">
        <a href="<?= base_url('profile') ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
          <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
          My Profile
        </a>
        <a href="<?= base_url('ess') ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
          <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          Self Service
        </a>
        <div class="border-t border-gray-100 my-1"></div>
        <a href="<?= base_url('logout') ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          Logout
        </a>
      </div>
    </div>

  </div>
</header>

<!-- ========================================================
     MAIN CONTENT
     ======================================================== -->
<main id="main-content" :class="sidebarOpen ? 'ml-64' : 'ml-0'" class="transition-all duration-300">
  <div class="page-content">

    <!-- Flash messages -->
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert-success mb-4" id="flash-msg">
        <svg class="h-4 w-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert-error mb-4" id="flash-msg">
        <svg class="h-4 w-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <span><?= esc(session()->getFlashdata('error')) ?></span>
      </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
  </div>
</main>

<!-- ========================================================
     SCRIPTS
     ======================================================== -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/alpine.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/apexcharts.min.js') ?>"></script>
<script src="<?= base_url('assets/js/flowbite.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>

<?= $this->renderSection('scripts') ?>

<script>
  // Auto-dismiss flash messages
  setTimeout(() => {
    document.getElementById('flash-msg')?.remove();
  }, 5000);

  // Load notifications
  loadNotifications();
</script>

</body>
</html>
