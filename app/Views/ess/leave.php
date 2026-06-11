<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Leave</h1>
    <p class="page-subtitle">Leave balances and requests</p>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('ess') ?>" class="btn-secondary btn-md">Back</a>
    <button onclick="document.getElementById('apply-modal').classList.remove('hidden')" class="btn-primary btn-md">Apply Leave</button>
  </div>
</div>

<!-- Leave Balances -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <?php foreach ($balances as $b):
    $avail = max(0, $b['allocated'] - $b['used']); ?>
  <div class="card p-4 text-center">
    <div class="text-2xl font-bold <?= $avail <= 1 ? 'text-red-500' : 'text-blue-600' ?>"><?= $avail ?></div>
    <div class="text-xs text-gray-500 mt-1"><?= esc($b['leave_type']) ?></div>
    <div class="text-xs text-gray-400 mt-0.5"><?= $b['used'] ?> used / <?= $b['allocated'] ?> allocated</div>
    <div class="mt-2 w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
      <div class="bg-blue-500 h-1.5 rounded-full" style="width:<?= $b['allocated'] > 0 ? min(100, round($b['used']/$b['allocated']*100)) : 0 ?>%"></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Leave History -->
<div class="card">
  <div class="card-header"><h3 class="card-title">Leave History</h3></div>
  <div class="card-body p-0">
    <table class="data-table" id="leave-table">
      <thead>
        <tr>
          <th>Leave Type</th>
          <th>From</th>
          <th>To</th>
          <th>Days</th>
          <th>Reason</th>
          <th>Status</th>
          <th>Approved By</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $r):
          $badge = ['Pending'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red','Cancelled'=>'badge-gray'];
        ?>
        <tr>
          <td class="font-medium text-sm"><?= esc($r['leave_type']) ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($r['from_date'])) ?></td>
          <td class="text-sm"><?= date('d M Y', strtotime($r['to_date'])) ?></td>
          <td class="text-center font-semibold"><?= $r['total_days'] ?></td>
          <td class="text-sm text-gray-500 max-w-xs truncate"><?= esc($r['reason'] ?? '—') ?></td>
          <td><span class="badge <?= $badge[$r['status']] ?? 'badge-gray' ?> text-xs"><?= $r['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($r['approved_by_name'] ?? '—') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Apply Leave Modal -->
<div id="apply-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Apply for Leave</h3>
      <button onclick="document.getElementById('apply-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="apply-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label">Leave Type <span class="text-red-500">*</span></label>
          <select name="leave_type_id" class="form-select" required>
            <option value="">Select Type...</option>
            <?php foreach ($leaveTypes as $lt): ?>
              <option value="<?= $lt['id'] ?>"><?= esc($lt['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">From Date <span class="text-red-500">*</span></label>
            <input type="date" name="from_date" id="leave-from" class="form-control" required onchange="calcDays()">
          </div>
          <div class="form-group">
            <label class="form-label">To Date <span class="text-red-500">*</span></label>
            <input type="date" name="to_date" id="leave-to" class="form-control" required onchange="calcDays()">
          </div>
        </div>
        <div id="days-preview" class="hidden text-sm text-blue-600 font-medium text-center py-1 bg-blue-50 dark:bg-blue-900/20 rounded-lg">0 day(s)</div>
        <div class="form-group">
          <label class="form-label">Reason</label>
          <textarea name="reason" class="form-control" rows="3" placeholder="Reason for leave..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('apply-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){
  initDataTable('#leave-table', {
    language: { emptyTable: 'No leave requests found.' }
  });
});

function calcDays() {
  const f = document.getElementById('leave-from').value;
  const t = document.getElementById('leave-to').value;
  if (f && t) {
    const d = Math.round((new Date(t) - new Date(f)) / 86400000) + 1;
    const el = document.getElementById('days-preview');
    el.classList.remove('hidden');
    el.textContent = d > 0 ? d + ' day(s)' : 'Invalid range';
  }
}

document.getElementById('apply-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('ess/leave/apply') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') {
    toast('success', j.message);
    document.getElementById('apply-modal').classList.add('hidden');
    setTimeout(()=>location.reload(), 800);
  } else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
