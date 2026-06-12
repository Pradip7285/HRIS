<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Document Management</h1>
    <p class="page-subtitle">Employee documents, verification & expiry tracking</p>
  </div>
  <a href="<?= base_url('hr/document-types') ?>" class="btn-secondary btn-md">Manage Types</a>
</div>

<!-- Alert counts -->
<?php if (count($expired) || count($expiring)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
  <?php if (count($expired)): ?>
  <div class="card border-l-4 border-red-500 p-4 flex items-center gap-4">
    <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
      <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <div>
      <p class="font-semibold text-red-700"><?= count($expired) ?> Expired Documents</p>
      <p class="text-xs text-gray-500">Require immediate attention</p>
    </div>
  </div>
  <?php endif; ?>
  <?php if (count($expiring)): ?>
  <div class="card border-l-4 border-yellow-500 p-4 flex items-center gap-4">
    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0">
      <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <div>
      <p class="font-semibold text-yellow-700"><?= count($expiring) ?> Expiring Within 60 Days</p>
      <p class="text-xs text-gray-500">Review and renew these documents</p>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="card" x-data="{tab:'all'}">
  <div class="card-header border-b border-gray-200 dark:border-gray-700">
    <div class="flex gap-1">
      <button @click="tab='all'" :class="tab==='all'?'bg-blue-600 text-white':'text-gray-600 hover:bg-gray-100'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        All Documents (<?= count($documents) ?>)
      </button>
      <?php if (count($expiring)): ?>
      <button @click="tab='expiring'" :class="tab==='expiring'?'bg-yellow-500 text-white':'text-gray-600 hover:bg-gray-100'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        Expiring Soon (<?= count($expiring) ?>)
      </button>
      <?php endif; ?>
      <?php if (count($expired)): ?>
      <button @click="tab='expired'" :class="tab==='expired'?'bg-red-600 text-white':'text-gray-600 hover:bg-gray-100'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        Expired (<?= count($expired) ?>)
      </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- All Documents -->
  <div x-show="tab==='all'" class="card-body p-0">
    <table class="data-table" id="all-docs-table">
      <thead>
        <tr><th>Employee</th><th>Document</th><th>Doc Number</th><th>Expiry Date</th><th>Status</th><th>Verified</th><th class="no-sort">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($documents as $d): ?>
        <tr>
          <td>
            <div class="font-medium text-sm"><?= esc($d['employee_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($d['employee_code']) ?></div>
          </td>
          <td>
            <div class="font-medium text-sm"><?= esc($d['document_name']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($d['doc_type_name'] ?? '') ?></div>
          </td>
          <td class="font-mono text-sm text-gray-600"><?= esc($d['document_number'] ?? '—') ?></td>
          <td class="text-sm">
            <?php if ($d['expiry_date']): ?>
              <?php $diff = (strtotime($d['expiry_date']) - time()) / 86400; ?>
              <span class="<?= $diff < 0 ? 'text-red-600 font-semibold' : ($diff <= 60 ? 'text-yellow-600 font-semibold' : 'text-gray-700') ?>">
                <?= date('d M Y', strtotime($d['expiry_date'])) ?>
                <?php if ($diff < 0): ?> <span class="badge badge-red text-xs">Expired</span><?php elseif ($diff <= 60): ?> <span class="badge badge-yellow text-xs"><?= (int)$diff ?>d left</span><?php endif; ?>
              </span>
            <?php else: ?>
              <span class="text-gray-400">—</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($d['file_path']): ?>
              <a href="<?= base_url('uploads/documents/'.$d['file_path']) ?>" target="_blank" class="text-blue-600 text-xs hover:underline">View File</a>
            <?php else: ?>
              <span class="text-gray-400 text-xs">No file</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($d['is_verified']): ?>
              <span class="badge badge-green text-xs">Verified</span>
              <div class="text-xs text-gray-400 mt-0.5"><?= esc($d['verified_by_name']) ?></div>
            <?php else: ?>
              <button onclick="verifyDoc(<?= $d['id'] ?>)" class="btn-secondary btn-sm text-xs">Verify</button>
            <?php endif; ?>
          </td>
          <td>
            <a href="<?= base_url('employees/view/'.$d['employee_id']) ?>" class="btn-secondary btn-sm">Employee</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Expiring Soon -->
  <div x-show="tab==='expiring'" class="card-body p-0">
    <table class="data-table" id="expiring-table">
      <thead>
        <tr><th>Employee</th><th>Document</th><th>Expiry Date</th><th>Days Left</th><th class="no-sort">Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($expiring as $d): ?>
        <tr>
          <td><div class="font-medium text-sm"><?= esc($d['employee_name']) ?></div><div class="text-xs text-gray-400"><?= esc($d['employee_code']) ?></div></td>
          <td><div class="text-sm"><?= esc($d['document_name']) ?></div><div class="text-xs text-gray-400"><?= esc($d['doc_type_name'] ?? '') ?></div></td>
          <td class="text-sm font-semibold text-yellow-600"><?= date('d M Y', strtotime($d['expiry_date'])) ?></td>
          <td><span class="badge badge-yellow"><?= $d['days_to_expiry'] ?> days</span></td>
          <td><a href="<?= base_url('employees/view/'.$d['employee_id']) ?>" class="btn-secondary btn-sm">View Employee</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Expired -->
  <div x-show="tab==='expired'" class="card-body p-0">
    <table class="data-table" id="expired-table">
      <thead>
        <tr><th>Employee</th><th>Document</th><th>Expired On</th><th class="no-sort">Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($expired as $d): ?>
        <tr>
          <td><div class="font-medium text-sm"><?= esc($d['employee_name']) ?></div><div class="text-xs text-gray-400"><?= esc($d['employee_code']) ?></div></td>
          <td><div class="text-sm"><?= esc($d['document_name']) ?></div></td>
          <td class="text-sm font-semibold text-red-600"><?= date('d M Y', strtotime($d['expiry_date'])) ?></td>
          <td><a href="<?= base_url('employees/view/'.$d['employee_id']) ?>" class="btn-danger btn-sm">Update Now</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){
  initDataTable('#all-docs-table');
  initDataTable('#expiring-table', {pageLength: 25});
  initDataTable('#expired-table', {pageLength: 25});
});

async function verifyDoc(id) {
  const fd = new FormData();
  fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
  const r = await fetch('<?= base_url('hr/documents/verify') ?>/' + id, {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  if (j.status==='success') { toast('success', j.message); setTimeout(()=>location.reload(),700); }
  else toast('error', j.message);
}
</script>
<?= $this->endSection() ?>
