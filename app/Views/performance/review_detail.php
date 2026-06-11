<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Performance Review</h1>
    <p class="page-subtitle"><?= esc($review['employee_name']) ?> &bull; <?= esc($review['cycle_name']) ?></p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('performance/reviews') ?>" class="btn-secondary btn-md">Back</a>
    <?php if (in_array($review['status'], ['Active','Review','Closed'])): ?>
    <?php endif; ?>
  </div>
</div>

<?php
$statusBadge = ['Pending'=>'badge-gray','Self Review'=>'badge-yellow','Manager Review'=>'badge-blue','Completed'=>'badge-green'];
?>

<!-- Review Header Card -->
<div class="card mb-6">
  <div class="card-body">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div>
        <p class="text-xs text-gray-400 mb-1">Employee</p>
        <p class="font-semibold"><?= esc($review['employee_name']) ?></p>
        <p class="text-xs text-gray-400"><?= esc($review['employee_code']) ?></p>
      </div>
      <div>
        <p class="text-xs text-gray-400 mb-1">Department</p>
        <p class="font-semibold"><?= esc($review['dept_name'] ?? '—') ?></p>
        <p class="text-xs text-gray-400"><?= esc($review['designation_name'] ?? '—') ?></p>
      </div>
      <div>
        <p class="text-xs text-gray-400 mb-1">Reviewer</p>
        <p class="font-semibold"><?= esc($review['reviewer_name'] ?? 'Not Assigned') ?></p>
      </div>
      <div>
        <p class="text-xs text-gray-400 mb-1">Status</p>
        <span class="badge <?= $statusBadge[$review['status']] ?? 'badge-gray' ?>"><?= $review['status'] ?></span>
      </div>
    </div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Self Review Section -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Self Appraisal</h3>
      <?php if (in_array($review['status'], ['Pending', 'Self Review'])): ?>
        <button onclick="document.getElementById('self-form-section').classList.toggle('hidden')" class="btn-primary btn-sm">
          <?= $review['status'] === 'Pending' ? 'Start Self Review' : 'Edit' ?>
        </button>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <?php if ($review['self_rating']): ?>
      <div class="space-y-3">
        <div class="flex items-center gap-3">
          <span class="text-sm text-gray-500">Self Rating:</span>
          <span class="text-2xl font-bold text-blue-600"><?= number_format($review['self_rating'], 1) ?></span>
          <span class="text-gray-400">/ 5.0</span>
        </div>
        <?php if ($review['self_comments']): ?>
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 text-sm text-gray-700 dark:text-gray-300">
          <?= nl2br(esc($review['self_comments'])) ?>
        </div>
        <?php endif; ?>
        <?php if ($review['submitted_at']): ?>
        <p class="text-xs text-gray-400">Submitted: <?= date('d M Y H:i', strtotime($review['submitted_at'])) ?></p>
        <?php endif; ?>
      </div>
      <?php else: ?>
      <p class="text-gray-400 text-sm">Self-review not submitted yet.</p>
      <?php endif; ?>

      <!-- Self Review Form (hidden by default) -->
      <div id="self-form-section" class="hidden mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
        <form id="self-review-form">
          <?= csrf_field() ?>
          <div class="space-y-4">
            <div class="form-group">
              <label class="form-label required">Overall Self Rating (1–5)</label>
              <input type="number" name="self_rating" class="form-control" min="1" max="5" step="0.1" required placeholder="e.g. 4.2">
            </div>
            <div class="form-group">
              <label class="form-label">Self Comments</label>
              <textarea name="self_comments" class="form-control" rows="3" placeholder="Describe your achievements, challenges and learnings..."><?= esc($review['self_comments']) ?></textarea>
            </div>

            <?php if (!empty($kpi_details)): ?>
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">KPI Performance</h4>
              <?php foreach ($kpi_details as $kd): ?>
              <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 mb-3">
                <p class="font-medium text-sm mb-2"><?= esc($kd['kpi_name']) ?> <span class="text-xs text-gray-400">(Target: <?= esc($kd['kpi_target'] ?? $kd['target_value'] ?? '—') ?>)</span></p>
                <div class="grid grid-cols-2 gap-3">
                  <div class="form-group mb-0">
                    <label class="form-label text-xs">Achieved</label>
                    <input type="text" name="kpis[<?= $kd['kpi_id'] ?>][achieved_value]" class="form-control text-sm" value="<?= esc($kd['achieved_value']) ?>">
                  </div>
                  <div class="form-group mb-0">
                    <label class="form-label text-xs">Self Rating (1–5)</label>
                    <input type="number" name="kpis[<?= $kd['kpi_id'] ?>][self_rating]" class="form-control text-sm" min="1" max="5" step="0.1" value="<?= esc($kd['self_rating']) ?>">
                  </div>
                </div>
                <input type="hidden" name="kpis[<?= $kd['kpi_id'] ?>][target_value]" value="<?= esc($kd['target_value'] ?? $kd['kpi_target']) ?>">
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn-primary btn-md w-full">Submit Self Review</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Manager Review Section -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Manager Appraisal</h3>
      <?php if ($review['status'] === 'Manager Review'): ?>
        <button onclick="document.getElementById('mgr-form-section').classList.toggle('hidden')" class="btn-success btn-sm">Submit Manager Review</button>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <?php if ($review['reviewer_rating']): ?>
      <div class="space-y-3">
        <div class="flex items-center gap-3">
          <span class="text-sm text-gray-500">Manager Rating:</span>
          <span class="text-2xl font-bold text-green-600"><?= number_format($review['reviewer_rating'], 1) ?></span>
          <span class="text-gray-400">/ 5.0</span>
        </div>
        <?php if ($review['reviewer_comments']): ?>
        <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3 text-sm text-gray-700 dark:text-gray-300">
          <?= nl2br(esc($review['reviewer_comments'])) ?>
        </div>
        <?php endif; ?>
        <?php if ($review['completed_at']): ?>
        <p class="text-xs text-gray-400">Completed: <?= date('d M Y H:i', strtotime($review['completed_at'])) ?></p>
        <?php endif; ?>
      </div>
      <?php else: ?>
      <p class="text-gray-400 text-sm">
        <?= $review['status'] === 'Manager Review' ? 'Awaiting manager review.' : 'Pending self-review completion.' ?>
      </p>
      <?php endif; ?>

      <!-- Manager Review Form -->
      <div id="mgr-form-section" class="hidden mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
        <form id="mgr-review-form">
          <?= csrf_field() ?>
          <div class="space-y-4">
            <div class="form-group">
              <label class="form-label required">Manager Rating (1–5)</label>
              <input type="number" name="reviewer_rating" class="form-control" min="1" max="5" step="0.1" required placeholder="e.g. 4.0">
            </div>
            <div class="form-group">
              <label class="form-label">Manager Comments</label>
              <textarea name="reviewer_comments" class="form-control" rows="3" placeholder="Your assessment of the employee's performance..."></textarea>
            </div>

            <?php if (!empty($kpi_details)): ?>
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">KPI Ratings (Manager)</h4>
              <?php foreach ($kpi_details as $kd): ?>
              <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 mb-3">
                <p class="font-medium text-sm mb-2"><?= esc($kd['kpi_name']) ?>
                  <?php if ($kd['achieved_value']): ?><span class="text-xs text-gray-400">(Achieved: <?= esc($kd['achieved_value']) ?>)</span><?php endif; ?>
                </p>
                <div class="form-group mb-0">
                  <label class="form-label text-xs">Manager Rating (1–5)</label>
                  <input type="number" name="kpis[<?= $kd['kpi_id'] ?>][reviewer_rating]" class="form-control text-sm" min="1" max="5" step="0.1" value="<?= esc($kd['reviewer_rating']) ?>">
                  <input type="hidden" name="kpis[<?= $kd['kpi_id'] ?>][reviewer_comments]" value="">
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn-success btn-md w-full">Complete Review</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- KPI Summary Table -->
<?php if (!empty($kpi_details)): ?>
<div class="card mt-6">
  <div class="card-header"><h3 class="card-title">KPI Summary</h3></div>
  <div class="card-body p-0">
    <table class="data-table">
      <thead>
        <tr>
          <th>KPI</th>
          <th>Weightage</th>
          <th>Target</th>
          <th>Achieved</th>
          <th>Self Rating</th>
          <th>Manager Rating</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kpi_details as $kd): ?>
        <tr>
          <td class="font-medium text-sm"><?= esc($kd['kpi_name']) ?></td>
          <td class="text-center"><?= number_format($kd['weightage'] ?? 0, 1) ?>%</td>
          <td class="text-sm"><?= esc($kd['kpi_target'] ?? $kd['target_value'] ?? '—') ?></td>
          <td class="text-sm font-medium"><?= esc($kd['achieved_value'] ?? '—') ?></td>
          <td class="text-center text-blue-600"><?= $kd['self_rating'] ? number_format($kd['self_rating'],1) : '—' ?></td>
          <td class="text-center text-green-600"><?= $kd['reviewer_rating'] ? number_format($kd['reviewer_rating'],1) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('self-review-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('performance/reviews/submit-self/'.$review['id']) ?>', {
    method: 'POST', headers: {'X-Requested-With': 'XMLHttpRequest'}, body: new FormData(this)
  });
  const j = await r.json();
  if (j.status === 'success') { toast('success', j.message); setTimeout(() => location.reload(), 800); }
  else toast('error', j.message);
});

document.getElementById('mgr-review-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('performance/reviews/submit-manager/'.$review['id']) ?>', {
    method: 'POST', headers: {'X-Requested-With': 'XMLHttpRequest'}, body: new FormData(this)
  });
  const j = await r.json();
  if (j.status === 'success') { toast('success', j.message); setTimeout(() => location.reload(), 800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
