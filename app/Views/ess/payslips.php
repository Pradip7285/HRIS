<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Payslips</h1>
    <p class="page-subtitle">Download your monthly pay statements</p>
  </div>
  <a href="<?= base_url('ess') ?>" class="btn-secondary btn-md">Back</a>
</div>

<?php if (empty($payslips)): ?>
<div class="card p-12 text-center">
  <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
  <p class="text-gray-400">No payslips available yet.</p>
</div>
<?php else: ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php
  $months = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
  foreach ($payslips as $p):
    $status = $p['run_status'] ?? 'Processed';
    $badgeClass = $status === 'Paid' ? 'badge-green' : 'badge-blue';
  ?>
  <div class="card p-5 hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between mb-3">
      <div>
        <p class="font-semibold text-gray-800 dark:text-white"><?= $months[(int)$p['month']] ?> <?= $p['year'] ?></p>
        <p class="text-xs text-gray-400"><?= $emp['employee_code'] ?></p>
      </div>
      <span class="badge <?= $badgeClass ?> text-xs"><?= $status ?></span>
    </div>
    <div class="space-y-1 text-sm mb-4">
      <div class="flex justify-between">
        <span class="text-gray-500">Gross Earnings</span>
        <span class="font-medium">₹<?= number_format($p['gross_earnings'], 0) ?></span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-500">Deductions</span>
        <span class="text-red-500">₹<?= number_format($p['total_deductions'], 0) ?></span>
      </div>
      <div class="flex justify-between border-t border-gray-100 dark:border-gray-700 pt-1 mt-1">
        <span class="font-semibold">Net Pay</span>
        <span class="font-bold text-green-600">₹<?= number_format($p['net_pay'], 0) ?></span>
      </div>
    </div>
    <a href="<?= base_url('ess/payslip/'.$p['month'].'/'.$p['year']) ?>" target="_blank"
       class="btn-secondary btn-sm w-full text-center block">
      View / Download
    </a>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
