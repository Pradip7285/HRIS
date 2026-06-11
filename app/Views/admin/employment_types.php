<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
  <div><h1 class="page-title">Employment Types</h1><p class="page-subtitle">Configure employment type categories</p></div>
  <button onclick="openModal()" class="btn-primary btn-md">Add Type</button>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="et-table">
        <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Employees</th><th>Status</th><th class="no-sort">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($types as $i => $t): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td class="font-medium"><?= esc($t['name']) ?></td>
            <td><span class="badge badge-blue"><?= esc($t['code'] ?? '—') ?></span></td>
            <td><?= $t['employee_count'] ?></td>
            <td><?= $t['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Inactive</span>' ?></td>
            <td><button onclick="editType(<?= htmlspecialchars(json_encode($t),ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div id="et-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header"><h3 class="modal-title" id="et-title">Add Employment Type</h3><button onclick="document.getElementById('et-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form id="et-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2"><div class="form-group"><label class="form-label required">Name</label><input type="text" name="name" id="et-name" class="form-control" required placeholder="e.g. Full Time"></div><div class="form-group"><label class="form-label">Code</label><input type="text" name="code" id="et-code" class="form-control" maxlength="10" placeholder="FT"></div></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" id="et-desc" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('et-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Save</button></div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingEtId = null;
$(document).ready(function(){ initDataTable('#et-table'); });
function openModal(){ editingEtId=null; document.getElementById('et-title').textContent='Add Employment Type'; document.getElementById('et-form').reset(); document.getElementById('et-modal').classList.remove('hidden'); }
function editType(t){ editingEtId=t.id; document.getElementById('et-title').textContent='Edit Employment Type'; document.getElementById('et-name').value=t.name; document.getElementById('et-code').value=t.code||''; document.getElementById('et-desc').value=t.description||''; document.getElementById('et-modal').classList.remove('hidden'); }
document.getElementById('et-form').addEventListener('submit', async function(e){ e.preventDefault(); const url=editingEtId?'<?= base_url('admin/employment-types/update') ?>/'+editingEtId:'<?= base_url('admin/employment-types/store') ?>'; const r=await fetch(url,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)}); const j=await r.json(); if(j.status==='success'){toast('success',j.message);document.getElementById('et-modal').classList.add('hidden');setTimeout(()=>location.reload(),800);}else toast('error',j.message); });
</script>
<?= $this->endSection() ?>
