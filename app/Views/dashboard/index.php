<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">HR Dashboard</h1>
    <p class="page-subtitle"><?= date('l, d F Y') ?> &mdash; Welcome back, <?= esc(explode(' ', $currentUser['full_name'])[0]) ?>!</p>
  </div>
  <div class="flex items-center gap-2">
    <a href="<?= base_url('employees/create') ?>" class="btn-primary btn-md">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Add Employee
    </a>
  </div>
</div>

<!-- =====================================================
     STAT CARDS
     ===================================================== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

  <div class="stat-card">
    <div class="stat-icon bg-blue-50">
      <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
      </svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_employees']) ?></div>
      <div class="stat-label">Total Employees</div>
      <div class="stat-change text-green-600"><?= $stats['active_employees'] ?> active</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon bg-green-50">
      <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
      </svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['new_joinings']) ?></div>
      <div class="stat-label">New Joinings</div>
      <div class="stat-change text-gray-500">This month</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon bg-amber-50">
      <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
      </svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['on_leave_today']) ?></div>
      <div class="stat-label">On Leave Today</div>
      <div class="stat-change text-amber-600"><?= $stats['pending_leaves'] ?> pending approval</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon bg-purple-50">
      <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
      </svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['open_positions']) ?></div>
      <div class="stat-label">Open Positions</div>
      <div class="stat-change text-gray-500">Active requisitions</div>
    </div>
  </div>

</div>

<!-- =====================================================
     CHARTS ROW
     ===================================================== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

  <!-- Headcount by Department -->
  <div class="card lg:col-span-2">
    <div class="card-header">
      <h3 class="card-title">Headcount by Department</h3>
      <a href="<?= base_url('reports/headcount') ?>" class="text-xs text-blue-600 hover:underline">View Report</a>
    </div>
    <div class="card-body">
      <div id="dept-chart" class="h-52"></div>
    </div>
  </div>

  <!-- Attendance Today -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Today's Attendance</h3>
      <span class="text-xs text-gray-400"><?= date('d M Y') ?></span>
    </div>
    <div class="card-body">
      <div id="attendance-chart" class="h-52"></div>
      <?php
        $attMap  = array_column($todayAttendance, 'count', 'status');
        $present = $attMap['Present'] ?? 0;
        $absent  = $attMap['Absent'] ?? 0;
        $onLeave = $attMap['On Leave'] ?? 0;
        $halfDay = $attMap['Half Day'] ?? 0;
      ?>
      <div class="grid grid-cols-2 gap-2 mt-4 text-xs">
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>Present: <strong><?= $present ?></strong></div>
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>Absent: <strong><?= $absent ?></strong></div>
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>On Leave: <strong><?= $onLeave ?></strong></div>
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Half Day: <strong><?= $halfDay ?></strong></div>
      </div>
    </div>
  </div>

</div>

<!-- =====================================================
     JOINING TREND + ACTIONS
     ===================================================== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

  <!-- Joining trend -->
  <div class="card lg:col-span-2">
    <div class="card-header">
      <h3 class="card-title">Monthly Joining Trend</h3>
      <span class="text-xs text-gray-400">Last 6 months</span>
    </div>
    <div class="card-body">
      <div id="joining-chart" class="h-48"></div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
    <div class="card-body space-y-2">
      <a href="<?= base_url('employees/create') ?>" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 transition-colors text-sm text-gray-700">
        <div class="h-8 w-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
          <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        Add New Employee
      </a>
      <a href="<?= base_url('attendance') ?>" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 transition-colors text-sm text-gray-700">
        <div class="h-8 w-8 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
          <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        Mark Attendance
      </a>
      <a href="<?= base_url('payroll/process') ?>" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 transition-colors text-sm text-gray-700">
        <div class="h-8 w-8 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
          <svg class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
        </div>
        Process Payroll
      </a>
      <a href="<?= base_url('leave/requests') ?>" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 transition-colors text-sm text-gray-700">
        <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
          <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        Leave Approvals
        <?php if ($stats['pending_leaves'] > 0): ?>
          <span class="ml-auto badge badge-yellow"><?= $stats['pending_leaves'] ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= base_url('reports') ?>" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 transition-colors text-sm text-gray-700">
        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
          <svg class="h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        View Reports
      </a>
    </div>
  </div>

</div>

<!-- =====================================================
     TABLES ROW
     ===================================================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

  <!-- Pending Leave Requests -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Pending Leave Requests</h3>
      <a href="<?= base_url('leave/requests') ?>" class="text-xs text-blue-600 hover:underline">View All</a>
    </div>
    <div class="card-body p-0">
      <?php if ($recentLeaves): ?>
        <table class="data-table">
          <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($recentLeaves as $lr): ?>
              <tr>
                <td class="font-medium"><?= esc($lr['employee_name']) ?></td>
                <td><?= esc($lr['leave_type_name']) ?></td>
                <td class="text-xs"><?= date('d M', strtotime($lr['from_date'])) ?> – <?= date('d M', strtotime($lr['to_date'])) ?></td>
                <td><?= $lr['total_days'] ?></td>
                <td>
                  <a href="<?= base_url('leave/requests/view/' . $lr['id']) ?>"
                     class="btn-primary btn-sm">Review</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-center text-sm text-gray-400 py-8">No pending leave requests</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Upcoming Holidays + Birthdays -->
  <div class="space-y-4">

    <!-- Holidays -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Upcoming Holidays</h3>
        <a href="<?= base_url('attendance/holidays') ?>" class="text-xs text-blue-600 hover:underline">View All</a>
      </div>
      <div class="card-body p-0">
        <?php if ($upcomingHolidays): ?>
          <?php foreach ($upcomingHolidays as $h): ?>
            <div class="flex items-center gap-3 px-4 py-2.5 border-b border-gray-50 last:border-0">
              <div class="h-9 w-9 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                <span class="text-xs font-bold text-blue-600"><?= date('d', strtotime($h['holiday_date'])) ?></span>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-700"><?= esc($h['name']) ?></p>
                <p class="text-xs text-gray-400"><?= date('D, d M Y', strtotime($h['holiday_date'])) ?></p>
              </div>
              <span class="ml-auto badge badge-blue text-xs"><?= esc($h['type']) ?></span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-sm text-gray-400 py-6">No upcoming holidays in next 30 days</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Birthdays -->
    <?php if ($birthdayEmployees): ?>
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Birthdays This Week 🎂</h3>
      </div>
      <div class="card-body p-0">
        <?php foreach ($birthdayEmployees as $emp): ?>
          <div class="flex items-center gap-3 px-4 py-2.5 border-b border-gray-50 last:border-0">
            <div class="avatar-sm bg-pink-500 text-white">
              <?= strtoupper(substr($emp['first_name'], 0, 1)) ?>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-700"><?= esc($emp['first_name'] . ' ' . $emp['last_name']) ?></p>
              <p class="text-xs text-gray-400"><?= date('d M', strtotime($emp['date_of_birth'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Dept chart
<?php
  $deptLabels = array_column($deptData, 'department');
  $deptCounts = array_column($deptData, 'total');
?>
new ApexCharts(document.getElementById('dept-chart'), {
  chart: { type: 'bar', height: 210, toolbar: { show: false }, fontFamily: 'Inter' },
  series: [{ name: 'Employees', data: <?= json_encode(array_map('intval', $deptCounts)) ?> }],
  xaxis: { categories: <?= json_encode($deptLabels) ?>, labels: { style: { fontSize: '11px' } } },
  yaxis: { labels: { style: { fontSize: '11px' } } },
  colors: ['#3b82f6'],
  plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
  grid: { borderColor: '#f1f5f9' },
  dataLabels: { enabled: false },
}).render();

// Attendance donut
new ApexCharts(document.getElementById('attendance-chart'), {
  chart: { type: 'donut', height: 210, toolbar: { show: false }, fontFamily: 'Inter' },
  series: [<?= $present ?>, <?= $absent ?>, <?= $onLeave ?>, <?= $halfDay ?>],
  labels: ['Present', 'Absent', 'On Leave', 'Half Day'],
  colors: ['#22c55e', '#ef4444', '#3b82f6', '#f59e0b'],
  legend: { show: false },
  dataLabels: { enabled: false },
  plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total', formatter: () => '<?= $present + $absent + $onLeave + $halfDay ?>' } } } } },
}).render();

// Joining trend
<?php
  $trendLabels = array_column($joiningTrend, 'month');
  $trendCounts = array_column($joiningTrend, 'count');
?>
new ApexCharts(document.getElementById('joining-chart'), {
  chart: { type: 'area', height: 190, toolbar: { show: false }, fontFamily: 'Inter', sparkline: { enabled: false } },
  series: [{ name: 'New Joinings', data: <?= json_encode(array_map('intval', $trendCounts)) ?> }],
  xaxis: { categories: <?= json_encode($trendLabels) ?>, labels: { style: { fontSize: '11px' } } },
  colors: ['#3b82f6'],
  fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0, stops: [0, 90, 100] } },
  stroke: { curve: 'smooth', width: 2 },
  grid: { borderColor: '#f1f5f9', padding: { left: 0, right: 0 } },
  dataLabels: { enabled: false },
}).render();
</script>
<?= $this->endSection() ?>
