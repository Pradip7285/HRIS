<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$fullName = esc($employee['first_name'] . ' ' . $employee['last_name']);
$statusColors = ['Active'=>'badge-green','Probation'=>'badge-yellow','Notice'=>'badge-orange','Resigned'=>'badge-red','Terminated'=>'badge-red'];
?>

<!-- Profile Header -->
<div class="card mb-6">
  <div class="card-body">
    <div class="flex flex-col sm:flex-row gap-6 items-start">
      <!-- Avatar -->
      <div class="flex-shrink-0">
        <?php if ($employee['photo']): ?>
          <img src="<?= base_url($employee['photo']) ?>" alt="<?= $fullName ?>" class="w-24 h-24 rounded-2xl object-cover border-4 border-white dark:border-gray-700 shadow-lg">
        <?php else: ?>
          <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
            <?= strtoupper(substr($employee['first_name'],0,1).substr($employee['last_name'],0,1)) ?>
          </div>
        <?php endif; ?>
      </div>
      <!-- Basic Info -->
      <div class="flex-1 min-w-0">
        <div class="flex flex-wrap items-start gap-3 mb-2">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= $fullName ?></h1>
          <span class="badge <?= $statusColors[$employee['status']] ?? 'badge-gray' ?>"><?= $employee['status'] ?></span>
          <span class="badge badge-blue font-mono"><?= esc($employee['employee_code']) ?></span>
        </div>
        <p class="text-gray-500 text-sm mb-3"><?= esc($employee['designation_name'] ?? '—') ?> &bull; <?= esc($employee['department_name'] ?? '—') ?></p>
        <div class="flex flex-wrap gap-4 text-sm text-gray-500">
          <?php if ($employee['work_email']): ?><span><svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><?= esc($employee['work_email']) ?></span><?php endif; ?>
          <?php if ($employee['mobile']): ?><span><svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><?= esc($employee['mobile']) ?></span><?php endif; ?>
          <?php if ($employee['date_of_joining']): ?><span><svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Joined <?= date('d M Y', strtotime($employee['date_of_joining'])) ?></span><?php endif; ?>
          <?php if ($employee['branch_name']): ?><span><?= esc($employee['branch_name']) ?></span><?php endif; ?>
        </div>
      </div>
      <!-- Actions -->
      <div class="flex gap-2 flex-shrink-0">
        <a href="<?= base_url('employees/edit/'.$employee['id']) ?>" class="btn-primary btn-sm">Edit Profile</a>
        <a href="<?= base_url('employees') ?>" class="btn-secondary btn-sm">Back</a>
      </div>
    </div>
  </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <div class="stat-card">
    <div class="text-xs text-gray-400 mb-1">Grade</div>
    <div class="font-semibold text-sm"><?= esc($employee['grade_name'] ?? '—') ?></div>
  </div>
  <div class="stat-card">
    <div class="text-xs text-gray-400 mb-1">Employment Type</div>
    <div class="font-semibold text-sm"><?= esc($employee['employment_type_name'] ?? '—') ?></div>
  </div>
  <div class="stat-card">
    <div class="text-xs text-gray-400 mb-1">Monthly Gross</div>
    <div class="font-semibold text-sm text-green-600">
      <?php if ($current_salary): ?>₹<?= number_format($current_salary['gross_salary']) ?><?php else: ?>Not Assigned<?php endif; ?>
    </div>
  </div>
  <div class="stat-card">
    <div class="text-xs text-gray-400 mb-1">Reporting Manager</div>
    <div class="font-semibold text-sm"><?= esc($employee['manager_name'] ?? '—') ?></div>
  </div>
</div>

<!-- Tabs -->
<div x-data="{ tab: 'personal' }">
  <div class="flex gap-1 mb-6 border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
    <?php
    $tabs = [
      'personal'   => 'Personal',
      'employment' => 'Employment',
      'education'  => 'Education & Exp.',
      'bank'       => 'Bank Details',
      'emergency'  => 'Emergency',
      'documents'  => 'Documents',
    ];
    foreach ($tabs as $key => $label):
    ?>
    <button @click="tab='<?= $key ?>'"
      :class="tab==='<?= $key ?>' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700'"
      class="px-4 py-2 text-sm font-medium whitespace-nowrap transition-colors">
      <?= $label ?>
    </button>
    <?php endforeach; ?>
  </div>

  <!-- Personal Tab -->
  <div x-show="tab==='personal'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Personal Information</h3></div>
      <div class="card-body">
        <dl class="space-y-3">
          <?php
          $fields = [
            'Full Name'      => $employee['first_name'].' '.($employee['middle_name']?$employee['middle_name'].' ':'').$employee['last_name'],
            'Gender'         => $employee['gender'],
            'Date of Birth'  => $employee['date_of_birth'] ? date('d M Y', strtotime($employee['date_of_birth'])) : '—',
            'Marital Status' => $employee['marital_status'],
            'Blood Group'    => $employee['blood_group'],
            'Nationality'    => $employee['nationality'],
            'Religion'       => $employee['religion'],
            'Caste'          => $employee['caste'],
          ];
          foreach ($fields as $label => $val):
          ?>
          <div class="flex justify-between text-sm border-b border-gray-100 dark:border-gray-700 pb-2">
            <dt class="text-gray-500 font-medium w-40"><?= $label ?></dt>
            <dd class="text-gray-900 dark:text-white text-right"><?= esc($val ?: '—') ?></dd>
          </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>

    <div class="space-y-4">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Contact</h3></div>
        <div class="card-body">
          <dl class="space-y-3">
            <?php
            $contacts = [
              'Mobile'         => $employee['mobile'],
              'Phone'          => $employee['phone'],
              'Work Email'     => $employee['work_email'],
              'Personal Email' => $employee['personal_email'],
            ];
            foreach ($contacts as $label => $val):
            ?>
            <div class="flex justify-between text-sm border-b border-gray-100 dark:border-gray-700 pb-2">
              <dt class="text-gray-500 font-medium w-36"><?= $label ?></dt>
              <dd class="text-gray-900 dark:text-white text-right"><?= esc($val ?: '—') ?></dd>
            </div>
            <?php endforeach; ?>
          </dl>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Address</h3></div>
        <div class="card-body text-sm space-y-3">
          <?php if ($employee['present_address']): ?>
          <div>
            <p class="text-xs text-gray-400 mb-1">Present Address</p>
            <p class="text-gray-700 dark:text-gray-300"><?= esc($employee['present_address']) ?>, <?= esc($employee['city']) ?>, <?= esc($employee['state']) ?> - <?= esc($employee['pincode']) ?></p>
          </div>
          <?php endif; ?>
          <?php if ($employee['permanent_address']): ?>
          <div>
            <p class="text-xs text-gray-400 mb-1">Permanent Address</p>
            <p class="text-gray-700 dark:text-gray-300"><?= esc($employee['permanent_address']) ?></p>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Identity Documents</h3></div>
        <div class="card-body">
          <dl class="space-y-3">
            <?php foreach (['PAN No' => 'pan_no', 'Aadhar No' => 'aadhar_no', 'PF No' => 'pf_no', 'ESIC No' => 'esic_no', 'UAN No' => 'uan_no'] as $label => $col): ?>
            <div class="flex justify-between text-sm border-b border-gray-100 dark:border-gray-700 pb-2">
              <dt class="text-gray-500 font-medium w-32"><?= $label ?></dt>
              <dd class="font-mono text-xs text-gray-900 dark:text-white"><?= esc($employee[$col] ?: '—') ?></dd>
            </div>
            <?php endforeach; ?>
          </dl>
        </div>
      </div>
    </div>
  </div>

  <!-- Employment Tab -->
  <div x-show="tab==='employment'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Employment Details</h3></div>
      <div class="card-body">
        <dl class="space-y-3">
          <?php
          $empFields = [
            'Employee Code'    => $employee['employee_code'],
            'Department'       => $employee['department_name'],
            'Designation'      => $employee['designation_name'],
            'Branch'           => $employee['branch_name'],
            'Grade'            => $employee['grade_name'],
            'Employment Type'  => $employee['employment_type_name'],
            'Date of Joining'  => $employee['date_of_joining'] ? date('d M Y', strtotime($employee['date_of_joining'])) : '—',
            'Confirmation Date'=> $employee['date_of_confirmation'] ? date('d M Y', strtotime($employee['date_of_confirmation'])) : '—',
            'Probation Period' => $employee['probation_period'] ? $employee['probation_period'].' months' : '—',
            'Notice Period'    => $employee['notice_period'] ? $employee['notice_period'].' days' : '—',
            'Reporting Manager'=> $employee['manager_name'],
            'Status'           => $employee['status'],
          ];
          foreach ($empFields as $label => $val):
          ?>
          <div class="flex justify-between text-sm border-b border-gray-100 dark:border-gray-700 pb-2">
            <dt class="text-gray-500 font-medium w-44"><?= $label ?></dt>
            <dd class="text-gray-900 dark:text-white text-right"><?= esc($val ?: '—') ?></dd>
          </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Current Salary</h3></div>
      <div class="card-body">
        <?php if ($current_salary): ?>
        <div class="space-y-4">
          <div class="grid grid-cols-3 gap-4 text-center">
            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3">
              <div class="text-xs text-blue-600 mb-1">CTC (Annual)</div>
              <div class="font-bold text-blue-700">₹<?= number_format($current_salary['ctc']) ?></div>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3">
              <div class="text-xs text-green-600 mb-1">Gross (Monthly)</div>
              <div class="font-bold text-green-700">₹<?= number_format($current_salary['gross_salary']) ?></div>
            </div>
            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-3">
              <div class="text-xs text-indigo-600 mb-1">Net (Monthly)</div>
              <div class="font-bold text-indigo-700">₹<?= number_format($current_salary['net_salary']) ?></div>
            </div>
          </div>
          <p class="text-xs text-gray-400 text-center">Effective from <?= date('d M Y', strtotime($current_salary['effective_from'])) ?></p>
          <div class="text-center">
            <a href="<?= base_url('payroll/employee-salary') ?>" class="btn-secondary btn-sm">Revise Salary</a>
          </div>
        </div>
        <?php else: ?>
        <div class="text-center py-8 text-gray-400">
          <p class="mb-3">No salary assigned yet.</p>
          <a href="<?= base_url('payroll/employee-salary') ?>" class="btn-primary btn-sm">Assign Salary</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Education & Experience Tab -->
  <div x-show="tab==='education'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Education -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Education</h3>
        <button onclick="document.getElementById('edu-modal').classList.remove('hidden')" class="btn-primary btn-sm">+ Add</button>
      </div>
      <div class="card-body p-0">
        <?php if (empty($education)): ?>
          <div class="p-6 text-center text-gray-400 text-sm">No education records.</div>
        <?php else: ?>
        <table class="data-table" id="edu-table">
          <thead><tr><th>Qualification</th><th>Institution</th><th>Year</th><th>%</th></tr></thead>
          <tbody>
            <?php foreach ($education as $ed): ?>
            <tr>
              <td class="font-medium"><?= esc($ed['qualification']) ?></td>
              <td class="text-sm text-gray-500"><?= esc($ed['institution']) ?></td>
              <td class="text-sm"><?= $ed['year_of_passing'] ?></td>
              <td class="text-sm"><?= $ed['percentage'] ? $ed['percentage'].'%' : '—' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- Experience -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Work Experience</h3>
        <button onclick="document.getElementById('exp-modal').classList.remove('hidden')" class="btn-primary btn-sm">+ Add</button>
      </div>
      <div class="card-body p-0">
        <?php if (empty($experience)): ?>
          <div class="p-6 text-center text-gray-400 text-sm">No experience records.</div>
        <?php else: ?>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($experience as $ex): ?>
          <div class="p-4">
            <div class="flex justify-between items-start">
              <div>
                <p class="font-medium text-sm"><?= esc($ex['designation'] ?? $ex['position'] ?? '') ?></p>
                <p class="text-gray-500 text-sm"><?= esc($ex['company_name'] ?? $ex['organization'] ?? '') ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($ex['from_date'] ?? '') ?> — <?= esc($ex['to_date'] ?? 'Present') ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Bank Details Tab -->
  <div x-show="tab==='bank'" class="max-w-2xl">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Bank Accounts</h3>
        <button onclick="document.getElementById('bank-modal').classList.remove('hidden')" class="btn-primary btn-sm">+ Add</button>
      </div>
      <div class="card-body">
        <?php if (empty($bank_details)): ?>
          <div class="text-center py-6 text-gray-400 text-sm">No bank details added.</div>
        <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($bank_details as $b): ?>
          <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 <?= $b['is_primary'] ? 'border-green-400 bg-green-50 dark:bg-green-900/10' : '' ?>">
            <div class="flex justify-between items-start">
              <div>
                <p class="font-semibold text-sm"><?= esc($b['bank_name']) ?></p>
                <p class="font-mono text-lg tracking-widest text-gray-700 dark:text-gray-300 mt-1"><?= esc($b['account_number']) ?></p>
                <p class="text-xs text-gray-500 mt-1">IFSC: <?= esc($b['ifsc_code']) ?> &bull; <?= esc($b['account_type']) ?> <?php if ($b['branch_name']): ?>&bull; <?= esc($b['branch_name']) ?><?php endif; ?></p>
              </div>
              <?php if ($b['is_primary']): ?><span class="badge badge-green text-xs">Primary</span><?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Emergency Contacts Tab -->
  <div x-show="tab==='emergency'" class="max-w-2xl">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Emergency Contacts</h3>
        <button onclick="document.getElementById('emg-modal').classList.remove('hidden')" class="btn-primary btn-sm">+ Add</button>
      </div>
      <div class="card-body">
        <?php if (empty($emergency)): ?>
          <div class="text-center py-6 text-gray-400 text-sm">No emergency contacts added.</div>
        <?php else: ?>
        <div class="space-y-3">
          <?php foreach ($emergency as $ec): ?>
          <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4">
            <div class="flex justify-between items-center">
              <div>
                <p class="font-semibold text-sm"><?= esc($ec['name']) ?> <span class="text-xs text-gray-400">(<?= esc($ec['relationship']) ?>)</span></p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1"><?= esc($ec['phone']) ?></p>
                <?php if ($ec['address']): ?><p class="text-xs text-gray-400 mt-1"><?= esc($ec['address']) ?></p><?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Documents Tab -->
  <div x-show="tab==='documents'" class="max-w-3xl">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Documents</h3>
        <button onclick="document.getElementById('doc-modal').classList.remove('hidden')" class="btn-primary btn-sm">+ Upload</button>
      </div>
      <div class="card-body p-0">
        <?php if (empty($documents)): ?>
          <div class="p-6 text-center text-gray-400 text-sm">No documents uploaded.</div>
        <?php else: ?>
        <table class="data-table" id="doc-table">
          <thead><tr><th>Document Type</th><th>File</th><th>Uploaded</th><th class="no-sort"></th></tr></thead>
          <tbody>
            <?php foreach ($documents as $doc): ?>
            <tr>
              <td class="font-medium"><?= esc($doc['name'] ?? $doc['document_type_id']) ?></td>
              <td><a href="<?= base_url($doc['file_path']) ?>" target="_blank" class="text-blue-600 hover:underline text-sm"><?= esc(basename($doc['file_path'])) ?></a></td>
              <td class="text-xs text-gray-500"><?= date('d M Y', strtotime($doc['created_at'])) ?></td>
              <td><a href="<?= base_url($doc['file_path']) ?>" download class="btn-secondary btn-sm">Download</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Education Modal -->
<div id="edu-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header"><h3 class="modal-title">Add Education</h3><button onclick="document.getElementById('edu-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form action="<?= base_url('employees/'.$employee['id'].'/education/store') ?>" method="POST">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group"><label class="form-label required">Qualification</label><input type="text" name="qualification" class="form-control" required placeholder="e.g. B.Tech (Mining)"></div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Institution</label><input type="text" name="institution" class="form-control" required></div>
          <div class="form-group"><label class="form-label">University/Board</label><input type="text" name="board_university" class="form-control"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Year of Passing</label><input type="number" name="year_of_passing" class="form-control" min="1970" max="<?= date('Y') ?>"></div>
          <div class="form-group"><label class="form-label">Percentage/Grade</label><input type="text" name="percentage" class="form-control" placeholder="e.g. 75 or A+"></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('edu-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Save</button></div>
    </form>
  </div>
</div>

<!-- Bank Modal -->
<div id="bank-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-lg">
    <div class="modal-header"><h3 class="modal-title">Add Bank Account</h3><button onclick="document.getElementById('bank-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form action="<?= base_url('employees/'.$employee['id'].'/bank/store') ?>" method="POST">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group"><label class="form-label required">Bank Name</label><input type="text" name="bank_name" class="form-control" required placeholder="e.g. State Bank of India"></div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Account Number</label><input type="text" name="account_number" class="form-control" required></div>
          <div class="form-group"><label class="form-label required">IFSC Code</label><input type="text" name="ifsc_code" class="form-control" required maxlength="11" style="text-transform:uppercase"></div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label">Branch Name</label><input type="text" name="branch_name" class="form-control"></div>
          <div class="form-group"><label class="form-label">Account Type</label><select name="account_type" class="form-select"><option value="Savings">Savings</option><option value="Current">Current</option></select></div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="is_primary" value="1" class="rounded text-blue-600"><span class="text-sm">Set as primary account</span></label>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('bank-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Save</button></div>
    </form>
  </div>
</div>

<!-- Emergency Contact Modal -->
<div id="emg-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header"><h3 class="modal-title">Add Emergency Contact</h3><button onclick="document.getElementById('emg-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form action="<?= base_url('employees/'.$employee['id'].'/emergency/store') ?>" method="POST">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-row cols-2">
          <div class="form-group"><label class="form-label required">Name</label><input type="text" name="name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Relationship</label><input type="text" name="relationship" class="form-control" placeholder="e.g. Spouse, Parent"></div>
        </div>
        <div class="form-group"><label class="form-label required">Phone Number</label><input type="text" name="phone" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('emg-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Save</button></div>
    </form>
  </div>
</div>

<!-- Document Upload Modal -->
<div id="doc-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header"><h3 class="modal-title">Upload Document</h3><button onclick="document.getElementById('doc-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
    <form action="<?= base_url('employees/'.$employee['id'].'/documents/store') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Document Type</label>
          <select name="document_type_id" class="form-select" required>
            <option value="">Select Type</option>
            <?php foreach ($document_types as $dt): ?>
              <option value="<?= $dt['id'] ?>"><?= esc($dt['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label required">File</label><input type="file" name="document_file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></div>
        <div class="form-group"><label class="form-label">Remarks</label><input type="text" name="remarks" class="form-control" placeholder="Optional notes"></div>
      </div>
      <div class="modal-footer"><button type="button" onclick="document.getElementById('doc-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button><button type="submit" class="btn-primary btn-md">Upload</button></div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
  if (document.getElementById('edu-table')) initDataTable('#edu-table', {paging: false, searching: false});
  if (document.getElementById('doc-table')) initDataTable('#doc-table', {paging: false});
});
</script>
<?= $this->endSection() ?>
