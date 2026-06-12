<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Full & Final Settlement</h1>
    <p class="page-subtitle">Calculate and process exit settlements</p>
  </div>
  <a href="<?= base_url('hr/exit') ?>" class="btn-secondary btn-md">← Exit Requests</a>
</div>

<?php if (count($pendingExits)): ?>
<div class="card mb-6">
  <div class="card-header"><h3 class="card-title text-yellow-600">Pending F&F Settlements</h3></div>
  <div class="card-body p-0">
    <table class="w-full text-sm">
      <thead><tr class="border-b border-gray-200 dark:border-gray-700 text-left"><th class="px-4 py-2">Employee</th><th class="px-4 py-2">Last Working Day</th><th class="px-4 py-2 no-sort">Action</th></tr></thead>
      <tbody>
        <?php foreach ($pendingExits as $ex): ?>
        <tr class="border-b border-gray-100 dark:border-gray-800">
          <td class="px-4 py-2">
            <div class="font-medium"><?= esc($ex['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($ex['employee_code']) ?></div>
          </td>
          <td class="px-4 py-2"><?= $ex['last_working_date'] ? date('d M Y', strtotime($ex['last_working_date'])) : '—' ?></td>
          <td class="px-4 py-2">
            <button onclick="openFnf(<?= $ex['id'] ?>, <?= $ex['employee_id'] ?>, '<?= esc($ex['employee_name']) ?>', '<?= $ex['last_working_date'] ?>')" class="btn-primary btn-sm">Process F&F</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Settlement Records</h3></div>
  <div class="card-body p-0">
    <table class="data-table" id="fnf-table">
      <thead>
        <tr><th>Employee</th><th>Last Day</th><th>Total Earnings</th><th>Deductions</th><th>Net Payable</th><th>Status</th><th class="no-sort">Action</th></tr>
      </thead>
      <tbody>
        <?php
        $badge = ['Draft'=>'badge-gray','Approved'=>'badge-green','Paid'=>'badge-blue'];
        foreach ($settlements as $s): ?>
        <tr>
          <td><div class="font-medium text-sm"><?= esc($s['employee_name']) ?></div><div class="text-xs text-gray-400"><?= esc($s['employee_code']) ?></div></td>
          <td class="text-sm"><?= $s['last_working_date'] ? date('d M Y', strtotime($s['last_working_date'])) : '—' ?></td>
          <td class="text-sm font-semibold text-green-600">₹<?= number_format($s['total_earnings'], 2) ?></td>
          <td class="text-sm font-semibold text-red-600">₹<?= number_format($s['total_deductions'], 2) ?></td>
          <td class="text-sm font-bold text-blue-600">₹<?= number_format($s['net_payable'], 2) ?></td>
          <td><span class="badge <?= $badge[$s['status']] ?? 'badge-gray' ?> text-xs"><?= $s['status'] ?></span></td>
          <td>
            <?php if ($s['status'] === 'Draft'): ?>
              <button onclick="approveFnf(<?= $s['id'] ?>)" class="btn-success btn-sm">Approve</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- F&F Calculation Modal -->
<div id="fnf-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-3xl">
    <div class="modal-header">
      <h3 class="modal-title" id="fnf-emp-name">F&F Settlement</h3>
      <button onclick="document.getElementById('fnf-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="fnf-form">
      <?= csrf_field() ?>
      <input type="hidden" name="employee_id" id="fnf-emp-id">
      <input type="hidden" name="exit_request_id" id="fnf-exit-id">
      <div class="modal-body">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Earnings -->
          <div>
            <h4 class="font-semibold text-green-600 mb-3 pb-1 border-b border-green-200">Earnings</h4>
            <div class="space-y-3">
              <div class="form-row cols-2"><div class="form-group"><label class="form-label text-xs">Last Working Date</label><input type="date" name="last_working_date" id="fnf-lwd" class="form-control text-sm" onchange="autoCalc()"></div><div class="form-group"><label class="form-label text-xs">Salary Days</label><input type="number" name="salary_days" id="fnf-days" class="form-control text-sm" onchange="calcNet()"></div></div>
              <div class="form-group"><label class="form-label text-xs">Salary Amount (₹)</label><input type="number" name="salary_amount" id="fnf-sal" class="form-control text-sm" step="0.01" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Notice Pay (₹)</label><input type="number" name="notice_pay" id="fnf-notice" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Leave Encashment (₹)</label><input type="number" name="leave_encashment" id="fnf-leave" class="form-control text-sm" step="0.01" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Gratuity (₹)</label><input type="number" name="gratuity" id="fnf-gratuity" class="form-control text-sm" step="0.01" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Bonus (₹)</label><input type="number" name="bonus" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Other Earnings (₹)</label><input type="number" name="other_earnings" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
            </div>
          </div>
          <!-- Deductions -->
          <div>
            <h4 class="font-semibold text-red-600 mb-3 pb-1 border-b border-red-200">Deductions</h4>
            <div class="space-y-3">
              <div class="form-group"><label class="form-label text-xs">PF Deduction (₹)</label><input type="number" name="pf_deduction" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">TDS/Tax (₹)</label><input type="number" name="tax_deduction" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Loan Recovery (₹)</label><input type="number" name="loan_recovery" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Advance Recovery (₹)</label><input type="number" name="advance_recovery" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
              <div class="form-group"><label class="form-label text-xs">Other Deductions (₹)</label><input type="number" name="other_deductions" class="form-control text-sm" step="0.01" value="0" onchange="calcNet()"></div>
            </div>
            <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
              <div class="flex justify-between text-sm mb-1"><span class="text-gray-600">Total Earnings:</span><span class="font-semibold text-green-600" id="total-earn">₹0</span></div>
              <div class="flex justify-between text-sm mb-1"><span class="text-gray-600">Total Deductions:</span><span class="font-semibold text-red-600" id="total-ded">₹0</span></div>
              <div class="flex justify-between border-t border-blue-200 pt-2 mt-2"><span class="font-bold">Net Payable:</span><span class="text-xl font-bold text-blue-600" id="net-pay">₹0</span></div>
            </div>
          </div>
        </div>
        <div class="mt-4 form-row cols-2">
          <div class="form-group"><label class="form-label text-xs">Settlement Date</label><input type="date" name="settlement_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
          <div class="form-group"><label class="form-label text-xs">Remarks</label><input type="text" name="remarks" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('fnf-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="button" onclick="autoCalc()" class="btn-secondary btn-md">Auto Calculate</button>
        <button type="submit" class="btn-primary btn-md">Save Settlement</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#fnf-table'); });
let fnfExitId = null;

function openFnf(exitId, empId, name, lwd) {
  fnfExitId = exitId;
  document.getElementById('fnf-emp-name').textContent = 'F&F — ' + name;
  document.getElementById('fnf-emp-id').value = empId;
  document.getElementById('fnf-exit-id').value = exitId;
  document.getElementById('fnf-lwd').value = lwd || '';
  document.getElementById('fnf-modal').classList.remove('hidden');
  autoCalc();
}

async function autoCalc() {
  if (!fnfExitId) return;
  const r = await fetch('<?= base_url('hr/exit/calculate') ?>/' + fnfExitId, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  document.getElementById('fnf-days').value = j.salary_days || '';
  document.getElementById('fnf-sal').value = j.salary_amount || 0;
  document.getElementById('fnf-leave').value = j.leave_encashment || 0;
  document.getElementById('fnf-gratuity').value = j.gratuity || 0;
  calcNet();
}

function calcNet() {
  const earn = ['fnf-sal','fnf-notice','fnf-leave','fnf-gratuity'];
  const ded  = ['pf_deduction','tax_deduction','loan_recovery','advance_recovery','other_deductions','bonus','other_earnings'];
  let e = 0, d = 0;
  document.querySelectorAll('#fnf-form input[name$="_amount"], #fnf-form input[name="salary_amount"], #fnf-form input[name="notice_pay"], #fnf-form input[name="leave_encashment"], #fnf-form input[name="gratuity"], #fnf-form input[name="bonus"], #fnf-form input[name="other_earnings"]').forEach(i => e += parseFloat(i.value)||0);
  document.querySelectorAll('#fnf-form input[name="pf_deduction"], #fnf-form input[name="tax_deduction"], #fnf-form input[name="loan_recovery"], #fnf-form input[name="advance_recovery"], #fnf-form input[name="other_deductions"]').forEach(i => d += parseFloat(i.value)||0);
  document.getElementById('total-earn').textContent = '₹' + e.toFixed(2);
  document.getElementById('total-ded').textContent  = '₹' + d.toFixed(2);
  document.getElementById('net-pay').textContent    = '₹' + (e - d).toFixed(2);
}

document.getElementById('fnf-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('hr/fnf/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

async function approveFnf(id) {
  const res = await Swal.fire({title:'Approve Settlement?',icon:'question',showCancelButton:true,confirmButtonText:'Approve'});
  if (!res.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('hr/fnf/approve') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}
</script>
<?= $this->endSection() ?>
