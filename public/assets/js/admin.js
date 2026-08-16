/* ==========================================================================
   AL-BAYAN ISLAMIC E-COMMERCE ADMIN DASHBOARD JAVASCRIPT
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  // Mobile Sidebar Toggle
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  const adminSidebar = document.getElementById('adminSidebar');
  const sidebarBackdrop = document.getElementById('sidebarBackdrop');

  if (sidebarToggleBtn && adminSidebar) {
    sidebarToggleBtn.addEventListener('click', function () {
      adminSidebar.classList.toggle('show');
      if (sidebarBackdrop) {
        sidebarBackdrop.classList.toggle('show');
      }
    });
  }

  if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', function () {
      if (adminSidebar) adminSidebar.classList.remove('show');
      sidebarBackdrop.classList.remove('show');
    });
  }

  // Admin Toast Notification helper
  window.showAdminToast = function (message, title = 'Notification', iconClass = 'fa-check-circle text-success') {
    const toastContainer = document.getElementById('adminToastContainer');
    if (!toastContainer) return;

    const toastId = 'toast-' + Date.now();
    const toastHtml = `
      <div id="${toastId}" class="toast bg-white border-0 shadow-lg mb-2" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header border-bottom border-light">
          <i class="fa-solid ${iconClass} me-2"></i>
          <strong class="me-auto text-emerald-dark">${title}</strong>
          <small class="text-muted">Just now</small>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body font-weight-500">
          ${message}
        </div>
      </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastEl = document.getElementById(toastId);
    const bsToast = new bootstrap.Toast(toastEl, { delay: 3500 });
    bsToast.show();

    toastEl.addEventListener('hidden.bs.toast', function () {
      toastEl.remove();
    });
  };

  // Table Search Filter functionality
  const tableSearchInputs = document.querySelectorAll('.admin-table-search');
  tableSearchInputs.forEach(input => {
    input.addEventListener('keyup', function () {
      const searchTerm = this.value.toLowerCase();
      const targetTableId = this.getAttribute('data-table');
      const table = document.getElementById(targetTableId);
      if (!table) return;

      const rows = table.querySelectorAll('tbody tr');
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
      });
    });
  });

  // Modal Mock Form Action Submit Handler
  const adminForms = document.querySelectorAll('.admin-action-form');
  adminForms.forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const actionName = this.getAttribute('data-action-name') || 'Action completed successfully!';
      
      // Close containing modal if open
      const modalEl = this.closest('.modal');
      if (modalEl) {
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
      }

      showAdminToast(actionName, 'Success', 'fa-check-circle text-success');
    });
  });
});
