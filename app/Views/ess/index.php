<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Dashboard</h1>
    <p class="page-subtitle"><?= date('l, d F Y') ?></p>
  </div>
</div>

<!-- Employee Header Card -->
<div class="card mb-6 p-5">
  <div class="flex items-center gap-5">
    <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
      <?= strtoupper(substr($emp['first_name'], 0, 1) . substr($emp['last_name'], 0, 1)) ?>
    </div>
    <div>
      <h2 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($emp['first_name'] . ' ' . $emp['last_name']) ?></h2>
      <p class="text-sm text-gray-500"><?= esc($emp['designation_name'] ?? '—') ?> &bull; <?= esc($emp['dept_name'] ?? '—') ?></p>
      <p class="text-xs text-gray-400"><?= esc($emp['employee_code']) ?> &bull; <?= esc($emp['emp_type_name'] ?? '—') ?></p>
    </div>
    <div class="ml-auto flex gap-3">
      <a href="<?= base_url('ess/profile') ?>" class="btn-secondary btn-sm">My Profile</a>
      <a href="<?= base_url('ess/leave') ?>" class="btn-primary btn-sm">Apply Leave</a>
    </div>
  </div>
</div>

<!-- This Month Attendance -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
  <?php
  $attCards = [
    ['label'=>'Present',   'val'=>$attStats['present']??0,  'color'=>'green'],
    ['label'=>'Absent',    'val'=>$attStats['absent']??0,   'color'=>'red'],
    ['label'=>'Half Day',  'val'=>$attStats['halfday']??0,  'color'=>'yellow'],
    ['label'=>'On Leave',  'val'=>$attStats['on_leave']??0, 'color'=>'blue'],
    ['label'=>'WFH',       'val'=>$attStats['wfh']??0,      'color'=>'indigo'],
  ];
  foreach ($attCards as $c): ?>
  <div class="stat-card border-l-4 border-<?= $c['color'] ?>-400 text-center">
    <div class="stat-value text-<?= $c['color'] ?>-600"><?= $c['val'] ?></div>
    <div class="stat-label"><?= $c['label'] ?> (<?= date('M') ?>)</div>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Recent Attendance -->
  <div class="lg:col-span-2 card">
    <div class="card-header flex items-center justify-between">
      <h3 class="card-title">Recent Attendance</h3>
      <a href="<?= base_url('ess/attendance') ?>" class="text-xs text-blue-500 hover:underline">View all</a>
    </div>
    <div class="card-body p-0">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">In</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Out</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Hours</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($recentAttendance as $a):
            $badge = ['Present'=>'badge-green','Absent'=>'badge-red','Half Day'=>'badge-yellow','On Leave'=>'badge-blue','Work From Home'=>'badge-indigo'];
          ?>
          <tr>
            <td class="px-4 py-2 font-medium"><?= date('D, d M', strtotime($a['attendance_date'])) ?></td>
            <td class="px-4 py-2"><span class="badge <?= $badge[$a['status']] ?? 'badge-gray' ?> text-xs"><?= $a['status'] ?></span></td>
            <td class="px-4 py-2 font-mono text-xs"><?= $a['check_in'] ? date('H:i', strtotime($a['check_in'])) : '—' ?></td>
            <td class="px-4 py-2 font-mono text-xs"><?= $a['check_out'] ? date('H:i', strtotime($a['check_out'])) : '—' ?></td>
            <td class="px-4 py-2 text-xs"><?= $a['working_hours'] ? number_format($a['working_hours'], 1).'h' : '—' ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recentAttendance)): ?>
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">No attendance records.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Quick Links + Upcoming Training -->
  <div class="space-y-4">
    <?php if ($pendingLeaves > 0): ?>
    <div class="card p-4 border-l-4 border-yellow-400 bg-yellow-50 dark:bg-yellow-900/20">
      <p class="text-sm font-medium text-yellow-700 dark:text-yellow-400">
        You have <?= $pendingLeaves ?> pending leave request<?= $pendingLeaves > 1 ? 's' : '' ?>.
      </p>
    </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Quick Links</h3></div>
      <div class="card-body p-2">
        <?php $links = [
          ['ess/profile','My Profile','M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
          ['ess/attendance','My Attendance','M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
          ['ess/leave','My Leave','M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
          ['ess/payslips','My Payslips','M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
          ['ess/training','My Training','M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ]; foreach ($links as [$url, $label, $icon]): ?>
        <a href="<?= base_url($url) ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
          <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?>"/></svg>
          <span><?= $label ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (!empty($upcomingTraining)): ?>
    <div class="card">
      <div class="card-header"><h3 class="card-title">Upcoming Training</h3></div>
      <div class="card-body space-y-2 text-sm">
        <?php foreach ($upcomingTraining as $t): ?>
        <div class="p-2 rounded-lg bg-blue-50 dark:bg-blue-900/20">
          <p class="font-medium text-blue-700 dark:text-blue-400"><?= esc($t['program_name']) ?></p>
          <p class="text-xs text-gray-400"><?= date('d M Y', strtotime($t['start_date'])) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
