<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Employee Salary</h1>
    <p class="page-subtitle">Assign and manage employee salary packages</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">Assign Salary</button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="sal-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Structure</th>
            <th>CTC</th>
            <th>Gross Salary</th>
            <th>Effective From</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($salaries as $i => $s): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <div class="font-medium text-sm"><?= esc($s['emp_name']) ?></div>
                <div class="text-xs text-gray-400"><?= esc($s['employee_code']) ?></div>
              </td>
              <td class="text-sm text-gray-500"><?= esc($s['structure_name'] ?? 'Custom') ?></td>
              <td class="font-medium text-blue-600">₹<?= number_format($s['ctc'], 0) ?></td>
              <td class="font-bold text-green-600">₹<?= number_format($s['gross_salary'], 0) ?></td>
              <td class="text-sm text-gray-500"><?= date('d M Y', strtotime($s['effective_from'])) ?></td>
              <td><span class="badge <?= $s['is_current'] ? 'badge-green' : 'badge-gray' ?>"><?= $s['is_current'] ? 'Active' : 'Old' ?></span></td>
              <td>
                <button onclick="editSalary(<?= htmlspecialchars(json_encode($s), ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Revise</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Assign/Revise Modal -->
<div id="sal-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="sal-title">Assign Salary</h3>
      <button onclick="document.getElementById('sal-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="sal-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Employee</label>
          <select name="employee_id" id="sal-emp" class="form-select" required>
            <option value="">Select Employee</option>
            <?php foreach ($employees as $e): ?>
              <option value="<?= $e['id'] ?>"><?= esc($e['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Salary Structure</label>
          <select name="salary_structure_id" id="sal-struct" class="form-select">
            <option value="">Custom / No Structure</option>
            <?php foreach ($structures as $st): ?>
              <option value="<?= $st['id'] ?>"><?= esc($st['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">CTC (Annual) ₹</label>
            <input type="number" name="ctc" id="sal-basic" class="form-control" required min="0" step="0.01" oninput="calcGross()">
          </div>
          <div class="form-group">
            <label class="form-label required">Gross Salary ₹</label>
            <input type="number" name="gross_salary" id="sal-gross" class="form-control" required min="0" step="0.01">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label required">Effective From</label>
          <input type="date" name="effective_from" id="sal-date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3 text-sm text-blue-700 dark:text-blue-300">
          Revising salary will create a new record and archive the old one. PF = 12% of Basic. ESI applies if Gross ≤ ₹21,000.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('sal-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Salary</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){ initDataTable('#sal-table'); });
function openModal() { document.getElementById('sal-title').textContent='Assign Salary'; document.getElementById('sal-form').reset(); document.getElementById('sal-date').value='<?= date('Y-m-d') ?>'; document.getElementById('sal-modal').classList.remove('hidden'); }
function editSalary(s) {
  document.getElementById('sal-title').textContent = 'Revise Salary — ' + s.emp_name;
  document.getElementById('sal-emp').value = s.employee_id;
  document.getElementById('sal-struct').value = s.salary_structure_id || '';
  document.getElementById('sal-basic').value = s.ctc;
  document.getElementById('sal-gross').value = s.gross_salary;
  document.getElementById('sal-date').value = '<?= date('Y-m-d') ?>';
  document.getElementById('sal-modal').classList.remove('hidden');
}
function calcGross() {
  const basic = parseFloat(document.getElementById('sal-basic').value) || 0;
  if (basic > 0 && !document.getElementById('sal-gross').value) {
    document.getElementById('sal-gross').value = (basic * 1.6).toFixed(2);
  }
}
document.getElementById('sal-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('payroll/employee-salary/store') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('sal-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
