<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Profile</h1>
    <p class="page-subtitle">View and update your personal information</p>
  </div>
  <a href="<?= base_url('ess') ?>" class="btn-secondary btn-md">Back</a>
</div>

<div x-data="{tab:'personal'}" class="space-y-4">

  <!-- Tabs -->
  <div class="flex gap-1 bg-gray-100 dark:bg-gray-800 p-1 rounded-lg w-fit">
    <?php $tabs = ['personal'=>'Personal','employment'=>'Employment','education'=>'Education','experience'=>'Experience','bank'=>'Bank','security'=>'Security']; ?>
    <?php foreach ($tabs as $key => $label): ?>
    <button @click="tab='<?= $key ?>'" :class="tab==='<?= $key ?>' ? 'bg-white dark:bg-gray-700 shadow text-blue-600' : 'text-gray-500 hover:text-gray-700'" class="px-4 py-1.5 text-sm font-medium rounded-md transition-all"><?= $label ?></button>
    <?php endforeach; ?>
  </div>

  <!-- Personal Info -->
  <div x-show="tab==='personal'" class="card">
    <div class="card-header"><h3 class="card-title">Personal Information</h3></div>
    <form id="profile-form">
      <?= csrf_field() ?>
      <div class="card-body">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" value="<?= esc($emp['first_name']) ?>" disabled>
          </div>
          <div class="form-group">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" value="<?= esc($emp['last_name']) ?>" disabled>
          </div>
          <div class="form-group">
            <label class="form-label">Date of Birth</label>
            <input type="date" class="form-control" value="<?= $emp['date_of_birth'] ?>" disabled>
          </div>
          <div class="form-group">
            <label class="form-label">Gender</label>
            <input type="text" class="form-control" value="<?= esc($emp['gender']) ?>" disabled>
          </div>
          <div class="form-group">
            <label class="form-label">Personal Email</label>
            <input type="email" name="personal_email" class="form-control" value="<?= esc($emp['personal_email'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" value="<?= esc($emp['mobile'] ?? '') ?>">
          </div>
          <div class="form-group md:col-span-2">
            <label class="form-label">Current Address</label>
            <textarea name="current_address" class="form-control" rows="2"><?= esc($emp['current_address'] ?? '') ?></textarea>
          </div>
          <div class="form-group md:col-span-2">
            <label class="form-label">Permanent Address</label>
            <textarea name="permanent_address" class="form-control" rows="2"><?= esc($emp['permanent_address'] ?? '') ?></textarea>
          </div>
        </div>

        <div class="border-t border-gray-100 dark:border-gray-700 pt-4 mt-4">
          <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Emergency Contact</p>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="form-group mb-0">
              <label class="form-label">Name</label>
              <input type="text" name="emergency_contact_name" class="form-control" value="<?= esc($emp['emergency_contact_name'] ?? '') ?>">
            </div>
            <div class="form-group mb-0">
              <label class="form-label">Relation</label>
              <input type="text" name="emergency_contact_relation" class="form-control" value="<?= esc($emp['emergency_contact_relation'] ?? '') ?>">
            </div>
            <div class="form-group mb-0">
              <label class="form-label">Phone</label>
              <input type="text" name="emergency_contact_phone" class="form-control" value="<?= esc($emp['emergency_contact_phone'] ?? '') ?>">
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn-primary btn-md">Save Changes</button>
      </div>
    </form>
  </div>

  <!-- Employment Info (read-only) -->
  <div x-show="tab==='employment'" class="card">
    <div class="card-header"><h3 class="card-title">Employment Details</h3></div>
    <div class="card-body">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <?php
        $empFields = [
          'Employee Code' => $emp['employee_code'],
          'Date of Joining' => $emp['date_of_joining'] ? date('d M Y', strtotime($emp['date_of_joining'])) : '—',
          'Department' => $emp['dept_name'] ?? '—',
          'Designation' => $emp['designation_name'] ?? '—',
          'Grade' => $emp['grade_name'] ?? '—',
          'Branch' => $emp['branch_name'] ?? '—',
          'Employment Type' => $emp['emp_type_name'] ?? '—',
          'Status' => $emp['status'],
        ];
        foreach ($empFields as $label => $val): ?>
        <div class="flex justify-between py-2 border-b border-gray-100 dark:border-gray-700">
          <span class="text-gray-500"><?= $label ?></span>
          <span class="font-medium"><?= esc($val) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Education -->
  <div x-show="tab==='education'" class="card">
    <div class="card-header"><h3 class="card-title">Education History</h3></div>
    <div class="card-body p-0">
      <?php if (empty($education)): ?>
        <p class="p-6 text-center text-gray-400 text-sm">No education records on file.</p>
      <?php else: ?>
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs text-gray-500 uppercase">
          <tr>
            <th class="px-4 py-2 text-left">Qualification</th>
            <th class="px-4 py-2 text-left">Institution</th>
            <th class="px-4 py-2 text-left">Specialisation</th>
            <th class="px-4 py-2 text-left">Year</th>
            <th class="px-4 py-2 text-left">Grade</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($education as $edu): ?>
          <tr>
            <td class="px-4 py-2 font-medium"><?= esc($edu['qualification']) ?></td>
            <td class="px-4 py-2 text-gray-500"><?= esc($edu['institution']) ?></td>
            <td class="px-4 py-2 text-gray-500"><?= esc($edu['board_university'] ?? '—') ?></td>
            <td class="px-4 py-2"><?= $edu['year_of_passing'] ?? '—' ?></td>
            <td class="px-4 py-2"><?= esc(($edu['percentage'] ? $edu['percentage'].'%' : '') . ($edu['grade'] ? ' ('.$edu['grade'].')' : '') ?: '—') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- Experience -->
  <div x-show="tab==='experience'" class="card">
    <div class="card-header"><h3 class="card-title">Work Experience</h3></div>
    <div class="card-body p-0">
      <?php if (empty($experience)): ?>
        <p class="p-6 text-center text-gray-400 text-sm">No experience records on file.</p>
      <?php else: ?>
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs text-gray-500 uppercase">
          <tr>
            <th class="px-4 py-2 text-left">Company</th>
            <th class="px-4 py-2 text-left">Designation</th>
            <th class="px-4 py-2 text-left">From</th>
            <th class="px-4 py-2 text-left">To</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($experience as $ex): ?>
          <tr>
            <td class="px-4 py-2 font-medium"><?= esc($ex['company_name']) ?></td>
            <td class="px-4 py-2 text-gray-500"><?= esc($ex['designation'] ?? '—') ?></td>
            <td class="px-4 py-2"><?= $ex['from_date'] ? date('M Y', strtotime($ex['from_date'])) : '—' ?></td>
            <td class="px-4 py-2"><?= $ex['to_date'] ? date('M Y', strtotime($ex['to_date'])) : 'Present' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- Bank -->
  <div x-show="tab==='bank'" class="card">
    <div class="card-header"><h3 class="card-title">Bank Details</h3></div>
    <div class="card-body">
      <?php if (!$bank): ?>
        <p class="text-center text-gray-400 text-sm py-4">No bank details on file. Contact HR to update.</p>
      <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <?php
        $bankFields = [
          'Bank Name' => $bank['bank_name'] ?? '—',
          'Branch'    => $bank['branch_name'] ?? '—',
          'Account Number' => str_repeat('*', max(0, strlen($bank['account_number'] ?? '') - 4)) . substr($bank['account_number'] ?? '', -4),
          'IFSC Code' => $bank['ifsc_code'] ?? '—',
          'Account Type' => $bank['account_type'] ?? '—',
        ];
        foreach ($bankFields as $label => $val): ?>
        <div class="flex justify-between py-2 border-b border-gray-100 dark:border-gray-700">
          <span class="text-gray-500"><?= $label ?></span>
          <span class="font-medium font-mono"><?= esc($val) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <p class="text-xs text-gray-400 mt-4">To update bank details, please contact the HR department.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Security / Change Password -->
  <div x-show="tab==='security'" class="card">
    <div class="card-header"><h3 class="card-title">Change Password</h3></div>
    <form id="pwd-form">
      <?= csrf_field() ?>
      <div class="card-body max-w-md space-y-4">
        <div class="form-group">
          <label class="form-label">New Password</label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input type="password" id="pwd-confirm" class="form-control" placeholder="Re-enter password" required>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn-primary btn-md">Update Password</button>
      </div>
    </form>
  </div>

</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('profile-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('ess/profile/update') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});
  const j = await r.json();
  toast(j.status, j.message);
});

document.getElementById('pwd-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const pwd = this.querySelector('[name="password"]').value;
  const conf = document.getElementById('pwd-confirm').value;
  if (pwd !== conf) { toast('error', 'Passwords do not match.'); return; }
  const fd = new FormData(this);
  const r = await fetch('<?= base_url('ess/profile/update') ?>', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
  const j = await r.json();
  toast(j.status, j.message);
  if (j.status === 'success') this.reset();
});
</script>
<?= $this->endSection() ?>
