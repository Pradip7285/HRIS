<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Training &amp; Development</h1>
    <p class="page-subtitle">Manage training programs, schedules and enrollments</p>
  </div>
  <a href="<?= base_url('training/schedules') ?>" class="btn-primary btn-md">+ New Schedule</a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400"><div class="stat-value text-blue-600"><?= $stats['programs'] ?></div><div class="stat-label">Active Programs</div></div>
  <div class="stat-card border-l-4 border-yellow-400"><div class="stat-value text-yellow-600"><?= $stats['scheduled'] ?></div><div class="stat-label">Scheduled</div></div>
  <div class="stat-card border-l-4 border-green-400"><div class="stat-value text-green-600"><?= $stats['ongoing'] ?></div><div class="stat-label">In Progress</div></div>
  <div class="stat-card border-l-4 border-indigo-400"><div class="stat-value text-indigo-600"><?= $stats['enrollments'] ?></div><div class="stat-label">Total Enrollments</div></div>
</div>

<!-- Quick links -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
  <a href="<?= base_url('training/programs') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Training Programs</p>
        <p class="text-xs text-gray-400">Manage program catalogue</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('training/schedules') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Schedules &amp; Batches</p>
        <p class="text-xs text-gray-400">Schedule batches &amp; enroll employees</p>
      </div>
    </div>
  </a>
</div>

<!-- Upcoming Training -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Upcoming Training Sessions</h3>
    <a href="<?= base_url('training/schedules') ?>" class="text-xs text-blue-500 hover:underline">View all</a>
  </div>
  <?php if (empty($upcoming)): ?>
    <div class="p-8 text-center text-gray-400 text-sm">No upcoming training sessions.</div>
  <?php else: ?>
  <div class="divide-y divide-gray-100 dark:divide-gray-700">
    <?php
    $typeBadge = ['Internal'=>'badge-blue','External'=>'badge-purple','Online'=>'badge-indigo'];
    foreach ($upcoming as $u): ?>
    <div class="p-4 flex items-center justify-between">
      <div>
        <p class="font-medium text-sm text-gray-800 dark:text-white"><?= esc($u['program_name']) ?></p>
        <p class="text-xs text-gray-400"><?= esc($u['batch_name'] ?? '') ?> &bull; <?= esc($u['venue'] ?? 'TBD') ?></p>
        <p class="text-xs text-gray-500 mt-1"><?= date('d M Y', strtotime($u['start_date'])) ?> &mdash; <?= date('d M Y', strtotime($u['end_date'])) ?></p>
      </div>
      <div class="text-right">
        <span class="badge <?= $typeBadge[$u['training_type']] ?? 'badge-gray' ?>"><?= $u['training_type'] ?></span>
        <p class="text-xs text-gray-400 mt-1"><?= $u['enrolled'] ?><?= $u['max_participants'] ? '/'.$u['max_participants'] : '' ?> enrolled</p>
        <a href="<?= base_url('training/schedules/view/'.$u['id']) ?>" class="text-xs text-blue-500 hover:underline">Manage</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
