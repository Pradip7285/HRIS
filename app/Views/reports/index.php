<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Reports &amp; Analytics</h1>
    <p class="page-subtitle">Data-driven insights for workforce management</p>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php
  $reportCards = [
    ['title'=>'Headcount Report',  'desc'=>'Active employees, department-wise distribution, grade &amp; gender breakdown', 'url'=>'reports/headcount', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color'=>'blue'],
    ['title'=>'Attendance Report', 'desc'=>'Monthly attendance by department, present/absent/leave breakdown', 'url'=>'reports/attendance', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color'=>'green'],
    ['title'=>'Leave Report',      'desc'=>'Leave utilisation by type and department for a given year', 'url'=>'reports/leave', 'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color'=>'yellow'],
    ['title'=>'Payroll Report',    'desc'=>'Monthly payroll totals, gross, deductions and net pay by run', 'url'=>'reports/payroll', 'icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color'=>'indigo'],
    ['title'=>'Turnover Report',   'desc'=>'Monthly attrition, department-wise exits and turnover rate', 'url'=>'reports/turnover', 'icon'=>'M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6', 'color'=>'red'],
    ['title'=>'Performance Report','desc'=>'Appraisal cycle completion, average ratings by department', 'url'=>'reports/performance', 'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color'=>'purple'],
  ];
  foreach ($reportCards as $rc): ?>
  <a href="<?= base_url($rc['url']) ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-start gap-4">
      <div class="w-12 h-12 rounded-xl bg-<?= $rc['color'] ?>-100 flex items-center justify-center group-hover:bg-<?= $rc['color'] ?>-200 transition-colors flex-shrink-0">
        <svg class="h-6 w-6 text-<?= $rc['color'] ?>-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $rc['icon'] ?>"/>
        </svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white mb-1"><?= $rc['title'] ?></p>
        <p class="text-xs text-gray-400"><?= $rc['desc'] ?></p>
      </div>
    </div>
  </a>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
