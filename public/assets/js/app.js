/**
 * MMPL HRIS — Global App JS
 */

// -------------------------------------------------------
// CSRF token for AJAX
// -------------------------------------------------------
const CSRF_TOKEN  = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
const BASE_URL    = window.location.origin + '/';

// -------------------------------------------------------
// Global AJAX helper
// -------------------------------------------------------
async function api(url, options = {}) {
  const headers = { 'X-Requested-With': 'XMLHttpRequest', ...options.headers };
  if (options.json) {
    headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(options.json);
  }
  const res = await fetch(url, { ...options, headers });
  if (!res.ok) throw new Error(await res.text());
  return res.json();
}

// -------------------------------------------------------
// DataTables default init
// -------------------------------------------------------
function initDataTable(selector, options = {}) {
  const defaults = {
    responsive: true,
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
    dom: '<"flex items-center justify-between mb-4"lf>rtip',
    language: {
      search: '',
      searchPlaceholder: 'Search...',
      lengthMenu: 'Show _MENU_ entries',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
    },
  };
  return $(selector).DataTable({ ...defaults, ...options });
}

// -------------------------------------------------------
// Select2 default init
// -------------------------------------------------------
function initSelect2(selector, options = {}) {
  $(selector).select2({ width: '100%', ...options });
}

// -------------------------------------------------------
// Date pickers
// -------------------------------------------------------
function initDatePicker(selector, options = {}) {
  flatpickr(selector, { dateFormat: 'Y-m-d', ...options });
}

function initDateTimePicker(selector, options = {}) {
  flatpickr(selector, { enableTime: true, dateFormat: 'Y-m-d H:i', ...options });
}

// -------------------------------------------------------
// Confirm delete
// -------------------------------------------------------
function confirmDelete(url, message = 'Are you sure you want to delete this record?') {
  Swal.fire({
    title: 'Confirm Delete',
    text: message,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Yes, Delete',
    cancelButtonText: 'Cancel',
  }).then((result) => {
    if (result.isConfirmed) {
      fetch(url, {
        method: 'DELETE',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF_TOKEN }
      }).then(r => r.json()).then(data => {
        if (data.status === 'success') {
          Swal.fire({ icon: 'success', title: 'Deleted!', text: data.message, timer: 1500, showConfirmButton: false });
          setTimeout(() => location.reload(), 1600);
        } else {
          Swal.fire({ icon: 'error', title: 'Error', text: data.message });
        }
      }).catch(() => {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' });
      });
    }
  });
}

// -------------------------------------------------------
// Status badge helper
// -------------------------------------------------------
function statusBadge(status) {
  const map = {
    'Active':     'status-active',
    'Inactive':   'status-inactive',
    'Pending':    'status-pending',
    'Approved':   'status-approved',
    'Rejected':   'status-rejected',
    'Probation':  'status-probation',
    'Terminated': 'status-terminated',
    'Present':    'badge-green',
    'Absent':     'badge-red',
    'Half Day':   'badge-yellow',
    'On Leave':   'badge-blue',
    'Holiday':    'badge-purple',
    'Weekly Off': 'badge-gray',
  };
  const cls = map[status] || 'badge-gray';
  return `<span class="badge ${cls}">${status}</span>`;
}

// -------------------------------------------------------
// Notifications
// -------------------------------------------------------
async function loadNotifications() {
  try {
    const data = await api('/notifications/count');
    const badge = document.getElementById('notif-badge');
    if (badge) {
      if (data.count > 0) {
        badge.textContent = data.count > 99 ? '99+' : data.count;
        badge.classList.remove('hidden');
      } else {
        badge.classList.add('hidden');
      }
    }
  } catch(e) { /* silent */ }
}

async function markAllNotificationsRead() {
  try {
    await api('/notifications/mark-all-read', { method: 'POST' });
    loadNotifications();
  } catch(e) {}
}

// -------------------------------------------------------
// Toast notification
// -------------------------------------------------------
function toast(type, message) {
  const icons = { success: 'success', error: 'error', warning: 'warning', info: 'info' };
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: icons[type] || 'info',
    title: message,
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
  });
}

// -------------------------------------------------------
// Form submit with loading state
// -------------------------------------------------------
function submitWithLoader(formId, btnId) {
  const form = document.getElementById(formId);
  const btn  = document.getElementById(btnId);
  if (!form || !btn) return;
  form.addEventListener('submit', () => {
    btn.disabled = true;
    btn.innerHTML = `<svg class="animate-spin h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg> Processing...`;
  });
}

// -------------------------------------------------------
// Number formatting
// -------------------------------------------------------
function formatCurrency(amount, currency = '₹') {
  return currency + parseFloat(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// -------------------------------------------------------
// Init on DOM ready
// -------------------------------------------------------
document.addEventListener('DOMContentLoaded', function () {
  // Auto-init date pickers
  document.querySelectorAll('.datepicker').forEach(el => initDatePicker(el));
  document.querySelectorAll('.datetimepicker').forEach(el => initDateTimePicker(el));

  // Auto-init select2
  if (typeof $.fn.select2 !== 'undefined') {
    $('.select2').select2({ width: '100%' });
  }
});
