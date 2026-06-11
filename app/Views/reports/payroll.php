<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Payroll Report</h1>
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

<?php
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$runsKeyed = [];
foreach ($runs as $r) { $runsKeyed[(int)$r['month']] = $r; }
$totalGross = array_sum(array_column($runs, 'total_gross'));
$totalDed   = array_sum(array_column($runs, 'total_deductions'));
$totalNet   = array_sum(array_column($runs, 'total_net'));
?>

<!-- Summary Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600">₹<?= number_format($totalGross/100000, 2) ?>L</div>
    <div class="stat-label">Total Gross (<?= $year ?>)</div>
  </div>
  <div class="stat-card border-l-4 border-red-400">
    <div class="stat-value text-red-600">₹<?= number_format($totalDed/100000, 2) ?>L</div>
    <div class="stat-label">Total Deductions</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600">₹<?= number_format($totalNet/100000, 2) ?>L</div>
    <div class="stat-label">Total Net Pay</div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Month-wise Payroll Summary</h3></div>
  <div class="card-body p-0">
    <table class="data-table" id="payroll-table">
      <thead>
        <tr>
          <th>Month</th>
          <th>Employees</th>
          <th>Gross Earnings</th>
          <th>Deductions</th>
          <th>Net Pay</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php for ($m = 1; $m <= 12; $m++):
          $r = $runsKeyed[$m] ?? null; ?>
        <tr>
          <td class="font-medium text-sm"><?= $months[$m-1] ?> <?= $year ?></td>
          <td class="text-center"><?= $r ? $r['total_employees'] : '—' ?></td>
          <td class="text-right font-mono text-sm"><?= $r ? '₹'.number_format($r['total_gross'], 0) : '—' ?></td>
          <td class="text-right font-mono text-sm text-red-500"><?= $r ? '₹'.number_format($r['total_deductions'], 0) : '—' ?></td>
          <td class="text-right font-mono text-sm font-semibold text-green-600"><?= $r ? '₹'.number_format($r['total_net'], 0) : '—' ?></td>
          <td class="text-center">
            <?php if (!$r): ?>
              <span class="badge badge-gray text-xs">No Run</span>
            <?php elseif ($r['status'] === 'Paid'): ?>
              <span class="badge badge-green text-xs">Paid</span>
            <?php elseif ($r['status'] === 'Processed'): ?>
              <span class="badge badge-blue text-xs">Processed</span>
            <?php else: ?>
              <span class="badge badge-yellow text-xs"><?= esc($r['status']) ?></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endfor; ?>
      </tbody>
      <tfoot>
        <tr class="font-semibold bg-gray-50 dark:bg-gray-700 text-sm">
          <td>Annual Total</td>
          <td class="text-center"><?= count($runs) ?> runs</td>
          <td class="text-right font-mono">₹<?= number_format($totalGross, 0) ?></td>
          <td class="text-right font-mono text-red-600">₹<?= number_format($totalDed, 0) ?></td>
          <td class="text-right font-mono text-green-700">₹<?= number_format($totalNet, 0) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ initDataTable('#payroll-table', {paging:false, order:[]}); });</script>
<?= $this->endSection() ?>
