// Global UI helpers for the Placement Management System.
// Note: backend logic is untouched; this only improves UX/layout.

document.addEventListener('DOMContentLoaded', function () {
  // Sidebar toggle (admin layout + student/company sidebars share wrapper id).
  const sidebarToggle = document.getElementById('sidebarToggle');
  const wrapper = document.getElementById('wrapper');
  if (sidebarToggle && wrapper) {
    sidebarToggle.addEventListener('click', function () {
      wrapper.classList.toggle('toggled');
    });
  }

  // Admin login page: role selector + login/register panel switching.
  const roleButtons = document.querySelectorAll('.auth-role-card');
  const authPanels = document.querySelectorAll('.auth-panel');
  if (roleButtons.length && authPanels.length) {
    let currentRole = 'admin';
    let currentMode = 'login';

    function showPanel() {
      authPanels.forEach(panel => {
        const match = panel.dataset.role === currentRole && panel.dataset.mode === currentMode;
        panel.classList.toggle('active', match);
      });
    }

    roleButtons.forEach(btn => {
      btn.addEventListener('click', function () {
        currentRole = this.dataset.role;
        currentMode = 'login';

        roleButtons.forEach(b => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
        showPanel();
      });
    });

    document.querySelectorAll('.auth-toggle').forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        currentMode = this.dataset.mode;
        showPanel();
      });
    });

    showPanel();
  }

  // Theme toggle (optional, if present in navbar).
  const themeToggle = document.querySelector('[data-action="toggle-theme"]');
  if (themeToggle) {
    const stored = localStorage.getItem('pms-theme');
    if (stored === 'dark' || stored === 'light') {
      document.documentElement.dataset.theme = stored;
    }

    themeToggle.addEventListener('click', function () {
      const nowDark = (document.documentElement.dataset.theme || 'light') !== 'dark';
      document.documentElement.dataset.theme = nowDark ? 'dark' : 'light';
      localStorage.setItem('pms-theme', nowDark ? 'dark' : 'light');
    });
  }

  // Dashboard charts (admin page).
  const chartData = window.__dashboardChartData;
  if (chartData && window.Chart) {
    const branchCanvas = document.getElementById('branchChart');
    const companyCanvas = document.getElementById('companyChart');

    if (branchCanvas) {
      new Chart(branchCanvas, {
        type: 'bar',
        data: {
          labels: chartData.branchLabels,
          datasets: [{
            label: 'Placed Students',
            data: chartData.branchCounts,
            backgroundColor: '#4F46E5'
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } }
        }
      });
    }

    if (companyCanvas) {
      new Chart(companyCanvas, {
        type: 'pie',
        data: {
          labels: chartData.companyLabels,
          datasets: [{
            data: chartData.companyCounts,
            backgroundColor: ['#4F46E5', '#06B6D4', '#22C55E', '#F59E0B', '#EF4444', '#A855F7']
          }]
        },
        options: {
          responsive: true
        }
      });
    }
  }

  // Lightweight client-side table enhancements: search + client pagination.
  // This is only for tables without a server-rendered pagination block.
  document.querySelectorAll('table.table').forEach(table => {
    const container = table.closest('.card') || table.closest('.table-responsive') || table.parentElement;
    if (!container) return;

    // If server pagination exists anywhere in the same container block, skip enhancements.
    const paginationRoot = container.closest('.card') || container;
    if (paginationRoot.querySelector('.pagination')) return;
    if (paginationRoot.querySelector('.table-toolbar')) return;

    const tbody = table.tBodies[0];
    if (!tbody) return;

    const rows = Array.from(tbody.rows);
    if (rows.length <= 10) return; // keep it minimal for tiny tables

    const toolbar = document.createElement('div');
    toolbar.className = 'table-toolbar d-flex flex-column flex-md-row gap-2 align-items-md-center mb-3';
    toolbar.innerHTML = `
      <div class="me-md-auto">
        <input class="form-control table-search-input" type="search" placeholder="Search in this table...">
      </div>
      <div class="d-flex align-items-center gap-2">
        <label class="mb-0 small text-muted">Rows</label>
          <select class="form-select form-select-sm table-page-size">
          <option value="10" selected>10</option>
          <option value="20">20</option>
          <option value="50">50</option>
        </select>
      </div>
      <div class="ms-md-0 table-meta small text-muted mt-1 mt-md-0"></div>
      <nav class="mt-2 w-100">
        <ul class="pagination pagination-sm justify-content-md-end mb-0 table-client-pagination"></ul>
      </nav>
    `;

    // Insert toolbar before table.
    const tableWrap = table.closest('.table-responsive') || container;
    if (tableWrap && tableWrap.parentNode) {
      tableWrap.parentNode.insertBefore(toolbar, tableWrap);
    }

    let pageSize = 10;
    let query = '';
    let currentPage = 1;
    let filtered = rows;

    const searchInput = toolbar.querySelector('.table-search-input');
    const pageSizeSelect = toolbar.querySelector('.table-page-size');
    const meta = toolbar.querySelector('.table-meta');
    const paginationUl = toolbar.querySelector('.table-client-pagination');

    function escapeRegExp(str) {
      return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function applyFilter() {
      query = (searchInput.value || '').toLowerCase().trim();
      if (!query) {
        filtered = rows;
      } else {
        const re = new RegExp(escapeRegExp(query), 'i');
        filtered = rows.filter(r => re.test(r.innerText));
      }
      currentPage = 1;
      renderPage();
    }

    function renderPage() {
      pageSize = parseInt(pageSizeSelect.value, 10) || 10;
      const total = filtered.length;
      const pageCount = Math.max(1, Math.ceil(total / pageSize));
      if (currentPage > pageCount) currentPage = pageCount;

      const start = (currentPage - 1) * pageSize;
      const end = start + pageSize;

      rows.forEach(r => { r.style.display = 'none'; });
      filtered.slice(start, end).forEach(r => { r.style.display = ''; });

      meta.textContent = `Showing ${Math.min(end, total)} of ${total} rows`;

      // Pagination UI
      paginationUl.innerHTML = '';
      for (let p = 1; p <= pageCount; p++) {
        const li = document.createElement('li');
        li.className = `page-item ${p === currentPage ? 'active' : ''}`;
        const a = document.createElement('a');
        a.className = 'page-link';
        a.href = '#';
        a.textContent = p;
        a.addEventListener('click', (e) => {
          e.preventDefault();
          currentPage = p;
          renderPage();
        });
        li.appendChild(a);
        paginationUl.appendChild(li);
      }
    }

    searchInput.addEventListener('input', applyFilter);
    pageSizeSelect.addEventListener('change', function () {
      currentPage = 1;
      renderPage();
    });

    renderPage();
  });
});

