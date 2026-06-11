<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Monthly Attendance</h1>
    <p class="page-subtitle"><?= date('F Y', strtotime($month.'-01')) ?></p>
  </div>
  <a href="<?= base_url('attendance/daily') ?>" class="btn-secondary btn-md">Daily View</a>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
      <div class="form-group mb-0 w-36">
        <label class="form-label text-xs">Month</label>
        <input type="month" name="month" value="<?= $month ?>" class="form-control text-sm" onchange="this.form.submit()">
      </div>
      <div class="form-group mb-0 w-48">
        <label class="form-label text-xs">Employee</label>
        <select name="employee_id" class="form-select text-sm" onchange="this.form.submit()">
          <option value="">All Employees</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= $e['id'] ?>" <?= $emp_filter == $e['id'] ? 'selected' : '' ?>><?= esc($e['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-44">
        <label class="form-label text-xs">Department</label>
        <select name="dept_id" class="form-select text-sm" onchange="this.form.submit()">
          <option value="">All Departments</option>
          <?php foreach ($depts as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $dept_filter == $d['id'] ? 'selected' : '' ?>><?= esc($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>

<?php
// Build date range for the month
$dateRange = [];
$d = new DateTime($start);
$endDt = new DateTime($end);
while ($d <= $endDt) {
    $dateRange[] = $d->format('Y-m-d');
    $d->modify('+1 day');
}
$statusColors = [
    'Present'       => 'bg-green-100 text-green-700',
    'Absent'        => 'bg-red-100 text-red-700',
    'Half Day'      => 'bg-yellow-100 text-yellow-700',
    'On Leave'      => 'bg-blue-100 text-blue-700',
    'Holiday'       => 'bg-purple-100 text-purple-700',
    'Weekly Off'    => 'bg-gray-100 text-gray-400',
    'Work From Home'=> 'bg-indigo-100 text-indigo-700',
];
$statusAbbr = [
    'Present'=>'P','Absent'=>'A','Half Day'=>'H','On Leave'=>'L',
    'Holiday'=>'Ho','Weekly Off'=>'WO','Work From Home'=>'WFH',
];
?>

<?php if (empty($records)): ?>
  <div class="card p-8 text-center text-gray-400">No attendance records found for this period.</div>
<?php else: ?>
<div class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-xs">
      <thead>
        <tr class="bg-gray-50 dark:bg-gray-700">
          <th class="sticky left-0 bg-gray-50 dark:bg-gray-700 px-3 py-2 text-left font-medium text-gray-500 min-w-[160px]">Employee</th>
          <?php foreach ($dateRange as $dt): ?>
            <?php $dow = date('N', strtotime($dt)); ?>
            <th class="px-1 py-2 text-center min-w-[32px] <?= in_array($dow,[6,7])?'text-red-400':'text-gray-500' ?>">
              <div><?= date('d', strtotime($dt)) ?></div>
              <div class="text-gray-400"><?= date('D', strtotime($dt)) ?></div>
            </th>
          <?php endforeach; ?>
          <th class="px-3 py-2 text-center text-gray-500 min-w-[48px]">P</th>
          <th class="px-3 py-2 text-center text-gray-500 min-w-[48px]">A</th>
          <th class="px-3 py-2 text-center text-gray-500 min-w-[48px]">H</th>
          <th class="px-3 py-2 text-center text-gray-500 min-w-[48px]">L</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($records as $empName => $days): ?>
          <?php
          $counts = ['Present'=>0,'Absent'=>0,'Half Day'=>0,'On Leave'=>0];
          ?>
          <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
            <td class="sticky left-0 bg-white dark:bg-gray-800 px-3 py-2 font-medium text-gray-800 dark:text-white whitespace-nowrap">
              <?= esc($empName) ?>
              <?php if (!empty($days)): ?>
              <div class="text-xs text-gray-400"><?= esc(array_values($days)[0]['employee_code'] ?? '') ?></div>
              <?php endif; ?>
            </td>
            <?php foreach ($dateRange as $dt): ?>
              <?php
              $att = $days[$dt] ?? null;
              $status = $att['status'] ?? null;
              $dow = date('N', strtotime($dt));
              if (isset($counts[$status ?? ''])) $counts[$status]++;
              ?>
              <td class="px-1 py-2 text-center">
                <?php if ($status): ?>
                  <span class="inline-block px-1 py-0.5 rounded text-xs font-medium <?= $statusColors[$status] ?? 'bg-gray-100' ?>">
                    <?= $statusAbbr[$status] ?? substr($status,0,1) ?>
                  </span>
                <?php elseif (in_array($dow,[6,7])): ?>
                  <span class="text-gray-300">—</span>
                <?php else: ?>
                  <span class="text-gray-300">·</span>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
            <td class="px-3 py-2 text-center font-semibold text-green-600"><?= $counts['Present'] ?></td>
            <td class="px-3 py-2 text-center font-semibold text-red-500"><?= $counts['Absent'] ?></td>
            <td class="px-3 py-2 text-center font-semibold text-yellow-500"><?= $counts['Half Day'] ?></td>
            <td class="px-3 py-2 text-center font-semibold text-blue-500"><?= $counts['On Leave'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Legend -->
<div class="flex flex-wrap gap-3 mt-4">
  <?php foreach ($statusColors as $s => $cls): ?>
    <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full <?= $cls ?>">
      <span><?= $statusAbbr[$s] ?></span> — <?= $s ?>
    </span>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
