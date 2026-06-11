<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h1 class="page-title"><?= esc($pageTitle ?? 'Module') ?></h1>
</div>

<div class="card">
  <div class="card-body text-center py-16">
    <div class="h-20 w-20 rounded-2xl bg-blue-50 flex items-center justify-center mx-auto mb-5">
      <svg class="h-10 w-10 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
      </svg>
    </div>
    <h2 class="text-xl font-semibold text-gray-700 mb-2"><?= esc($pageTitle ?? 'Module') ?></h2>
    <p class="text-gray-400 text-sm max-w-sm mx-auto mb-6">
      This module is currently being built. Full functionality coming soon as part of the MMPL HRIS build.
    </p>
    <a href="<?= base_url('dashboard') ?>" class="btn-primary btn-md">Back to Dashboard</a>
  </div>
</div>

<?= $this->endSection() ?>
