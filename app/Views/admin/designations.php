<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Designation Management</h1>
    <p class="page-subtitle"><?= count($designations) ?> designations configured</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    Add Designation
  </button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="desig-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Designation</th>
            <th>Code</th>
            <th>Department</th>
            <th>Employees</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($designations as $i => $d): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td class="font-medium"><?= esc($d['name']) ?></td>
              <td><span class="badge badge-blue"><?= esc($d['code'] ?? '—') ?></span></td>
              <td class="text-gray-500"><?= esc($d['dept_name'] ?? '—') ?></td>
              <td>
                <a href="<?= base_url('employees?designation='.$d['id']) ?>" class="text-blue-600 hover:underline text-sm">
                  <?= $d['employee_count'] ?> employees
                </a>
              </td>
              <td><?= $d['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Inactive</span>' ?></td>
              <td>
                <div class="flex gap-1">
                  <button onclick="editDesig(<?= $d['id'] ?>, <?= htmlspecialchars(json_encode($d), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
                  <button onclick="confirmDelete('<?= base_url('admin/designations/'.$d['id']) ?>','Deactivate: <?= esc($d['name']) ?>?')" class="btn-danger btn-sm">Del</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="desig-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="desig-modal-title">Add Designation</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form id="desig-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Designation Name</label>
            <input type="text" name="name" id="d-name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Code</label>
            <input type="text" name="code" id="d-code" class="form-control" maxlength="20" placeholder="e.g. MGR">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Department</label>
            <select name="department_id" id="d-dept" class="form-select">
              <option value="">Select Department</option>
              <?php foreach ($departments as $dept): ?>
                <option value="<?= $dept['id'] ?>"><?= esc($dept['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="is_active" id="d-active" class="form-select">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" id="d-desc" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Designation</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingId = null;
$(document).ready(function(){ initDataTable('#desig-table'); });

function openModal() { editingId = null; document.getElementById('desig-modal-title').textContent='Add Designation'; document.getElementById('desig-form').reset(); document.getElementById('desig-modal').classList.remove('hidden'); }
function closeModal() { document.getElementById('desig-modal').classList.add('hidden'); editingId = null; }

function editDesig(id, data) {
  editingId = id;
  document.getElementById('desig-modal-title').textContent = 'Edit Designation';
  document.getElementById('d-name').value  = data.name || '';
  document.getElementById('d-code').value  = data.code || '';
  document.getElementById('d-dept').value  = data.department_id || '';
  document.getElementById('d-desc').value  = data.description || '';
  document.getElementById('d-active').value = data.is_active;
  document.getElementById('desig-modal').classList.remove('hidden');
}

document.getElementById('desig-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editingId ? '<?= base_url('admin/designations/update') ?>/' + editingId : '<?= base_url('admin/designations/store') ?>';
  const r = await fetch(url, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); closeModal(); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
