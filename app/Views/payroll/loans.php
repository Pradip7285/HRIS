<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Loans</h1>
    <p class="page-subtitle">Employee loan management and EMI tracking</p>
  </div>
  <button onclick="document.getElementById('loan-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Loan</button>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600">₹<?= number_format($totalActive, 0) ?></div>
    <div class="stat-label">Outstanding (Active Loans)</div>
  </div>
  <div class="stat-card border-l-4 border-yellow-400">
    <div class="stat-value text-yellow-600"><?= $pendingCount ?></div>
    <div class="stat-label">Pending Approval</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600"><?= count(array_filter($loans, fn($l) => $l['status'] === 'Active')) ?></div>
    <div class="stat-label">Active Loans</div>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="loan-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Loan Type</th>
          <th>Amount</th>
          <th>EMI</th>
          <th>Tenure</th>
          <th>Interest</th>
          <th>Outstanding</th>
          <th>Disburse Date</th>
          <th>Status</th>
          <th class="no-sort">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($loans as $l):
          $badge = ['Active'=>'badge-green','Closed'=>'badge-gray','Pending Approval'=>'badge-yellow'];
        ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($l['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($l['employee_code']) ?></div>
          </td>
          <td class="text-sm"><?= esc($l['loan_type'] ?? '—') ?></td>
          <td class="font-mono text-sm text-right">₹<?= number_format($l['amount'], 0) ?></td>
          <td class="font-mono text-sm text-right">₹<?= number_format($l['emi_amount'], 0) ?></td>
          <td class="text-center text-sm"><?= $l['tenure_months'] ?> mo</td>
          <td class="text-center text-sm"><?= $l['interest_rate'] ?>%</td>
          <td class="font-mono text-sm text-right font-semibold <?= $l['outstanding_amount'] > 0 ? 'text-red-500' : 'text-green-500' ?>">
            ₹<?= number_format($l['outstanding_amount'], 0) ?>
          </td>
          <td class="text-sm"><?= date('d M Y', strtotime($l['disbursement_date'])) ?></td>
          <td><span class="badge <?= $badge[$l['status']] ?? 'badge-gray' ?> text-xs"><?= $l['status'] ?></span></td>
          <td class="text-right">
            <?php if ($l['status'] === 'Pending Approval'): ?>
            <button onclick="loanAction('approve',<?= $l['id'] ?>)" class="btn-success btn-sm mr-1">Approve</button>
            <button onclick="loanAction('reject',<?= $l['id'] ?>)" class="btn-danger btn-sm">Reject</button>
            <?php elseif ($l['status'] === 'Active'): ?>
            <button onclick="loanAction('reject',<?= $l['id'] ?>)" class="btn-secondary btn-sm">Close</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- New Loan Modal -->
<div id="loan-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title">New Loan Request</h3>
      <button onclick="document.getElementById('loan-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="loan-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label">Employee <span class="text-red-500">*</span></label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?>
              <option value="<?= $e['id'] ?>"><?= esc($e['name']) ?> (<?= esc($e['employee_code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Loan Type <span class="text-red-500">*</span></label>
            <select name="loan_type" class="form-select" required>
              <?php foreach (['Personal Loan','Medical Loan','Education Loan','Vehicle Loan','Home Loan','Emergency Loan'] as $lt): ?>
                <option value="<?= $lt ?>"><?= $lt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Amount (₹) <span class="text-red-500">*</span></label>
            <input type="number" name="amount" class="form-control" required step="1000" min="1000" id="loan-amount" oninput="calcEmi()">
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Tenure (months) <span class="text-red-500">*</span></label>
            <input type="number" name="tenure_months" class="form-control" required min="1" max="120" id="loan-tenure" oninput="calcEmi()">
          </div>
          <div class="form-group">
            <label class="form-label">Interest Rate (%)</label>
            <input type="number" name="interest_rate" class="form-control" step="0.01" value="0" id="loan-rate" oninput="calcEmi()">
          </div>
          <div class="form-group">
            <label class="form-label">EMI (₹)</label>
            <input type="number" name="emi_amount" class="form-control" step="0.01" id="loan-emi" placeholder="Auto-calculated">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Disbursement Date <span class="text-red-500">*</span></label>
          <input type="date" name="disbursement_date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Remarks</label>
          <textarea name="remarks" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('loan-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#loan-table'); });

function calcEmi() {
  const a = parseFloat(document.getElementById('loan-amount').value) || 0;
  const t = parseInt(document.getElementById('loan-tenure').value) || 0;
  const r = parseFloat(document.getElementById('loan-rate').value) || 0;
  if (a > 0 && t > 0) {
    let emi;
    if (r > 0) {
      const monthly = r / 12 / 100;
      emi = a * monthly * Math.pow(1+monthly,t) / (Math.pow(1+monthly,t) - 1);
    } else { emi = a / t; }
    document.getElementById('loan-emi').value = emi.toFixed(2);
  }
}

document.getElementById('loan-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('payroll/loans/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('loan-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error',j.message);
});

async function loanAction(action, id) {
  if (!confirm(action==='approve' ? 'Approve this loan?' : 'Close/Reject this loan?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch(`<?= base_url('payroll/loans') ?>/${action}/${id}`, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status==='success') setTimeout(()=>location.reload(),800);
}
</script>
<?= $this->endSection() ?>
