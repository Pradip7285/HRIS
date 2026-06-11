<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><?= esc($schedule['program_name']) ?></h1>
    <p class="page-subtitle"><?= esc($schedule['batch_name'] ?? 'Batch') ?> &bull; <?= date('d M', strtotime($schedule['start_date'])) ?> &mdash; <?= date('d M Y', strtotime($schedule['end_date'])) ?></p>
  </div>
  <a href="<?= base_url('training/schedules') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Details sidebar -->
  <div class="lg:col-span-1">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Schedule Info</h3></div>
      <div class="card-body space-y-3 text-sm">
        <?php
        $statusBadge = ['Scheduled'=>'badge-blue','In Progress'=>'badge-yellow','Completed'=>'badge-green','Cancelled'=>'badge-red'];
        ?>
        <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="badge <?= $statusBadge[$schedule['status']] ?? 'badge-gray' ?>"><?= $schedule['status'] ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Trainer</span><span><?= esc($schedule['trainer_name'] ?? '—') ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Venue</span><span><?= esc($schedule['venue'] ?? '—') ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Duration</span><span><?= $schedule['duration_hours'] ?> hrs</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Max Participants</span><span><?= $schedule['max_participants'] ?? 'Unlimited' ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Cost / Person</span><span>₹<?= number_format($schedule['cost_per_participant'], 0) ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Enrolled</span><span class="font-bold text-blue-600"><?= count($enrollments) ?></span></div>
        <?php if ($schedule['program_desc']): ?>
        <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
          <p class="text-xs text-gray-400 mb-1">Description</p>
          <p class="text-xs"><?= nl2br(esc($schedule['program_desc'])) ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Enroll Employee -->
    <div class="card mt-4">
      <div class="card-header"><h3 class="card-title">Enroll Employee</h3></div>
      <div class="card-body">
        <form id="enroll-form" class="space-y-3">
          <?= csrf_field() ?>
          <div class="form-group mb-0">
            <select name="employee_id" class="form-select" required>
              <option value="">Select Employee...</option>
              <?php foreach ($employees as $e): ?>
                <option value="<?= $e['id'] ?>" <?= in_array($e['id'], $enrolledIds) ? 'disabled' : '' ?>><?= esc($e['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn-primary btn-sm w-full">Enroll</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Enrollments table -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Enrolled Employees (<?= count($enrollments) ?>)</h3>
      </div>
      <div class="card-body p-0">
        <?php if (empty($enrollments)): ?>
          <div class="p-8 text-center text-gray-400 text-sm">No employees enrolled yet.</div>
        <?php else: ?>
        <table class="data-table" id="enr-table">
          <thead>
            <tr>
              <th>Employee</th>
              <th>Department</th>
              <th>Enrolled</th>
              <th>Attendance</th>
              <th>Score</th>
              <th>Completed</th>
              <th class="no-sort">Mark</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($enrollments as $en): ?>
            <tr>
              <td>
                <div class="font-medium text-sm"><?= esc($en['employee_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($en['employee_code']) ?></div>
              </td>
              <td class="text-sm text-gray-500"><?= esc($en['dept_name'] ?? '—') ?></td>
              <td class="text-sm text-gray-400"><?= date('d M Y', strtotime($en['enrollment_date'])) ?></td>
              <td>
                <?php
                $ac = ['Present'=>'badge-green','Absent'=>'badge-red','Partial'=>'badge-yellow'];
                ?>
                <?= $en['attendance'] ? '<span class="badge '.($ac[$en['attendance']]??'badge-gray').'">'.$en['attendance'].'</span>' : '—' ?>
              </td>
              <td class="text-center font-semibold"><?= $en['score'] !== null ? number_format($en['score'], 1) : '—' ?></td>
              <td class="text-center"><?= $en['is_completed'] ? '<span class="text-green-500 font-semibold">✓</span>' : '<span class="text-gray-300">—</span>' ?></td>
              <td>
                <button onclick="markAttendance(<?= $en['id'] ?>)" class="btn-secondary btn-sm">Mark</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Attendance Modal -->
<div id="att-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Mark Attendance</h3>
      <button onclick="document.getElementById('att-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="att-form">
      <?= csrf_field() ?>
      <input type="hidden" id="att-enr-id" name="enrollment_id">
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Attendance</label>
            <select name="attendance" class="form-select" required>
              <?php foreach (['Present','Absent','Partial'] as $a): ?><option value="<?= $a ?>"><?= $a ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Score</label>
            <input type="number" name="score" class="form-control" step="0.01" min="0" max="100" placeholder="Optional">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Feedback</label>
          <textarea name="feedback" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('att-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-success btn-md">Save</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ if($('#enr-table').length) initDataTable('#enr-table'); });

document.getElementById('enroll-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('training/schedules/enroll/'.$schedule['id']) ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

function markAttendance(enrollId) {
  document.getElementById('att-enr-id').value = enrollId;
  document.getElementById('att-form').reset();
  document.getElementById('att-enr-id').value = enrollId;
  document.getElementById('att-modal').classList.remove('hidden');
}

document.getElementById('att-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('training/schedules/mark-attendance/'.$schedule['id']) ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
