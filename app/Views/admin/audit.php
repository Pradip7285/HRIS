<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div><h1 class="page-title">Audit Trail</h1><p class="page-subtitle">System activity log</p></div>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
      <div class="form-group mb-0">
        <label class="form-label text-xs">From</label>
        <input type="date" name="from" value="<?= $filters['from'] ?>" class="form-control w-36 text-sm">
      </div>
      <div class="form-group mb-0">
        <label class="form-label text-xs">To</label>
        <input type="date" name="to" value="<?= $filters['to'] ?>" class="form-control w-36 text-sm">
      </div>
      <div class="form-group mb-0 w-36">
        <label class="form-label text-xs">Module</label>
        <select name="module" class="form-select text-sm">
          <option value="">All Modules</option>
          <?php foreach ($modules as $m): ?><option value="<?= esc($m) ?>" <?= $filters['module'] === $m ? 'selected' : '' ?>><?= esc($m) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-40">
        <label class="form-label text-xs">User</label>
        <select name="user_id" class="form-select text-sm">
          <option value="">All Users</option>
          <?php foreach ($users as $u): ?><option value="<?= $u['id'] ?>" <?= $filters['userId'] == $u['id'] ? 'selected' : '' ?>><?= esc($u['full_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary btn-sm">Filter</button>
      <a href="<?= base_url('admin/audit') ?>" class="btn-secondary btn-sm">Reset</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="data-table" id="audit-table">
      <thead>
        <tr><th>Time</th><th>User</th><th>Module</th><th>Action</th><th>Record ID</th><th>IP</th><th class="no-sort">Changes</th></tr>
      </thead>
      <tbody>
        <?php
        $actionColors = [
            'create' => 'badge-green', 'store' => 'badge-green',
            'update' => 'badge-blue',  'edit'  => 'badge-blue',
            'delete' => 'badge-red',   'login' => 'badge-purple',
            'logout' => 'badge-gray',  'approve' => 'badge-green',
            'reject' => 'badge-red',
        ];
        foreach ($logs as $log): ?>
        <tr>
          <td class="text-xs text-gray-500 whitespace-nowrap"><?= date('d M Y H:i:s', strtotime($log['created_at'])) ?></td>
          <td>
            <div class="text-sm font-medium"><?= esc($log['user_name'] ?? 'System') ?></div>
            <div class="text-xs text-gray-400"><?= esc($log['user_email'] ?? '') ?></div>
          </td>
          <td><span class="badge badge-blue text-xs"><?= esc($log['module'] ?? '—') ?></span></td>
          <td><span class="badge <?= $actionColors[strtolower($log['action'] ?? '')] ?? 'badge-gray' ?> text-xs"><?= esc($log['action'] ?? '—') ?></span></td>
          <td class="text-sm text-gray-500"><?= esc($log['record_id'] ?? '—') ?></td>
          <td class="font-mono text-xs text-gray-400"><?= esc($log['ip_address'] ?? '—') ?></td>
          <td>
            <?php if ($log['new_values'] || $log['old_values']): ?>
            <button onclick="showChanges(this)" data-old='<?= htmlspecialchars($log['old_values'] ?? '{}', ENT_QUOTES) ?>' data-new='<?= htmlspecialchars($log['new_values'] ?? '{}', ENT_QUOTES) ?>' class="text-xs text-blue-600 hover:underline">View</button>
            <?php else: ?>
            <span class="text-gray-400 text-xs">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Changes Modal -->
<div id="changes-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-2xl">
    <div class="modal-header">
      <h3 class="modal-title">Change Details</h3>
      <button onclick="document.getElementById('changes-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <h4 class="text-sm font-semibold text-red-600 mb-2">Before</h4>
          <pre id="old-vals" class="bg-gray-50 dark:bg-gray-900 p-3 rounded-lg text-xs overflow-auto max-h-60 text-gray-700 dark:text-gray-300"></pre>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-green-600 mb-2">After</h4>
          <pre id="new-vals" class="bg-gray-50 dark:bg-gray-900 p-3 rounded-lg text-xs overflow-auto max-h-60 text-gray-700 dark:text-gray-300"></pre>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function(){
  initDataTable('#audit-table', {
    order: [[0, 'desc']],
    pageLength: 50,
    columnDefs: [{orderable:false, targets: 6}]
  });
});

function showChanges(btn) {
  const old = btn.dataset.old;
  const nw  = btn.dataset.new;
  try {
    document.getElementById('old-vals').textContent = JSON.stringify(JSON.parse(old), null, 2);
    document.getElementById('new-vals').textContent = JSON.stringify(JSON.parse(nw), null, 2);
  } catch(e) {
    document.getElementById('old-vals').textContent = old;
    document.getElementById('new-vals').textContent = nw;
  }
  document.getElementById('changes-modal').classList.remove('hidden');
}
</script>
<?= $this->endSection() ?>
