<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">User Management</h1>
    <p class="page-subtitle">Manage system users and their roles</p>
  </div>
  <button onclick="openCreate()" class="btn-primary btn-md">+ Add User</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="users-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Employee</th>
            <th>Roles</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $i => $u): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
            <td>
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                  <?= strtoupper(substr($u['full_name'] ?? $u['name'] ?? 'U', 0, 1)) ?>
                </div>
                <span class="font-medium text-sm"><?= esc($u['full_name'] ?? $u['name']) ?></span>
              </div>
            </td>
            <td class="font-mono text-xs text-gray-600"><?= esc($u['username'] ?? '—') ?></td>
            <td class="text-sm text-gray-600"><?= esc($u['email']) ?></td>
            <td class="text-sm text-gray-500"><?= esc($u['employee_name'] ?? '—') ?></td>
            <td>
              <?php if ($u['role_names']): ?>
                <?php foreach (explode(', ', $u['role_names']) as $role): ?>
                  <span class="badge badge-blue text-xs"><?= esc($role) ?></span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="text-gray-400 text-xs">No role</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($u['is_active']): ?>
                <span class="badge badge-green">Active</span>
              <?php else: ?>
                <span class="badge badge-red">Inactive</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="flex gap-1">
                <?php $safe = ['id'=>$u['id'],'full_name'=>$u['full_name'],'username'=>$u['username'],'email'=>$u['email'],'is_active'=>$u['is_active'],'role_id'=>$u['role_id']]; ?>
                <button onclick="editUser(<?= htmlspecialchars(json_encode($safe), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
                <?php if ($u['id'] != session()->get('user_id')): ?>
                <button onclick="toggleUser(<?= $u['id'] ?>, <?= $u['is_active'] ?>)" class="<?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?> btn-sm">
                  <?= $u['is_active'] ? 'Disable' : 'Enable' ?>
                </button>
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

<!-- Create / Edit Modal -->
<div id="user-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="modal-title">Add User</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form id="user-form">
      <?= csrf_field() ?>
      <input type="hidden" id="user-id" name="_user_id">
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Full Name</label>
            <input type="text" name="name" id="f-name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label required">Username</label>
            <input type="text" name="username" id="f-username" class="form-control" required autocomplete="off">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label required">Email</label>
          <input type="email" name="email" id="f-email" class="form-control" required autocomplete="off">
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label" id="pw-label">Password <span class="text-red-500" id="pw-required">*</span></label>
            <input type="password" name="password" id="f-password" class="form-control" autocomplete="new-password">
            <p class="text-xs text-gray-400 mt-1" id="pw-hint"></p>
          </div>
          <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role_id" id="f-role" class="form-select">
              <option value="">— No Role —</option>
              <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group" id="status-group" style="display:none">
          <label class="form-label">Status</label>
          <select name="is_active" id="f-active" class="form-select">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md" id="submit-btn">Create User</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#users-table'); });

let editingId = null;

function openCreate() {
  editingId = null;
  document.getElementById('modal-title').textContent = 'Add User';
  document.getElementById('submit-btn').textContent = 'Create User';
  document.getElementById('user-form').reset();
  document.getElementById('user-id').value = '';
  document.getElementById('pw-required').style.display = '';
  document.getElementById('pw-hint').textContent = '';
  document.getElementById('status-group').style.display = 'none';
  document.getElementById('user-modal').classList.remove('hidden');
}

function editUser(u) {
  editingId = u.id;
  document.getElementById('modal-title').textContent = 'Edit User';
  document.getElementById('submit-btn').textContent = 'Save Changes';
  document.getElementById('user-id').value = u.id;
  document.getElementById('f-name').value = u.full_name || u.name || '';
  document.getElementById('f-username').value = u.username || '';
  document.getElementById('f-email').value = u.email || '';
  document.getElementById('f-password').value = '';
  document.getElementById('f-active').value = u.is_active;
  document.getElementById('f-role').value = u.role_id || '';
  document.getElementById('pw-required').style.display = 'none';
  document.getElementById('pw-hint').textContent = 'Leave blank to keep existing password';
  document.getElementById('status-group').style.display = '';
  document.getElementById('user-modal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('user-modal').classList.add('hidden');
}

document.getElementById('user-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  const isEdit = !!editingId;
  const url = isEdit
    ? '<?= base_url('admin/users/update') ?>/' + editingId
    : '<?= base_url('admin/users/store') ?>';
  const r = await fetch(url, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body: fd});
  const j = await r.json();
  if (j.status === 'success') {
    toast('success', j.message);
    setTimeout(() => location.reload(), 800);
  } else {
    toast('error', j.message);
  }
});

async function toggleUser(id, isActive) {
  const action = isActive ? 'disable' : 're-enable';
  const result = await Swal.fire({
    title: (isActive ? 'Disable' : 'Enable') + ' User?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, ' + action
  });
  if (!result.isConfirmed) return;
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  fd.append('is_active', isActive ? 0 : 1);
  const r = await fetch('<?= base_url('admin/users/update') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status === 'success') { toast('success', j.message); setTimeout(() => location.reload(), 800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
