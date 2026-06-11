<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Balance Report</h1>
    <p class="page-subtitle">Employee leave balance summary for <?= $year ?></p>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
      <div class="form-group mb-0 w-56">
        <label class="form-label text-xs">Employee</label>
        <select name="employee_id" class="form-select text-sm">
          <option value="">All Employees</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= $e['id'] ?>" <?= $e['id'] == $this->request->getGet('employee_id') ? 'selected' : '' ?>><?= esc($e['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-28">
        <label class="form-label text-xs">Year</label>
        <select name="year" class="form-select text-sm">
          <?php for ($y = date('Y'); $y >= date('Y')-2; $y--): ?>
            <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary btn-sm">Filter</button>
    </form>
  </div>
</div>

<?php
$byEmployee = [];
foreach ($balances as $b) {
    $byEmployee[$b['employee_name']][] = $b;
}
?>

<?php if (empty($byEmployee)): ?>
  <div class="card p-8 text-center text-gray-400">No leave allocations found for the selected criteria.</div>
<?php else: ?>
  <?php foreach ($byEmployee as $empName => $rows): ?>
    <div class="card mb-4">
      <div class="card-header flex items-center gap-3">
        <div class="avatar-sm">
          <span class="avatar-initials text-xs"><?= strtoupper(substr($empName, 0, 2)) ?></span>
        </div>
        <div>
          <h4 class="font-semibold"><?= esc($empName) ?></h4>
          <span class="text-xs text-gray-400"><?= esc($rows[0]['employee_code']) ?></span>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-0 divide-x divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($rows as $r): ?>
            <div class="p-4 text-center">
              <div class="w-2 h-2 rounded-full mx-auto mb-1" style="background:<?= esc($r['color']) ?>"></div>
              <div class="text-xs text-gray-500 mb-2"><?= esc($r['leave_type_name']) ?></div>
              <div class="text-xl font-bold <?= $r['balance'] > 0 ? 'text-green-600' : 'text-red-600' ?>"><?= $r['balance'] ?></div>
              <div class="text-xs text-gray-400 mt-1"><?= $r['allocated_days'] ?> alloc / <?= $r['used_days'] ?> used</div>
              <?php if ($r['carried_forward'] > 0): ?>
                <div class="text-xs text-blue-500">+<?= $r['carried_forward'] ?> CF</div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
