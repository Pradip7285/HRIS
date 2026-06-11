<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><?= esc($applicant['first_name'].' '.$applicant['last_name']) ?></h1>
    <p class="page-subtitle">Candidate Profile</p>
  </div>
  <a href="<?= base_url('recruitment/applicants') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-1 space-y-4">
    <div class="card">
      <div class="card-body">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white text-2xl font-bold mb-4">
          <?= strtoupper(substr($applicant['first_name'],0,1).substr($applicant['last_name'],0,1)) ?>
        </div>
        <h2 class="font-bold text-gray-900 dark:text-white"><?= esc($applicant['first_name'].' '.$applicant['last_name']) ?></h2>
        <?php if ($applicant['current_location']): ?><p class="text-sm text-gray-500 mt-1"><?= esc($applicant['current_location']) ?></p><?php endif; ?>
        <div class="mt-4 space-y-2 text-sm">
          <div class="flex items-center gap-2 text-gray-600"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><?= esc($applicant['email']) ?></div>
          <div class="flex items-center gap-2 text-gray-600"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><?= esc($applicant['mobile']) ?></div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 grid grid-cols-2 gap-3 text-center text-sm">
          <div><div class="font-bold text-blue-600 text-lg"><?= number_format($applicant['total_experience'],1) ?></div><div class="text-xs text-gray-400">Years Exp.</div></div>
          <div><div class="font-bold text-green-600 text-lg"><?= $applicant['notice_period'] ?: 0 ?></div><div class="text-xs text-gray-400">Notice Days</div></div>
          <?php if ($applicant['current_ctc']): ?><div><div class="font-bold text-sm">₹<?= number_format($applicant['current_ctc']/1000) ?>K</div><div class="text-xs text-gray-400">Current CTC</div></div><?php endif; ?>
          <?php if ($applicant['expected_ctc']): ?><div><div class="font-bold text-sm text-purple-600">₹<?= number_format($applicant['expected_ctc']/1000) ?>K</div><div class="text-xs text-gray-400">Expected CTC</div></div><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Interviews -->
    <?php if (!empty($interviews)): ?>
    <div class="card">
      <div class="card-header"><h3 class="card-title">Interviews</h3></div>
      <div class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($interviews as $iv): ?>
        <div class="p-3 text-sm">
          <div class="flex justify-between items-start">
            <div>
              <p class="font-medium"><?= $iv['interview_type'] ?> — Round <?= $iv['round_number'] ?></p>
              <p class="text-xs text-gray-400"><?= date('d M Y H:i', strtotime($iv['scheduled_date'])) ?></p>
              <?php if ($iv['interviewer_name']): ?><p class="text-xs text-gray-500">By: <?= esc($iv['interviewer_name']) ?></p><?php endif; ?>
            </div>
            <?php
            $rc = ['Pending'=>'badge-yellow','Passed'=>'badge-green','Failed'=>'badge-red','No Show'=>'badge-gray'];
            ?>
            <span class="badge <?= $rc[$iv['result']] ?? 'badge-gray' ?>"><?= $iv['result'] ?></span>
          </div>
          <?php if ($iv['feedback']): ?><p class="text-xs text-gray-500 mt-1 italic">"<?= esc($iv['feedback']) ?>"</p><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Applications History -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Application History</h3></div>
      <?php if (empty($applications)): ?>
        <div class="p-8 text-center text-gray-400 text-sm">No applications yet.</div>
      <?php else: ?>
      <div class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php
        $stageBadge = ['Applied'=>'badge-gray','Screening'=>'badge-yellow','Interview'=>'badge-blue','Assessment'=>'badge-indigo','Offer'=>'badge-green','Hired'=>'badge-green','Rejected'=>'badge-red','Withdrawn'=>'badge-gray'];
        foreach ($applications as $a): ?>
        <div class="p-4">
          <div class="flex items-start justify-between">
            <div>
              <p class="font-medium text-sm"><?= esc($a['designation_name'] ?? '—') ?> &mdash; <?= esc($a['dept_name'] ?? '—') ?></p>
              <p class="text-xs text-gray-400 mt-1">Applied: <?= date('d M Y', strtotime($a['applied_date'])) ?></p>
            </div>
            <span class="badge <?= $stageBadge[$a['stage']] ?? 'badge-gray' ?>"><?= $a['stage'] ?></span>
          </div>
          <?php if ($a['rejection_reason']): ?><p class="text-xs text-red-500 mt-2"><?= esc($a['rejection_reason']) ?></p><?php endif; ?>
          <div class="mt-3 flex gap-2">
            <a href="<?= base_url('recruitment/requisitions/view/'.$a['req_id']) ?>" class="btn-secondary btn-sm">View Requisition</a>
            <select onchange="moveStage(<?= $a['id'] ?>, this.value)" class="form-select text-xs py-1 w-32">
              <option value="">Move to...</option>
              <?php foreach (['Screening','Interview','Assessment','Offer','Hired','Rejected','Withdrawn'] as $st): ?>
                <option value="<?= $st ?>"><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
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
