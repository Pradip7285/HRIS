<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Document Types</h1>
    <p class="page-subtitle">Configure document categories required from employees</p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('hr/documents') ?>" class="btn-secondary btn-md">← Back</a>
    <button onclick="openModal()" class="btn-primary btn-md">+ Add Type</button>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="types-table">
      <thead>
        <tr><th>#</th><th>Name</th><th>Mandatory</th><th>Documents</th><th>Status</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($types as $i => $t): ?>
        <tr>
          <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
          <td class="font-medium text-sm"><?= esc($t['name']) ?></td>
          <td><?= $t['is_mandatory'] ? '<span class="badge badge-red text-xs">Mandatory</span>' : '<span class="badge badge-gray text-xs">Optional</span>' ?></td>
          <td class="text-sm text-gray-600"><?= $t['doc_count'] ?> docs</td>
          <td><?= $t['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Inactive</span>' ?></td>
          <td>
            <div class="flex gap-1">
              <button onclick="editType(<?= htmlspecialchars(json_encode(['id'=>$t['id'],'name'=>$t['name'],'is_mandatory'=>$t['is_mandatory']]), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
              <?php if ($t['doc_count'] == 0): ?>
              <button onclick="deleteType(<?= $t['id'] ?>)" class="btn-danger btn-sm">Delete</button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="type-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title" id="modal-title">Add Document Type</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="type-form">
      <?= csrf_field() ?>
      <input type="hidden" id="type-id">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Type Name</label>
          <input type="text" name="name" id="f-name" class="form-control" required placeholder="e.g. Aadhaar Card, PAN Card">
        </div>
        <div class="form-group">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_mandatory" id="f-mandatory" class="rounded text-blue-600">
            <span class="text-sm font-medium text-gray-700">Mandatory for all employees</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" id="submit-btn" class="btn-primary btn-md">Add Type</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#types-table'); });
let editId = null;

function openModal() {
  editId = null;
  document.getElementById('modal-title').textContent = 'Add Document Type';
  document.getElementById('submit-btn').textContent = 'Add Type';
  document.getElementById('type-form').reset();
  document.getElementById('type-modal').classList.remove('hidden');
}

function editType(t) {
  editId = t.id;
  document.getElementById('modal-title').textContent = 'Edit Document Type';
  document.getElementById('submit-btn').textContent = 'Save';
  document.getElementById('f-name').value = t.name;
  document.getElementById('f-mandatory').checked = !!t.is_mandatory;
  document.getElementById('type-modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('type-modal').classList.add('hidden'); }

document.getElementById('type-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editId
    ? '<?= base_url('hr/document-types/update') ?>/' + editId
    : '<?= base_url('hr/document-types/store') ?>';
  const r = await fetch(url, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

async function deleteType(id) {
  const res = await Swal.fire({title:'Delete type?',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626'});
  if (!res.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('hr/document-types/delete') ?>/' + id, {method:'DELETE',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}
</script>
<?= $this->endSection() ?>
