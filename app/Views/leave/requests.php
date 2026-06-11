<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Leave Requests</h1>
    <p class="page-subtitle">Manage and approve employee leave applications</p>
  </div>
  <a href="<?= base_url('leave/apply') ?>" class="btn-primary btn-md">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Apply Leave
  </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-yellow-400">
    <div class="stat-value text-yellow-600"><?= $stats['pending'] ?></div>
    <div class="stat-label">Pending Approval</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600"><?= $stats['approved'] ?></div>
    <div class="stat-label">Approved (<?= $year ?>)</div>
  </div>
  <div class="stat-card border-l-4 border-red-400">
    <div class="stat-value text-red-600"><?= $stats['rejected'] ?></div>
    <div class="stat-label">Rejected (<?= $year ?>)</div>
  </div>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
      <div class="form-group mb-0 w-48">
        <label class="form-label text-xs">Employee</label>
        <select name="employee_id" class="form-select text-sm">
          <option value="">All Employees</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= $e['id'] ?>" <?= $e['id'] == ($this->request->getGet('employee_id') ?? '') ? 'selected' : '' ?>><?= esc($e['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-36">
        <label class="form-label text-xs">Status</label>
        <select name="status" class="form-select text-sm">
          <option value="">All Status</option>
          <?php foreach (['Pending','Approved','Rejected','Cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $status_filter == $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-28">
        <label class="form-label text-xs">Year</label>
        <select name="year" class="form-select text-sm">
          <?php for ($y = date('Y'); $y >= date('Y')-2; $y--): ?>
            <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary btn-sm">Filter</button>
      <a href="<?= base_url('leave/requests') ?>" class="btn-secondary btn-sm">Reset</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="req-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Leave Type</th>
            <th>From</th>
            <th>To</th>
            <th>Days</th>
            <th>Applied On</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($requests as $i => $r): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <div class="font-medium text-sm"><?= esc($r['employee_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($r['employee_code']) ?></div>
              </td>
              <td>
                <span class="inline-flex items-center gap-1">
                  <span class="w-2 h-2 rounded-full" style="background:<?= esc($r['color']) ?>"></span>
                  <?= esc($r['leave_type_name']) ?>
                </span>
              </td>
              <td class="text-sm"><?= date('d M Y', strtotime($r['from_date'])) ?></td>
              <td class="text-sm"><?= date('d M Y', strtotime($r['to_date'])) ?></td>
              <td class="font-semibold"><?= $r['total_days'] ?></td>
              <td class="text-xs text-gray-500"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
              <td>
                <?php $sc = ['Pending'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red','Cancelled'=>'badge-gray']; ?>
                <span class="badge <?= $sc[$r['status']] ?? 'badge-gray' ?>"><?= $r['status'] ?></span>
              </td>
              <td>
                <div class="flex gap-1">
                  <button onclick="viewRequest(<?= $r['id'] ?>, <?= htmlspecialchars(json_encode($r), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">View</button>
                  <?php if ($r['status'] === 'Pending'): ?>
                    <button onclick="approveLeave(<?= $r['id'] ?>)" class="btn-success btn-sm">Approve</button>
                    <button onclick="rejectLeave(<?= $r['id'] ?>)" class="btn-danger btn-sm">Reject</button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- View/Action Modal -->
<div id="req-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title">Leave Request Details</h3>
      <button onclick="document.getElementById('req-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="modal-body" id="req-detail-body"></div>
    <div id="req-action-footer" class="modal-footer hidden">
      <div class="form-group mb-0 flex-1">
        <input type="text" id="req-remarks" class="form-control" placeholder="Remarks (optional)">
      </div>
      <button id="req-approve-btn" class="btn-success btn-md">Approve</button>
      <button id="req-reject-btn" class="btn-danger btn-md">Reject</button>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentReqId = null;
$(document).ready(function(){ initDataTable('#req-table'); });

function viewRequest(id, data) {
  currentReqId = id;
  const statusColors = {Pending:'text-yellow-600 bg-yellow-50',Approved:'text-green-600 bg-green-50',Rejected:'text-red-600 bg-red-50',Cancelled:'text-gray-600 bg-gray-50'};
  document.getElementById('req-detail-body').innerHTML = `
    <dl class="grid grid-cols-2 gap-3 text-sm">
      <div><dt class="text-gray-500">Employee</dt><dd class="font-medium">${data.employee_name} (${data.employee_code})</dd></div>
      <div><dt class="text-gray-500">Leave Type</dt><dd><span class="inline-block w-2 h-2 rounded-full mr-1" style="background:${data.color}"></span>${data.leave_type_name}</dd></div>
      <div><dt class="text-gray-500">From</dt><dd>${data.from_date}</dd></div>
      <div><dt class="text-gray-500">To</dt><dd>${data.to_date}</dd></div>
      <div><dt class="text-gray-500">Days</dt><dd class="font-bold text-lg">${data.total_days}</dd></div>
      <div><dt class="text-gray-500">Status</dt><dd><span class="badge ${statusColors[data.status] || ''} px-2 py-1 rounded-lg text-xs font-semibold">${data.status}</span></dd></div>
      <div class="col-span-2"><dt class="text-gray-500">Reason</dt><dd class="mt-1 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">${data.reason || '—'}</dd></div>
      ${data.rejection_reason ? `<div class="col-span-2"><dt class="text-gray-500">Remarks</dt><dd>${data.rejection_reason}</dd></div>` : ''}
    </dl>`;
  const footer = document.getElementById('req-action-footer');
  if (data.status === 'Pending') {
    footer.classList.remove('hidden');
    document.getElementById('req-approve-btn').onclick = () => approveLeave(id);
    document.getElementById('req-reject-btn').onclick  = () => rejectLeave(id);
  } else { footer.classList.add('hidden'); }
  document.getElementById('req-modal').classList.remove('hidden');
}

async function approveLeave(id) {
  const remarks = document.getElementById('req-remarks')?.value || '';
  const form = new FormData(); form.append('remarks', remarks); form.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('leave/requests/approve') ?>/' + id, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); document.getElementById('req-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
async function rejectLeave(id) {
  const remarks = document.getElementById('req-remarks')?.value || '';
  if (!remarks) { toast('warning','Please enter rejection reason.'); return; }
  const form = new FormData(); form.append('remarks', remarks); form.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('leave/requests/reject') ?>/' + id, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); document.getElementById('req-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
