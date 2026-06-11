<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Appraisal Cycles</h1>
    <p class="page-subtitle">Define review periods and manage their status</p>
  </div>
  <button onclick="openCreate()" class="btn-primary btn-md">+ New Cycle</button>
</div>

<?php if (empty($cycles)): ?>
<div class="card p-12 text-center text-gray-400">No cycles created yet. Create your first appraisal cycle.</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php
  $statusBadge = ['Upcoming'=>'badge-gray','Active'=>'badge-green','Review'=>'badge-blue','Closed'=>'badge-yellow'];
  foreach ($cycles as $c): ?>
  <div class="card p-5">
    <div class="flex items-start justify-between mb-3">
      <div class="flex-1 min-w-0">
        <h3 class="font-bold text-gray-800 dark:text-white truncate"><?= esc($c['name']) ?></h3>
      </div>
      <span class="badge <?= $statusBadge[$c['status']] ?? 'badge-gray' ?> ml-2"><?= $c['status'] ?></span>
    </div>
    <div class="space-y-1 text-sm text-gray-500 mb-4">
      <div><span class="font-medium">Period:</span> <?= date('d M Y', strtotime($c['from_date'])) ?> &mdash; <?= date('d M Y', strtotime($c['to_date'])) ?></div>
      <?php if ($c['review_start_date']): ?>
      <div><span class="font-medium">Review Window:</span> <?= date('d M', strtotime($c['review_start_date'])) ?> &mdash; <?= date('d M Y', strtotime($c['review_end_date'])) ?></div>
      <?php endif; ?>
      <div><span class="font-medium">Reviews:</span> <?= $c['review_count'] ?></div>
    </div>
    <div class="flex gap-2 pt-3 border-t border-gray-100 dark:border-gray-700">
      <button onclick="editCycle(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)" class="btn-secondary btn-sm flex-1">Edit</button>
      <?php if ($c['status'] === 'Upcoming'): ?>
      <button onclick="initiateCycle(<?= $c['id'] ?>)" class="btn-success btn-sm flex-1">Activate</button>
      <?php elseif (in_array($c['status'], ['Active', 'Review'])): ?>
      <a href="<?= base_url('performance/reviews?cycle_id='.$c['id']) ?>" class="btn-primary btn-sm flex-1 text-center">Reviews</a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Create/Edit Modal -->
<div id="cycle-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-xl">
    <div class="modal-header">
      <h3 class="modal-title" id="cycle-modal-title">New Appraisal Cycle</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="cycle-form">
      <?= csrf_field() ?>
      <input type="hidden" id="cycle-id" name="id">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Cycle Name</label>
          <input type="text" name="name" id="cy-name" class="form-control" required placeholder="e.g. Annual Appraisal FY 2025-26">
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Period From</label><input type="date" name="from_date" id="cy-from" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">Period To</label><input type="date" name="to_date" id="cy-to" class="form-control" required></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Review Start Date</label><input type="date" name="review_start_date" id="cy-rstart" class="form-control"></div>
          <div class="form-group"><label class="form-label">Review End Date</label><input type="date" name="review_end_date" id="cy-rend" class="form-control"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" id="cy-status" class="form-select">
            <?php foreach (['Upcoming','Active','Review','Closed'] as $s): ?>
            <option value="<?= $s ?>"><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal()" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Cycle</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function openCreate() {
  document.getElementById('cycle-modal-title').textContent = 'New Appraisal Cycle';
  document.getElementById('cycle-form').reset();
  document.getElementById('cycle-id').value = '';
  document.getElementById('cycle-modal').classList.remove('hidden');
}

function editCycle(c) {
  document.getElementById('cycle-modal-title').textContent = 'Edit Cycle';
  document.getElementById('cycle-id').value = c.id;
  document.getElementById('cy-name').value = c.name;
  document.getElementById('cy-from').value = c.from_date;
  document.getElementById('cy-to').value = c.to_date;
  document.getElementById('cy-rstart').value = c.review_start_date || '';
  document.getElementById('cy-rend').value = c.review_end_date || '';
  document.getElementById('cy-status').value = c.status;
  document.getElementById('cycle-modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('cycle-modal').classList.add('hidden'); }

document.getElementById('cycle-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('performance/cycles/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

async function initiateCycle(id) {
  const result = await Swal.fire({
    title: 'Activate Cycle?',
    text: 'This will create review records for all active employees and set the cycle to Active.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, Activate'
  });
  if (!result.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('performance/cycles/initiate') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),1000); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
