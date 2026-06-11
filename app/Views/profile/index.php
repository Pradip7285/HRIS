<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h1 class="page-title">My Profile</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Profile Card -->
  <div class="card">
    <div class="card-body text-center">
      <div class="h-20 w-20 rounded-full bg-blue-600 text-white flex items-center justify-center text-2xl font-bold mx-auto mb-3">
        <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?>
      </div>
      <h2 class="text-lg font-semibold text-gray-800"><?= esc($user['full_name']) ?></h2>
      <p class="text-sm text-gray-500"><?= esc($user['email']) ?></p>
      <p class="text-xs text-gray-400 mt-1"><?= esc($user['username']) ?></p>
    </div>
  </div>

  <!-- Edit Profile -->
  <div class="card lg:col-span-2">
    <div class="card-header"><h3 class="card-title">Account Information</h3></div>
    <div class="card-body">
      <form action="<?= base_url('profile/update') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" name="full_name" value="<?= esc($user['full_name']) ?>" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="text" value="<?= esc($user['email']) ?>" class="form-control" disabled>
        </div>
        <button type="submit" class="btn-primary btn-md">Update Profile</button>
      </form>

      <hr class="my-6">

      <h4 class="text-sm font-semibold text-gray-700 mb-4">Change Password</h4>
      <form action="<?= base_url('profile/change-password') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" required minlength="8">
          </div>
          <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
        </div>
        <button type="submit" class="btn-warning btn-md">Change Password</button>
      </form>
    </div>
  </div>

</div>

<?= $this->endSection() ?>
