<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$months = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
$periodLabel = $months[$run['month']] . ' ' . $run['year'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Payroll — <?= $periodLabel ?></h1>
    <p class="page-subtitle"><?= number_format($run['total_employees']) ?> employees &bull; Status: <?= $run['status'] ?></p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('payroll/runs') ?>" class="btn-secondary btn-md">Back</a>
    <?php if ($run['status'] === 'Draft'): ?>
      <button onclick="approveRun(<?= $run['id'] ?>)" class="btn-success btn-md">Approve & Process</button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600"><?= number_format($run['total_employees']) ?></div>
    <div class="stat-label">Employees</div>
  </div>
  <div class="stat-card border-l-4 border-purple-400">
    <div class="stat-value text-purple-600">₹<?= number_format($run['total_gross'], 0) ?></div>
    <div class="stat-label">Total Gross</div>
  </div>
  <div class="stat-card border-l-4 border-red-400">
    <div class="stat-value text-red-600">₹<?= number_format($run['total_deductions'], 0) ?></div>
    <div class="stat-label">Total Deductions</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600">₹<?= number_format($run['total_net'], 0) ?></div>
    <div class="stat-label">Total Net Pay</div>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="detail-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Working Days</th>
            <th>Paid Days</th>
            <th>Basic (Est.)</th>
            <th>Gross Earnings</th>
            <th>LOP Days</th>
            <th>PF</th>
            <th>ESI</th>
            <th>Net Pay</th>
            <th class="no-sort">Payslip</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($details as $i => $d): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <div class="font-medium text-sm"><?= esc($d['emp_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($d['employee_code']) ?></div>
              </td>
              <td class="text-sm text-gray-500"><?= esc($d['dept_name'] ?? '—') ?></td>
              <td class="text-center"><?= $d['working_days'] ?></td>
              <td class="text-center <?= $d['paid_days'] < $d['working_days'] ? 'text-orange-500' : 'text-green-600' ?>"><?= $d['paid_days'] ?></td>
              <td class="text-sm">₹<?= number_format($d['gross_earnings'] * 0.5, 2) ?></td>
              <td class="text-sm">₹<?= number_format($d['gross_earnings'], 2) ?></td>
              <td class="text-sm text-red-500"><?= $d['lop_days'] > 0 ? $d['lop_days'].' days' : '—' ?></td>
              <td class="text-sm text-red-500">₹<?= number_format($d['pf_employee'], 2) ?></td>
              <td class="text-sm text-red-500"><?= $d['esi_employee'] > 0 ? '₹'.number_format($d['esi_employee'],2) : '—' ?></td>
              <td class="font-bold text-green-600">₹<?= number_format($d['net_pay'], 2) ?></td>
              <td>
                <a href="<?= base_url('payroll/payslip/'.$d['employee_id'].'/'.$run['id']) ?>" target="_blank" class="btn-secondary btn-sm">Payslip</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#detail-table', { pageLength: 50 }); });
async function approveRun(id) {
  const result = await Swal.fire({ title:'Approve Payroll?', text:'This will finalize and lock the payroll. Payments will be marked as Paid.', icon:'warning', showCancelButton:true, confirmButtonColor:'#16a34a', confirmButtonText:'Yes, Approve' });
  if (!result.isConfirmed) return;
  const form = new FormData(); form.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('payroll/runs/approve') ?>/' + id, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
