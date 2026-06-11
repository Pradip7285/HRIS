<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Apply for Leave</h1>
    <p class="page-subtitle">Submit a new leave application</p>
  </div>
  <a href="<?= base_url('leave/requests') ?>" class="btn-secondary btn-md">Back to Leave Requests</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Leave Balance Cards -->
  <div class="lg:col-span-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Your Leave Balance (<?= date('Y') ?>)</h3>
      </div>
      <div class="card-body space-y-3">
        <?php foreach ($leave_types as $lt): ?>
          <div class="p-3 rounded-lg border" style="border-left: 4px solid <?= esc($lt['color']) ?>; border-color: <?= esc($lt['color']) ?>">
            <div class="flex items-center justify-between mb-1">
              <span class="text-sm font-semibold"><?= esc($lt['name']) ?></span>
              <span class="text-xs text-gray-500"><?= esc($lt['code']) ?></span>
            </div>
            <div class="flex justify-between text-xs text-gray-500 mb-1">
              <span>Allocated: <strong><?= $lt['allocated'] ?></strong></span>
              <span>Used: <strong class="text-red-500"><?= $lt['used'] ?></strong></span>
              <span>Balance: <strong class="text-green-600"><?= $lt['balance'] ?></strong></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-1.5">
              <?php $pct = $lt['allocated'] > 0 ? min(100, round($lt['used'] / $lt['allocated'] * 100)) : 0; ?>
              <div class="h-1.5 rounded-full" style="width:<?= $pct ?>%; background:<?= esc($lt['color']) ?>"></div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($leave_types)): ?>
          <p class="text-sm text-gray-400">No leave allocations found for this year.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Application Form -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Leave Application Form</h3>
      </div>
      <div class="card-body">
        <form id="leave-apply-form">
          <?= csrf_field() ?>
          <div class="form-row cols-2">
            <div class="form-group">
              <label class="form-label required">Leave Type</label>
              <select name="leave_type_id" id="leave-type" class="form-select" required onchange="updateBalance()">
                <option value="">Select Leave Type</option>
                <?php foreach ($leave_types as $lt): ?>
                  <option value="<?= $lt['id'] ?>" data-balance="<?= $lt['balance'] ?>" data-paid="<?= $lt['is_paid'] ?>">
                    <?= esc($lt['name']) ?> (Balance: <?= $lt['balance'] ?> days)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Available Balance</label>
              <div id="balance-display" class="form-control bg-gray-50 flex items-center font-semibold text-green-600">—</div>
            </div>
          </div>
          <div class="form-row cols-2">
            <div class="form-group">
              <label class="form-label required">From Date</label>
              <input type="text" name="from_date" id="from-date" class="form-control datepicker" required placeholder="Select date" autocomplete="off">
            </div>
            <div class="form-group">
              <label class="form-label required">To Date</label>
              <input type="text" name="to_date" id="to-date" class="form-control datepicker" required placeholder="Select date" autocomplete="off">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Number of Days</label>
            <div id="days-display" class="form-control bg-gray-50 font-semibold text-blue-600">Will be calculated automatically</div>
            <input type="hidden" name="days" id="days-input" value="">
          </div>
          <div class="form-group">
            <label class="form-label required">Reason</label>
            <textarea name="reason" class="form-control" rows="3" required placeholder="Please provide reason for leave..."></textarea>
          </div>
          <div id="doc-notice" class="hidden alert alert-warning text-sm">
            This leave type requires a supporting document. Please carry it upon return.
          </div>
          <div class="flex gap-3 mt-4">
            <button type="submit" class="btn-primary btn-md" id="apply-btn">Submit Application</button>
            <a href="<?= base_url('leave/requests') ?>" class="btn-secondary btn-md">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const leaveTypes = <?= json_encode($leave_types) ?>;

function updateBalance() {
  const sel = document.getElementById('leave-type');
  const opt = sel.options[sel.selectedIndex];
  const bal = opt?.dataset?.balance;
  document.getElementById('balance-display').textContent = bal !== undefined ? bal + ' days' : '—';
  document.getElementById('balance-display').className = 'form-control bg-gray-50 flex items-center font-semibold ' + (bal > 0 ? 'text-green-600' : 'text-red-600');
  const typeId = sel.value;
  const lt = leaveTypes.find(t => t.id == typeId);
  const docNotice = document.getElementById('doc-notice');
  if (lt && lt.requires_document == 1) docNotice.classList.remove('hidden'); else docNotice.classList.add('hidden');
}

function calcDays() {
  const from = document.getElementById('from-date').value;
  const to   = document.getElementById('to-date').value;
  if (from && to) {
    const d1 = new Date(from), d2 = new Date(to);
    if (d2 >= d1) {
      const days = Math.round((d2 - d1) / 86400000) + 1;
      document.getElementById('days-display').textContent = days + ' working day(s)';
      document.getElementById('days-input').value = days;
    }
  }
}

document.addEventListener('DOMContentLoaded', function() {
  flatpickr('#from-date', { dateFormat: 'Y-m-d', minDate: 'today', onChange: calcDays });
  flatpickr('#to-date',   { dateFormat: 'Y-m-d', minDate: 'today', onChange: calcDays });
});

document.getElementById('leave-apply-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('apply-btn');
  btn.disabled = true; btn.textContent = 'Submitting...';
  const form = new FormData(this);
  const r = await fetch('<?= base_url('leave/requests/store') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status === 'success') {
    toast('success', j.message);
    setTimeout(() => window.location.href = '<?= base_url('leave/requests') ?>', 1200);
  } else {
    toast('error', j.message);
    btn.disabled = false; btn.textContent = 'Submit Application';
  }
});
</script>
<?= $this->endSection() ?>
