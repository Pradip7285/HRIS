<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password — MMPL HRIS</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css') ?>">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 flex items-center justify-center p-4">
  <div class="w-full max-w-md">
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-blue-600 mb-4">
        <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
      </div>
      <h1 class="text-2xl font-bold text-white">Forgot Password?</h1>
      <p class="text-slate-400 text-sm mt-1">Enter your email to receive a reset link</p>
    </div>
    <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-8">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-500/20 border border-green-400/40 rounded-lg px-4 py-3 mb-4 text-sm text-green-200">
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>
      <form action="<?= base_url('forgot-password') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Address</label>
          <input type="email" name="email" placeholder="your@email.com" required
                 class="block w-full px-4 py-3 text-sm bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="w-full mt-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all">
          Send Reset Link
        </button>
      </form>
      <p class="text-center mt-4 text-sm text-slate-400">
        <a href="<?= base_url('login') ?>" class="text-blue-400 hover:text-blue-300">Back to login</a>
      </p>
    </div>
  </div>
</body>
</html>
