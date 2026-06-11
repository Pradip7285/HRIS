<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Training Programs</h1>
    <p class="page-subtitle">Programme catalogue for your organisation</p>
  </div>
  <button onclick="openCreate()" class="btn-primary btn-md">+ Add Program</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="progs-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Program Name</th>
          <th>Code</th>
          <th>Category</th>
          <th>Type</th>
          <th>Duration</th>
          <th>Mandatory</th>
          <th>Schedules</th>
          <th>Status</th>
          <th class="no-sort">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $typeBadge = ['Internal'=>'badge-blue','External'=>'badge-purple','Online'=>'badge-indigo'];
        foreach ($programs as $i => $p): ?>
        <tr>
          <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
          <td>
            <div class="font-medium text-sm"><?= esc($p['name']) ?></div>
            <?php if ($p['description']): ?><div class="text-xs text-gray-400 truncate max-w-xs"><?= esc($p['description']) ?></div><?php endif; ?>
          </td>
          <td class="font-mono text-xs text-gray-500"><?= esc($p['code'] ?: '—') ?></td>
          <td class="text-sm text-gray-500"><?= esc($p['category'] ?: '—') ?></td>
          <td><span class="badge <?= $typeBadge[$p['training_type']] ?? 'badge-gray' ?>"><?= $p['training_type'] ?></span></td>
          <td class="text-sm"><?= number_format($p['duration_hours'], 1) ?> hrs</td>
          <td class="text-center"><?= $p['is_mandatory'] ? '<span class="text-red-500 font-semibold text-xs">Yes</span>' : '<span class="text-gray-400 text-xs">No</span>' ?></td>
          <td class="text-center text-blue-600 font-semibold"><?= $p['schedule_count'] ?></td>
          <td><span class="badge <?= $p['is_active'] ? 'badge-green' : 'badge-gray' ?>"><?= $p['is_active'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <button onclick="editProgram(<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create/Edit Modal -->
<div id="prog-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title" id="prog-title">Add Training Program</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="prog-form">
      <?= csrf_field() ?>
      <input type="hidden" id="prog-id" name="id">
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Program Name</label><input type="text" name="name" id="p-name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Code</label><input type="text" name="code" id="p-code" class="form-control" maxlength="30"></div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Category</label>
            <input type="text" name="category" id="p-cat" class="form-control" placeholder="Safety, Technical...">
          </div>
          <div class="form-group">
            <label class="form-label">Type</label>
            <select name="training_type" id="p-type" class="form-select">
              <?php foreach (['Internal','External','Online'] as $t): ?><option value="<?= $t ?>"><?= $t ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Duration (hrs)</label><input type="number" name="duration_hours" id="p-dur" class="form-control" step="0.5" value="0" min="0"></div>
        </div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" id="p-desc" class="form-control" rows="3"></textarea></div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="is_mandatory" id="p-mand" value="1" class="rounded text-blue-600">
          <span class="text-sm">Mandatory training</span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Program</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#progs-table'); });

function openCreate() {
  document.getElementById('prog-title').textContent = 'Add Training Program';
  document.getElementById('prog-form').reset();
  document.getElementById('prog-id').value = '';
  document.getElementById('prog-modal').classList.remove('hidden');
}

function editProgram(p) {
  document.getElementById('prog-title').textContent = 'Edit Program';
  document.getElementById('prog-id').value = p.id;
  document.getElementById('p-name').value = p.name;
  document.getElementById('p-code').value = p.code || '';
  document.getElementById('p-cat').value = p.category || '';
  document.getElementById('p-type').value = p.training_type;
  document.getElementById('p-dur').value = p.duration_hours || 0;
  document.getElementById('p-desc').value = p.description || '';
  document.getElementById('p-mand').checked = !!p.is_mandatory;
  document.getElementById('prog-modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('prog-modal').classList.add('hidden'); }

document.getElementById('prog-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('training/programs/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
