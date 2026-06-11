<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
  <div><h1 class="page-title">Grade Management</h1><p class="page-subtitle"><?= count($grades) ?> grades configured</p></div>
  <button onclick="openModal()" class="btn-primary btn-md">Add Grade</button>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="grades-table">
        <thead><tr><th>#</th><th>Grade Name</th><th>Code</th><th>Min Salary</th><th>Max Salary</th><th>Employees</th><th>Status</th><th class="no-sort">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($grades as $i => $g): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td class="font-medium"><?= esc($g['name']) ?></td>
            <td><span class="badge badge-blue"><?= esc($g['code'] ?? '—') ?></span></td>
            <td>₹<?= number_format($g['min_salary'],0) ?></td>
            <td>₹<?= number_format($g['max_salary'],0) ?></td>
            <td><?= $g['employee_count'] ?></td>
            <td><?= $g['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Inactive</span>' ?></td>
            <td><button onclick="editGrade(<?= htmlspecialchars(json_encode($g),ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div id="grade-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header"><h3 class="modal-title" id="grade-title">Add Grade</h3><button onclick="document.getElementById('grade-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form id="grade-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2"><div class="form-group"><label class="form-label required">Name</label><input type="text" name="name" id="g-name" class="form-control" required></div><div class="form-group"><label class="form-label">Code</label><input type="text" name="code" id="g-code" class="form-control" maxlength="10"></div></div>
        <div class="form-row cols-2"><div class="form-group"><label class="form-label">Min Salary ₹</label><input type="number" name="min_salary" id="g-min" class="form-control" min="0"></div><div class="form-group"><label class="form-label">Max Salary ₹</label><input type="number" name="max_salary" id="g-max" class="form-control" min="0"></div></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" id="g-desc" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('grade-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Save</button></div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingGradeId = null;
$(document).ready(function(){ initDataTable('#grades-table'); });
function openModal(){ editingGradeId=null; document.getElementById('grade-title').textContent='Add Grade'; document.getElementById('grade-form').reset(); document.getElementById('grade-modal').classList.remove('hidden'); }
function editGrade(g){ editingGradeId=g.id; document.getElementById('grade-title').textContent='Edit Grade'; document.getElementById('g-name').value=g.name; document.getElementById('g-code').value=g.code||''; document.getElementById('g-min').value=g.min_salary||0; document.getElementById('g-max').value=g.max_salary||0; document.getElementById('g-desc').value=g.description||''; document.getElementById('grade-modal').classList.remove('hidden'); }
document.getElementById('grade-form').addEventListener('submit', async function(e){ e.preventDefault(); const url=editingGradeId?'<?= base_url('admin/grades/update') ?>/'+editingGradeId:'<?= base_url('admin/grades/store') ?>'; const r=await fetch(url,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)}); const j=await r.json(); if(j.status==='success'){toast('success',j.message);document.getElementById('grade-modal').classList.add('hidden');setTimeout(()=>location.reload(),800);}else toast('error',j.message); });
</script>
<?= $this->endSection() ?>
