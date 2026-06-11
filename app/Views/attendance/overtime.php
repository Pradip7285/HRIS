<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Overtime Requests</h1>
    <p class="page-subtitle">Review and approve employee overtime</p>
  </div>
</div>

<!-- Filter -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" class="flex gap-3 items-end">
      <div class="form-group mb-0 w-40">
        <label class="form-label text-xs">Status</label>
        <select name="status" class="form-select text-sm" onchange="this.form.submit()">
          <option value="">All Status</option>
          <?php foreach (['Pending','Approved','Rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $status_filter == $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="ot-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>OT Date</th>
            <th>Hours</th>
            <th>Reason</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($records as $i => $r): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
            <td>
              <div class="font-medium text-sm"><?= esc($r['employee_name']) ?></div>
              <div class="text-xs text-gray-400"><?= esc($r['employee_code']) ?></div>
            </td>
            <td class="text-sm"><?= date('d M Y', strtotime($r['ot_date'])) ?></td>
            <td class="font-semibold"><?= number_format($r['ot_hours'] ?? 0, 1) ?> hrs</td>
            <td class="text-sm text-gray-500"><?= esc($r['reason'] ?? '—') ?></td>
            <td>
              <?php $sc = ['Pending'=>'badge-yellow','Approved'=>'badge-green','Rejected'=>'badge-red']; ?>
              <span class="badge <?= $sc[$r['status']] ?? 'badge-gray' ?>"><?= $r['status'] ?></span>
            </td>
            <td>
              <?php if ($r['status'] === 'Pending'): ?>
              <div class="flex gap-1">
                <button onclick="approveOT(<?= $r['id'] ?>)" class="btn-success btn-sm">Approve</button>
                <button onclick="rejectOT(<?= $r['id'] ?>)" class="btn-danger btn-sm">Reject</button>
              </div>
              <?php else: ?>—<?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#ot-table'); });
async function approveOT(id) {
  if (!confirm('Approve this overtime request?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('attendance/overtime/approve') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); } else toast('error', j.message);
}
async function rejectOT(id) {
  if (!confirm('Reject this overtime request?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('attendance/overtime/reject') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); } else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
