<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Employee Promotions</h1>
    <p class="page-subtitle">Track designation and grade changes</p>
  </div>
  <button onclick="document.getElementById('promo-modal').classList.remove('hidden')" class="btn-primary btn-md">+ Record Promotion</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="promo-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>From Designation</th>
          <th>To Designation</th>
          <th>Grade Change</th>
          <th>Salary Change</th>
          <th>Effective Date</th>
          <th>Reason</th>
          <th class="no-sort">Del</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($promotions as $p): ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($p['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($p['employee_code']) ?></div>
          </td>
          <td class="text-sm text-gray-500"><?= esc($p['from_designation'] ?? '—') ?></td>
          <td class="text-sm font-medium text-green-600">
            <svg class="inline h-3.5 w-3.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
            <?= esc($p['to_designation'] ?? '—') ?>
          </td>
          <td class="text-sm">
            <?php if ($p['from_grade'] || $p['to_grade']): ?>
              <span class="text-gray-400"><?= esc($p['from_grade'] ?? '—') ?></span>
              <span class="mx-1">→</span>
              <span class="font-medium text-blue-600"><?= esc($p['to_grade'] ?? '—') ?></span>
            <?php else: ?>
              <span class="text-gray-300">—</span>
            <?php endif; ?>
          </td>
          <td class="text-sm">
            <?php if ($p['from_salary'] || $p['to_salary']): ?>
              <span class="text-gray-400">₹<?= number_format($p['from_salary'] ?? 0, 0) ?></span>
              <span class="mx-1">→</span>
              <span class="font-semibold text-green-600">₹<?= number_format($p['to_salary'] ?? 0, 0) ?></span>
              <?php if ($p['from_salary'] && $p['to_salary'] && $p['from_salary'] > 0): ?>
              <span class="text-xs text-green-500 ml-1">(+<?= round(($p['to_salary']-$p['from_salary'])/$p['from_salary']*100) ?>%)</span>
              <?php endif; ?>
            <?php else: ?>
              <span class="text-gray-300">—</span>
            <?php endif; ?>
          </td>
          <td class="text-sm"><?= date('d M Y', strtotime($p['effective_date'])) ?></td>
          <td class="text-xs text-gray-500 max-w-xs truncate"><?= esc($p['reason'] ?? '—') ?></td>
          <td>
            <button onclick="deletePromo(<?= $p['id'] ?>)" class="text-red-400 hover:text-red-600">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Record Promotion Modal -->
<div id="promo-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title">Record Promotion</h3>
      <button onclick="document.getElementById('promo-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="promo-form">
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
            <label class="form-label">To Designation</label>
            <select name="to_designation_id" class="form-select">
              <option value="">No Change</option>
              <?php foreach ($designations as $d): ?>
                <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">To Grade</label>
            <select name="to_grade_id" class="form-select">
              <option value="">No Change</option>
              <?php foreach ($grades as $g): ?>
                <option value="<?= $g['id'] ?>"><?= esc($g['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">From Salary (₹)</label>
            <input type="number" name="from_salary" class="form-control" step="0.01" placeholder="Current salary">
          </div>
          <div class="form-group">
            <label class="form-label">To Salary (₹)</label>
            <input type="number" name="to_salary" class="form-control" step="0.01" placeholder="New salary">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Effective Date <span class="text-red-500">*</span></label>
          <input type="date" name="effective_date" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Reason / Notes</label>
          <textarea name="reason" class="form-control" rows="3" placeholder="Performance appraisal, merit promotion..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('promo-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Promotion</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#promo-table'); });

document.getElementById('promo-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('employees/promotions/store') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('promo-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error',j.message);
});

async function deletePromo(id) {
  if (!confirm('Delete this promotion record?')) return;
  const fd = new FormData(); fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch(`<?= base_url('employees/promotions') ?>/${id}`, {method:'DELETE',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status==='success') setTimeout(()=>location.reload(),800);
}
</script>
<?= $this->endSection() ?>
