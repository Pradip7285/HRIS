<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Grievance Management</h1>
    <p class="page-subtitle">Employee complaints, concerns & resolutions</p>
  </div>
  <button onclick="document.getElementById('create-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Record Grievance</button>
</div>

<!-- Summary -->
<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="stat-card border-l-4 border-red-500 text-center"><div class="stat-value text-red-600"><?= $summary['open'] ?></div><div class="stat-label">Open</div></div>
  <div class="stat-card border-l-4 border-yellow-500 text-center"><div class="stat-value text-yellow-600"><?= $summary['in_review'] ?></div><div class="stat-label">In Review</div></div>
  <div class="stat-card border-l-4 border-green-500 text-center"><div class="stat-value text-green-600"><?= $summary['resolved'] ?></div><div class="stat-label">Resolved</div></div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="grievances-table">
      <thead>
        <tr><th>GRV #</th><th>Employee</th><th>Category</th><th>Subject</th><th>Priority</th><th>Status</th><th>Assigned To</th><th>Date</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $prioBadge = ['Low'=>'badge-gray','Medium'=>'badge-yellow','High'=>'badge-red','Critical'=>'badge-red'];
        $statBadge = ['Open'=>'badge-red','In Review'=>'badge-yellow','Resolved'=>'badge-green','Closed'=>'badge-gray'];
        foreach ($grievances as $g): ?>
        <tr>
          <td class="font-mono text-xs text-gray-600"><?= esc($g['grievance_number'] ?? '—') ?></td>
          <td><div class="font-medium text-sm"><?= esc($g['employee_name']) ?></div><div class="text-xs text-gray-400"><?= esc($g['employee_code']) ?></div></td>
          <td class="text-sm text-gray-500"><?= esc($g['category']) ?></td>
          <td class="text-sm max-w-xs truncate"><?= esc($g['subject']) ?></td>
          <td><span class="badge <?= $prioBadge[$g['priority']] ?? 'badge-gray' ?> text-xs"><?= $g['priority'] ?></span></td>
          <td><span class="badge <?= $statBadge[$g['status']] ?? 'badge-gray' ?> text-xs"><?= $g['status'] ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($g['assigned_to_name'] ?: '—') ?></td>
          <td class="text-xs text-gray-400"><?= date('d M Y', strtotime($g['created_at'])) ?></td>
          <td>
            <button onclick="viewGrievance(<?= $g['id'] ?>)" class="btn-secondary btn-sm">View</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Modal -->
<div id="create-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title">Record Grievance</h3>
      <button onclick="document.getElementById('create-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="create-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" class="form-select" required>
            <option value="">Select Employee...</option>
            <?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
              <?php foreach (['Harassment','Discrimination','Salary','Working Conditions','Management','Other'] as $cat): ?><option><?= $cat ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select">
              <?php foreach (['Low','Medium','High','Critical'] as $p): ?><option><?= $p ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label required">Subject</label>
          <input type="text" name="subject" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('create-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Record</button>
      </div>
    </form>
  </div>
</div>

<!-- View/Manage Modal -->
<div id="view-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title" id="view-title">Grievance Details</h3>
      <button onclick="document.getElementById('view-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="modal-body space-y-4" id="view-body">Loading...</div>
    <div class="modal-footer" id="view-footer"></div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#grievances-table'); });

document.getElementById('create-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('grievances/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
});

let currentGrievanceId = null;

async function viewGrievance(id) {
  currentGrievanceId = id;
  document.getElementById('view-modal').classList.remove('hidden');
  const r = await fetch('<?= base_url('grievances/view') ?>/' + id, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j = await r.json();
  const g = j.grievance;
  document.getElementById('view-title').textContent = (g.grievance_number||'GRV-'+id) + ' — ' + g.subject;

  const prioColors = {Low:'text-gray-600',Medium:'text-yellow-600',High:'text-red-600',Critical:'text-red-700'};
  let html = `
    <div class="grid grid-cols-2 gap-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg text-sm">
      <div><span class="text-gray-400">Employee:</span> <strong>${g.employee_name}</strong></div>
      <div><span class="text-gray-400">Category:</span> ${g.category}</div>
      <div><span class="text-gray-400">Priority:</span> <strong class="${prioColors[g.priority]||''}">${g.priority}</strong></div>
      <div><span class="text-gray-400">Status:</span> ${g.status}</div>
    </div>
    <div class="p-3 border border-gray-200 dark:border-gray-700 rounded-lg text-sm">
      <p class="font-medium mb-1">Description</p>
      <p class="text-gray-600 dark:text-gray-400">${g.description||'No description provided.'}</p>
    </div>`;

  if (j.comments.length) {
    html += '<div><p class="font-medium text-sm mb-2">Comments</p><div class="space-y-2">';
    j.comments.forEach(c => {
      html += `<div class="p-2 rounded-lg ${c.is_internal?'bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200':'bg-gray-50 dark:bg-gray-800'} text-sm">
        <div class="flex justify-between text-xs text-gray-400 mb-1"><span>${c.full_name}</span><span>${c.created_at}${c.is_internal?' · Internal':''}</span></div>
        <p>${c.comment}</p>
      </div>`;
    });
    html += '</div></div>';
  }

  document.getElementById('view-body').innerHTML = html;

  document.getElementById('view-footer').innerHTML = `
    <div class="flex gap-2 w-full flex-wrap">
      <select id="update-status" class="form-select text-sm">
        <option value="">Update Status...</option>
        ${['In Review','Resolved','Closed'].map(s=>`<option>${s}</option>`).join('')}
      </select>
      <select id="assign-to" class="form-select text-sm">
        <option value="">Assign to...</option>
        <?php foreach ($hrUsers as $u): ?><option value="<?= $u['id'] ?>"><?= esc($u['full_name']) ?></option><?php endforeach; ?>
      </select>
      <button onclick="updateStatus()" class="btn-primary btn-md text-sm">Update</button>
      <button onclick="addComment()" class="btn-secondary btn-md text-sm">Add Comment</button>
    </div>`;
}

async function updateStatus() {
  const status = document.getElementById('update-status').value;
  if (!status) { toast('warning','Select a status first.'); return; }
  let resolution = '';
  if (status === 'Resolved') {
    const res = await Swal.fire({title:'Resolution',input:'textarea',inputLabel:'Resolution details',showCancelButton:true});
    if (!res.isConfirmed) return;
    resolution = res.value;
  }
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  fd.append('status',status);
  fd.append('assigned_to',document.getElementById('assign-to').value);
  if (resolution) fd.append('resolution',resolution);
  const r = await fetch('<?= base_url('grievances/status') ?>/' + currentGrievanceId, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); setTimeout(()=>location.reload(),700); }
  else toast('error',j.message);
}

async function addComment() {
  const {value: comment} = await Swal.fire({
    title:'Add Comment',
    html:`<textarea id="comment-text" class="form-control w-full" rows="3" placeholder="Your comment..."></textarea>
          <label class="flex items-center gap-2 mt-2 text-sm"><input type="checkbox" id="internal-check"> Internal only (not visible to employee)</label>`,
    showCancelButton:true,
    preConfirm:() => ({ comment: document.getElementById('comment-text').value, internal: document.getElementById('internal-check').checked })
  });
  if (!comment) return;
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  fd.append('comment',comment.comment);
  fd.append('is_internal',comment.internal ? 1 : 0);
  const r = await fetch('<?= base_url('grievances/comment') ?>/' + currentGrievanceId, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); viewGrievance(currentGrievanceId); }
  else toast('error',j.message);
}
</script>
<?= $this->endSection() ?>
