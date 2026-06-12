<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Expense Claims</h1>
    <p class="page-subtitle">Employee expense reimbursements and approvals</p>
  </div>
  <button onclick="document.getElementById('create-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Claim</button>
</div>

<!-- Summary -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <div class="stat-card border-t-4 border-yellow-400 text-center">
    <div class="stat-value text-yellow-600"><?= $summary['pending'] ?></div>
    <div class="stat-label">Pending Approval</div>
  </div>
  <div class="stat-card border-t-4 border-green-400 text-center">
    <div class="stat-value text-green-600">₹<?= number_format($summary['approved']/100000, 2) ?>L</div>
    <div class="stat-label">Approved</div>
  </div>
  <div class="stat-card border-t-4 border-blue-400 text-center">
    <div class="stat-value text-blue-600">₹<?= number_format($summary['paid']/100000, 2) ?>L</div>
    <div class="stat-label">Paid Out</div>
  </div>
  <div class="stat-card border-t-4 border-gray-400 text-center">
    <div class="stat-value text-gray-600">₹<?= number_format($summary['total']/100000, 2) ?>L</div>
    <div class="stat-label">Total This Year</div>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="claims-table">
      <thead>
        <tr><th>Claim #</th><th>Employee</th><th>Title</th><th>Date</th><th>Amount</th><th>Status</th><th>Approved By</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $badge = ['Draft'=>'badge-gray','Submitted'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red','Paid'=>'badge-blue'];
        foreach ($claims as $c): ?>
        <tr>
          <td class="font-mono text-xs text-gray-600"><?= esc($c['claim_number'] ?? '—') ?></td>
          <td>
            <div class="font-medium text-sm"><?= esc($c['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($c['employee_code']) ?></div>
          </td>
          <td class="text-sm"><?= esc($c['title']) ?></td>
          <td class="text-sm text-gray-500"><?= date('d M Y', strtotime($c['claim_date'])) ?></td>
          <td class="font-semibold text-sm">₹<?= number_format($c['total_amount'], 2) ?></td>
          <td><span class="badge <?= $badge[$c['status']] ?? 'badge-gray' ?> text-xs"><?= $c['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($c['approved_by_name'] ?: '—') ?></td>
          <td>
            <div class="flex gap-1 flex-wrap">
              <button onclick="viewClaim(<?= $c['id'] ?>)" class="btn-secondary btn-sm">View</button>
              <?php if ($c['status'] === 'Submitted'): ?>
                <button onclick="approveClaim(<?= $c['id'] ?>)" class="btn-success btn-sm">Approve</button>
                <button onclick="rejectClaim(<?= $c['id'] ?>)" class="btn-danger btn-sm">Reject</button>
              <?php elseif ($c['status'] === 'Approved'): ?>
                <button onclick="markPaid(<?= $c['id'] ?>)" class="btn-primary btn-sm">Mark Paid</button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Modal -->
<div id="create-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-3xl">
    <div class="modal-header">
      <h3 class="modal-title">New Expense Claim</h3>
      <button onclick="document.getElementById('create-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="claim-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Employee</label>
            <select name="employee_id" class="form-select" required>
              <option value="">Select Employee...</option>
              <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Claim Title</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g. Site Visit — Jharkhand">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Claim Date</label>
          <input type="date" name="claim_date" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>

        <div>
          <div class="flex justify-between items-center mb-2">
            <label class="form-label mb-0">Expense Items</label>
            <button type="button" onclick="addRow()" class="btn-secondary btn-sm text-xs">+ Add Row</button>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200 dark:border-gray-700 rounded-lg" id="items-table">
              <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                  <th class="px-3 py-2 text-left text-xs font-medium text-gray-500">Category</th>
                  <th class="px-3 py-2 text-left text-xs font-medium text-gray-500">Description</th>
                  <th class="px-3 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                  <th class="px-3 py-2 text-left text-xs font-medium text-gray-500">Amount (₹)</th>
                  <th class="px-3 py-2"></th>
                </tr>
              </thead>
              <tbody id="items-body">
                <tr class="item-row">
                  <td class="px-2 py-1"><select name="category[]" class="form-select text-sm"><?php foreach (['Travel','Accommodation','Food','Communication','Equipment','Medical','Other'] as $cat): ?><option><?= $cat ?></option><?php endforeach; ?></select></td>
                  <td class="px-2 py-1"><input type="text" name="description[]" class="form-control text-sm" placeholder="Details..."></td>
                  <td class="px-2 py-1"><input type="date" name="expense_date[]" class="form-control text-sm" value="<?= date('Y-m-d') ?>"></td>
                  <td class="px-2 py-1"><input type="number" name="amount[]" class="form-control text-sm amount-field" step="0.01" onchange="calcTotal()" onkeyup="calcTotal()"></td>
                  <td class="px-2 py-1"><button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 text-xs">✕</button></td>
                </tr>
              </tbody>
              <tfoot>
                <tr class="bg-gray-50 dark:bg-gray-800">
                  <td colspan="3" class="px-3 py-2 text-right text-sm font-semibold">Total:</td>
                  <td class="px-3 py-2 font-bold text-blue-600" id="total-display">₹0.00</td>
                  <td></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('create-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit Claim</button>
      </div>
    </form>
  </div>
</div>

<!-- View Modal -->
<div id="view-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="view-title">Claim Details</h3>
      <button onclick="document.getElementById('view-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="modal-body" id="view-body">Loading...</div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#claims-table'); });

const catOptions = <?= json_encode(['Travel','Accommodation','Food','Communication','Equipment','Medical','Other']) ?>;

function addRow() {
  const tbody = document.getElementById('items-body');
  const row = document.querySelector('.item-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => { if (i.type !== 'date') i.value = ''; });
  tbody.appendChild(row);
}

function removeRow(btn) {
  const rows = document.querySelectorAll('.item-row');
  if (rows.length > 1) { btn.closest('tr').remove(); calcTotal(); }
}

function calcTotal() {
  let t = 0;
  document.querySelectorAll('.amount-field').forEach(i => t += parseFloat(i.value)||0);
  document.getElementById('total-display').textContent = '₹' + t.toFixed(2);
}

document.getElementById('claim-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('expenses/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

async function viewClaim(id) {
  document.getElementById('view-modal').classList.remove('hidden');
  document.getElementById('view-body').innerHTML = 'Loading...';
  const r = await fetch('<?= base_url('expenses/view') ?>/' + id, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  const c = j.claim;
  let html = `<div class="mb-4 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
    <p class="text-sm"><span class="font-medium">Employee:</span> ${c.employee_name} (${c.employee_code})</p>
    <p class="text-sm"><span class="font-medium">Title:</span> ${c.title}</p>
    <p class="text-sm"><span class="font-medium">Status:</span> ${c.status}</p>
  </div>
  <table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left pb-2">Category</th><th class="text-left pb-2">Description</th><th class="text-left pb-2">Date</th><th class="text-right pb-2">Amount</th></tr></thead><tbody>`;
  let total = 0;
  j.items.forEach(i => {
    html += `<tr class="border-b border-gray-100"><td class="py-1.5">${i.category}</td><td>${i.description||'—'}</td><td>${i.expense_date||'—'}</td><td class="text-right">₹${parseFloat(i.amount).toFixed(2)}</td></tr>`;
    total += parseFloat(i.amount);
  });
  html += `</tbody><tfoot><tr><td colspan="3" class="pt-2 font-bold text-right">Total:</td><td class="pt-2 font-bold text-blue-600 text-right">₹${total.toFixed(2)}</td></tr></tfoot></table>`;
  document.getElementById('view-body').innerHTML = html;
  document.getElementById('view-title').textContent = 'Claim — ' + (c.claim_number||'#'+id);
}

async function approveClaim(id) {
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('expenses/approve') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}

async function rejectClaim(id) {
  const {value: remarks} = await Swal.fire({title:'Reject Claim',input:'textarea',inputLabel:'Reason',inputPlaceholder:'Reason for rejection...',showCancelButton:true});
  if (remarks === undefined) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>'); fd.append('remarks',remarks);
  const r = await fetch('<?= base_url('expenses/reject') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}

async function markPaid(id) {
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('expenses/paid') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}
</script>
<?= $this->endSection() ?>
