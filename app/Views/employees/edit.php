<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $fullName = esc($employee['first_name'].' '.$employee['last_name']); ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Edit Employee</h1>
    <div class="breadcrumb">
      <a href="<?= base_url('employees') ?>">Employees</a>
      <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      <a href="<?= base_url('employees/view/'.$employee['id']) ?>"><?= $fullName ?></a>
      <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      <span>Edit</span>
    </div>
  </div>
  <a href="<?= base_url('employees/view/'.$employee['id']) ?>" class="btn-secondary btn-md">View Profile</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert-success mb-4"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<form action="<?= base_url('employees/update/'.$employee['id']) ?>" method="POST" enctype="multipart/form-data" id="emp-form">
  <?= csrf_field() ?>

  <!-- Tab Navigation -->
  <div class="tab-nav mb-0 border-b-0 bg-white dark:bg-gray-800 rounded-t-xl px-5 pt-5 border border-gray-200 dark:border-gray-700 border-b-0" id="emp-tabs">
    <button type="button" class="tab-btn active" data-tab="personal">Personal Info</button>
    <button type="button" class="tab-btn" data-tab="employment">Employment</button>
    <button type="button" class="tab-btn" data-tab="contact">Contact & Address</button>
    <button type="button" class="tab-btn" data-tab="statutory">Statutory</button>
  </div>

  <div class="card rounded-t-none border-t-0">
    <div class="card-body">

      <!-- ===================== TAB: Personal Info ===================== -->
      <div class="tab-pane active" id="tab-personal">
        <div class="flex items-start gap-6 mb-6">
          <div class="flex-shrink-0">
            <div class="h-24 w-24 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden" id="photo-preview-container">
              <?php if ($employee['photo']): ?>
                <img id="photo-preview" src="<?= base_url($employee['photo']) ?>" class="h-full w-full object-cover">
                <svg id="photo-placeholder" class="h-10 w-10 text-gray-300 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
              <?php else: ?>
                <svg id="photo-placeholder" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <img id="photo-preview" class="h-full w-full object-cover hidden">
              <?php endif; ?>
            </div>
            <label class="btn-secondary btn-sm mt-2 cursor-pointer block text-center">
              <input type="file" name="photo" id="photo-input" class="hidden" accept="image/*">
              Change Photo
            </label>
          </div>
          <div class="flex-1 form-row cols-3">
            <div class="form-group">
              <label class="form-label required">First Name</label>
              <input type="text" name="first_name" value="<?= esc($employee['first_name']) ?>" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" value="<?= esc($employee['middle_name'] ?? '') ?>" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label required">Last Name</label>
              <input type="text" name="last_name" value="<?= esc($employee['last_name']) ?>" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="form-row cols-4">
          <div class="form-group">
            <label class="form-label required">Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Select</option>
              <?php foreach (['Male','Female','Other'] as $g): ?>
                <option value="<?= $g ?>" <?= $employee['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" value="<?= esc($employee['date_of_birth'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Marital Status</label>
            <select name="marital_status" class="form-select">
              <option value="">Select</option>
              <?php foreach (['Single','Married','Divorced','Widowed'] as $ms): ?>
                <option value="<?= $ms ?>" <?= ($employee['marital_status'] ?? '') === $ms ? 'selected' : '' ?>><?= $ms ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Blood Group</label>
            <select name="blood_group" class="form-select">
              <option value="">Select</option>
              <?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                <option value="<?= $bg ?>" <?= ($employee['blood_group'] ?? '') === $bg ? 'selected' : '' ?>><?= $bg ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Nationality</label>
            <input type="text" name="nationality" value="<?= esc($employee['nationality'] ?? 'Indian') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Religion</label>
            <input type="text" name="religion" value="<?= esc($employee['religion'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Caste</label>
            <input type="text" name="caste" value="<?= esc($employee['caste'] ?? '') ?>" class="form-control">
          </div>
        </div>
      </div>

      <!-- ===================== TAB: Employment ===================== -->
      <div class="tab-pane" id="tab-employment">
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 mb-4 text-sm text-blue-700 dark:text-blue-300">
          Employee Code: <span class="font-mono font-bold"><?= esc($employee['employee_code']) ?></span>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label required">Department</label>
            <select name="department_id" class="form-select" required>
              <option value="">Select Department</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>" <?= $employee['department_id'] == $d['id'] ? 'selected' : '' ?>><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Designation</label>
            <select name="designation_id" class="form-select" required>
              <option value="">Select Designation</option>
              <?php foreach ($designations as $d): ?>
                <option value="<?= $d['id'] ?>" <?= $employee['designation_id'] == $d['id'] ? 'selected' : '' ?>><?= esc($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Branch / Location</label>
            <select name="branch_id" class="form-select">
              <option value="">Select Branch</option>
              <?php foreach ($branches as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $employee['branch_id'] == $b['id'] ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Grade</label>
            <select name="grade_id" class="form-select">
              <option value="">Select Grade</option>
              <?php foreach ($grades as $g): ?>
                <option value="<?= $g['id'] ?>" <?= $employee['grade_id'] == $g['id'] ? 'selected' : '' ?>><?= esc($g['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Employment Type</label>
            <select name="employment_type_id" class="form-select">
              <option value="">Select Type</option>
              <?php foreach ($employment_types as $et): ?>
                <option value="<?= $et['id'] ?>" <?= $employee['employment_type_id'] == $et['id'] ? 'selected' : '' ?>><?= esc($et['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Reporting Manager</label>
            <select name="reporting_manager_id" class="form-select">
              <option value="">Select Manager</option>
              <?php foreach ($employees_list as $e): ?>
                <?php if ($e['id'] != $employee['id']): ?>
                <option value="<?= $e['id'] ?>" <?= $employee['reporting_manager_id'] == $e['id'] ? 'selected' : '' ?>><?= esc($e['name']) ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label required">Date of Joining</label>
            <input type="date" name="date_of_joining" value="<?= esc($employee['date_of_joining'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirmation Date</label>
            <input type="date" name="date_of_confirmation" value="<?= esc($employee['date_of_confirmation'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label required">Status</label>
            <select name="status" class="form-select" required>
              <?php foreach (['Active','Probation','Notice','Resigned','Terminated','Retired','Absconded'] as $st): ?>
                <option value="<?= $st ?>" <?= $employee['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Probation Period (months)</label>
            <input type="number" name="probation_period" value="<?= esc($employee['probation_period'] ?? 0) ?>" class="form-control" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Notice Period (days)</label>
            <input type="number" name="notice_period" value="<?= esc($employee['notice_period'] ?? 30) ?>" class="form-control" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Work Email</label>
            <input type="email" name="work_email" value="<?= esc($employee['work_email'] ?? '') ?>" class="form-control">
          </div>
        </div>
      </div>

      <!-- ===================== TAB: Contact ===================== -->
      <div class="tab-pane" id="tab-contact">
        <div class="form-row cols-3 mb-4">
          <div class="form-group">
            <label class="form-label required">Mobile</label>
            <input type="text" name="mobile" value="<?= esc($employee['mobile'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" value="<?= esc($employee['phone'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Personal Email</label>
            <input type="email" name="personal_email" value="<?= esc($employee['personal_email'] ?? '') ?>" class="form-control">
          </div>
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label">Present Address</label>
            <textarea name="present_address" class="form-control" rows="3"><?= esc($employee['present_address'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Permanent Address</label>
            <textarea name="permanent_address" class="form-control" rows="3"><?= esc($employee['permanent_address'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">City</label>
            <input type="text" name="city" value="<?= esc($employee['city'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">State</label>
            <input type="text" name="state" value="<?= esc($employee['state'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Pincode</label>
            <input type="text" name="pincode" value="<?= esc($employee['pincode'] ?? '') ?>" class="form-control" maxlength="10">
          </div>
        </div>
      </div>

      <!-- ===================== TAB: Statutory ===================== -->
      <div class="tab-pane" id="tab-statutory">
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">PAN Number</label>
            <input type="text" name="pan_no" value="<?= esc($employee['pan_no'] ?? '') ?>" class="form-control" placeholder="ABCDE1234F" maxlength="10" style="text-transform:uppercase">
          </div>
          <div class="form-group">
            <label class="form-label">Aadhar Number</label>
            <input type="text" name="aadhar_no" value="<?= esc($employee['aadhar_no'] ?? '') ?>" class="form-control" placeholder="XXXX XXXX XXXX" maxlength="14">
          </div>
          <div class="form-group">
            <label class="form-label">UAN (PF)</label>
            <input type="text" name="uan_no" value="<?= esc($employee['uan_no'] ?? '') ?>" class="form-control" maxlength="12">
          </div>
          <div class="form-group">
            <label class="form-label">PF Number</label>
            <input type="text" name="pf_no" value="<?= esc($employee['pf_no'] ?? '') ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">ESIC Number</label>
            <input type="text" name="esic_no" value="<?= esc($employee['esic_no'] ?? '') ?>" class="form-control">
          </div>
        </div>
      </div>

    </div>

    <div class="card-footer flex justify-between">
      <button type="button" onclick="confirmDelete('<?= base_url('employees/'.$employee['id']) ?>','Deactivate <?= esc($employee['employee_code']) ?>?')" class="btn-danger btn-md">Deactivate</button>
      <div class="flex gap-3">
        <a href="<?= base_url('employees/view/'.$employee['id']) ?>" class="btn-secondary btn-md">Cancel</a>
        <button type="submit" class="btn-primary btn-md" id="submit-btn">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Save Changes
        </button>
      </div>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
  });
});
document.getElementById('photo-input').addEventListener('change', function() {
  const file = this.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('photo-preview').src = e.target.result;
      document.getElementById('photo-preview').classList.remove('hidden');
      document.getElementById('photo-placeholder').classList.add('hidden');
    };
    reader.readAsDataURL(file);
  }
});
document.querySelector('[name=pan_no]').addEventListener('input', function() {
  this.value = this.value.toUpperCase();
});
submitWithLoader('emp-form', 'submit-btn');
</script>
<?= $this->endSection() ?>
