<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Training</h1>
    <p class="page-subtitle">Enrolled programs and completion status</p>
  </div>
  <a href="<?= base_url('ess') ?>" class="btn-secondary btn-md">Back</a>
</div>

<?php if (empty($enrollments)): ?>
<div class="card p-12 text-center">
  <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
  <p class="text-gray-400">You are not enrolled in any training programs yet.</p>
</div>
<?php else: ?>

<?php
$upcoming   = array_filter($enrollments, fn($e) => strtotime($e['start_date']) >= strtotime(date('Y-m-d')) && $e['schedule_status'] !== 'Cancelled');
$past       = array_filter($enrollments, fn($e) => strtotime($e['end_date']) < strtotime(date('Y-m-d')) || $e['schedule_status'] === 'Completed');
$inProgress = array_filter($enrollments, fn($e) => strtotime($e['start_date']) <= strtotime(date('Y-m-d')) && strtotime($e['end_date']) >= strtotime(date('Y-m-d')) && $e['schedule_status'] !== 'Cancelled');
?>

<!-- Stats -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400 text-center">
    <div class="stat-value text-blue-600"><?= count($enrollments) ?></div>
    <div class="stat-label">Total Enrolled</div>
  </div>
  <div class="stat-card border-l-4 border-green-400 text-center">
    <div class="stat-value text-green-600"><?= count(array_filter($enrollments, fn($e) => $e['is_completed'])) ?></div>
    <div class="stat-label">Completed</div>
  </div>
  <div class="stat-card border-l-4 border-yellow-400 text-center">
    <div class="stat-value text-yellow-600"><?= count($upcoming) ?></div>
    <div class="stat-label">Upcoming</div>
  </div>
</div>

<div class="grid grid-cols-1 gap-4">
  <?php
  $sectionBadge = ['Scheduled'=>'badge-blue','In Progress'=>'badge-yellow','Completed'=>'badge-green','Cancelled'=>'badge-red'];
  $attBadge = ['Present'=>'badge-green','Absent'=>'badge-red','Partial'=>'badge-yellow'];
  foreach ($enrollments as $en): ?>
  <div class="card p-5">
    <div class="flex items-start gap-4">
      <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
      </div>
      <div class="flex-1">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="font-semibold text-gray-800 dark:text-white"><?= esc($en['program_name']) ?></p>
            <p class="text-xs text-gray-400"><?= esc($en['batch_name'] ?? 'Batch') ?> &bull; <?= esc($en['category'] ?? '') ?> &bull; <?= esc($en['training_type'] ?? '') ?></p>
          </div>
          <span class="badge <?= $sectionBadge[$en['schedule_status']] ?? 'badge-gray' ?> text-xs flex-shrink-0"><?= $en['schedule_status'] ?></span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3 text-sm">
          <div>
            <span class="text-xs text-gray-400">Start</span>
            <p class="font-medium"><?= date('d M Y', strtotime($en['start_date'])) ?></p>
          </div>
          <div>
            <span class="text-xs text-gray-400">End</span>
            <p class="font-medium"><?= date('d M Y', strtotime($en['end_date'])) ?></p>
          </div>
          <div>
            <span class="text-xs text-gray-400">Attendance</span>
            <p><?= $en['attendance'] ? '<span class="badge '.($attBadge[$en['attendance']]??'badge-gray').'">'.$en['attendance'].'</span>' : '—' ?></p>
          </div>
          <div>
            <span class="text-xs text-gray-400">Score</span>
            <p class="font-semibold"><?= $en['score'] !== null ? number_format($en['score'], 1).' / 100' : '—' ?></p>
          </div>
        </div>
        <?php if ($en['feedback']): ?>
        <div class="mt-2 text-xs text-gray-500 bg-gray-50 dark:bg-gray-700/50 rounded p-2">
          <span class="font-medium">Feedback:</span> <?= esc($en['feedback']) ?>
        </div>
        <?php endif; ?>
      </div>
      <?php if ($en['is_completed']): ?>
      <div class="flex-shrink-0">
        <span class="inline-flex items-center gap-1 text-green-600 text-sm font-semibold">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          Completed
        </span>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
