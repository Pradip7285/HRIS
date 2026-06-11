<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><?= esc($req['designation_name'] ?? 'Position') ?></h1>
    <p class="page-subtitle"><?= esc($req['dept_name'] ?? '—') ?> &bull; <?= $req['no_of_positions'] ?> position(s)</p>
  </div>
  <a href="<?= base_url('recruitment/requisitions') ?>" class="btn-secondary btn-md">Back</a>
</div>

<?php
$statusBadge = ['Draft'=>'badge-gray','Pending Approval'=>'badge-yellow','Approved'=>'badge-green','On Hold'=>'badge-orange','Closed'=>'badge-blue','Cancelled'=>'badge-red'];
$stageBadge  = ['Applied'=>'badge-gray','Screening'=>'badge-yellow','Interview'=>'badge-blue','Assessment'=>'badge-indigo','Offer'=>'badge-green','Hired'=>'badge-green','Rejected'=>'badge-red','Withdrawn'=>'badge-gray'];
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Requisition Details -->
  <div class="lg:col-span-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Job Details</h3>
        <span class="badge <?= $statusBadge[$req['status']] ?? 'badge-gray' ?>"><?= $req['status'] ?></span>
      </div>
      <div class="card-body space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-gray-500">Department</span><span class="font-medium"><?= esc($req['dept_name'] ?? '—') ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Designation</span><span class="font-medium"><?= esc($req['designation_name'] ?? '—') ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Employment Type</span><span><?= esc($req['emp_type_name'] ?? 'Any') ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Positions</span><span class="font-semibold text-blue-600"><?= $req['no_of_positions'] ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Experience</span><span><?= $req['experience_min'] ?>–<?= $req['experience_max'] ?> yrs</span></div>
        <?php if ($req['salary_min']): ?>
        <div class="flex justify-between"><span class="text-gray-500">Salary</span><span>₹<?= number_format($req['salary_min']/1000) ?>K–<?= number_format($req['salary_max']/1000) ?>K</span></div>
        <?php endif; ?>
        <?php if ($req['required_by']): ?>
        <div class="flex justify-between"><span class="text-gray-500">Required By</span><span><?= date('d M Y', strtotime($req['required_by'])) ?></span></div>
        <?php endif; ?>
        <?php if ($req['skills_required']): ?>
        <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
          <p class="text-xs text-gray-400 mb-1">Skills Required</p>
          <p><?= esc($req['skills_required']) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($req['job_description']): ?>
        <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
          <p class="text-xs text-gray-400 mb-1">Job Description</p>
          <p class="text-xs"><?= nl2br(esc($req['job_description'])) ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Applications -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Applications (<?= count($applications) ?>)</h3>
        <a href="<?= base_url('recruitment/applicants') ?>" class="btn-primary btn-sm">+ Add Applicant</a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($applications)): ?>
          <div class="p-8 text-center text-gray-400 text-sm">No applications yet.</div>
        <?php else: ?>
        <table class="data-table" id="apps-table">
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Experience</th>
              <th>Expected CTC</th>
              <th>Applied</th>
              <th>Stage</th>
              <th class="no-sort">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($applications as $a): ?>
            <tr>
              <td>
                <div class="font-medium text-sm"><?= esc($a['applicant_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($a['email']) ?></div>
              </td>
              <td class="text-sm"><?= number_format($a['total_experience'], 1) ?> yrs</td>
              <td class="text-sm"><?= $a['expected_ctc'] ? '₹'.number_format($a['expected_ctc']/1000).'K' : '—' ?></td>
              <td class="text-sm text-gray-500"><?= date('d M Y', strtotime($a['applied_date'])) ?></td>
              <td><span class="badge <?= $stageBadge[$a['stage']] ?? 'badge-gray' ?>"><?= $a['stage'] ?></span></td>
              <td>
                <select onchange="moveStage(<?= $a['id'] ?>, this.value)" class="form-select text-xs py-1 w-32">
                  <option value="">Move to...</option>
                  <?php foreach (['Screening','Interview','Assessment','Offer','Hired','Rejected','Withdrawn'] as $st): ?>
                    <option value="<?= $st ?>"><?= $st ?></option>
                  <?php endforeach; ?>
                </select>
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

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ if($('#apps-table').length) initDataTable('#apps-table'); });

async function moveStage(id, stage) {
  if (!stage) return;
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  fd.append('stage', stage);
  const r = await fetch('<?= base_url('recruitment/applications/move-stage') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
