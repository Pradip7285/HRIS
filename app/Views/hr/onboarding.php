<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Onboarding & Offboarding</h1>
    <p class="page-subtitle">Employee checklist management</p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('hr/onboarding/checklists') ?>" class="btn-secondary btn-md">Manage Templates</a>
    <button onclick="document.getElementById('assign-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Assign Checklist</button>
  </div>
</div>

<!-- Active checklists -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach ($active as $ec): ?>
  <?php $pct = $ec['total_tasks'] > 0 ? round($ec['done_tasks'] / $ec['total_tasks'] * 100) : 0; ?>
  <div class="card p-4 cursor-pointer hover:shadow-md transition-shadow" onclick="viewTasks(<?= $ec['id'] ?>, '<?= esc($ec['employee_name']) ?>')">
    <div class="flex items-start justify-between mb-3">
      <div>
        <div class="font-medium text-sm"><?= esc($ec['employee_name']) ?></div>
        <div class="text-xs text-gray-400"><?= esc($ec['employee_code']) ?></div>
      </div>
      <span class="badge <?= $ec['type'] === 'Onboarding' ? 'badge-blue' : 'badge-red' ?> text-xs"><?= $ec['type'] ?></span>
    </div>
    <div class="text-xs text-gray-500 mb-2"><?= esc($ec['checklist_name'] ?? 'Custom') ?></div>
    <div class="flex items-center gap-2">
      <div class="flex-1 bg-gray-200 rounded-full h-2">
        <div class="bg-blue-500 h-2 rounded-full transition-all" style="width: <?= $pct ?>%"></div>
      </div>
      <span class="text-xs font-medium text-blue-600"><?= $ec['done_tasks'] ?>/<?= $ec['total_tasks'] ?></span>
    </div>
    <?php if ($ec['target_date']): ?>
    <div class="text-xs text-gray-400 mt-2">Target: <?= date('d M Y', strtotime($ec['target_date'])) ?></div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php if (empty($active)): ?>
  <div class="col-span-3 card p-8 text-center text-gray-400">
    <p>No active onboarding/offboarding checklists.</p>
  </div>
  <?php endif; ?>
</div>

<!-- Assign Modal -->
<div id="assign-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Assign Checklist</h3>
      <button onclick="document.getElementById('assign-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="assign-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option>Onboarding</option>
              <option>Offboarding</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Template</label>
            <select name="checklist_id" class="form-select">
              <option value="">Custom (no template)</option>
              <?php foreach ($checklists as $cl): ?><option value="<?= $cl['id'] ?>"><?= esc($cl['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Start Date</label><input type="date" name="started_at" class="form-control" value="<?= date('Y-m-d') ?>"></div>
          <div class="form-group"><label class="form-label">Target Date</label><input type="date" name="target_date" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('assign-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Assign</button>
      </div>
    </form>
  </div>
</div>

<!-- Tasks Modal -->
<div id="tasks-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="tasks-title">Checklist Tasks</h3>
      <button onclick="document.getElementById('tasks-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="modal-body" id="tasks-body">Loading...</div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('assign-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('hr/onboarding/assign') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

let currentChecklistId = null;
async function viewTasks(id, name) {
  currentChecklistId = id;
  document.getElementById('tasks-title').textContent = 'Tasks — ' + name;
  document.getElementById('tasks-modal').classList.remove('hidden');
  await loadTasks(id);
}

async function loadTasks(id) {
  const r = await fetch('<?= base_url('hr/onboarding/view') ?>/' + id, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  let html = '<div class="space-y-2">';
  j.tasks.forEach(t => {
    const done = t.status === 'Completed';
    html += `<div class="flex items-center gap-3 p-3 rounded-lg border ${done?'border-green-200 bg-green-50 dark:bg-green-900/10':'border-gray-200 dark:border-gray-700'}" id="task-${t.id}">
      <input type="checkbox" class="rounded text-green-600 h-4 w-4" ${done?'checked':''} onchange="toggleTask(${t.id}, this.checked)">
      <div class="flex-1">
        <p class="text-sm font-medium ${done?'line-through text-gray-400':''}">${t.task_name}</p>
        ${t.responsible?`<p class="text-xs text-gray-400">Responsible: ${t.responsible}</p>`:''}
        ${t.due_date?`<p class="text-xs text-gray-400">Due: ${t.due_date}</p>`:''}
      </div>
      <span class="text-xs badge ${done?'badge-green':'badge-gray'}">${t.status}</span>
    </div>`;
  });
  html += '</div>';
  document.getElementById('tasks-body').innerHTML = html;
}

async function toggleTask(taskId, checked) {
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  fd.append('status', checked ? 'Completed' : 'Pending');
  const r = await fetch('<?= base_url('hr/onboarding/task') ?>/' + taskId, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { loadTasks(currentChecklistId); }
}
</script>
<?= $this->endSection() ?>
