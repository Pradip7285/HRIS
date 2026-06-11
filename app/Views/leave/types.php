<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Types</h1>
    <p class="page-subtitle">Configure leave categories for your organisation</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    Add Leave Type
  </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <?php foreach ($leave_types as $lt): ?>
    <div class="card p-4 border-l-4" style="border-left-color:<?= esc($lt['color']) ?>">
      <div class="flex items-center justify-between mb-2">
        <span class="text-lg font-bold" style="color:<?= esc($lt['color']) ?>"><?= esc($lt['code']) ?></span>
        <span class="badge <?= $lt['is_active'] ? 'badge-green' : 'badge-gray' ?>"><?= $lt['is_active'] ? 'Active' : 'Inactive' ?></span>
      </div>
      <h3 class="font-semibold text-gray-800 dark:text-white"><?= esc($lt['name']) ?></h3>
      <p class="text-sm text-gray-500 mt-1"><?= $lt['days_per_year'] ?> days/year &bull; <?= $lt['is_paid'] ? 'Paid' : 'Unpaid' ?></p>
      <p class="text-xs text-gray-400"><?= $lt['gender_applicable'] ?> &bull; <?= $lt['is_carry_forward'] ? 'Carry forward up to '.$lt['max_carry_forward'].'d' : 'No carry forward' ?></p>
      <div class="mt-3 flex gap-2">
        <button onclick="editType(<?= $lt['id'] ?>, <?= htmlspecialchars(json_encode($lt), ENT_QUOTES) ?>)" class="btn-secondary btn-sm flex-1">Edit</button>
        <button onclick="confirmDelete('<?= base_url('leave/types/delete/'.$lt['id']) ?>','Deactivate <?= esc($lt['name']) ?>?')" class="btn-danger btn-sm">Del</button>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($leave_types)): ?>
    <div class="col-span-4 card p-8 text-center text-gray-400">No leave types configured yet.</div>
  <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div id="lt-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="lt-modal-title">Add Leave Type</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form id="lt-form">
      <?= csrf_field() ?>
      <input type="hidden" id="lt-id" name="lt_id" value="">
      <div class="modal-body space-y-4">
        <div class="form-row cols-3">
          <div class="form-group col-span-2">
            <label class="form-label required">Leave Type Name</label>
            <input type="text" name="name" id="lt-name" class="form-control" required placeholder="e.g. Annual Leave">
          </div>
          <div class="form-group">
            <label class="form-label required">Code</label>
            <input type="text" name="code" id="lt-code" class="form-control" required maxlength="10" placeholder="AL">
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Days Per Year</label>
            <input type="number" name="days_per_year" id="lt-days" class="form-control" value="0" min="0" max="365">
          </div>
          <div class="form-group">
            <label class="form-label">Gender Applicable</label>
            <select name="gender_applicable" id="lt-gender" class="form-select">
              <option value="All">All</option>
              <option value="Male">Male Only</option>
              <option value="Female">Female Only</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Color</label>
            <input type="color" name="color" id="lt-color" class="form-control h-10" value="#3b82f6">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Min Notice Days</label>
            <input type="number" name="min_notice_days" id="lt-notice" class="form-control" value="0" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Max Carry Forward Days</label>
            <input type="number" name="max_carry_forward" id="lt-carry-days" class="form-control" value="0" min="0">
          </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_paid" id="lt-paid" value="1" class="rounded text-blue-600"> <span class="text-sm">Paid Leave</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_carry_forward" id="lt-cf" value="1" class="rounded text-blue-600"> <span class="text-sm">Carry Forward</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="requires_document" id="lt-doc" value="1" class="rounded text-blue-600"> <span class="text-sm">Requires Doc</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" id="lt-active" value="1" class="rounded text-blue-600" checked> <span class="text-sm">Active</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" id="lt-submit" class="btn-primary btn-md">Save Leave Type</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingId = null;
function openModal() { document.getElementById('lt-modal').classList.remove('hidden'); }
function closeModal() { document.getElementById('lt-modal').classList.add('hidden'); document.getElementById('lt-form').reset(); editingId=null; document.getElementById('lt-modal-title').textContent='Add Leave Type'; document.getElementById('lt-active').checked=true; }
function editType(id, data) {
  editingId = id;
  document.getElementById('lt-modal-title').textContent = 'Edit Leave Type';
  document.getElementById('lt-name').value = data.name;
  document.getElementById('lt-code').value = data.code;
  document.getElementById('lt-days').value = data.days_per_year;
  document.getElementById('lt-gender').value = data.gender_applicable;
  document.getElementById('lt-color').value = data.color || '#3b82f6';
  document.getElementById('lt-notice').value = data.min_notice_days;
  document.getElementById('lt-carry-days').value = data.max_carry_forward;
  document.getElementById('lt-paid').checked = data.is_paid == 1;
  document.getElementById('lt-cf').checked = data.is_carry_forward == 1;
  document.getElementById('lt-doc').checked = data.requires_document == 1;
  document.getElementById('lt-active').checked = data.is_active == 1;
  openModal();
}
document.getElementById('lt-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const form = new FormData(this);
  if (!document.getElementById('lt-paid').checked) form.set('is_paid', 0);
  if (!document.getElementById('lt-cf').checked) form.set('is_carry_forward', 0);
  if (!document.getElementById('lt-doc').checked) form.set('requires_document', 0);
  if (!document.getElementById('lt-active').checked) form.set('is_active', 0);
  const url = editingId ? '<?= base_url('leave/types/update') ?>/' + editingId : '<?= base_url('leave/types/store') ?>';
  const r = await fetch(url, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status === 'success') { toast('success', j.message); closeModal(); setTimeout(()=>location.reload(), 800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
