<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Training Schedules</h1>
    <p class="page-subtitle">Batches, venue and enrollment management</p>
  </div>
  <button onclick="document.getElementById('sched-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Schedule</button>
</div>

<!-- Filter -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex gap-3 items-center">
      <select name="status" class="form-select text-sm w-44" onchange="this.form.submit()">
        <option value="">All Status</option>
        <?php foreach (['Scheduled','In Progress','Completed','Cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="sched-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Program</th>
          <th>Batch</th>
          <th>Trainer</th>
          <th>Venue</th>
          <th>Start</th>
          <th>End</th>
          <th>Enrolled</th>
          <th>Status</th>
          <th class="no-sort">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $statusBadge = ['Scheduled'=>'badge-blue','In Progress'=>'badge-yellow','Completed'=>'badge-green','Cancelled'=>'badge-red'];
        foreach ($schedules as $i => $s): ?>
        <tr>
          <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
          <td>
            <div class="font-medium text-sm"><?= esc($s['program_name']) ?></div>
            <?php if ($s['is_mandatory']): ?><span class="badge badge-red text-xs">Mandatory</span><?php endif; ?>
          </td>
          <td class="text-sm"><?= esc($s['batch_name'] ?? '—') ?></td>
          <td class="text-sm text-gray-500"><?= esc($s['trainer_name'] ?? '—') ?></td>
          <td class="text-sm text-gray-500"><?= esc($s['venue'] ?? '—') ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($s['start_date'])) ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($s['end_date'])) ?></td>
          <td class="text-center"><?= $s['enrolled_count'] ?><?= $s['max_participants'] ? '/'.$s['max_participants'] : '' ?></td>
          <td><span class="badge <?= $statusBadge[$s['status']] ?? 'badge-gray' ?>"><?= $s['status'] ?></span></td>
          <td>
            <a href="<?= base_url('training/schedules/view/'.$s['id']) ?>" class="btn-primary btn-sm">Manage</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Modal -->
<div id="sched-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title">New Training Schedule</h3>
      <button onclick="document.getElementById('sched-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="sched-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Training Program</label>
          <select name="training_program_id" class="form-select" required>
            <option value="">Select Program...</option>
            <?php foreach ($programs as $p): ?><option value="<?= $p['id'] ?>"><?= esc($p['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Batch Name</label><input type="text" name="batch_name" class="form-control" placeholder="e.g. Batch 1 - June 2026"></div>
          <div class="form-group"><label class="form-label">Trainer Name</label><input type="text" name="trainer_name" class="form-control"></div>
        </div>
        <div class="form-group"><label class="form-label">Venue / Location</label><input type="text" name="venue" class="form-control" placeholder="Training room / Online link"></div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Start Date</label><input type="date" name="start_date" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">End Date</label><input type="date" name="end_date" class="form-control" required></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Max Participants</label><input type="number" name="max_participants" class="form-control" min="1"></div>
          <div class="form-group"><label class="form-label">Cost per Person (₹)</label><input type="number" name="cost_per_participant" class="form-control" value="0" min="0"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('sched-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Create Schedule</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#sched-table'); });
document.getElementById('sched-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('training/schedules/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
