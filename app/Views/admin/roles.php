<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Roles & Permissions</h1>
    <p class="page-subtitle">Define roles and assign module permissions</p>
  </div>
  <button onclick="document.getElementById('role-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Role</button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Roles List -->
  <div class="lg:col-span-1">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Roles</h3></div>
      <div class="divide-y divide-gray-100 dark:divide-gray-700" id="roles-list">
        <?php foreach ($roles as $role): ?>
        <div class="p-4 cursor-pointer hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors"
             onclick="selectRole(<?= $role['id'] ?>, '<?= esc($role['name']) ?>')"
             id="role-row-<?= $role['id'] ?>">
          <div class="flex items-center justify-between">
            <div>
              <p class="font-medium text-sm text-gray-800 dark:text-white"><?= esc($role['name']) ?></p>
              <?php if ($role['description']): ?>
              <p class="text-xs text-gray-400 mt-0.5"><?= esc($role['description']) ?></p>
              <?php endif; ?>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs text-gray-400"><?= $role['user_count'] ?> users</span>
              <?php if ($role['user_count'] == 0): ?>
              <button onclick="deleteRole(event, <?= $role['id'] ?>)" class="text-red-400 hover:text-red-600 p-1">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($roles)): ?>
        <div class="p-6 text-center text-gray-400 text-sm">No roles created yet.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Permissions Panel -->
  <div class="lg:col-span-2">
    <div class="card" id="permissions-panel">
      <div class="card-header">
        <h3 class="card-title" id="perm-role-name">Select a role to manage permissions</h3>
        <button id="save-perms-btn" onclick="savePermissions()" class="btn-primary btn-sm hidden">Save Permissions</button>
      </div>
      <div class="card-body" id="perm-body">
        <div class="text-center py-12 text-gray-400">
          <svg class="h-12 w-12 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          <p>Click a role to view and edit its permissions</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Create Role Modal -->
<div id="role-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">New Role</h3>
      <button onclick="document.getElementById('role-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form id="role-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Role Name</label>
          <input type="text" name="name" class="form-control" required placeholder="e.g. HR Manager">
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <input type="text" name="description" class="form-control" placeholder="Brief description">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('role-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Create Role</button>
      </div>
    </form>
  </div>
</div>

<?php
// Build permission tree grouped by module
$permsByModule = [];
foreach ($permissions as $p) {
    $permsByModule[$p['module']][] = $p;
}
$permJson = json_encode($permsByModule, JSON_HEX_TAG);
?>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const permsByModule = <?= $permJson ?>;
let activeRoleId = null;
let checkedPerms = new Set();

async function selectRole(id, name) {
  // Highlight selected row
  document.querySelectorAll('[id^="role-row-"]').forEach(el => el.classList.remove('bg-blue-50','dark:bg-blue-900/20','border-l-4','border-blue-500'));
  const row = document.getElementById('role-row-' + id);
  if (row) row.classList.add('bg-blue-50','border-l-4','border-blue-500');

  activeRoleId = id;
  document.getElementById('perm-role-name').textContent = name + ' — Permissions';
  document.getElementById('save-perms-btn').classList.remove('hidden');

  // Fetch current permissions
  const r = await fetch('<?= base_url('admin/roles/permissions') ?>/' + id, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  checkedPerms = new Set(j.permissions.map(Number));
  renderPermissions();
}

function renderPermissions() {
  let html = '<div class="space-y-6">';
  for (const [module, perms] of Object.entries(permsByModule)) {
    html += `<div>
      <div class="flex items-center gap-2 mb-3">
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide">${module}</h4>
        <button type="button" onclick="toggleModule('${module}')" class="text-xs text-blue-500 hover:underline">Toggle all</button>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">`;
    for (const p of perms) {
      const checked = checkedPerms.has(p.id) ? 'checked' : '';
      html += `<label class="flex items-center gap-2 p-2 rounded-lg border border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-blue-50 dark:hover:bg-blue-900/20 text-sm" data-module="${module}">
        <input type="checkbox" class="rounded text-blue-600 perm-cb" value="${p.id}" ${checked} onchange="onPermChange(this)">
        <span class="text-gray-700 dark:text-gray-300">${p.name}</span>
      </label>`;
    }
    html += '</div></div>';
  }
  html += '</div>';
  document.getElementById('perm-body').innerHTML = html;
}

function onPermChange(cb) {
  if (cb.checked) checkedPerms.add(Number(cb.value));
  else checkedPerms.delete(Number(cb.value));
}

function toggleModule(module) {
  const cbs = document.querySelectorAll(`[data-module="${module}"] .perm-cb`);
  const allChecked = [...cbs].every(cb => cb.checked);
  cbs.forEach(cb => {
    cb.checked = !allChecked;
    if (cb.checked) checkedPerms.add(Number(cb.value));
    else checkedPerms.delete(Number(cb.value));
  });
}

async function savePermissions() {
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  checkedPerms.forEach(pid => fd.append('permission_ids[]', pid));
  const r = await fetch('<?= base_url('admin/roles/permissions') ?>/' + activeRoleId, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status === 'success') toast('success', j.message);
  else toast('error', j.message);
}

document.getElementById('role-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  const r = await fetch('<?= base_url('admin/roles/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status === 'success') {
    toast('success', j.message);
    setTimeout(() => location.reload(), 800);
  } else toast('error', j.message);
});

async function deleteRole(e, id) {
  e.stopPropagation();
  const result = await Swal.fire({title:'Delete Role?',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626',confirmButtonText:'Delete'});
  if (!result.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('admin/roles') ?>/' + id, {method:'DELETE',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status === 'success') { toast('success', j.message); setTimeout(() => location.reload(), 800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
