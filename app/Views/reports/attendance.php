<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Attendance Report</h1>
    <p class="page-subtitle"><?= date('F Y', strtotime($month.'-01')) ?></p>
  </div>
  <a href="<?= base_url('reports') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex items-center gap-3">
      <label class="text-sm text-gray-500">Month:</label>
      <input type="month" name="month" value="<?= $month ?>" class="form-control text-sm w-44" onchange="this.form.submit()">
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="att-report-table">
      <thead>
        <tr>
          <th>Department</th>
          <th>Employees</th>
          <th>Present Days</th>
          <th>Absent Days</th>
          <th>Half Day</th>
          <th>On Leave</th>
          <th>WFH</th>
          <th>Attendance %</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($summary as $s): ?>
        <tr>
          <td class="font-medium text-sm"><?= esc($s['dept_name'] ?? 'Unassigned') ?></td>
          <td class="text-center"><?= $s['employees'] ?></td>
          <td class="text-center text-green-600 font-semibold"><?= $s['present'] ?></td>
          <td class="text-center text-red-500"><?= $s['absent'] ?></td>
          <td class="text-center text-yellow-500"><?= $s['halfday'] ?></td>
          <td class="text-center text-blue-500"><?= $s['on_leave'] ?></td>
          <td class="text-center text-indigo-500"><?= $s['wfh'] ?></td>
          <td class="text-center">
            <?php $pct = $s['attendance_pct'] ?? 0; ?>
            <div class="flex items-center gap-2">
              <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-green-500 h-2 rounded-full" style="width:<?= $pct ?>%"></div>
              </div>
              <span class="text-sm font-semibold <?= $pct >= 90 ? 'text-green-600' : ($pct >= 75 ? 'text-yellow-600' : 'text-red-500') ?>"><?= $pct ?>%</span>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>$(document).ready(function(){ initDataTable('#att-report-table', {paging:false}); });</script>
<?= $this->endSection() ?>
