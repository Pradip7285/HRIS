<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Job Requisitions</h1>
    <p class="page-subtitle">Manage open positions and hiring requests</p>
  </div>
  <button onclick="document.getElementById('req-modal').classList.remove('hidden')" class="btn-primary btn-md">+ New Requisition</button>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex gap-3 items-center">
      <select name="status" class="form-select text-sm w-44" onchange="this.form.submit()">
        <option value="">All Status</option>
        <?php foreach (['Draft','Pending Approval','Approved','On Hold','Closed','Cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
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
            <th>Department</th>
            <th>Designation</th>
            <th>Positions</th>
            <th>Experience</th>
            <th>Salary Range</th>
            <th>Required By</th>
            <th>Applications</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $statusBadge = ['Draft'=>'badge-gray','Pending Approval'=>'badge-yellow','Approved'=>'badge-green','On Hold'=>'badge-orange','Closed'=>'badge-blue','Cancelled'=>'badge-red'];
          foreach ($requisitions as $i => $r): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td class="font-medium text-sm"><?= esc($r['dept_name'] ?? '—') ?></td>
            <td class="text-sm text-gray-600"><?= esc($r['designation_name'] ?? '—') ?></td>
            <td class="text-center font-semibold"><?= $r['no_of_positions'] ?></td>
            <td class="text-sm"><?= $r['experience_min'] ?>–<?= $r['experience_max'] ?> yrs</td>
            <td class="text-sm text-gray-500">
              <?php if ($r['salary_min']): ?>₹<?= number_format($r['salary_min']/1000, 0) ?>K–₹<?= number_format($r['salary_max']/1000, 0) ?>K<?php else: ?>—<?php endif; ?>
            </td>
            <td class="text-sm"><?= $r['required_by'] ? date('d M Y', strtotime($r['required_by'])) : '—' ?></td>
            <td class="text-center">
              <a href="<?= base_url('recruitment/requisitions/view/'.$r['id']) ?>" class="text-blue-600 hover:underline text-sm"><?= $r['application_count'] ?></a>
            </td>
            <td><span class="badge <?= $statusBadge[$r['status']] ?? 'badge-gray' ?>"><?= $r['status'] ?></span></td>
            <td>
              <div class="flex gap-1">
                <a href="<?= base_url('recruitment/requisitions/view/'.$r['id']) ?>" class="btn-secondary btn-sm">View</a>
                <?php if ($r['status'] === 'Pending Approval'): ?>
                <button onclick="approveReq(<?= $r['id'] ?>)" class="btn-success btn-sm">Approve</button>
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

<!-- New Requisition Modal -->
<div id="req-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title">New Job Requisition</h3>
      <button onclick="document.getElementById('req-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="req-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Department</label>
            <select name="department_id" class="form-select" required>
              <option value="">Select</option>
              <?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Designation</label>
            <select name="designation_id" class="form-select" required>
              <option value="">Select</option>
              <?php foreach ($designations as $dg): ?><option value="<?= $dg['id'] ?>"><?= esc($dg['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">No. of Positions</label>
            <input type="number" name="no_of_positions" class="form-control" value="1" min="1">
          </div>
          <div class="form-group">
            <label class="form-label">Employment Type</label>
            <select name="employment_type_id" class="form-select">
              <option value="">Any</option>
              <?php foreach ($empTypes as $et): ?><option value="<?= $et['id'] ?>"><?= esc($et['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Required By</label>
            <input type="date" name="required_by" class="form-control">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Min Experience (yrs)</label>
            <input type="number" name="experience_min" class="form-control" value="0" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Max Experience (yrs)</label>
            <input type="number" name="experience_max" class="form-control" value="5" min="0">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Min Salary (₹/yr)</label>
            <input type="number" name="salary_min" class="form-control" placeholder="e.g. 300000">
          </div>
          <div class="form-group">
            <label class="form-label">Max Salary (₹/yr)</label>
            <input type="number" name="salary_max" class="form-control" placeholder="e.g. 600000">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Skills Required</label>
          <input type="text" name="skills_required" class="form-control" placeholder="e.g. Safety Management, Mine Planning, AutoCAD">
        </div>
        <div class="form-group">
          <label class="form-label">Job Description</label>
          <textarea name="job_description" class="form-control" rows="4"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('req-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Submit Requisition</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#req-table'); });

document.getElementById('req-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('recruitment/requisitions/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});

async function approveReq(id) {
  const result = await Swal.fire({title:'Approve Requisition?',icon:'question',showCancelButton:true,confirmButtonText:'Approve'});
  if (!result.isConfirmed) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>','<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('recruitment/requisitions/approve') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
