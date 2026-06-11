<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Applicant Database</h1>
    <p class="page-subtitle">All candidates who have applied</p>
  </div>
  <button onclick="document.getElementById('app-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Add Applicant</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="applicants-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Experience</th>
            <th>Current CTC</th>
            <th>Expected CTC</th>
            <th>Source</th>
            <th>Applications</th>
            <th class="no-sort">View</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($applicants as $i => $a): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td>
              <div class="font-medium text-sm"><?= esc($a['first_name'].' '.$a['last_name']) ?></div>
              <?php if ($a['current_location']): ?><div class="text-xs text-gray-400"><?= esc($a['current_location']) ?></div><?php endif; ?>
            </td>
            <td class="text-sm text-gray-600"><?= esc($a['email']) ?></td>
            <td class="text-sm text-gray-600"><?= esc($a['mobile']) ?></td>
            <td class="text-sm"><?= number_format($a['total_experience'], 1) ?> yrs</td>
            <td class="text-sm"><?= $a['current_ctc'] ? '₹'.number_format($a['current_ctc']/1000).'K' : '—' ?></td>
            <td class="text-sm"><?= $a['expected_ctc'] ? '₹'.number_format($a['expected_ctc']/1000).'K' : '—' ?></td>
            <td class="text-sm text-gray-400"><?= esc($a['source'] ?: '—') ?></td>
            <td class="text-center font-semibold text-blue-600"><?= $a['application_count'] ?></td>
            <td>
              <a href="<?= base_url('recruitment/applicants/view/'.$a['id']) ?>" class="btn-secondary btn-sm">Profile</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Applicant Modal -->
<div id="app-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title">Add Applicant</h3>
      <button onclick="document.getElementById('app-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="applicant-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">Mobile</label><input type="text" name="mobile" class="form-control" required></div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option value="">—</option>
              <?php foreach (['Male','Female','Other'] as $g): ?><option value="<?= $g ?>"><?= $g ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Experience (yrs)</label><input type="number" name="total_experience" class="form-control" step="0.1" value="0" min="0"></div>
          <div class="form-group"><label class="form-label">Notice Period (days)</label><input type="number" name="notice_period" class="form-control" value="0" min="0"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Current CTC (₹/yr)</label><input type="number" name="current_ctc" class="form-control"></div>
          <div class="form-group"><label class="form-label">Expected CTC (₹/yr)</label><input type="number" name="expected_ctc" class="form-control"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Current Location</label><input type="text" name="current_location" class="form-control"></div>
          <div class="form-group"><label class="form-label">Source</label>
            <select name="source" class="form-select">
              <option value="">—</option>
              <?php foreach (['Job Portal','Referral','LinkedIn','Consultancy','Walk-in','Campus','Other'] as $s): ?><option value="<?= $s ?>"><?= $s ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Apply for Requisition (optional)</label>
          <select name="job_requisition_id" class="form-select">
            <option value="">— No Requisition —</option>
            <?php foreach ($requisitions as $rq): ?><option value="<?= $rq['id'] ?>"><?= esc($rq['title']) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('app-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Applicant</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#applicants-table'); });
document.getElementById('applicant-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('recruitment/applicants/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
