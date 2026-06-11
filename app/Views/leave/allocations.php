<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Allocations</h1>
    <p class="page-subtitle">Assign leave days to employees for <?= $year ?></p>
  </div>
  <div class="flex gap-2">
    <button onclick="openBulkModal()" class="btn-secondary btn-md">Bulk Allocate</button>
    <button onclick="openModal()" class="btn-primary btn-md">Add Allocation</button>
  </div>
</div>

<!-- Filter -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex gap-3 items-end flex-wrap">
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

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="alloc-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Leave Type</th>
            <th>Allocated</th>
            <th>Carry Forward</th>
            <th>Used</th>
            <th>Balance</th>
            <th class="no-sort">Edit</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($allocations as $i => $a): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <div class="font-medium text-sm"><?= esc($a['employee_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($a['employee_code']) ?></div>
              </td>
              <td>
                <span class="inline-flex items-center gap-1">
                  <span class="w-2 h-2 rounded-full" style="background:<?= esc($a['color']) ?>"></span>
                  <?= esc($a['leave_type_name']) ?>
                  <span class="badge badge-blue text-xs"><?= esc($a['leave_code']) ?></span>
                </span>
              </td>
              <td class="font-semibold"><?= $a['allocated_days'] ?></td>
              <td><?= $a['carried_forward'] ?: '—' ?></td>
              <td class="text-red-500"><?= $a['used_days'] ?></td>
              <?php $bal = ($a['allocated_days'] + $a['carried_forward']) - $a['used_days']; ?>
              <td class="font-bold <?= $bal > 0 ? 'text-green-600' : 'text-red-600' ?>"><?= $bal ?></td>
              <td>
                <button onclick="editAlloc(<?= $a['id'] ?>, <?= $a['employee_id'] ?>, <?= $a['leave_type_id'] ?>, <?= $a['allocated_days'] ?>)" class="btn-secondary btn-sm">Edit</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="alloc-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title" id="alloc-modal-title">Add Leave Allocation</h3>
      <button onclick="closeModal('alloc-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="alloc-form">
      <?= csrf_field() ?>
      <input type="hidden" name="year" value="<?= $year ?>">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" id="alloc-emp" class="form-select" required>
            <option value="">Select Employee</option>
            <?php foreach ($employees as $e): ?>
              <option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label required">Leave Type</label>
          <select name="leave_type_id" id="alloc-lt" class="form-select" required>
            <option value="">Select Leave Type</option>
            <?php foreach ($leave_types as $lt): ?>
              <option value="<?= $lt['id'] ?>"><?= esc($lt['name']) ?> (<?= $lt['code'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label required">Allocated Days</label>
          <input type="number" name="allocated_days" id="alloc-days" class="form-control" required min="0" max="365" value="0">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('alloc-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Bulk Allocate Modal -->
<div id="bulk-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Bulk Leave Allocation</h3>
      <button onclick="closeModal('bulk-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="bulk-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="alert alert-info text-sm">This will allocate leave days to ALL eligible active employees who haven't been allocated yet for <?= $year ?>.</div>
        <div class="form-group">
          <label class="form-label required">Leave Type</label>
          <select name="leave_type_id" class="form-select" required>
            <option value="">Select Leave Type</option>
            <?php foreach ($leave_types as $lt): ?>
              <option value="<?= $lt['id'] ?>"><?= esc($lt['name']) ?> (<?= $lt['code'] ?>) — default: <?= $lt['days_per_year'] ?>d</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label required">Days to Allocate</label>
          <input type="number" name="allocated_days" class="form-control" required min="0" max="365" value="0">
        </div>
        <input type="hidden" name="year" value="<?= $year ?>">
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('bulk-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Allocate to All</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#alloc-table'); });
function openModal() { document.getElementById('alloc-modal-title').textContent='Add Leave Allocation'; document.getElementById('alloc-modal').classList.remove('hidden'); }
function openBulkModal() { document.getElementById('bulk-modal').classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

function editAlloc(id, empId, ltId, days) {
  document.getElementById('alloc-modal-title').textContent = 'Edit Allocation';
  document.getElementById('alloc-emp').value = empId;
  document.getElementById('alloc-lt').value = ltId;
  document.getElementById('alloc-days').value = days;
  document.getElementById('alloc-modal').classList.remove('hidden');
}

document.getElementById('alloc-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('leave/allocations/store') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); closeModal('alloc-modal'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

document.getElementById('bulk-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('leave/allocations/bulk') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); closeModal('bulk-modal'); setTimeout(()=>location.reload(),1200); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
