<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div><h1 class="page-title">Organisation Chart</h1><p class="page-subtitle">Company hierarchy and reporting structure</p></div>
  <div class="flex gap-2">
    <select id="dept-filter" class="form-select text-sm w-48" onchange="loadChart()">
      <option value="">All Departments</option>
      <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach; ?>
    </select>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div id="chart-stats" class="text-sm text-gray-500 mb-4"></div>
    <div id="orgchart-container" class="overflow-auto" style="min-height: 400px;">
      <div class="text-center py-12 text-gray-400">Loading chart...</div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', loadChart);

async function loadChart() {
  const dept = document.getElementById('dept-filter').value;
  const url  = '<?= base_url('employees/orgchart/data') ?>' + (dept ? '?dept_id=' + dept : '');
  const r    = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
  const j    = await r.json();
  document.getElementById('chart-stats').textContent = j.total + ' employees shown';
  document.getElementById('orgchart-container').innerHTML = renderLevel(j.nodes, 0);
}

function renderLevel(nodes, depth) {
  if (!nodes || !nodes.length) return '';
  const isRoot = depth === 0;
  let html = `<div class="flex ${isRoot ? 'flex-col' : 'flex-wrap'} gap-4 items-start ${!isRoot ? 'mt-4 pl-8 border-l-2 border-blue-200 dark:border-blue-800' : ''}">`;
  nodes.forEach(node => {
    const initials = node.name.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
    const hasKids = node.children && node.children.length > 0;
    html += `<div class="relative">
      <div class="flex items-start gap-3 p-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-blue-400 hover:shadow-md transition-all min-w-[200px] max-w-[220px]">
        <div class="flex-shrink-0">`;
    if (node.photo) {
      html += `<img src="/uploads/employees/${node.photo}" class="h-10 w-10 rounded-full object-cover">`;
    } else {
      const colors = ['bg-blue-500','bg-green-500','bg-purple-500','bg-orange-500','bg-red-500','bg-teal-500'];
      const color  = colors[node.id % colors.length];
      html += `<div class="h-10 w-10 rounded-full ${color} flex items-center justify-center text-white text-sm font-bold">${initials}</div>`;
    }
    html += `</div>
        <div class="min-w-0">
          <a href="/employees/view/${node.id}" class="font-semibold text-sm text-gray-800 dark:text-white hover:text-blue-600 truncate block">${node.name}</a>
          <p class="text-xs text-gray-500 truncate">${node.title||''}</p>
          <p class="text-xs text-blue-500 truncate">${node.department||''}</p>
          <p class="text-xs text-gray-400 font-mono">${node.code}</p>
        </div>
      </div>
      ${hasKids ? renderLevel(node.children, depth+1) : ''}
    </div>`;
  });
  html += '</div>';
  return html;
}
</script>
<?= $this->endSection() ?>
