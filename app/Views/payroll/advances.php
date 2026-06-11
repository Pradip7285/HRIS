<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Salary Advances</h1>
    <p class="page-subtitle">Employee advance salary requests</p>
  </div>
  <button onclick="document.getElementById('adv-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Advance</button>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600">₹<?= number_format($totalApproved, 0) ?></div>
    <div class="stat-label">Total Approved (All Time)</div>
  </div>
  <div class="stat-card border-l-4 border-yellow-400">
    <div class="stat-value text-yellow-600"><?= $pendingCount ?></div>
    <div class="stat-label">Pending Approval</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600"><?= count(array_filter($advances, fn($a) => $a['status'] === 'Approved')) ?></div>
    <div class="stat-label">Approved (Pending Recovery)</div>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="adv-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Amount</th>
          <th>Request Date</th>
          <th>Reason</th>
          <th>Repayment</th>
          <th>Status</th>
          <th>Approved By</th>
          <th class="no-sort">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($advances as $a):
          $badge = ['Pending'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red','Recovered'=>'badge-gray'];
        ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($a['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($a['employee_code']) ?></div>
          </td>
          <td class="font-mono text-sm font-semibold text-right">₹<?= number_format($a['amount'], 0) ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($a['request_date'])) ?></td>
          <td class="text-xs text-gray-500 max-w-xs truncate"><?= esc($a['reason'] ?? '—') ?></td>
          <td class="text-center text-sm"><?= $a['repayment_months'] ?> month<?= $a['repayment_months'] > 1 ? 's' : '' ?></td>
          <td><span class="badge <?= $badge[$a['status']] ?? 'badge-gray' ?> text-xs"><?= $a['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($a['approved_by_name'] ?? '—') ?></td>
          <td class="text-right">
            <?php if ($a['status'] === 'Pending'): ?>
            <button onclick="advAction('approve',<?= $a['id'] ?>)" class="btn-success btn-sm mr-1">Approve</button>
            <button onclick="advAction('reject',<?= $a['id'] ?>)" class="btn-danger btn-sm">Reject</button>
            <?php elseif ($a['status'] === 'Approved'): ?>
            <button onclick="advAction('reject',<?= $a['id'] ?>)" title="Mark as Rejected" class="btn-secondary btn-sm text-xs">Revoke</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- New Advance Modal -->
<div id="adv-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">New Advance Request</h3>
      <button onclick="document.getElementById('adv-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="adv-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label">Employee <span class="text-red-500">*</span></label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?>
              <option value="<?= $e['id'] ?>"><?= esc($e['name']) ?> (<?= esc($e['employee_code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Amount (₹) <span class="text-red-500">*</span></label>
            <input type="number" name="amount" class="form-control" required min="100" step="100">
          </div>
          <div class="form-group">
            <label class="form-label">Request Date</label>
            <input type="date" name="request_date" class="form-control" value="<?= date('Y-m-d') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Repayment Over (months)</label>
          <select name="repayment_months" class="form-select">
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>" <?= $m===1?'selected':'' ?>><?= $m ?> month<?= $m>1?'s':'' ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Reason</label>
          <textarea name="reason" class="form-control" rows="3" placeholder="Reason for advance..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('adv-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#adv-table'); });

document.getElementById('adv-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('payroll/advances/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('adv-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error',j.message);
});

async function advAction(action, id) {
  if (!confirm(action==='approve' ? 'Approve this advance?' : 'Reject/revoke this advance?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch(`<?= base_url('payroll/advances') ?>/${action}/${id}`, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status==='success') setTimeout(()=>location.reload(),800);
}
</script>
<?= $this->endSection() ?>
