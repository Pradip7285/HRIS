<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Turnover Report</h1>
    <p class="page-subtitle">Year <?= $year ?></p>
  </div>
  <a href="<?= base_url('reports') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex items-center gap-3">
      <label class="text-sm text-gray-500">Year:</label>
      <select name="year" class="form-select text-sm w-28" onchange="this.form.submit()">
        <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
          <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </form>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-red-400">
    <div class="stat-value text-red-600"><?= number_format($totalExit) ?></div>
    <div class="stat-label">Total Exits (<?= $year ?>)</div>
  </div>
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600"><?= number_format($avgHeadcount) ?></div>
    <div class="stat-label">Current Headcount</div>
  </div>
  <div class="stat-card border-l-4 <?= $turnoverRate > 15 ? 'border-red-400' : ($turnoverRate > 8 ? 'border-yellow-400' : 'border-green-400') ?>">
    <div class="stat-value <?= $turnoverRate > 15 ? 'text-red-600' : ($turnoverRate > 8 ? 'text-yellow-600' : 'text-green-600') ?>"><?= $turnoverRate ?>%</div>
    <div class="stat-label">Annual Turnover Rate</div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Monthly exits -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Monthly Exits — <?= $year ?></h3></div>
    <div class="card-body">
      <?php
      $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
      $byMon = [];
      foreach ($monthly as $m) { $byMon[(int)$m['mon']] = (int)$m['exits']; }
      $maxExit = max(array_values($byMon) ?: [1]);
      for ($m = 1; $m <= 12; $m++):
        $exits = $byMon[$m] ?? 0; ?>
      <div class="flex items-center gap-3 mb-2">
        <span class="text-xs text-gray-400 w-8"><?= $months[$m-1] ?></span>
        <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-5">
          <?php if ($exits > 0): ?>
          <div class="bg-red-400 h-5 rounded-full flex items-center justify-end pr-2" style="width:<?= max(round($exits/$maxExit*100),8) ?>%">
            <span class="text-xs text-white font-semibold"><?= $exits ?></span>
          </div>
          <?php endif; ?>
        </div>
        <?php if ($exits === 0): ?><span class="text-xs text-gray-300">0</span><?php endif; ?>
      </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- By Department -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Exits by Department</h3></div>
    <div class="card-body p-0">
      <?php if (empty($byDept)): ?>
        <p class="p-6 text-center text-gray-400 text-sm">No exits recorded for <?= $year ?>.</p>
      <?php else: ?>
      <table class="data-table" id="dept-exit-table">
        <thead>
          <tr>
            <th>Department</th>
            <th>Exits</th>
            <th>% of Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($byDept as $d): ?>
          <tr>
            <td class="font-medium text-sm"><?= esc($d['dept_name'] ?? 'Unassigned') ?></td>
            <td class="text-center text-red-500 font-semibold"><?= $d['exits'] ?></td>
            <td class="text-center text-sm text-gray-500">
              <?= $totalExit > 0 ? round($d['exits']/$totalExit*100, 1) : 0 ?>%
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ if($('#dept-exit-table').length) initDataTable('#dept-exit-table', {paging:false}); });</script>
<?= $this->endSection() ?>
