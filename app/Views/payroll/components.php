<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Salary Components</h1>
    <p class="page-subtitle">Configure earning and deduction components</p>
  </div>
  <button onclick="openModal()" class="btn-primary btn-md">Add Component</button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Earnings -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title text-green-600">Earnings</h3>
      <span class="text-xs text-gray-400"><?= count(array_filter($components, fn($c) => $c['type']==='Earning')) ?> components</span>
    </div>
    <div class="card-body p-0">
      <table class="data-table" id="earn-table">
        <thead><tr><th>Name</th><th>Code</th><th>Calculation</th><th>Value</th><th>Taxable</th><th class="no-sort">Edit</th></tr></thead>
        <tbody>
          <?php foreach (array_filter($components, fn($c) => $c['type']==='Earning') as $c): ?>
          <tr>
            <td class="font-medium"><?= esc($c['name']) ?></td>
            <td><span class="badge badge-green"><?= esc($c['code']) ?></span></td>
            <td class="text-sm text-gray-500"><?= $c['calculation_type'] ?></td>
            <td class="font-medium"><?= $c['calculation_type']==='Percentage' ? $c['calculation_value'].'%' : '₹'.number_format($c['calculation_value'],2) ?></td>
            <td><?= $c['is_taxable'] ? '<span class="badge badge-yellow">Taxable</span>' : '<span class="badge badge-gray">Non-taxable</span>' ?></td>
            <td><button onclick="editComp(<?= htmlspecialchars(json_encode($c),ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Deductions -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title text-red-600">Deductions</h3>
      <span class="text-xs text-gray-400"><?= count(array_filter($components, fn($c) => $c['type']==='Deduction')) ?> components</span>
    </div>
    <div class="card-body p-0">
      <table class="data-table" id="ded-table">
        <thead><tr><th>Name</th><th>Code</th><th>Calculation</th><th>Value</th><th>Taxable</th><th class="no-sort">Edit</th></tr></thead>
        <tbody>
          <?php foreach (array_filter($components, fn($c) => $c['type']==='Deduction') as $c): ?>
          <tr>
            <td class="font-medium"><?= esc($c['name']) ?></td>
            <td><span class="badge badge-red"><?= esc($c['code']) ?></span></td>
            <td class="text-sm text-gray-500"><?= $c['calculation_type'] ?></td>
            <td class="font-medium text-red-500"><?= $c['calculation_type']==='Percentage' ? $c['calculation_value'].'%' : '₹'.number_format($c['calculation_value'],2) ?></td>
            <td><?= $c['is_taxable'] ? '<span class="badge badge-yellow">Taxable</span>' : '<span class="badge badge-gray">—</span>' ?></td>
            <td><button onclick="editComp(<?= htmlspecialchars(json_encode($c),ENT_QUOTES) ?>)" class="btn-secondary btn-sm">Edit</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="comp-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="comp-title">Add Salary Component</h3>
      <button onclick="document.getElementById('comp-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="comp-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Name</label><input type="text" name="name" id="c-name" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">Code</label><input type="text" name="code" id="c-code" class="form-control" required maxlength="20"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Type</label>
            <select name="type" id="c-type" class="form-select" required>
              <option value="Earning">Earning</option>
              <option value="Deduction">Deduction</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Calculation Type</label>
            <select name="calculation_type" id="c-calc" class="form-select" required>
              <option value="Fixed">Fixed Amount</option>
              <option value="Percentage">% of Basic</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label required">Value</label>
          <input type="number" name="value" id="c-val" class="form-control" step="0.01" min="0" required>
          <p class="text-xs text-gray-400 mt-1">Enter amount in ₹ for Fixed, or percentage (0-100) for Percentage type</p>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="is_taxable" id="c-taxable" value="1" class="rounded text-blue-600">
          <span class="text-sm">Taxable Component</span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('comp-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Save Component</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let editingCompId = null;
$(document).ready(function(){ initDataTable('#earn-table',{paging:false,searching:false}); initDataTable('#ded-table',{paging:false,searching:false}); });
function openModal(){ editingCompId=null; document.getElementById('comp-title').textContent='Add Salary Component'; document.getElementById('comp-form').reset(); document.getElementById('comp-modal').classList.remove('hidden'); }
function editComp(c){
  editingCompId=c.id; document.getElementById('comp-title').textContent='Edit Component';
  document.getElementById('c-name').value=c.name; document.getElementById('c-code').value=c.code;
  document.getElementById('c-type').value=c.type; document.getElementById('c-calc').value=c.calculation_type;
  document.getElementById('c-val').value=c.calculation_value; document.getElementById('c-taxable').checked=c.is_taxable==1;
  document.getElementById('comp-modal').classList.remove('hidden');
}
document.getElementById('comp-form').addEventListener('submit', async function(e){
  e.preventDefault();
  const form=new FormData(this); if(!document.getElementById('c-taxable').checked) form.set('is_taxable',0);
  const url=editingCompId?'<?= base_url('payroll/components/update') ?>/'+editingCompId:'<?= base_url('payroll/components/store') ?>';
  const r=await fetch(url,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:form});
  const j=await r.json(); if(j.status==='success'){toast('success',j.message);document.getElementById('comp-modal').classList.add('hidden');setTimeout(()=>location.reload(),800);}else toast('error',j.message);
});
</script>
<?= $this->endSection() ?>
