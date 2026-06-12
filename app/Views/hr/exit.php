<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Exit Management</h1>
    <p class="page-subtitle">Resignation, termination and separation processing</p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('hr/fnf') ?>" class="btn-secondary btn-md">F&F Settlements</a>
    <button onclick="document.getElementById('create-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Record Exit</button>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="exit-table">
      <thead>
        <tr><th>Employee</th><th>Department</th><th>Exit Type</th><th>Resignation Date</th><th>Last Working Day</th><th>Status</th><th>Approved By</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $badge = ['Pending'=>'badge-yellow','Accepted'=>'badge-green','Rejected'=>'badge-red'];
        $typeBadge = ['Resignation'=>'badge-blue','Termination'=>'badge-red','Retirement'=>'badge-green','Absconding'=>'badge-gray','Other'=>'badge-gray'];
        foreach ($exits as $ex): ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($ex['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($ex['employee_code']) ?></div>
          </td>
          <td class="text-sm text-gray-500"><?= esc($ex['department_name'] ?? '—') ?></td>
          <td><span class="badge <?= $typeBadge[$ex['exit_type']] ?? 'badge-gray' ?> text-xs"><?= $ex['exit_type'] ?></span></td>
          <td class="text-sm"><?= date('d M Y', strtotime($ex['resignation_date'])) ?></td>
          <td class="text-sm"><?= $ex['last_working_date'] ? date('d M Y', strtotime($ex['last_working_date'])) : '—' ?></td>
          <td><span class="badge <?= $badge[$ex['status']] ?? 'badge-gray' ?> text-xs"><?= $ex['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($ex['approved_by_name'] ?: '—') ?></td>
          <td>
            <div class="flex gap-1">
              <?php if ($ex['status'] === 'Pending'): ?>
                <button onclick="acceptExit(<?= $ex['id'] ?>, '<?= esc($ex['employee_name']) ?>')" class="btn-success btn-sm">Accept</button>
                <button onclick="rejectExit(<?= $ex['id'] ?>)" class="btn-danger btn-sm">Reject</button>
              <?php elseif ($ex['status'] === 'Accepted'): ?>
                <a href="<?= base_url('hr/fnf') ?>?exit_id=<?= $ex['id'] ?>" class="btn-primary btn-sm">F&F</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Modal -->
<div id="create-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title">Record Exit</h3>
      <button onclick="document.getElementById('create-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="exit-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Exit Type</label>
            <select name="exit_type" class="form-select">
              <?php foreach (['Resignation','Termination','Retirement','Absconding','Other'] as $t): ?><option><?= $t ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Resignation Date</label>
            <input type="date" name="resignation_date" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Last Working Date</label>
          <input type="date" name="last_working_date" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Reason</label>
          <textarea name="reason" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('create-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Record Exit</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#exit-table'); });

document.getElementById('exit-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('hr/exit/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

async function acceptExit(id, name) {
  const {value} = await Swal.fire({
    title:'Accept Exit — ' + name,
    html:`<div class="space-y-3 text-left">
      <div><label class="form-label text-sm">Last Working Date</label><input type="date" id="lwd" class="form-control" value="${new Date(Date.now()+30*86400000).toISOString().split('T')[0]}"></div>
      <div><label class="form-label text-sm">Remarks</label><textarea id="rmk" class="form-control" rows="2"></textarea></div>
    </div>`,
    showCancelButton:true, confirmButtonText:'Accept',
    preConfirm:() => ({ lwd: document.getElementById('lwd').value, rmk: document.getElementById('rmk').value })
  });
  if (!value) return;
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  fd.append('last_working_date', value.lwd);
  fd.append('remarks', value.rmk);
  const r = await fetch('<?= base_url('hr/exit/accept') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}

async function rejectExit(id) {
  const {value: remarks} = await Swal.fire({title:'Reject Exit Request',input:'textarea',inputLabel:'Reason',showCancelButton:true});
  if (remarks === undefined) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>'); fd.append('remarks',remarks);
  const r = await fetch('<?= base_url('hr/exit/reject') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}
</script>
<?= $this->endSection() ?>
