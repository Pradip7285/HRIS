<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Employee Transfers</h1>
    <p class="page-subtitle">Manage inter-department and inter-branch transfers</p>
  </div>
  <button onclick="document.getElementById('transfer-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Transfer</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="transfer-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>From</th>
          <th>To</th>
          <th>Transfer Date</th>
          <th>Reason</th>
          <th>Status</th>
          <th>Approved By</th>
          <th class="no-sort">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transfers as $t):
          $badge = ['Pending'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red'];
        ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($t['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($t['employee_code']) ?></div>
          </td>
          <td class="text-sm text-gray-500">
            <?= esc($t['from_dept'] ?? '—') ?><br>
            <span class="text-xs text-gray-400"><?= esc($t['from_branch'] ?? '') ?></span>
          </td>
          <td class="text-sm">
            <span class="font-medium"><?= esc($t['to_dept'] ?? '—') ?></span><br>
            <span class="text-xs text-gray-400"><?= esc($t['to_branch'] ?? '') ?></span>
          </td>
          <td class="text-sm"><?= date('d M Y', strtotime($t['transfer_date'])) ?></td>
          <td class="text-xs text-gray-500 max-w-xs truncate"><?= esc($t['reason'] ?? '—') ?></td>
          <td><span class="badge <?= $badge[$t['status']] ?? 'badge-gray' ?> text-xs"><?= $t['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($t['approved_by_name'] ?? '—') ?></td>
          <td class="text-right">
            <?php if ($t['status'] === 'Pending'): ?>
            <button onclick="approveTransfer(<?= $t['id'] ?>)" class="btn-success btn-sm mr-1">Approve</button>
            <button onclick="rejectTransfer(<?= $t['id'] ?>)" class="btn-danger btn-sm">Reject</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Transfer Modal -->
<div id="transfer-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title">New Transfer Request</h3>
      <button onclick="document.getElementById('transfer-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="transfer-form">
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
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">To Department</label>
            <select name="to_department_id" class="form-select">
              <option value="">No Change</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">To Branch</label>
            <select name="to_branch_id" class="form-select">
              <option value="">No Change</option>
              <?php foreach ($branches as $b): ?>
                <option value="<?= $b['id'] ?>"><?= esc($b['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">To Designation</label>
            <select name="to_designation_id" class="form-select">
              <option value="">No Change</option>
              <?php foreach ($designations as $d): ?>
                <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Transfer Date <span class="text-red-500">*</span></label>
          <input type="date" name="transfer_date" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Reason</label>
          <textarea name="reason" class="form-control" rows="3" placeholder="Reason for transfer..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('transfer-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#transfer-table'); });

document.getElementById('transfer-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('employees/transfers/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('transfer-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error',j.message);
});

async function approveTransfer(id) {
  if (!confirm('Approve this transfer and update the employee record?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch(`<?= base_url('employees/transfers/approve') ?>/${id}`, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status==='success') setTimeout(()=>location.reload(),800);
}

async function rejectTransfer(id) {
  if (!confirm('Reject this transfer request?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch(`<?= base_url('employees/transfers/reject') ?>/${id}`, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status==='success') setTimeout(()=>location.reload(),800);
}
</script>
<?= $this->endSection() ?>
