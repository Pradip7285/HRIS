<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div><h1 class="page-title">Checklist Templates</h1><p class="page-subtitle">Onboarding & offboarding task templates</p></div>
  <div class="flex gap-2">
    <a href="<?= base_url('hr/onboarding') ?>" class="btn-secondary btn-md">← Back</a>
    <button onclick="openCreate()" class="btn-primary btn-md">+ New Template</button>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach ($checklists as $cl): ?>
  <div class="card p-4">
    <div class="flex justify-between items-start mb-2">
      <div>
        <p class="font-semibold text-sm"><?= esc($cl['name']) ?></p>
        <span class="badge <?= $cl['type']==='Onboarding'?'badge-blue':'badge-red' ?> text-xs mt-1"><?= $cl['type'] ?></span>
      </div>
      <span class="text-xs text-gray-400"><?= $cl['item_count'] ?> tasks</span>
    </div>
    <p class="text-xs text-gray-400"><?= $cl['is_active'] ? '● Active' : '○ Inactive' ?></p>
  </div>
  <?php endforeach; ?>
</div>

<!-- Create Modal -->
<div id="create-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title">New Checklist Template</h3>
      <button onclick="document.getElementById('create-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="create-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Template Name</label><input type="text" name="name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-select"><option>Onboarding</option><option>Offboarding</option></select></div>
        </div>
        <div>
          <div class="flex justify-between items-center mb-2">
            <label class="form-label mb-0">Tasks</label>
            <button type="button" onclick="addTaskRow()" class="btn-secondary btn-sm text-xs">+ Add Task</button>
          </div>
          <div id="tasks-container" class="space-y-2">
            <div class="task-row grid grid-cols-12 gap-2 items-center">
              <div class="col-span-5"><input type="text" name="tasks[]" class="form-control text-sm" placeholder="Task name" required></div>
              <div class="col-span-3"><input type="text" name="responsible[]" class="form-control text-sm" placeholder="Responsible (HR, IT...)"></div>
              <div class="col-span-2"><input type="number" name="due_days[]" class="form-control text-sm" placeholder="Days" value="1" min="1"></div>
              <div class="col-span-2 text-center"><button type="button" onclick="this.closest('.task-row').remove()" class="text-red-400 hover:text-red-600 text-sm">✕</button></div>
            </div>
          </div>
          <p class="text-xs text-gray-400 mt-1">Days = due days from start date</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('create-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Create Template</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function openCreate() { document.getElementById('create-form').reset(); document.getElementById('create-modal').classList.remove('hidden'); }

function addTaskRow() {
  const row = document.querySelector('.task-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => { if(i.type!=='number') i.value=''; else i.value=1; });
  document.getElementById('tasks-container').appendChild(row);
}

document.getElementById('create-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('hr/onboarding/checklists/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});
</script>
<?= $this->endSection() ?>
