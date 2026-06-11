<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Report</h1>
    <p class="page-subtitle">Year <?= $year ?></p>
  </div>
  <a href="<?= base_url('reports') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex items-center gap-3">
      <label class="text-sm text-gray-500">Year:</label>
      <select name="year" class="form-select text-sm w-28" onchange="this.form.submit()">
        <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
          <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </form>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- By Leave Type -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">By Leave Type</h3></div>
    <div class="card-body p-0">
      <table class="data-table" id="type-table">
        <thead>
          <tr>
            <th>Leave Type</th>
            <th>Requests</th>
            <th>Days</th>
            <th>Approved</th>
            <th>Rejected</th>
            <th>Pending</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($summary as $s): ?>
          <tr>
            <td class="font-medium text-sm"><?= esc($s['leave_type']) ?></td>
            <td class="text-center"><?= $s['total_requests'] ?></td>
            <td class="text-center font-semibold text-blue-600"><?= number_format($s['total_days'], 1) ?></td>
            <td class="text-center text-green-600"><?= $s['approved'] ?></td>
            <td class="text-center text-red-500"><?= $s['rejected'] ?></td>
            <td class="text-center text-yellow-500"><?= $s['pending'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="font-semibold bg-gray-50 dark:bg-gray-700">
            <td>Total</td>
            <td class="text-center"><?= array_sum(array_column($summary, 'total_requests')) ?></td>
            <td class="text-center text-blue-600"><?= number_format(array_sum(array_column($summary, 'total_days')), 1) ?></td>
            <td class="text-center text-green-600"><?= array_sum(array_column($summary, 'approved')) ?></td>
            <td class="text-center text-red-500"><?= array_sum(array_column($summary, 'rejected')) ?></td>
            <td class="text-center text-yellow-500"><?= array_sum(array_column($summary, 'pending')) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- By Department -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Approved Days by Department</h3></div>
    <div class="card-body">
      <?php
      $maxDays = max(array_column($deptSummary, 'total_days') ?: [1]);
      foreach ($deptSummary as $d): ?>
      <div class="flex items-center gap-3 mb-3">
        <span class="text-sm text-gray-500 w-36 flex-shrink-0 truncate"><?= esc($d['dept_name'] ?? 'Unassigned') ?></span>
        <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-4">
          <div class="bg-yellow-400 h-4 rounded-full" style="width:<?= round($d['total_days']/$maxDays*100) ?>%"></div>
        </div>
        <div class="text-sm text-right w-24 flex-shrink-0">
          <span class="font-semibold"><?= number_format($d['total_days'], 1) ?></span>
          <span class="text-gray-400 text-xs"> days</span>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($deptSummary)): ?>
        <p class="text-center text-gray-400 text-sm py-4">No approved leave data for <?= $year ?>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ initDataTable('#type-table', {paging:false}); });</script>
<?= $this->endSection() ?>
