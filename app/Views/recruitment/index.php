<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Recruitment</h1>
    <p class="page-subtitle">Manage job requisitions, applicants and hiring pipeline</p>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <?php
  $db = \Config\Database::connect();
  $companyId = session()->get('company_id');
  $openReqs = $db->table('job_requisitions')->where('company_id', $companyId)->where('status', 'Approved')->countAllResults();
  $totalApps = $db->table('applications app')->join('job_requisitions jr','jr.id=app.job_requisition_id')->where('jr.company_id',$companyId)->countAllResults();
  $interviews = $db->table('interviews i')->join('applications app','app.id=i.application_id')->join('job_requisitions jr','jr.id=app.job_requisition_id')->where('jr.company_id',$companyId)->where('i.scheduled_date >=',date('Y-m-d'))->countAllResults();
  $offers = $db->table('applications app')->join('job_requisitions jr','jr.id=app.job_requisition_id')->where('jr.company_id',$companyId)->where('app.stage','Offer')->countAllResults();
  ?>
  <div class="stat-card border-l-4 border-blue-400">
    <div class="stat-value text-blue-600"><?= $openReqs ?></div>
    <div class="stat-label">Open Positions</div>
  </div>
  <div class="stat-card border-l-4 border-purple-400">
    <div class="stat-value text-purple-600"><?= $totalApps ?></div>
    <div class="stat-label">Total Applications</div>
  </div>
  <div class="stat-card border-l-4 border-yellow-400">
    <div class="stat-value text-yellow-600"><?= $interviews ?></div>
    <div class="stat-label">Upcoming Interviews</div>
  </div>
  <div class="stat-card border-l-4 border-green-400">
    <div class="stat-value text-green-600"><?= $offers ?></div>
    <div class="stat-label">Offers Extended</div>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
  <a href="<?= base_url('recruitment/requisitions') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Requisitions</p>
        <p class="text-xs text-gray-400">Job openings &amp; approvals</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('recruitment/applicants') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Applicants</p>
        <p class="text-xs text-gray-400">Candidate database</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('recruitment/applications') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Pipeline</p>
        <p class="text-xs text-gray-400">Track application stages</p>
      </div>
    </div>
  </a>
  <a href="<?= base_url('recruitment/interviews') ?>" class="card p-5 hover:shadow-lg transition-shadow group">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
        <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
      </div>
      <div>
        <p class="font-semibold text-gray-800 dark:text-white">Interviews</p>
        <p class="text-xs text-gray-400">Schedule &amp; feedback</p>
      </div>
    </div>
  </a>
</div>

<?= $this->endSection() ?>
