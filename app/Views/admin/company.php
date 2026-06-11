<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Company Profile</h1>
    <p class="page-subtitle">Manage your organisation's information</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Logo / Badge -->
  <div class="lg:col-span-1">
    <div class="card text-center">
      <div class="card-body">
        <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4 shadow-lg">
          <?= strtoupper(substr($company['short_name'] ?: $company['name'], 0, 2)) ?>
        </div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?= esc($company['name']) ?></h2>
        <?php if ($company['short_name']): ?>
        <p class="text-sm text-gray-500 mt-1"><?= esc($company['short_name']) ?></p>
        <?php endif; ?>
        <div class="mt-4 space-y-2 text-sm text-left text-gray-600 dark:text-gray-400">
          <?php if ($company['pan_no']): ?>
          <div class="flex gap-2"><span class="font-medium w-28">PAN</span><span><?= esc($company['pan_no']) ?></span></div>
          <?php endif; ?>
          <?php if ($company['gstin']): ?>
          <div class="flex gap-2"><span class="font-medium w-28">GSTIN</span><span><?= esc($company['gstin']) ?></span></div>
          <?php endif; ?>
          <?php if ($company['pf_no']): ?>
          <div class="flex gap-2"><span class="font-medium w-28">PF Number</span><span><?= esc($company['pf_no']) ?></span></div>
          <?php endif; ?>
          <?php if ($company['esic_no']): ?>
          <div class="flex gap-2"><span class="font-medium w-28">ESIC Number</span><span><?= esc($company['esic_no']) ?></span></div>
          <?php endif; ?>
          <?php if ($company['incorporation_date']): ?>
          <div class="flex gap-2"><span class="font-medium w-28">Incorporated</span><span><?= date('d M Y', strtotime($company['incorporation_date'])) ?></span></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Form -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Edit Details</h3></div>
      <div class="card-body">
        <form id="company-form">
          <?= csrf_field() ?>
          <div class="space-y-6">

            <!-- Basic Info -->
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">Basic Information</h4>
              <div class="form-row cols-2">
                <div class="form-group">
                  <label class="form-label required">Company Name</label>
                  <input type="text" name="name" value="<?= esc($company['name']) ?>" class="form-control" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Short Name</label>
                  <input type="text" name="short_name" value="<?= esc($company['short_name'] ?? '') ?>" class="form-control" maxlength="20">
                </div>
              </div>
              <div class="form-row cols-2">
                <div class="form-group">
                  <label class="form-label">Incorporation Date</label>
                  <input type="date" name="incorporation_date" value="<?= $company['incorporation_date'] ?? '' ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">Financial Year Starts (Month)</label>
                  <select name="financial_year_start" class="form-select">
                    <?php
                    $fymMonths = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
                    foreach ($fymMonths as $n => $mn): ?>
                    <option value="<?= $n ?>" <?= ($company['financial_year_start'] ?? 4) == $n ? 'selected' : '' ?>><?= $mn ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>

            <!-- Contact -->
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">Contact Details</h4>
              <div class="form-row cols-3">
                <div class="form-group">
                  <label class="form-label">Phone</label>
                  <input type="text" name="phone" value="<?= esc($company['phone'] ?? '') ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" value="<?= esc($company['email'] ?? '') ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">Website</label>
                  <input type="url" name="website" value="<?= esc($company['website'] ?? '') ?>" class="form-control" placeholder="https://...">
                </div>
              </div>
            </div>

            <!-- Address -->
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">Address</h4>
              <div class="form-group">
                <label class="form-label">Street Address</label>
                <input type="text" name="address" value="<?= esc($company['address'] ?? '') ?>" class="form-control">
              </div>
              <div class="form-row cols-4">
                <div class="form-group">
                  <label class="form-label">City</label>
                  <input type="text" name="city" value="<?= esc($company['city'] ?? '') ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">State</label>
                  <input type="text" name="state" value="<?= esc($company['state'] ?? '') ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">Pincode</label>
                  <input type="text" name="pincode" value="<?= esc($company['pincode'] ?? '') ?>" class="form-control" maxlength="10">
                </div>
                <div class="form-group">
                  <label class="form-label">Country</label>
                  <input type="text" name="country" value="<?= esc($company['country'] ?? 'India') ?>" class="form-control">
                </div>
              </div>
            </div>

            <!-- Statutory -->
            <div>
              <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">Statutory Numbers</h4>
              <div class="form-row cols-3">
                <div class="form-group">
                  <label class="form-label">PAN</label>
                  <input type="text" name="pan_no" value="<?= esc($company['pan_no'] ?? '') ?>" class="form-control" maxlength="30">
                </div>
                <div class="form-group">
                  <label class="form-label">TAN</label>
                  <input type="text" name="tan_no" value="<?= esc($company['tan_no'] ?? '') ?>" class="form-control" maxlength="30">
                </div>
                <div class="form-group">
                  <label class="form-label">GSTIN</label>
                  <input type="text" name="gstin" value="<?= esc($company['gstin'] ?? '') ?>" class="form-control" maxlength="30">
                </div>
              </div>
              <div class="form-row cols-2">
                <div class="form-group">
                  <label class="form-label">PF Number</label>
                  <input type="text" name="pf_no" value="<?= esc($company['pf_no'] ?? '') ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">ESIC Number</label>
                  <input type="text" name="esic_no" value="<?= esc($company['esic_no'] ?? '') ?>" class="form-control">
                </div>
              </div>
            </div>

          </div>

          <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="reset" class="btn-secondary btn-md">Reset</button>
            <button type="submit" class="btn-primary btn-md">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('company-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('admin/company/update/'.$company['id']) ?>', {
    method: 'POST',
    headers: {'X-Requested-With': 'XMLHttpRequest'},
    body: new FormData(this)
  });
  const j = await r.json();
  if (j.status === 'success') {
    toast('success', j.message);
    setTimeout(() => location.reload(), 800);
  } else {
    toast('error', j.message);
  }
});
</script>
<?= $this->endSection() ?>
