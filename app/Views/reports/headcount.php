<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Headcount Report</h1>
    <p class="page-subtitle">Employee distribution and demographics</p>
  </div>
  <a href="<?= base_url('reports') ?>" class="btn-secondary btn-md">Back</a>
</div>

<!-- Summary Stat Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400"><div class="stat-value text-blue-600"><?= number_format($totalHeadcount) ?></div><div class="stat-label">Total Headcount</div></div>
  <div class="stat-card border-l-4 border-green-400"><div class="stat-value text-green-600"><?= number_format($totalActive) ?></div><div class="stat-label">Active Employees</div></div>
  <div class="stat-card border-l-4 border-red-400"><div class="stat-value text-red-600"><?= number_format($totalExited) ?></div><div class="stat-label">Total Exits (All Time)</div></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Department Breakdown -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Department Breakdown</h3></div>
    <div class="card-body p-0">
      <table class="data-table" id="dept-table">
        <thead><tr><th>Department</th><th>Total</th><th>Active</th><th>Probation</th><th>Exited</th></tr></thead>
        <tbody>
          <?php foreach ($byDept as $d): ?>
          <tr>
            <td class="font-medium text-sm"><?= esc($d['dept_name'] ?? 'Unassigned') ?></td>
            <td class="text-center font-semibold"><?= $d['total'] ?></td>
            <td class="text-center text-green-600"><?= $d['active'] ?></td>
            <td class="text-center text-yellow-600"><?= $d['probation'] ?></td>
            <td class="text-center text-red-500"><?= $d['exited'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Grade & Gender -->
  <div class="space-y-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">By Grade</h3></div>
      <div class="card-body">
        <div class="space-y-2">
          <?php
          $maxGrade = max(array_column($byGrade, 'total') ?: [1]);
          foreach ($byGrade as $g): ?>
          <div class="flex items-center gap-3">
            <span class="text-sm text-gray-500 w-24 flex-shrink-0"><?= esc($g['grade_name'] ?? 'Unassigned') ?></span>
            <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-4">
              <div class="bg-blue-500 h-4 rounded-full" style="width:<?= round($g['total']/$maxGrade*100) ?>%"></div>
            </div>
            <span class="text-sm font-semibold w-8 text-right"><?= $g['total'] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div class="card">
        <div class="card-header"><h3 class="card-title text-sm">Gender Split</h3></div>
        <div class="card-body">
          <?php foreach ($byGender as $g): ?>
          <div class="flex justify-between text-sm mb-1">
            <span class="text-gray-500"><?= esc($g['gender'] ?? 'Unknown') ?></span>
            <span class="font-semibold"><?= $g['total'] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h3 class="card-title text-sm">Employment Type</h3></div>
        <div class="card-body">
          <?php foreach ($byType as $t): ?>
          <div class="flex justify-between text-sm mb-1">
            <span class="text-gray-500 truncate"><?= esc($t['type_name'] ?? 'Unknown') ?></span>
            <span class="font-semibold"><?= $t['total'] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ initDataTable('#dept-table', {pageLength:25,paging:false}); });</script>
<?= $this->endSection() ?>
