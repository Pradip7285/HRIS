<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">KPI Library</h1>
    <p class="page-subtitle">Define key performance indicators for appraisals</p>
  </div>
  <button onclick="openCreate()" class="btn-primary btn-md">+ Add KPI</button>
</div>

<!-- Dept Filter -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex gap-3 items-center">
      <label class="text-sm text-gray-500">Filter by Department:</label>
      <select name="dept_id" class="form-select text-sm w-48" onchange="this.form.submit()">
        <option value="">All Departments</option>
        <?php foreach ($depts as $d): ?>
          <option value="<?= $d['id'] ?>" <?= $dept_filter == $d['id'] ? 'selected' : '' ?>><?= esc($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="kpi-table">
        <thead>
          <tr>
            <th>#</th>
            <th>KPI Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Weightage</th>
            <th>Unit</th>
            <th>Target</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($kpis as $i => $k): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td>
              <div class="font-medium text-sm"><?= esc($k['name']) ?></div>
              <?php if ($k['description']): ?><div class="text-xs text-gray-400 truncate max-w-xs"><?= esc($k['description']) ?></div><?php endif; ?>
            </td>
            <td class="text-sm text-gray-500"><?= esc($k['dept_name'] ?? 'All') ?></td>
            <td class="text-sm text-gray-500"><?= esc($k['designation_name'] ?? 'All') ?></td>
            <td class="text-center font-semibold"><?= number_format($k['weightage'], 1) ?>%</td>
            <td class="text-sm text-gray-500"><?= esc($k['measurement_unit'] ?: '—') ?></td>
            <td class="text-sm"><?= esc($k['target_value'] ?: '—') ?></td>
            <td>
              <span class="badge <?= $k['is_active'] ? 'badge-green' : 'badge-gray' ?>"><?= $k['is_active'] ? 'Active' : 'Inactive' ?></span>
            </td>
            <td>
              <div class="flex gap-1">
                <button onclick="editKpi(<?= htmlspecialchars(json_encode($k), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
                <button onclick="deleteKpi(<?= $k['id'] ?>)" class="btn-danger btn-sm">Del</button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Create/Edit Modal -->
<div id="kpi-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title" id="kpi-modal-title">Add KPI</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="kpi-form">
      <?= csrf_field() ?>
      <input type="hidden" id="kpi-id">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">KPI Name</label>
          <input type="text" name="name" id="k-name" class="form-control" required placeholder="e.g. Safety Compliance Rate">
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" id="k-desc" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Department</label>
            <select name="department_id" id="k-dept" class="form-select">
              <option value="">All Departments</option>
              <?php foreach ($depts as $d): ?>
                <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Designation</label>
            <select name="designation_id" id="k-desig" class="form-select">
              <option value="">All Designations</option>
              <?php foreach ($designations as $dg): ?>
                <option value="<?= $dg['id'] ?>"><?= esc($dg['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Weightage (%)</label>
            <input type="number" name="weightage" id="k-weight" class="form-control" step="0.01" min="0" max="100" value="0">
          </div>
          <div class="form-group">
            <label class="form-label">Unit of Measure</label>
            <input type="text" name="measurement_unit" id="k-unit" class="form-control" placeholder="%, Count, Score...">
          </div>
          <div class="form-group">
            <label class="form-label">Target Value</label>
            <input type="text" name="target_value" id="k-target" class="form-control" placeholder="e.g. 95%">
          </div>
        </div>
        <div class="form-group" id="k-status-grp" style="display:none">
          <label class="form-label">Status</label>
          <select name="is_active" id="k-active" class="form-select">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" id="kpi-submit" class="btn-primary btn-md">Save KPI</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#kpi-table'); });

let editId = null;

function openCreate() {
  editId = null;
  document.getElementById('kpi-modal-title').textContent = 'Add KPI';
  document.getElementById('kpi-form').reset();
  document.getElementById('kpi-id').value = '';
  document.getElementById('k-status-grp').style.display = 'none';
  document.getElementById('kpi-modal').classList.remove('hidden');
}

function editKpi(k) {
  editId = k.id;
  document.getElementById('kpi-modal-title').textContent = 'Edit KPI';
  document.getElementById('kpi-id').value = k.id;
  document.getElementById('k-name').value = k.name;
  document.getElementById('k-desc').value = k.description || '';
  document.getElementById('k-dept').value = k.department_id || '';
  document.getElementById('k-desig').value = k.designation_id || '';
  document.getElementById('k-weight').value = k.weightage || 0;
  document.getElementById('k-unit').value = k.measurement_unit || '';
  document.getElementById('k-target').value = k.target_value || '';
  document.getElementById('k-active').value = k.is_active;
  document.getElementById('k-status-grp').style.display = '';
  document.getElementById('kpi-modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('kpi-modal').classList.add('hidden'); }

document.getElementById('kpi-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editId
    ? '<?= base_url('performance/kpis/update') ?>/' + editId
    : '<?= base_url('performance/kpis/store') ?>';
  const r = await fetch(url, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

async function deleteKpi(id) {
  const result = await Swal.fire({title:'Delete KPI?',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626'});
  if (!result.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('performance/kpis') ?>/' + id, {method:'DELETE',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
