<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Daily Attendance</h1>
    <p class="page-subtitle">Mark and manage attendance for <?= date('d M Y', strtotime($date)) ?></p>
  </div>
  <div class="flex gap-2">
    <button onclick="markAllPresent()" class="btn-success btn-md">Mark All Present</button>
  </div>
</div>

<!-- Summary Stat Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
  <?php
  $statConfig = ['present'=>['green','Present'],'absent'=>['red','Absent'],'half_day'=>['yellow','Half Day'],'on_leave'=>['blue','On Leave'],'wfh'=>['indigo','WFH'],'unmarked'=>['gray','Unmarked']];
  foreach ($statConfig as $k => [$color, $label]): ?>
    <div class="stat-card border-t-4 border-<?= $color ?>-400 text-center">
      <div class="stat-value text-<?= $color ?>-600"><?= $summary[$k] ?></div>
      <div class="stat-label"><?= $label ?></div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Date & Filter Bar -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
      <div class="form-group mb-0">
        <label class="form-label text-xs">Date</label>
        <input type="date" name="date" value="<?= esc($date) ?>" class="form-control w-44" max="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group mb-0 w-48">
        <label class="form-label text-xs">Department</label>
        <select name="dept_id" class="form-select text-sm">
          <option value="">All Departments</option>
          <?php foreach ($depts as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $d['id'] == $dept_filter ? 'selected' : '' ?>><?= esc($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary btn-sm">Filter</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="att-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Shift</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Hours</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody id="att-tbody">
          <?php foreach ($employees as $i => $emp): ?>
            <?php $statusColors = ['Present'=>'badge-green','Absent'=>'badge-red','Half Day'=>'badge-yellow','On Leave'=>'badge-blue','Work From Home'=>'badge-indigo','Holiday'=>'badge-purple','Weekly Off'=>'badge-gray']; ?>
            <tr id="row-<?= $emp['id'] ?>">
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <?php if ($emp['photo']): ?>
                  <img src="<?= base_url('uploads/employees/'.$emp['photo']) ?>" class="h-8 w-8 rounded-full inline-block mr-2 object-cover">
                <?php else: ?>
                  <span class="avatar-sm inline-flex mr-2"><span class="avatar-initials text-xs"><?= strtoupper(substr($emp['name'], 0, 2)) ?></span></span>
                <?php endif; ?>
                <div class="inline-block">
                  <div class="font-medium text-sm"><?= esc($emp['name']) ?></div>
                  <div class="text-xs text-gray-400"><?= esc($emp['employee_code']) ?></div>
                </div>
              </td>
              <td class="text-sm text-gray-500"><?= esc($emp['dept_name'] ?? '—') ?></td>
              <td class="text-sm"><?= esc($emp['shift_name'] ?? 'General') ?></td>
              <td class="text-sm" id="ci-<?= $emp['id'] ?>"><?= $emp['check_in'] ? date('h:i A', strtotime($emp['check_in'])) : '—' ?></td>
              <td class="text-sm" id="co-<?= $emp['id'] ?>"><?= $emp['check_out'] ? date('h:i A', strtotime($emp['check_out'])) : '—' ?></td>
              <td class="text-sm" id="wh-<?= $emp['id'] ?>"><?= $emp['working_hours'] ? $emp['working_hours'].'h' : '—' ?></td>
              <td id="st-<?= $emp['id'] ?>">
                <?php if ($emp['status']): ?>
                  <span class="badge <?= $statusColors[$emp['status']] ?? 'badge-gray' ?>"><?= $emp['status'] ?></span>
                <?php else: ?>
                  <span class="badge badge-gray">Unmarked</span>
                <?php endif; ?>
              </td>
              <td>
                <button onclick="openMarkModal(<?= $emp['id'] ?>, '<?= esc($emp['name']) ?>', '<?= $emp['status'] ?>', '<?= $emp['check_in'] ?>', '<?= $emp['check_out'] ?>')" class="btn-secondary btn-sm">Mark</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Mark Attendance Modal -->
<div id="mark-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Mark Attendance — <span id="mark-emp-name"></span></h3>
      <button onclick="document.getElementById('mark-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="mark-form">
      <?= csrf_field() ?>
      <input type="hidden" name="employee_id" id="mark-emp-id">
      <input type="hidden" name="date" value="<?= esc($date) ?>">
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Status</label>
          <div class="grid grid-cols-3 gap-2" id="status-btns">
            <?php foreach (['Present','Absent','Half Day','On Leave','Work From Home'] as $s): ?>
              <button type="button" onclick="selectStatus('<?= $s ?>')" data-status="<?= $s ?>"
                class="status-opt-btn py-2 px-3 rounded-lg border-2 text-sm font-medium transition-all border-gray-200 hover:border-blue-400 hover:bg-blue-50">
                <?= $s ?>
              </button>
            <?php endforeach; ?>
          </div>
          <input type="hidden" name="status" id="mark-status" required>
        </div>
        <div class="form-row cols-2" id="time-fields">
          <div class="form-group">
            <label class="form-label">Check In</label>
            <input type="time" name="check_in" id="mark-ci" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Check Out</label>
            <input type="time" name="check_out" id="mark-co" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Remarks</label>
          <input type="text" name="remarks" id="mark-remarks" class="form-control" placeholder="Optional remarks">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('mark-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Attendance</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#att-table', { pageLength: 50 }); });
const attendanceDate = '<?= esc($date) ?>';

function openMarkModal(empId, empName, status, checkIn, checkOut) {
  document.getElementById('mark-emp-id').value = empId;
  document.getElementById('mark-emp-name').textContent = empName;
  document.getElementById('mark-status').value = status || '';
  document.getElementById('mark-ci').value = checkIn ? checkIn.substring(0,5) : '';
  document.getElementById('mark-co').value = checkOut ? checkOut.substring(0,5) : '';
  document.getElementById('mark-remarks').value = '';
  document.querySelectorAll('.status-opt-btn').forEach(btn => {
    btn.classList.toggle('border-blue-600', btn.dataset.status === status);
    btn.classList.toggle('bg-blue-50', btn.dataset.status === status);
  });
  document.getElementById('mark-modal').classList.remove('hidden');
}

function selectStatus(s) {
  document.getElementById('mark-status').value = s;
  document.querySelectorAll('.status-opt-btn').forEach(btn => {
    btn.classList.toggle('border-blue-600', btn.dataset.status === s);
    btn.classList.toggle('bg-blue-50', btn.dataset.status === s);
  });
  const hide = ['Absent','On Leave'].includes(s);
  document.getElementById('time-fields').style.display = hide ? 'none' : 'grid';
}

document.getElementById('mark-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!document.getElementById('mark-status').value) { toast('warning','Please select a status.'); return; }
  const form = new FormData(this);
  const r = await fetch('<?= base_url('attendance/mark') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); document.getElementById('mark-modal').classList.add('hidden'); setTimeout(()=>location.reload(),700); }
  else toast('error', j.message);
});

async function markAllPresent() {
  const rows = document.querySelectorAll('#att-tbody tr');
  const records = [];
  rows.forEach(row => {
    const id = row.id.replace('row-','');
    records.push({ employee_id: id, status: 'Present' });
  });
  const form = new FormData();
  form.append('date', attendanceDate);
  form.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  records.forEach((r,i) => { form.append(`records[${i}][employee_id]`, r.employee_id); form.append(`records[${i}][status]`, r.status); });
  const r = await fetch('<?= base_url('attendance/bulk-mark') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:form });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
