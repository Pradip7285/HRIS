<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Payroll Runs</h1>
    <p class="page-subtitle">Manage and approve monthly payroll processing</p>
  </div>
  <a href="<?= base_url('payroll/process') ?>" class="btn-primary btn-md">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    Process Payroll
  </a>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="runs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Period</th>
            <th>Employees</th>
            <th>Gross Salary</th>
            <th>Total Deductions</th>
            <th>Net Pay</th>
            <th>Status</th>
            <th>Processed At</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
          foreach ($runs as $i => $run):
          ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td class="font-semibold"><?= $months[$run['month']] ?> <?= $run['year'] ?></td>
              <td><?= number_format($run['total_employees']) ?></td>
              <td class="text-blue-600 font-medium"><?= formatRupee($run['total_gross']) ?></td>
              <td class="text-red-500"><?= formatRupee($run['total_deductions']) ?></td>
              <td class="text-green-600 font-bold"><?= formatRupee($run['total_net']) ?></td>
              <td>
                <?php $sc = ['Draft'=>'badge-yellow','Processed'=>'badge-green','Cancelled'=>'badge-red']; ?>
                <span class="badge <?= $sc[$run['status']] ?? 'badge-gray' ?>"><?= $run['status'] ?></span>
              </td>
              <td class="text-xs text-gray-500"><?= $run['processed_at'] ? date('d M Y H:i', strtotime($run['processed_at'])) : '—' ?></td>
              <td>
                <div class="flex gap-1">
                  <a href="<?= base_url('payroll/runs/'.$run['id']) ?>" class="btn-secondary btn-sm">View</a>
                  <?php if ($run['status'] === 'Draft'): ?>
                    <button onclick="approveRun(<?= $run['id'] ?>, '<?= $months[$run['month']] ?> <?= $run['year'] ?>')" class="btn-success btn-sm">Approve</button>
                  <?php endif; ?>
                </div>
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
$(document).ready(function(){ initDataTable('#runs-table'); });
function formatRupee(n) { return '₹' + parseFloat(n||0).toLocaleString('en-IN', {minimumFractionDigits:2}); }

async function approveRun(id, period) {
  const result = await Swal.fire({ title:`Approve payroll for ${period}?`, text:'This will mark the payroll as processed and payments as paid.', icon:'warning', showCancelButton:true, confirmButtonColor:'#16a34a', confirmButtonText:'Yes, Approve' });
  if (!result.isConfirmed) return;
  const form = new FormData(); form.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('payroll/runs/approve') ?>/' + id, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
