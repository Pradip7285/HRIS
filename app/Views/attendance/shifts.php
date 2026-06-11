<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Shift Management</h1>
    <p class="page-subtitle"><?= count($shifts) ?> shifts configured</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">Add Shift</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
  <?php
  $shiftIcons = ['General'=>'☀️','Morning'=>'🌅','Evening'=>'🌆','Night'=>'🌙'];
  foreach ($shifts as $s):
    $hours = 0;
    if ($s['start_time'] && $s['end_time']) {
        $start = strtotime('2000-01-01 '.$s['start_time']);
        $end   = strtotime('2000-01-01 '.$s['end_time']);
        if ($s['is_night_shift'] && $end <= $start) $end += 86400;
        $hours = round(($end - $start) / 3600, 1) - ($s['break_duration'] / 60);
    }
  ?>
  <div class="card p-5 <?= $s['is_active'] ? '' : 'opacity-60' ?>">
    <div class="flex items-start justify-between mb-3">
      <div class="text-3xl"><?= $shiftIcons[$s['name']] ?? '⏰' ?></div>
      <span class="badge <?= $s['is_active'] ? 'badge-green' : 'badge-gray' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span>
    </div>
    <h3 class="font-bold text-lg text-gray-800 dark:text-white"><?= esc($s['name']) ?></h3>
    <?php if ($s['is_night_shift']): ?>
      <span class="badge badge-blue text-xs mt-1">Night Shift</span>
    <?php endif; ?>
    <div class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-400">
      <div class="flex justify-between">
        <span>Start Time</span>
        <span class="font-medium text-gray-800 dark:text-white"><?= date('h:i A', strtotime($s['start_time'])) ?></span>
      </div>
      <div class="flex justify-between">
        <span>End Time</span>
        <span class="font-medium text-gray-800 dark:text-white"><?= date('h:i A', strtotime($s['end_time'])) ?></span>
      </div>
      <div class="flex justify-between">
        <span>Break</span>
        <span class="font-medium"><?= $s['break_duration'] ?> min</span>
      </div>
      <div class="flex justify-between border-t pt-2 mt-2">
        <span>Net Hours</span>
        <span class="font-bold text-blue-600"><?= $hours ?>h</span>
      </div>
    </div>
    <div class="mt-4 flex gap-2">
      <button onclick="editShift(<?= htmlspecialchars(json_encode($s), ENT_QUOTES) ?>)" class="btn-secondary btn-sm flex-1">Edit</button>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($shifts)): ?>
    <div class="col-span-4 card p-8 text-center text-gray-400">No shifts configured yet.</div>
  <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div id="shift-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title" id="shift-modal-title">Add Shift</h3>
      <button onclick="document.getElementById('shift-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="shift-form">
      <?= csrf_field() ?>
      <input type="hidden" id="shift-id" name="shift_id" value="">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Shift Name</label>
          <input type="text" name="name" id="s-name" class="form-control" required placeholder="e.g. Morning Shift">
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Start Time</label>
            <input type="time" name="start_time" id="s-start" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label required">End Time</label>
            <input type="time" name="end_time" id="s-end" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Break Duration (minutes)</label>
          <input type="number" name="break_duration" id="s-break" class="form-control" value="30" min="0" max="120">
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="is_night_shift" id="s-night" value="1" class="rounded text-blue-600">
          <span class="text-sm">Night Shift (crosses midnight)</span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('shift-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Shift</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingShiftId = null;
function openModal() { editingShiftId = null; document.getElementById('shift-modal-title').textContent='Add Shift'; document.getElementById('shift-form').reset(); document.getElementById('shift-modal').classList.remove('hidden'); }
function editShift(s) {
  editingShiftId = s.id;
  document.getElementById('shift-modal-title').textContent = 'Edit Shift';
  document.getElementById('s-name').value = s.name;
  document.getElementById('s-start').value = s.start_time ? s.start_time.substring(0,5) : '';
  document.getElementById('s-end').value = s.end_time ? s.end_time.substring(0,5) : '';
  document.getElementById('s-break').value = s.break_duration;
  document.getElementById('s-night').checked = s.is_night_shift == 1;
  document.getElementById('shift-modal').classList.remove('hidden');
}
document.getElementById('shift-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const url = editingShiftId ? '<?= base_url('attendance/shifts/update') ?>/' + editingShiftId : '<?= base_url('attendance/shifts/store') ?>';
  const form = new FormData(this);
  if (!document.getElementById('s-night').checked) form.set('is_night_shift', 0);
  const r = await fetch(url, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('shift-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
