<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Asset Management</h1>
    <p class="page-subtitle">Track company assets and employee assignments</p>
  </div>
  <button onclick="openCreate()" class="btn-primary btn-md">+ Add Asset</button>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <?php $cards = [['Total Assets',$summary['total'],'blue'],['Available',$summary['available'],'green'],['Assigned',$summary['assigned'],'yellow'],['Under Repair',$summary['under_repair'],'red']]; ?>
  <?php foreach ($cards as [$label,$val,$color]): ?>
  <div class="stat-card border-t-4 border-<?= $color ?>-400 text-center">
    <div class="stat-value text-<?= $color ?>-600"><?= $val ?></div>
    <div class="stat-label"><?= $label ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="assets-table">
      <thead>
        <tr><th>Code</th><th>Asset Name</th><th>Category</th><th>Serial No.</th><th>Location</th><th>Status</th><th>Assigned To</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $statusBadge = ['Available'=>'badge-green','Assigned'=>'badge-yellow','Under Repair'=>'badge-red','Disposed'=>'badge-gray'];
        foreach ($assets as $a): ?>
        <tr>
          <td class="font-mono text-xs text-gray-600"><?= esc($a['asset_code']) ?></td>
          <td>
            <div class="font-medium text-sm"><?= esc($a['name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($a['brand'] ?? '') ?> <?= esc($a['model_number'] ?? '') ?></div>
          </td>
          <td class="text-sm text-gray-500"><?= esc($a['category'] ?? '—') ?></td>
          <td class="font-mono text-xs text-gray-500"><?= esc($a['serial_number'] ?? '—') ?></td>
          <td class="text-sm text-gray-500"><?= esc($a['location'] ?? '—') ?></td>
          <td><span class="badge <?= $statusBadge[$a['status']] ?? 'badge-gray' ?> text-xs"><?= $a['status'] ?></span></td>
          <td class="text-sm">
            <?php if ($a['assigned_to_name']): ?>
              <div class="font-medium text-sm"><?= esc($a['assigned_to_name']) ?></div>
              <div class="text-xs text-gray-400"><?= date('d M Y', strtotime($a['assigned_date'])) ?></div>
            <?php else: ?><span class="text-gray-400">—</span><?php endif; ?>
          </td>
          <td>
            <div class="flex gap-1 flex-wrap">
              <button onclick="editAsset(<?= htmlspecialchars(json_encode($a), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
              <?php if ($a['status'] === 'Available'): ?>
                <button onclick="assignModal(<?= $a['id'] ?>)" class="btn-success btn-sm">Assign</button>
              <?php elseif ($a['status'] === 'Assigned'): ?>
                <button onclick="returnAsset(<?= $a['id'] ?>)" class="btn-warning btn-sm">Return</button>
              <?php endif; ?>
              <button onclick="viewHistory(<?= $a['id'] ?>, '<?= esc($a['name']) ?>')" class="btn-secondary btn-sm">History</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Asset Modal -->
<div id="asset-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="asset-modal-title">Add Asset</h3>
      <button onclick="closeModal('asset-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="asset-form">
      <?= csrf_field() ?>
      <input type="hidden" id="asset-id">
      <div class="modal-body">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Asset Name</label><input type="text" name="name" id="fa-name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Category</label>
            <select name="category" class="form-select">
              <option value="">— Select —</option>
              <?php foreach (['Laptop','Desktop','Mobile','Vehicle','Furniture','Machinery','Tools','Equipment','Other'] as $cat): ?>
              <option><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group"><label class="form-label">Brand</label><input type="text" name="brand" id="fa-brand" class="form-control"></div>
          <div class="form-group"><label class="form-label">Model</label><input type="text" name="model_number" id="fa-model" class="form-control"></div>
          <div class="form-group"><label class="form-label">Serial No.</label><input type="text" name="serial_number" id="fa-serial" class="form-control"></div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group"><label class="form-label">Purchase Date</label><input type="date" name="purchase_date" id="fa-pdate" class="form-control"></div>
          <div class="form-group"><label class="form-label">Purchase Cost (₹)</label><input type="number" name="purchase_cost" id="fa-pcost" class="form-control" step="0.01"></div>
          <div class="form-group"><label class="form-label">Current Value (₹)</label><input type="number" name="current_value" id="fa-cval" class="form-control" step="0.01"></div>
        </div>
        <div class="form-group"><label class="form-label">Location</label><input type="text" name="location" id="fa-loc" class="form-control" placeholder="Office, Site, Warehouse..."></div>
        <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" id="fa-notes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('asset-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" id="asset-submit" class="btn-primary btn-md">Add Asset</button>
      </div>
    </form>
  </div>
</div>

<!-- Assign Modal -->
<div id="assign-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Assign Asset</h3>
      <button onclick="closeModal('assign-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="assign-form">
      <?= csrf_field() ?>
      <input type="hidden" id="assign-asset-id">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Assign Date</label><input type="date" name="assigned_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
          <div class="form-group"><label class="form-label">Condition</label>
            <select name="condition_out" class="form-select">
              <?php foreach (['Excellent','Good','Fair','Poor'] as $c): ?><option><?= $c ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('assign-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Assign</button>
      </div>
    </form>
  </div>
</div>

<!-- Return Modal -->
<div id="return-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Return Asset</h3>
      <button onclick="closeModal('return-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="return-form">
      <?= csrf_field() ?>
      <input type="hidden" id="return-asset-id">
      <div class="modal-body space-y-4">
        <div class="form-group"><label class="form-label">Condition on Return</label>
          <select name="condition_in" class="form-select">
            <?php foreach (['Excellent','Good','Fair','Poor','Damaged'] as $c): ?><option><?= $c ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('return-modal')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-success btn-md">Confirm Return</button>
      </div>
    </form>
  </div>
</div>

<!-- History Modal -->
<div id="history-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="history-title">Asset History</h3>
      <button onclick="closeModal('history-modal')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="modal-body" id="history-body">Loading...</div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#assets-table'); });
let editingAsset = null;

function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

function openCreate() {
  editingAsset = null;
  document.getElementById('asset-modal-title').textContent = 'Add Asset';
  document.getElementById('asset-submit').textContent = 'Add Asset';
  document.getElementById('asset-form').reset();
  document.getElementById('asset-modal').classList.remove('hidden');
}

function editAsset(a) {
  editingAsset = a.id;
  document.getElementById('asset-modal-title').textContent = 'Edit Asset';
  document.getElementById('asset-submit').textContent = 'Save Changes';
  document.getElementById('fa-name').value = a.name || '';
  document.getElementById('fa-brand').value = a.brand || '';
  document.getElementById('fa-model').value = a.model_number || '';
  document.getElementById('fa-serial').value = a.serial_number || '';
  document.getElementById('fa-pdate').value = a.purchase_date || '';
  document.getElementById('fa-pcost').value = a.purchase_cost || '';
  document.getElementById('fa-cval').value = a.current_value || '';
  document.getElementById('fa-loc').value = a.location || '';
  document.getElementById('fa-notes').value = a.notes || '';
  document.getElementById('asset-modal').classList.remove('hidden');
}

document.getElementById('asset-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editingAsset
    ? '<?= base_url('assets/update') ?>/' + editingAsset
    : '<?= base_url('assets/store') ?>';
  const r = await fetch(url, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

function assignModal(id) {
  document.getElementById('assign-asset-id').value = id;
  document.getElementById('assign-modal').classList.remove('hidden');
}

document.getElementById('assign-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const id = document.getElementById('assign-asset-id').value;
  const r = await fetch('<?= base_url('assets/assign') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

function returnAsset(id) {
  document.getElementById('return-asset-id').value = id;
  document.getElementById('return-modal').classList.remove('hidden');
}

document.getElementById('return-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const id = document.getElementById('return-asset-id').value;
  const r = await fetch('<?= base_url('assets/return') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

async function viewHistory(id, name) {
  document.getElementById('history-title').textContent = 'History — ' + name;
  document.getElementById('history-modal').classList.remove('hidden');
  const r = await fetch('<?= base_url('assets/history') ?>/' + id, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  if (!j.history.length) {
    document.getElementById('history-body').innerHTML = '<p class="text-gray-400 text-sm text-center py-6">No assignment history.</p>';
    return;
  }
  let html = '<table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left pb-2">Employee</th><th class="text-left pb-2">Assigned</th><th class="text-left pb-2">Returned</th><th class="text-left pb-2">Status</th></tr></thead><tbody>';
  j.history.forEach(h => {
    html += `<tr class="border-b border-gray-100 hover:bg-gray-50"><td class="py-2">${h.employee_name} <span class="text-xs text-gray-400">${h.employee_code}</span></td><td>${h.assigned_date}</td><td>${h.return_date||'—'}</td><td><span class="badge ${h.status==='Active'?'badge-green':'badge-gray'} text-xs">${h.status}</span></td></tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('history-body').innerHTML = html;
}
</script>
<?= $this->endSection() ?>
