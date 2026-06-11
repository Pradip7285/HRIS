<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Interview Schedule</h1>
    <p class="page-subtitle">Manage interview slots and capture feedback</p>
  </div>
  <button onclick="document.getElementById('iv-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Schedule Interview</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="iv-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Applicant</th>
          <th>Position</th>
          <th>Type</th>
          <th>Round</th>
          <th>Scheduled</th>
          <th>Interviewer</th>
          <th>Result</th>
          <th class="no-sort">Feedback</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $resultBadge = ['Pending'=>'badge-yellow','Passed'=>'badge-green','Failed'=>'badge-red','No Show'=>'badge-gray'];
        foreach ($interviews as $i => $iv): ?>
        <tr>
          <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
          <td>
            <div class="font-medium text-sm"><?= esc($iv['applicant_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($iv['email']) ?></div>
          </td>
          <td class="text-sm"><?= esc($iv['designation_name'] ?? '—') ?><div class="text-xs text-gray-400"><?= esc($iv['dept_name'] ?? '') ?></div></td>
          <td><span class="badge badge-blue text-xs"><?= $iv['interview_type'] ?></span></td>
          <td class="text-center">R<?= $iv['round_number'] ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($iv['scheduled_date'])) ?><div class="text-xs text-gray-400"><?= date('H:i', strtotime($iv['scheduled_date'])) ?></div></td>
          <td class="text-sm text-gray-500"><?= esc($iv['interviewer_name'] ?? '—') ?></td>
          <td><span class="badge <?= $resultBadge[$iv['result']] ?? 'badge-gray' ?>"><?= $iv['result'] ?></span></td>
          <td>
            <?php if ($iv['result'] === 'Pending'): ?>
            <button onclick="openFeedback(<?= $iv['id'] ?>)" class="btn-primary btn-sm">Feedback</button>
            <?php else: ?>
            <button onclick="openFeedback(<?= $iv['id'] ?>)" class="btn-secondary btn-sm">View</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Schedule Modal -->
<div id="iv-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title">Schedule Interview</h3>
      <button onclick="document.getElementById('iv-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="iv-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Application</label>
          <select name="application_id" class="form-select" required>
            <option value="">Select applicant/position...</option>
            <?php foreach ($applications as $a): ?>
              <option value="<?= $a['id'] ?>"><?= esc($a['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Interview Type</label>
            <select name="interview_type" class="form-select">
              <?php foreach (['Phone','Video','In-Person','Technical','HR'] as $t): ?><option value="<?= $t ?>"><?= $t ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Round Number</label>
            <input type="number" name="round_number" class="form-control" value="1" min="1" max="10">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Date &amp; Time</label>
            <input type="datetime-local" name="scheduled_date" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Interviewer</label>
            <select name="interviewer_id" class="form-select">
              <option value="">— TBD —</option>
              <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Location / Link</label>
          <input type="text" name="location" class="form-control" placeholder="Room / Meeting link">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('iv-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Schedule</button>
      </div>
    </form>
  </div>
</div>

<!-- Feedback Modal -->
<div id="fb-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Interview Feedback</h3>
      <button onclick="document.getElementById('fb-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="fb-form">
      <?= csrf_field() ?>
      <input type="hidden" id="fb-iv-id">
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Rating (1–10)</label>
            <input type="number" name="rating" class="form-control" min="1" max="10">
          </div>
          <div class="form-group">
            <label class="form-label required">Result</label>
            <select name="result" class="form-select" required>
              <?php foreach (['Pending','Passed','Failed','No Show'] as $r): ?><option value="<?= $r ?>"><?= $r ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Feedback Notes</label>
          <textarea name="feedback" class="form-control" rows="4"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('fb-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-success btn-md">Save Feedback</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#iv-table'); });

document.getElementById('iv-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('recruitment/interviews/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

function openFeedback(ivId) {
  document.getElementById('fb-iv-id').value = ivId;
  document.getElementById('fb-form').reset();
  document.getElementById('fb-iv-id').value = ivId;
  document.getElementById('fb-modal').classList.remove('hidden');
}

document.getElementById('fb-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const ivId = document.getElementById('fb-iv-id').value;
  const r = await fetch('<?= base_url('recruitment/interviews/feedback') ?>/' + ivId, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
