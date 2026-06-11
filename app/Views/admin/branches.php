<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Branch Management</h1>
    <p class="page-subtitle"><?= count($branches) ?> branches configured</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">Add Branch</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach ($branches as $b): ?>
    <div class="card p-5 <?= $b['is_active'] ? '' : 'opacity-60' ?>">
      <div class="flex items-start justify-between mb-3">
        <div class="flex-1">
          <h3 class="font-bold text-gray-800 dark:text-white"><?= esc($b['name']) ?></h3>
          <span class="badge badge-blue text-xs mt-1"><?= esc($b['code'] ?? '—') ?></span>
        </div>
        <span class="badge <?= $b['is_active'] ? 'badge-green' : 'badge-gray' ?>"><?= $b['is_active'] ? 'Active' : 'Inactive' ?></span>
      </div>
      <?php if ($b['address']): ?>
        <p class="text-sm text-gray-500 mb-1">📍 <?= esc(($b['address'] ? $b['address'].',' : '') . ' ' . ($b['city'] ?? '') . ' ' . ($b['state'] ?? '')) ?></p>
      <?php endif; ?>
      <?php if ($b['phone']): ?><p class="text-sm text-gray-500">📞 <?= esc($b['phone']) ?></p><?php endif; ?>
      <?php if ($b['email']): ?><p class="text-sm text-gray-500">✉ <?= esc($b['email']) ?></p><?php endif; ?>
      <div class="mt-4 flex items-center justify-between">
        <a href="<?= base_url('employees?branch='.$b['id']) ?>" class="text-blue-600 text-sm hover:underline"><?= $b['employee_count'] ?> employees</a>
        <button onclick="editBranch(<?= htmlspecialchars(json_encode($b), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($branches)): ?>
    <div class="col-span-3 card p-8 text-center text-gray-400">No branches configured yet.</div>
  <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div id="branch-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title" id="branch-title">Add Branch</h3>
      <button onclick="document.getElementById('branch-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="branch-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Branch Name</label><input type="text" name="name" id="b-name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Code</label><input type="text" name="code" id="b-code" class="form-control" maxlength="10"></div>
        </div>
        <div class="form-group"><label class="form-label">Address</label><input type="text" name="address" id="b-addr" class="form-control"></div>
        <div class="form-row cols-3">
          <div class="form-group"><label class="form-label">City</label><input type="text" name="city" id="b-city" class="form-control"></div>
          <div class="form-group"><label class="form-label">State</label><input type="text" name="state" id="b-state" class="form-control"></div>
          <div class="form-group"><label class="form-label">Country</label><input type="text" name="country" id="b-country" class="form-control" value="India"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" id="b-phone" class="form-control"></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="b-email" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('branch-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Branch</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingBranchId = null;
function openModal() { editingBranchId=null; document.getElementById('branch-title').textContent='Add Branch'; document.getElementById('branch-form').reset(); document.getElementById('b-country').value='India'; document.getElementById('branch-modal').classList.remove('hidden'); }
function editBranch(b) {
  editingBranchId = b.id;
  document.getElementById('branch-title').textContent = 'Edit Branch';
  ['name','code','address','city','state','country','phone','email'].forEach(f => document.getElementById('b-'+f).value = b[f] || '');
  if (!b.country) document.getElementById('b-country').value = 'India';
  document.getElementById('branch-modal').classList.remove('hidden');
}
document.getElementById('branch-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editingBranchId ? '<?= base_url('admin/branches/update') ?>/' + editingBranchId : '<?= base_url('admin/branches/store') ?>';
  const r = await fetch(url, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('branch-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
