<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Performance Management</h1>
    <p class="page-subtitle">Manage appraisal cycles, KPIs and employee reviews</p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('performance/cycles') ?>" class="btn-secondary btn-md">Manage Cycles</a>
    <a href="<?= base_url('performance/reviews') ?>" class="btn-primary btn-md">View Reviews</a>
  </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
  <?php
  $cards = [
    ['label'=>'Total Cycles',    'val'=>$stats['total_cycles'],   'color'=>'blue'],
    ['label'=>'Active Cycles',   'val'=>$stats['active_cycles'],  'color'=>'green'],
    ['label'=>'Active KPIs',     'val'=>$stats['total_kpis'],     'color'=>'indigo'],
    ['label'=>'Total Reviews',   'val'=>$stats['total_reviews'],  'color'=>'purple'],
    ['label'=>'Completed',       'val'=>$stats['completed'],      'color'=>'green'],
    ['label'=>'Pending',         'val'=>$stats['pending'],        'color'=>'yellow'],
  ];
  foreach ($cards as $c):
  ?>
  <div class="stat-card border-l-4 border-<?= $c['color'] ?>-400">
    <div class="stat-value text-<?= $c['color'] ?>-600"><?= number_format($c['val']) ?></div>
    <div class="stat-label"><?= $c['label'] ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Active Cycle Info -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Current Active Cycle</h3></div>
    <div class="card-body">
      <?php if ($activeCycle): ?>
      <div class="space-y-3">
        <div>
          <h4 class="text-lg font-bold text-gray-900 dark:text-white"><?= esc($activeCycle['name']) ?></h4>
          <span class="badge badge-green mt-1"><?= $activeCycle['status'] ?></span>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-400">
          <div><span class="font-medium">Period:</span> <?= date('d M Y', strtotime($activeCycle['from_date'])) ?> — <?= date('d M Y', strtotime($activeCycle['to_date'])) ?></div>
          <?php if ($activeCycle['review_start_date']): ?>
          <div><span class="font-medium">Review:</span> <?= date('d M Y', strtotime($activeCycle['review_start_date'])) ?> — <?= date('d M Y', strtotime($activeCycle['review_end_date'])) ?></div>
          <?php endif; ?>
        </div>
        <?php if ($stats['total_reviews'] > 0): ?>
        <div>
          <div class="flex justify-between text-xs text-gray-500 mb-1">
            <span>Completion Progress</span>
            <span><?= $stats['completed'] ?> / <?= $stats['total_reviews'] ?></span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-green-500 h-2 rounded-full" style="width:<?= $stats['total_reviews'] > 0 ? round($stats['completed']/$stats['total_reviews']*100) : 0 ?>%"></div>
          </div>
        </div>
        <?php endif; ?>
        <a href="<?= base_url('performance/reviews?cycle_id='.$activeCycle['id']) ?>" class="btn-primary btn-sm">View All Reviews</a>
      </div>
      <?php else: ?>
      <div class="text-center py-8 text-gray-400">
        <p class="mb-3">No active cycle at the moment.</p>
        <a href="<?= base_url('performance/cycles') ?>" class="btn-primary btn-sm">Create a Cycle</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Recent Reviews -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Recent Reviews</h3>
      <a href="<?= base_url('performance/reviews') ?>" class="text-xs text-blue-500 hover:underline">View all</a>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700">
      <?php if (empty($recentReviews)): ?>
        <div class="p-6 text-center text-gray-400 text-sm">No reviews yet.</div>
      <?php else: ?>
      <?php
      $statusBadge = [
        'Pending'        => 'badge-gray',
        'Self Review'    => 'badge-yellow',
        'Manager Review' => 'badge-blue',
        'Completed'      => 'badge-green',
      ];
      foreach ($recentReviews as $r): ?>
      <div class="p-3 flex items-center justify-between">
        <div>
          <p class="font-medium text-sm text-gray-800 dark:text-white"><?= esc($r['employee_name']) ?></p>
          <p class="text-xs text-gray-400"><?= esc($r['cycle_name']) ?></p>
        </div>
        <div class="text-right">
          <span class="badge <?= $statusBadge[$r['status']] ?? 'badge-gray' ?> text-xs"><?= $r['status'] ?></span>
          <?php if ($r['final_rating']): ?>
          <div class="text-xs text-gray-500 mt-1"><?= number_format($r['final_rating'], 1) ?> / 5.0</div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
  <a href="<?= base_url('performance/cycles') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Appraisal Cycles</p>
        <p class="text-xs text-gray-400">Create &amp; manage review periods</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('performance/kpis') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">KPI Library</p>
        <p class="text-xs text-gray-400">Define &amp; manage key metrics</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('performance/reviews') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Reviews</p>
        <p class="text-xs text-gray-400">Employee appraisal forms</p>
      </div>
    </div>
  </a>
</div>

<?= $this->endSection() ?>
