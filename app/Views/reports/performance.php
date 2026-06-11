<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Performance Report</h1>
    <p class="page-subtitle">Appraisal cycle completion and ratings</p>
  </div>
  <a href="<?= base_url('reports') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex items-center gap-3">
      <label class="text-sm text-gray-500">Cycle:</label>
      <select name="cycle_id" class="form-select text-sm w-64" onchange="this.form.submit()">
        <option value="">-- Select a Cycle --</option>
        <?php foreach ($cycles as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id'] == $cycle_filter ? 'selected' : '' ?>><?= esc($c['name']) ?> (<?= esc($c['status']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<?php if (!$cycle_filter): ?>
  <div class="card p-10 text-center text-gray-400">
    <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    <p class="font-medium">Select a performance cycle to view the report.</p>
  </div>
<?php else:
  $selectedCycle = null;
  foreach ($cycles as $c) { if ($c['id'] == $cycle_filter) { $selectedCycle = $c; break; } }
  $totalReviews    = array_sum(array_column($summary, 'total'));
  $totalCompleted  = array_sum(array_column($summary, 'completed'));
  $completionPct   = $totalReviews > 0 ? round($totalCompleted / $totalReviews * 100) : 0;
  $allRatings      = array_filter(array_column($summary, 'avg_rating'));
  $overallAvg      = count($allRatings) > 0 ? round(array_sum($allRatings) / count($allRatings), 2) : 0;
?>

<?php if ($selectedCycle): ?>
<div class="grid grid-cols-4 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600"><?= esc($selectedCycle['name']) ?></div>
    <div class="stat-label">Selected Cycle</div>
  </div>
  <div class="stat-card border-l-4 border-gray-400">
    <div class="stat-value"><?= $totalReviews ?></div>
    <div class="stat-label">Total Reviews</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600"><?= $completionPct ?>%</div>
    <div class="stat-label">Completion Rate</div>
  </div>
  <div class="stat-card border-l-4 border-purple-400">
    <div class="stat-value text-purple-600"><?= $overallAvg ?> / 5</div>
    <div class="stat-label">Overall Avg Rating</div>
  </div>
</div>
<?php endif; ?>

<!-- Progress bar -->
<div class="card mb-6">
  <div class="card-body py-4">
    <div class="flex items-center justify-between text-sm mb-2">
      <span class="font-medium">Overall Completion</span>
      <span class="text-gray-500"><?= $totalCompleted ?> / <?= $totalReviews ?> reviews completed</span>
    </div>
    <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-4">
      <div class="bg-green-500 h-4 rounded-full transition-all" style="width:<?= $completionPct ?>%"></div>
    </div>
  </div>
</div>

<!-- Department breakdown -->
<div class="card">
  <div class="card-header"><h3 class="card-title">Department-wise Breakdown</h3></div>
  <div class="card-body p-0">
    <?php if (empty($summary)): ?>
      <p class="p-6 text-center text-gray-400 text-sm">No review data for this cycle.</p>
    <?php else: ?>
    <table class="data-table" id="perf-report-table">
      <thead>
        <tr>
          <th>Department</th>
          <th>Total</th>
          <th>Completed</th>
          <th>Pending</th>
          <th>Completion %</th>
          <th>Avg Rating</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($summary as $s):
          $dPct = $s['total'] > 0 ? round($s['completed']/$s['total']*100) : 0;
        ?>
        <tr>
          <td class="font-medium text-sm"><?= esc($s['dept_name'] ?? 'Unassigned') ?></td>
          <td class="text-center"><?= $s['total'] ?></td>
          <td class="text-center text-green-600 font-semibold"><?= $s['completed'] ?></td>
          <td class="text-center text-yellow-500"><?= $s['total'] - $s['completed'] ?></td>
          <td class="text-center">
            <div class="flex items-center gap-2">
              <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-green-500 h-2 rounded-full" style="width:<?= $dPct ?>%"></div>
              </div>
              <span class="text-sm <?= $dPct >= 80 ? 'text-green-600' : ($dPct >= 50 ? 'text-yellow-600' : 'text-red-500') ?>"><?= $dPct ?>%</span>
            </div>
          </td>
          <td class="text-center">
            <?php if ($s['avg_rating']): ?>
            <span class="font-semibold text-purple-600"><?= number_format($s['avg_rating'], 2) ?></span>
            <span class="text-gray-400 text-xs"> / 5</span>
            <?php else: ?>
            <span class="text-gray-300">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ if($('#perf-report-table').length) initDataTable('#perf-report-table', {paging:false}); });</script>
<?= $this->endSection() ?>
