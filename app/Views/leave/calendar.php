<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Calendar</h1>
    <p class="page-subtitle"><?= date('F Y', strtotime($month.'-01')) ?></p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('leave/calendar?month='.date('Y-m', strtotime($month.'-01 -1 month'))) ?>" class="btn-secondary btn-sm">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <span class="btn-secondary btn-sm font-semibold"><?= date('M Y', strtotime($month.'-01')) ?></span>
    <a href="<?= base_url('leave/calendar?month='.date('Y-m', strtotime($month.'-01 +1 month'))) ?>" class="btn-secondary btn-sm">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
  </div>
</div>

<?php
$startDt   = new DateTime($month.'-01');
$daysInMonth = (int)$startDt->format('t');
$firstDow  = (int)$startDt->format('N'); // 1=Mon..7=Sun

// Build holiday lookup
$holidayLookup = [];
foreach ($holidays as $h) {
    $holidayLookup[$h['holiday_date']] = $h['name'];
}

// Build leave lookup: date => [employees on leave]
$leaveLookup = [];
foreach ($approved as $lr) {
    $from = new DateTime($lr['from_date']);
    $to   = new DateTime($lr['to_date']);
    $cursor = clone $from;
    while ($cursor <= $to) {
        $key = $cursor->format('Y-m-d');
        if (!isset($leaveLookup[$key])) $leaveLookup[$key] = [];
        $leaveLookup[$key][] = $lr;
        $cursor->modify('+1 day');
    }
}
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Calendar Grid -->
  <div class="lg:col-span-2 card">
    <div class="card-body p-4">
      <!-- Day headers -->
      <div class="grid grid-cols-7 mb-2">
        <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dayLabel): ?>
          <div class="text-center text-xs font-medium text-gray-500 py-2"><?= $dayLabel ?></div>
        <?php endforeach; ?>
      </div>
      <!-- Calendar cells -->
      <div class="grid grid-cols-7 gap-1">
        <!-- Empty cells before month start -->
        <?php for ($i = 1; $i < $firstDow; $i++): ?>
          <div class="h-20 rounded-lg"></div>
        <?php endfor; ?>
        <!-- Day cells -->
        <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
          <?php
          $dateStr = $month.'-'.str_pad($day, 2, '0', STR_PAD_LEFT);
          $dow     = date('N', strtotime($dateStr));
          $isWeekend  = in_array($dow, [6, 7]);
          $isHoliday  = isset($holidayLookup[$dateStr]);
          $isToday    = $dateStr === date('Y-m-d');
          $onLeave    = $leaveLookup[$dateStr] ?? [];
          $bgClass = $isToday ? 'bg-blue-50 dark:bg-blue-900/30 border border-blue-300' :
                     ($isHoliday ? 'bg-red-50 dark:bg-red-900/10 border border-red-200' :
                     ($isWeekend ? 'bg-gray-50 dark:bg-gray-700/50' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'));
          ?>
          <div class="h-20 rounded-lg p-1 text-xs overflow-hidden <?= $bgClass ?>">
            <div class="flex justify-between items-start mb-1">
              <span class="font-semibold <?= $isToday ? 'text-blue-600' : ($isWeekend ? 'text-gray-400' : 'text-gray-700 dark:text-gray-300') ?>"><?= $day ?></span>
              <?php if ($isHoliday): ?><span class="text-red-400" title="<?= esc($holidayLookup[$dateStr]) ?>">H</span><?php endif; ?>
            </div>
            <?php foreach (array_slice($onLeave, 0, 2) as $l): ?>
              <div class="truncate px-1 rounded text-white text-xs" style="background:<?= esc($l['color']) ?>">
                <?= esc(explode(' ', $l['name'])[0]) ?>
              </div>
            <?php endforeach; ?>
            <?php if (count($onLeave) > 2): ?>
              <div class="text-gray-400 text-xs">+<?= count($onLeave) - 2 ?> more</div>
            <?php endif; ?>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <!-- Sidebar: On Leave This Month + Holidays -->
  <div class="lg:col-span-1 space-y-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">On Leave This Month</h3></div>
      <div class="card-body">
        <?php if (empty($approved)): ?>
          <p class="text-sm text-gray-400 text-center py-4">No approved leaves this month.</p>
        <?php else: ?>
        <div class="space-y-3">
          <?php foreach ($approved as $lr): ?>
          <div class="flex items-start gap-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50">
            <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0" style="background:<?= esc($lr['color']) ?>"></div>
            <div class="min-w-0">
              <p class="text-sm font-medium text-gray-800 dark:text-white truncate"><?= esc($lr['name']) ?></p>
              <p class="text-xs text-gray-500"><?= esc($lr['leave_type']) ?></p>
              <p class="text-xs text-gray-400"><?= date('d M', strtotime($lr['from_date'])) ?> — <?= date('d M', strtotime($lr['to_date'])) ?> (<?= $lr['total_days'] ?> days)</p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Holidays</h3></div>
      <div class="card-body">
        <?php if (empty($holidays)): ?>
          <p class="text-sm text-gray-400 text-center py-4">No holidays this month.</p>
        <?php else: ?>
        <div class="space-y-2">
          <?php foreach ($holidays as $h): ?>
          <div class="flex items-center gap-3">
            <div class="text-center min-w-[36px]">
              <div class="text-lg font-bold text-red-500 leading-none"><?= date('d', strtotime($h['holiday_date'])) ?></div>
              <div class="text-xs text-gray-400"><?= date('D', strtotime($h['holiday_date'])) ?></div>
            </div>
            <div>
              <p class="text-sm font-medium"><?= esc($h['name']) ?></p>
              <p class="text-xs text-gray-400"><?= $h['type'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
