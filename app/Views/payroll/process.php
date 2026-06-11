<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Process Payroll</h1>
    <p class="page-subtitle">Generate salary for a specific month</p>
  </div>
  <a href="<?= base_url('payroll/runs') ?>" class="btn-secondary btn-md">Back to Runs</a>
</div>

<div class="max-w-2xl">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Payroll Processing Parameters</h3>
    </div>
    <div class="card-body space-y-6">
      <div class="alert alert-info text-sm">
        <strong>Note:</strong> Payroll is calculated based on: Basic + Gross salary from employee salary records, attendance for the selected month, unpaid leave deductions, PF (12% of basic) and ESI (0.75% below ₹21,000 gross) statutory deductions.
      </div>
      <form id="process-form">
        <?= csrf_field() ?>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Month</label>
            <select name="month" class="form-select" required>
              <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Year</label>
            <select name="year" class="form-select" required>
              <?php for ($y = date('Y'); $y >= date('Y')-2; $y--): ?>
                <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>><?= $y ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 space-y-3 text-sm">
          <div class="font-semibold text-gray-700 dark:text-gray-300 mb-2">Calculation Formula:</div>
          <div class="flex justify-between"><span class="text-gray-500">Gross Salary</span><span>From employee salary record</span></div>
          <div class="flex justify-between text-red-500"><span>(-) Loss of Pay</span><span>(Basic / Working Days) × Absent Days</span></div>
          <div class="flex justify-between text-red-500"><span>(-) PF (Employee)</span><span>12% of Basic</span></div>
          <div class="flex justify-between text-red-500"><span>(-) ESI (Employee)</span><span>0.75% of Gross (if ≤ ₹21,000)</span></div>
          <div class="border-t border-gray-200 dark:border-gray-700 pt-2 flex justify-between font-bold text-green-600"><span>= Net Pay</span><span>Earned Gross − Deductions</span></div>
        </div>
        <div class="mt-6">
          <button type="submit" id="process-btn" class="btn-primary btn-md w-full">
            <svg class="h-5 w-5 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Generate Payroll
          </button>
        </div>
      </form>

      <div id="process-result" class="hidden mt-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-xl">
        <p class="text-green-700 dark:text-green-400 font-medium" id="result-msg"></p>
        <a href="<?= base_url('payroll/runs') ?>" class="inline-block mt-3 btn-success btn-sm">View Payroll Run</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('process-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('process-btn');
  btn.disabled = true; btn.textContent = 'Processing...';
  const r = await fetch('<?= base_url('payroll/process/run') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') {
    document.getElementById('result-msg').textContent = j.message;
    document.getElementById('process-result').classList.remove('hidden');
    btn.textContent = 'Regenerate Payroll';
    btn.disabled = false;
    toast('success', j.message);
  } else {
    toast('error', j.message);
    btn.disabled = false; btn.textContent = 'Generate Payroll';
  }
});
</script>
<?= $this->endSection() ?>
