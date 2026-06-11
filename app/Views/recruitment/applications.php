<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Application Pipeline</h1>
    <p class="page-subtitle">Track candidates across hiring stages</p>
  </div>
</div>

<!-- Stage summary counts -->
<?php
$stageCounts = array_fill_keys(['Applied','Screening','Interview','Assessment','Offer','Hired','Rejected','Withdrawn'], 0);
foreach ($applications as $a) { if (isset($stageCounts[$a['stage']])) $stageCounts[$a['stage']]++; }
$stageColors = ['Applied'=>'bg-gray-100 text-gray-600','Screening'=>'bg-yellow-100 text-yellow-700','Interview'=>'bg-blue-100 text-blue-700','Assessment'=>'bg-indigo-100 text-indigo-700','Offer'=>'bg-green-100 text-green-700','Hired'=>'bg-green-200 text-green-800','Rejected'=>'bg-red-100 text-red-700','Withdrawn'=>'bg-gray-100 text-gray-400'];
?>
<div class="flex flex-wrap gap-3 mb-4">
  <?php foreach ($stageCounts as $stage => $count): ?>
  <div class="<?= $stageColors[$stage] ?> rounded-xl px-4 py-2 text-sm font-medium">
    <?= $stage ?>: <span class="font-bold"><?= $count ?></span>
  </div>
  <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex flex-wrap gap-3 items-center">
      <select name="stage" class="form-select text-sm w-40" onchange="this.form.submit()">
        <option value="">All Stages</option>
        <?php foreach (array_keys($stageCounts) as $s): ?>
          <option value="<?= $s ?>" <?= $stage_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
      <select name="req_id" class="form-select text-sm w-64" onchange="this.form.submit()">
        <option value="">All Requisitions</option>
        <?php foreach ($requisitions as $rq): ?>
          <option value="<?= $rq['id'] ?>" <?= $req_filter == $rq['id'] ? 'selected' : '' ?>><?= esc($rq['title']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="apps-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Applicant</th>
          <th>Position</th>
          <th>Experience</th>
          <th>Expected CTC</th>
          <th>Applied</th>
          <th>Stage</th>
          <th class="no-sort">Move Stage</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $stageBadge = ['Applied'=>'badge-gray','Screening'=>'badge-yellow','Interview'=>'badge-blue','Assessment'=>'badge-indigo','Offer'=>'badge-green','Hired'=>'badge-green','Rejected'=>'badge-red','Withdrawn'=>'badge-gray'];
        foreach ($applications as $i => $a): ?>
        <tr>
          <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
          <td>
            <a href="<?= base_url('recruitment/applicants/view/'.$a['applicant_id']) ?>" class="font-medium text-sm text-blue-600 hover:underline"><?= esc($a['applicant_name']) ?></a>
            <div class="text-xs text-gray-400"><?= esc($a['email']) ?></div>
          </td>
          <td class="text-sm"><?= esc($a['designation_name'] ?? '—') ?><div class="text-xs text-gray-400"><?= esc($a['dept_name'] ?? '') ?></div></td>
          <td class="text-sm"><?= number_format($a['total_experience'],1) ?> yrs</td>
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
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#apps-table'); });
async function moveStage(id, stage) {
  if (!stage) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>'); fd.append('stage', stage);
  const r = await fetch('<?= base_url('recruitment/applications/move-stage') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
