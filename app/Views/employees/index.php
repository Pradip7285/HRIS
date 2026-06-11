<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Employee Management</h1>
    <p class="page-subtitle"><?= count($employees) ?> employees found</p>
  </div>
  <div class="flex items-center gap-2">
    <a href="<?= base_url('employees/create') ?>" class="btn-primary btn-md">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Add Employee
    </a>
  </div>
</div>

<!-- Filters -->
<div class="card mb-5">
  <div class="card-body">
    <form method="GET" action="" class="flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[200px]">
        <label class="form-label">Search</label>
        <input type="text" name="q" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Name, code, mobile..." class="form-control">
      </div>
      <div class="w-48">
        <label class="form-label">Department</label>
        <select name="dept" class="form-select">
          <option value="">All Departments</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>" <?= ($filters['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
              <?= esc($d['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="w-40">
        <label class="form-label">Branch</label>
        <select name="branch" class="form-select">
          <option value="">All Branches</option>
          <?php foreach ($branches as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ($filters['branch_id'] ?? '') == $b['id'] ? 'selected' : '' ?>>
              <?= esc($b['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="w-36">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="Active" <?= ($filters['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
          <option value="Probation" <?= ($filters['status'] ?? '') === 'Probation' ? 'selected' : '' ?>>Probation</option>
          <option value="Notice" <?= ($filters['status'] ?? '') === 'Notice' ? 'selected' : '' ?>>Notice Period</option>
          <option value="Resigned" <?= ($filters['status'] ?? '') === 'Resigned' ? 'selected' : '' ?>>Resigned</option>
        </select>
      </div>
      <button type="submit" class="btn-primary btn-md">Filter</button>
      <a href="<?= base_url('employees') ?>" class="btn-secondary btn-md">Reset</a>
    </form>
  </div>
</div>

<!-- Employee Table -->
<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="emp-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Branch</th>
            <th>Mobile</th>
            <th>Joining Date</th>
            <th>Status</th>
            <th class="no-sort">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($employees as $i => $emp): ?>
            <tr>
              <td class="text-gray-400 text-xs"><?= $i + 1 ?></td>
              <td>
                <div class="flex items-center gap-3">
                  <?php if ($emp['photo']): ?>
                    <img src="<?= base_url($emp['photo']) ?>" class="h-9 w-9 rounded-full object-cover flex-shrink-0">
                  <?php else: ?>
                    <div class="avatar-sm bg-blue-600 text-white flex-shrink-0">
                      <?= strtoupper(substr($emp['first_name'], 0, 1)) ?>
                    </div>
                  <?php endif; ?>
                  <div>
                    <a href="<?= base_url('employees/view/' . $emp['id']) ?>"
                       class="text-sm font-medium text-gray-800 hover:text-blue-600">
                      <?= esc($emp['first_name'] . ' ' . $emp['last_name']) ?>
                    </a>
                    <p class="text-xs text-gray-400"><?= esc($emp['employee_code']) ?></p>
                  </div>
                </div>
              </td>
              <td class="text-sm"><?= esc($emp['department_name'] ?? '—') ?></td>
              <td class="text-sm"><?= esc($emp['designation_name'] ?? '—') ?></td>
              <td class="text-sm text-gray-500"><?= esc($emp['branch_name'] ?? '—') ?></td>
              <td class="text-sm"><?= esc($emp['mobile'] ?? '—') ?></td>
              <td class="text-sm"><?= $emp['date_of_joining'] ? date('d M Y', strtotime($emp['date_of_joining'])) : '—' ?></td>
              <td>
                <?php
                  $statusClass = match($emp['status']) {
                    'Active'     => 'badge-green',
                    'Probation'  => 'badge-blue',
                    'Notice'     => 'badge-yellow',
                    'Resigned','Terminated' => 'badge-red',
                    default      => 'badge-gray',
                  };
                ?>
                <span class="badge <?= $statusClass ?>"><?= esc($emp['status']) ?></span>
              </td>
              <td>
                <div class="flex items-center gap-1">
                  <a href="<?= base_url('employees/view/' . $emp['id']) ?>"
                     class="btn-secondary btn-sm" title="View Profile">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                  </a>
                  <a href="<?= base_url('employees/edit/' . $emp['id']) ?>"
                     class="btn-secondary btn-sm" title="Edit">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </a>
                  <button onclick="confirmDelete('<?= base_url('employees/' . $emp['id']) ?>', 'Deactivate this employee?')"
                          class="btn-danger btn-sm" title="Deactivate">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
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
$(document).ready(function () {
  initDataTable('#emp-table', {
    order: [[1, 'asc']],
    columnDefs: [{ orderable: false, targets: [0, 8] }]
  });
});
</script>
<?= $this->endSection() ?>
