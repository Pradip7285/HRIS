<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password — MMPL HRIS</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css') ?>">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 flex items-center justify-center p-4">
  <div class="w-full max-w-md">
    <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-8">
      <h1 class="text-xl font-bold text-white mb-6">Set New Password</h1>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-500/20 border border-red-400/40 rounded-lg px-4 py-3 mb-4 text-sm text-red-200">
          <?= esc(session()->getFlashdata('error')) ?>
        </div>
      <?php endif; ?>
      <form action="<?= base_url('reset-password/' . esc($token)) ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-group mb-4">
          <label class="block text-sm font-medium text-slate-300 mb-1.5">New Password</label>
          <input type="password" name="password" required minlength="8"
                 class="block w-full px-4 py-3 text-sm bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="form-group">
          <label class="block text-sm font-medium text-slate-300 mb-1.5">Confirm Password</label>
          <input type="password" name="password_confirm" required minlength="8"
                 class="block w-full px-4 py-3 text-sm bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="w-full mt-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl">
          Reset Password
        </button>
      </form>
    </div>
  </div>
</body>
</html>
