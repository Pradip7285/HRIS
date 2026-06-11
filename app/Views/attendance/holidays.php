<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Holiday Calendar</h1>
    <p class="page-subtitle"><?= count($holidays) ?> holidays in <?= $year ?></p>
  </div>
  <div class="flex gap-2">
    <form method="GET" class="flex gap-2 items-center">
      <select name="year" class="form-select text-sm w-24" onchange="this.form.submit()">
        <?php for ($y = date('Y')-1; $y <= date('Y')+1; $y++): ?>
          <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </form>
    <button onclick="openModal()" class="btn-primary btn-md">Add Holiday</button>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Calendar view -->
  <div class="lg:col-span-2">
    <?php
    $holidaysByMonth = [];
    foreach ($holidays as $h) {
        $m = date('n', strtotime($h['holiday_date']));
        $holidaysByMonth[$m][] = $h;
    }
    $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
    $typeColors  = ['Public'=>'bg-red-100 text-red-700 border-red-200','Optional'=>'bg-blue-100 text-blue-700 border-blue-200','Restricted'=>'bg-yellow-100 text-yellow-700 border-yellow-200'];
    for ($m = 1; $m <= 12; $m++):
      $mh = $holidaysByMonth[$m] ?? [];
      if (empty($mh)) continue;
    ?>
    <div class="card mb-4">
      <div class="card-header">
        <h3 class="card-title"><?= $monthNames[$m] ?></h3>
        <span class="text-xs text-gray-400"><?= count($mh) ?> holiday(s)</span>
      </div>
      <div class="card-body space-y-2 p-4">
        <?php foreach ($mh as $h): ?>
          <div class="flex items-center justify-between p-3 rounded-lg border <?= $typeColors[$h['type']] ?? 'bg-gray-50 text-gray-700 border-gray-200' ?>">
            <div class="flex items-center gap-3">
              <div class="text-center w-10">
                <div class="text-lg font-bold leading-none"><?= date('d', strtotime($h['holiday_date'])) ?></div>
                <div class="text-xs"><?= date('D', strtotime($h['holiday_date'])) ?></div>
              </div>
              <div>
                <div class="font-medium text-sm"><?= esc($h['name']) ?></div>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs font-medium"><?= $h['type'] ?></span>
              <button onclick="confirmDelete('<?= base_url('attendance/holidays/delete/'.$h['id']) ?>','Delete this holiday?')" class="text-red-400 hover:text-red-600">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endfor; ?>
    <?php if (empty($holidays)): ?>
      <div class="card p-8 text-center text-gray-400">No holidays configured for <?= $year ?>.</div>
    <?php endif; ?>
  </div>

  <!-- Summary Sidebar -->
  <div class="lg:col-span-1">
    <div class="card sticky top-20">
      <div class="card-header"><h3 class="card-title">Summary</h3></div>
      <div class="card-body">
        <?php
        $typeCounts = array_count_values(array_column($holidays, 'type'));
        $types = ['Public'=>'red','Optional'=>'blue','Restricted'=>'yellow'];
        ?>
        <div class="space-y-3 mb-6">
          <?php foreach ($types as $type => $color): ?>
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-<?= $color ?>-400"></span>
                <span class="text-sm"><?= $type ?> Holiday</span>
              </div>
              <span class="font-bold text-<?= $color ?>-600"><?= $typeCounts[$type] ?? 0 ?></span>
            </div>
          <?php endforeach; ?>
          <div class="border-t pt-3 flex justify-between font-semibold">
            <span>Total Holidays</span>
            <span><?= count($holidays) ?></span>
          </div>
        </div>
        <div class="space-y-2">
          <?php foreach ($holidays as $h): ?>
            <div class="flex justify-between text-sm">
              <span class="text-gray-600"><?= esc($h['name']) ?></span>
              <span class="text-gray-400"><?= date('d M', strtotime($h['holiday_date'])) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add Holiday Modal -->
<div id="holiday-modal" class="modal-overlay hidden">
  <div class="modal-box max-w-md">
    <div class="modal-header">
      <h3 class="modal-title">Add Holiday</h3>
      <button onclick="document.getElementById('holiday-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="holiday-form">
      <?= csrf_field() ?>
      <div class="modal-body space-y-4">
        <div class="form-group">
          <label class="form-label required">Holiday Name</label>
          <input type="text" name="name" class="form-control" required placeholder="e.g. Republic Day">
        </div>
        <div class="form-row cols-2">
          <div class="form-group">
            <label class="form-label required">Date</label>
            <input type="date" name="holiday_date" class="form-control" required min="<?= $year ?>-01-01" max="<?= $year ?>-12-31">
          </div>
          <div class="form-group">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option value="Public">Public</option>
              <option value="Optional">Optional</option>
              <option value="Restricted">Restricted</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="document.getElementById('holiday-modal').classList.add('hidden')" class="btn-secondary btn-md">Cancel</button>
        <button type="submit" class="btn-primary btn-md">Add Holiday</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function openModal() { document.getElementById('holiday-modal').classList.remove('hidden'); }
document.getElementById('holiday-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const r = await fetch('<?= base_url('attendance/holidays/store') ?>', { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new FormData(this) });
  const j = await r.json();
  if (j.status==='success') { toast('success',j.message); document.getElementById('holiday-modal').classList.add('hidden'); setTimeout(()=>location.reload(),800); }
  else toast('error', j.message);
});
</script>
<?= $this->endSection() ?>
