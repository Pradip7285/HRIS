<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Attendance</h1>
    <p class="page-subtitle"><?= date('F Y', strtotime($month.'-01')) ?></p>
  </div>
  <a href="<?= base_url('ess') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex items-center gap-3">
      <label class="text-sm text-gray-500">Month:</label>
      <input type="month" name="month" value="<?= $month ?>" class="form-control text-sm w-44" onchange="this.form.submit()">
    </form>
  </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
  <?php
  $cards = [
    ['label'=>'Present', 'val'=>$stats['present'], 'color'=>'green'],
    ['label'=>'Absent',  'val'=>$stats['absent'],  'color'=>'red'],
    ['label'=>'Half Day','val'=>$stats['halfday'], 'color'=>'yellow'],
    ['label'=>'On Leave','val'=>$stats['on_leave'],'color'=>'blue'],
    ['label'=>'WFH',     'val'=>$stats['wfh'],     'color'=>'indigo'],
  ];
  foreach ($cards as $c): ?>
  <div class="stat-card border-l-4 border-<?= $c['color'] ?>-400 text-center">
    <div class="stat-value text-<?= $c['color'] ?>-600"><?= $c['val'] ?></div>
    <div class="stat-label"><?= $c['label'] ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="att-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Day</th>
          <th>Status</th>
          <th>Check In</th>
          <th>Check Out</th>
          <th>Hours</th>
          <th>Shift</th>
          <th>Remarks</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $statusBadge = [
          'Present'=>'badge-green','Absent'=>'badge-red','Half Day'=>'badge-yellow',
          'On Leave'=>'badge-blue','Work From Home'=>'badge-indigo','Holiday'=>'badge-purple',
          'Weekend'=>'badge-gray',
        ];
        foreach ($records as $r): ?>
        <tr>
          <td class="font-medium text-sm"><?= date('d M Y', strtotime($r['attendance_date'])) ?></td>
          <td class="text-sm text-gray-500"><?= date('D', strtotime($r['attendance_date'])) ?></td>
          <td><span class="badge <?= $statusBadge[$r['status']] ?? 'badge-gray' ?> text-xs"><?= $r['status'] ?></span></td>
          <td class="font-mono text-sm"><?= $r['check_in'] ? date('H:i', strtotime($r['check_in'])) : '—' ?></td>
          <td class="font-mono text-sm"><?= $r['check_out'] ? date('H:i', strtotime($r['check_out'])) : '—' ?></td>
          <td class="text-sm"><?= $r['working_hours'] ? number_format($r['working_hours'], 1).'h' : '—' ?></td>
          <td class="text-sm text-gray-500"><?= esc($r['shift_name'] ?? '—') ?></td>
          <td class="text-xs text-gray-400"><?= esc($r['remarks'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ initDataTable('#att-table', {paging:false, order:[[0,'asc']], language:{emptyTable:'No attendance records for this month.'}}); });</script>
<?= $this->endSection() ?>
