<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Performance Reviews</h1>
    <p class="page-subtitle">Employee appraisal records</p>
  </div>
  <a href="<?= base_url('performance') ?>" class="btn-secondary btn-md">Dashboard</a>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="flex flex-wrap gap-3 items-center">
      <div class="form-group mb-0 w-56">
        <label class="form-label text-xs">Cycle</label>
        <select name="cycle_id" class="form-select text-sm" onchange="this.form.submit()">
          <option value="">All Cycles</option>
          <?php foreach ($cycles as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $cycle_filter == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mb-0 w-44">
        <label class="form-label text-xs">Status</label>
        <select name="status" class="form-select text-sm" onchange="this.form.submit()">
          <option value="">All Status</option>
          <?php foreach (['Pending','Self Review','Manager Review','Completed'] as $s): ?>
            <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="data-table" id="reviews-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Cycle</th>
            <th>Reviewer</th>
            <th>Self Rating</th>
            <th>Final Rating</th>
            <th>Status</th>
            <th class="no-sort">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $statusBadge = ['Pending'=>'badge-gray','Self Review'=>'badge-yellow','Manager Review'=>'badge-blue','Completed'=>'badge-green'];
          foreach ($reviews as $i => $r): ?>
          <tr>
            <td class="text-gray-400 text-xs"><?= $i+1 ?></td>
            <td>
              <div class="font-medium text-sm"><?= esc($r['employee_name']) ?></div>
              <div class="text-xs text-gray-400"><?= esc($r['employee_code']) ?></div>
            </td>
            <td class="text-sm text-gray-500"><?= esc($r['dept_name'] ?? '—') ?></td>
            <td class="text-sm"><?= esc($r['cycle_name']) ?></td>
            <td class="text-sm text-gray-500"><?= esc($r['reviewer_name'] ?? '—') ?></td>
            <td class="text-center">
              <?php if ($r['self_rating']): ?>
                <span class="font-semibold text-blue-600"><?= number_format($r['self_rating'], 1) ?></span><span class="text-gray-400 text-xs">/5</span>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($r['final_rating']): ?>
                <span class="font-bold text-green-600"><?= number_format($r['final_rating'], 1) ?></span><span class="text-gray-400 text-xs">/5</span>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td><span class="badge <?= $statusBadge[$r['status']] ?? 'badge-gray' ?>"><?= $r['status'] ?></span></td>
            <td>
              <a href="<?= base_url('performance/reviews/view/'.$r['id']) ?>" class="btn-primary btn-sm">View</a>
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
<script>$(document).ready(function(){ initDataTable('#reviews-table'); });</script>
<?= $this->endSection() ?>
