<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">System Settings</h1>
    <p class="page-subtitle">Configure application-wide settings</p>
  </div>
</div>

<form id="settings-form">
  <?= csrf_field() ?>
  <?php
  $groups = [
    'Organisation' => ['employee_code_prefix','employee_code_padding','financial_year_start','working_days_per_week'],
    'Payroll'      => ['payroll_currency','pf_applicability','esi_applicability','tds_applicability'],
    'Attendance'   => ['attendance_grace_minutes','overtime_threshold_minutes'],
    'Leave'        => ['leave_year_type'],
    'Email'        => ['smtp_host','smtp_port','smtp_user','smtp_from_email','smtp_from_name'],
    'HR Policy'    => ['probation_period_months','notice_period_days'],
  ];
  $descriptions = [
    'employee_code_prefix'    => 'Prefix for employee codes (e.g. EMP)',
    'employee_code_padding'   => 'Zero-padding for employee number (e.g. 4 → EMP0001)',
    'financial_year_start'    => 'Month financial year starts (1-12)',
    'working_days_per_week'   => 'Standard working days per week',
    'payroll_currency'        => 'Currency code (INR, USD, etc.)',
    'pf_applicability'        => 'Apply PF deduction (yes/no)',
    'esi_applicability'       => 'Apply ESI deduction (yes/no)',
    'tds_applicability'       => 'Apply TDS deduction (yes/no)',
    'attendance_grace_minutes'=> 'Minutes grace period before marking Late',
    'overtime_threshold_minutes'=>'Minutes beyond shift before counting as OT',
    'leave_year_type'         => 'calendar=Jan-Dec, financial=Apr-Mar',
    'smtp_host'               => 'SMTP server hostname',
    'smtp_port'               => 'SMTP port (587 for TLS)',
    'smtp_user'               => 'SMTP username/email',
    'smtp_from_email'         => 'From email address',
    'smtp_from_name'          => 'From display name',
    'probation_period_months' => 'Default probation period in months',
    'notice_period_days'      => 'Default notice period in days',
  ];
  $i = 0;
  ?>
  <div class="space-y-6">
    <?php foreach ($groups as $groupName => $keys): ?>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><?= $groupName ?> Settings</h3>
        </div>
        <div class="card-body">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php foreach ($keys as $key): ?>
              <?php $val = $settingsMap[$key] ?? ''; ?>
              <input type="hidden" name="keys[]" value="<?= esc($key) ?>">
              <div class="form-group">
                <label class="form-label"><?= ucwords(str_replace('_',' ',$key)) ?></label>
                <input type="text" name="values[]" value="<?= esc($val) ?>" class="form-control" placeholder="<?= esc($descriptions[$key] ?? '') ?>">
                <p class="form-hint text-xs text-gray-400 mt-1"><?= esc($descriptions[$key] ?? '') ?></p>
              </div>
              <?php $i++; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary btn-md">Save All Settings</button>
  </div>
</form>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('settings-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('admin/settings/update') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') toast('success', j.message);
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
