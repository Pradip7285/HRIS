<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Department Management</h1>
    <p class="page-subtitle"><?= count($departments) ?> departments configured</p>
  </div>
  <button onclick="openModal('add-dept-modal')" class="btn-primary btn-md">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    Add Department
  </button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="dept-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Department Name</th>
            <th>Code</th>
            <th>Parent Dept.</th>
            <th>Employees</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($departments as $i => $d): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td class="font-medium"><?= esc($d['name']) ?></td>
              <td><span class="badge badge-blue"><?= esc($d['code'] ?? '—') ?></span></td>
              <td class="text-gray-500"><?= esc($d['parent_name'] ?? '—') ?></td>
              <td>
                <a href="<?= base_url('employees?dept=' . $d['id']) ?>" class="text-blue-600 hover:underline">
                  <?= $d['employee_count'] ?> employees
                </a>
              </td>
              <td><?= $d['is_active'] ? '<span class="badge-green badge">Active</span>' : '<span class="badge-gray badge">Inactive</span>' ?></td>
              <td>
                <div class="flex gap-1">
                  <button onclick="editDept(<?= $d['id'] ?>)" class="btn-secondary btn-sm">Edit</button>
                  <button onclick="confirmDelete('<?= base_url('admin/departments/' . $d['id']) ?>', 'Deactivate department: <?= esc($d['name']) ?>?')"
                          class="btn-danger btn-sm">Delete</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ======== Add Modal ======== -->
<div id="add-dept-modal" class="modal-overlay hidden" x-data>
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="modal-title">Add Department</h3>
      <button onclick="closeModal('add-dept-modal')" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <form id="dept-form">
      <?= csrf_field() ?>
      <input type="hidden" id="dept-id" name="dept_id" value="">
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Department Name</label>
            <input type="text" name="name" id="dept-name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Code</label>
            <input type="text" name="code" id="dept-code" class="form-control" placeholder="e.g. HR" maxlength="20">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Parent Department</label>
          <select name="parent_id" id="dept-parent" class="form-select">
            <option value="">None (Top Level)</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" id="dept-desc" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('add-dept-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md" id="dept-submit-btn">Save Department</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let editingDeptId = null;

// Init DataTable
$(document).ready(function () {
  initDataTable('#dept-table');
});

// Open/close modal helpers
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) {
  document.getElementById(id).classList.add('hidden');
  document.getElementById('dept-form').reset();
  editingDeptId = null;
  document.getElementById('modal-title').textContent = 'Add Department';
}

// Edit
async function editDept(id) {
  editingDeptId = id;
  const data = await api('<?= base_url('admin/departments/edit') ?>/' + id);
  document.getElementById('dept-name').value = data.name || '';
  document.getElementById('dept-code').value = data.code || '';
  document.getElementById('dept-parent').value = data.parent_id || '';
  document.getElementById('dept-desc').value = data.description || '';
  document.getElementById('modal-title').textContent = 'Edit Department';
  openModal('add-dept-modal');
}

// Submit
document.getElementById('dept-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const form = new FormData(this);
  const data = Object.fromEntries(form.entries());
  const url  = editingDeptId
    ? '<?= base_url('admin/departments/update') ?>/' + editingDeptId
    : '<?= base_url('admin/departments/store') ?>';
  try {
    const resp = await fetch(url, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: form,
    });
    const json = await resp.json();
    if (json.status === 'success') {
      toast('success', json.message);
      closeModal('add-dept-modal');
      setTimeout(() => location.reload(), 800);
    } else {
      toast('error', json.message);
    }
  } catch (err) {
    toast('error', 'Something went wrong.');
  }
});
</script>
<?= $this->endSection() ?>
