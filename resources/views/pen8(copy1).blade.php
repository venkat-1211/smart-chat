<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Ashley Institute • Pending Students Dashboard</title>
  
  <!-- Google Fonts + Tailwind (for layout) + Bootstrap + Font Awesome + DataTables -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  
  <style>
    /* base: white body, full responsiveness */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #ffffff !important;   /* pure white body */
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, sans-serif;
      overflow-x: hidden;
    }

    /* sidebar: KEEP YELLOW (#eab308 / yellow-400) as requested */
    .sidebar {
      background-color: #facc15 !important;  /* yellow-400 vibrant */
      border-right: 1px solid #eab308;
      transition: transform 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      will-change: transform;
      z-index: 1050;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
    }

    /* header: KEEP deep blue (#1e3a8a) */
    .app-header {
      background-color: #1e3a8a !important;  /* deep blue */
      color: white;
    }

    /* card & stat cards clean */
    .stat-card {
      transition: all 0.2s ease;
      background-color: #f9fafb;
      border-radius: 1.5rem;
      box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 20px -12px rgba(0,0,0,0.1);
    }

    /* custom badges: consistent style with bootstrap */
    .badge-custom {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.35rem 0.9rem;
      border-radius: 9999px;
      font-weight: 600;
      font-size: 0.75rem;
      letter-spacing: 0.01em;
    }

    /* action buttons group style */
    .action-group {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
      justify-content: flex-end;
    }
    .action-pill {
      font-size: 0.7rem;
      font-weight: 600;
      padding: 0.25rem 0.7rem;
      border-radius: 40px;
      cursor: default;
      transition: 0.1s ease;
      background-color: #eef2ff;
      color: #1f2937;
      border: 1px solid #d1d5db;
      background: #fef9e3;
      letter-spacing: 0.3px;
    }
    /* DataTable custom overrides: more beautiful and clean */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
      margin-bottom: 1rem;
    }
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 40px;
      border: 1px solid #e2e8f0;
      padding: 0.5rem 1rem;
      background-color: #ffffff;
      box-shadow: 0 1px 2px rgba(0,0,0,0.02);
      transition: 0.2s;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #facc15;
      box-shadow: 0 0 0 3px rgba(250,204,21,0.2);
      outline: none;
    }
    .dataTables_wrapper .dataTables_length select {
      border-radius: 30px;
      background-color: white;
      border: 1px solid #e2e8f0;
      padding: 0.3rem 1.8rem 0.3rem 0.8rem;
    }
    .table.dataTable {
      border-collapse: separate;
      border-spacing: 0;
      width: 100%;
      margin-top: 0.5rem !important;
    }
    .table.dataTable thead th {
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
      font-weight: 600;
      color: #1e293b;
      padding: 1rem 0.75rem;
    }
    .table.dataTable tbody td {
      padding: 0.9rem 0.75rem;
      vertical-align: middle;
      border-bottom: 1px solid #f1f5f9;
      color: #1f2937;
    }
    .table.dataTable tbody tr:hover {
      background-color: #fefce8 !important;   /* soft yellow hint, but keep readability */
      cursor: default;
      transition: 0.1s;
    }
    /* pagination beautify */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 40px !important;
      margin: 0 2px;
      padding: 0.4rem 0.9rem;
      border: none;
      background: #f1f5f9;
      color: #334155;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: #facc15 !important;
      color: #1e293b !important;
      font-weight: bold;
      border: none;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #eab308 !important;
      color: #0f172a !important;
    }
    /* responsive table container */
    .dataTables_scrollBody {
      border-radius: 1rem;
    }
    @media (max-width: 768px) {
      .action-group {
        justify-content: flex-start;
        flex-wrap: wrap;
      }
      .table.dataTable td:nth-child(8) {
        min-width: 210px;
      }
      .stat-card p.text-5xl {
        font-size: 2rem;
      }
    }
    @media (max-width: 640px) {
      .side-menu__label {
        font-size: 0.85rem;
      }
      .stat-card {
        padding: 1rem;
      }
    }
    /* overlay for mobile */
    .sidebar-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(0,0,0,0.5);
      z-index: 1040;
      display: none;
      backdrop-filter: blur(2px);
    }
    /* Sidebar menu styles (yellow background preserved) */
    .side-menu {
      list-style: none;
      padding: 1rem 0.75rem;
      margin: 0;
      background: transparent;
    }
    .side-menu .slide {
      margin-bottom: 0.25rem;
      border-radius: 1rem;
    }
    .side-menu__item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.85rem 1rem;
      color: #1f2937;
      font-weight: 500;
      text-decoration: none;
      border-radius: 0.75rem;
      transition: all 0.2s;
    }
    .side-menu__item:hover {
      background: rgba(0, 0, 0, 0.1);
      color: #1e3a8a;
    }
    .side-menu__icon {
      width: 1.6rem;
      font-size: 1.2rem;
      text-align: center;
      color: #854d0e;
    }
    .side-menu__item:hover .side-menu__icon {
      color: #1e3a8a;
    }
    .side-menu__label {
      flex: 1;
      font-size: 0.95rem;
    }
    .angle {
      font-size: 0.7rem;
      color: #854d0e;
      transition: transform 0.2s;
      margin-left: auto;
    }
    .slide.is-expanded > .side-menu__item .angle {
      transform: rotate(180deg);
    }
    .slide-menu {
      list-style: none;
      padding: 0.25rem 0 0.5rem 0;
      margin: 0 0 0 1.8rem;
      display: none;
    }
    .slide-menu.open {
      display: block;
    }
    .slide-item {
      display: flex;
      align-items: center;
      padding: 0.55rem 1rem 0.55rem 2rem;
      color: #422006;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 450;
      border-radius: 0.5rem;
      transition: all 0.2s;
    }
    .slide-item:hover {
      background: rgba(0, 0, 0, 0.06);
      color: #1e3a8a;
    }
    .side-menu .slide.is-expanded > .side-menu__item {
      background: rgba(30, 58, 138, 0.15);
      color: #1e3a8a;
      font-weight: 600;
    }
    .side-menu .slide.is-expanded > .side-menu__item .side-menu__icon {
      color: #1e3a8a;
    }
  </style>
</head>
<body class="bg-white antialiased">

<!-- Mobile overlay -->
<div id="mobileOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

<div class="flex relative h-screen overflow-hidden">

  <!-- SIDEBAR: YELLOW background fixed left -->
  <aside id="mainSidebar" class="sidebar w-72 flex flex-col h-full fixed lg:relative z-[1050] transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-2xl">
    <div class="p-6 h-20 border-b border-yellow-500/70 bg-[#1e3a8a] flex items-center">
      <img src="https://ash.edu.au/wp-content/uploads/2025/05/Asset-1@10000x-1-1-scaled.png" alt="Ashley Logo" class="h-12 object-contain">
    </div>
    <div class="p-6 border-b border-yellow-500/50">
      <div class="flex items-center gap-4">
        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Admin Avatar" class="w-12 h-12 rounded-2xl object-cover border-2 border-yellow-700">
        <div>
          <h4 class="font-semibold text-gray-900">Admin Wesley</h4>
          <p class="text-sm text-amber-800">Lead Coordinator</p>
        </div>
      </div>
    </div>

    <ul class="side-menu flex-1 overflow-y-auto">
      <!-- Staff/BDM with dropdown -->
      <li class="slide is-expanded">
        <a class="side-menu__item" data-toggle="slide" href="#">
          <i class="side-menu__icon fa fa-sitemap"></i>
          <span class="side-menu__label">Staff/BDM</span>
          <i class="angle fa-solid fa-chevron-down"></i>
        </a>
        <ul class="slide-menu open" style="display: block;">
          <li><a class="slide-item" href="#">Staff/BDM Details</a></li>
          <li><a class="slide-item" href="#">Add Staff/BDM</a></li>
          <li><a class="slide-item" href="#">Manage Location</a></li>
          <li><a class="slide-item" href="#">Manage Fundings</a></li>
          <li><a class="slide-item" href="#">Manage Course</a></li>
          <li><a class="slide-item" href="#">Course Funding Matrix</a></li>
        </ul>
      </li>
      <!-- Students dropdown -->
      <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
          <i class="side-menu__icon fas fa-user-graduate"></i>
          <span class="side-menu__label">Students</span>
          <i class="angle fa-solid fa-chevron-down"></i>
        </a>
        <ul class="slide-menu">
          <li><a class="slide-item" href="#">Pending Students</a></li>
          <li><a class="slide-item" href="#">Completed Students</a></li>
          <li><a class="slide-item" href="#">Unsuccessful Students</a></li>
          <li><a class="slide-item" href="#">Add New Student</a></li>
        </ul>
      </li>
      <li class="slide">
        <a class="side-menu__item" href="#">
          <i class="side-menu__icon fa fa-file"></i>
          <span class="side-menu__label">Document Template Library</span>
        </a>
      </li>
      <li class="slide">
        <a class="side-menu__item" href="#">
          <i class="side-menu__icon fa fa-file-excel"></i>
          <span class="side-menu__label">Student Report</span>
        </a>
      </li>
    </ul>

    <div class="p-6 border-t border-yellow-500/40 mt-auto">
      <button onclick="handleLogout()" class="w-full flex items-center justify-center gap-3 bg-red-700 text-white hover:bg-red-800 py-3 rounded-2xl font-medium transition-all shadow-md">
        <i class="fa-solid fa-power-off"></i> Logout
      </button>
    </div>
  </aside>

  <!-- MAIN CONTENT AREA -->
  <div class="flex-1 flex flex-col w-full overflow-hidden">
    
    <!-- HEADER (Deep Blue fixed) -->
    <header class="app-header h-20 px-6 flex items-center justify-between shadow-md sticky top-0 z-20">
      <div class="flex items-center gap-4">
        <button id="mobileMenuBtn" class="lg:hidden text-white text-2xl focus:outline-none">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="text-xl md:text-2xl font-semibold tracking-tight">Pending Students</h1>
        <span class="px-4 py-1 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">187 Applications</span>
      </div>
      <div class="flex items-center gap-5">
        <select class="bg-white/10 border border-white/30 text-white rounded-full px-5 py-2 outline-none text-sm hidden sm:block cursor-pointer">
          <option selected>Ashley Institute of Training</option>
        </select>
        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <p class="font-medium text-sm">Admin Director</p>
            <p class="text-xs opacity-80">Supervisor</p>
          </div>
          <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-9 h-9 rounded-xl border-2 border-white/60 object-cover">
        </div>
      </div>
    </header>

    <!-- STATS CARDS (white background cards, subtle) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 p-6 bg-white border-b border-gray-100">
      <div class="stat-card bg-gray-50 border border-gray-100 rounded-2xl p-5 text-center shadow-sm">
        <p class="text-gray-500 text-sm font-medium">High Priority</p>
        <p class="text-4xl font-extrabold text-indigo-600 mt-2">52</p>
      </div>
      <div class="stat-card bg-gray-50 border border-gray-100 rounded-2xl p-5 text-center shadow-sm">
        <p class="text-gray-500 text-sm font-medium">Daily Notify</p>
        <p class="text-4xl font-extrabold text-amber-600 mt-2">94</p>
      </div>
      <div class="stat-card bg-gray-50 border border-gray-100 rounded-2xl p-5 text-center shadow-sm">
        <p class="text-gray-500 text-sm font-medium">This Week</p>
        <p class="text-4xl font-extrabold text-emerald-600 mt-2">138</p>
      </div>
      <div class="stat-card bg-gradient-to-br from-blue-900 to-indigo-800 text-white rounded-2xl p-5 text-center shadow-md">
        <p class="opacity-90 text-sm font-light">Conversion Rate</p>
        <p class="text-4xl font-extrabold mt-2">82%</p>
      </div>
    </div>

    <!-- TABLE SECTION: BOOTSTRAP DATATABLE BEAUTIFUL -->
    <div class="flex-1 p-4 md:p-7 overflow-auto bg-white">
      <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="p-5 border-b bg-gray-50/40 flex flex-wrap justify-between items-center gap-4">
          <div class="flex flex-wrap gap-3">
            <select class="border border-gray-200 bg-white rounded-full px-5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 outline-none shadow-sm">
              <option>Select a BDM to Impersonate</option>
              <option>John Carter</option>
              <option>Sarah Miles</option>
            </select>
            <select class="border border-gray-200 bg-white rounded-full px-5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 outline-none shadow-sm">
              <option>Impersonate SSWO</option>
              <option>Lisa Wong</option>
            </select>
          </div>
          <div class="flex gap-3">
            <button onclick="demoAction('Add New Student')" class="px-5 py-2.5 bg-gray-900 text-white rounded-full font-medium text-sm flex items-center gap-2 hover:bg-black transition shadow-md">
              <i class="fa-solid fa-plus"></i> Add New
            </button>
            <button onclick="demoAction('Delete selected')" class="px-5 py-2.5 bg-rose-600 text-white rounded-full font-medium text-sm hover:bg-rose-700 transition shadow">
              Delete
            </button>
          </div>
        </div>

        <div class="p-1 md:p-2">
          <table id="pendingStudentsTable" class="table table-striped table-hover" style="width:100%">
            <thead>
              <tr>
                <th><input type="checkbox" id="selectAllCheckbox" class="rounded border-gray-300"></th>
                <th>ID</th>
                <th>Student Name</th>
                <th>Date</th>
                <th>Notify</th>
                <th>Funding</th>
                <th>Campus</th>
                <th>Quick Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Dynamic data will be populated by DataTable initialization but we prefill rows for better demonstration -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SCRIPTS: jQuery + Bootstrap + DataTables (no custom JS actions aside from pure UI and demo placeholder) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>

<script>
  // ------------------------------------------------------------------
  // 1. SIDEBAR TOGGLE (open/close) works on all devices, no conflict
  // 2. DataTable beautifully displayed with richer dataset
  // 3. NO JAVASCRIPT actions for critical flows, but minimal UI helpers to keep sidebar toggle
  //    and no interference: we follow "UI only, bootstrap datatable declare code"
  // ------------------------------------------------------------------
  
  // Data sample – extended for beautiful demo (more rows)
  const studentsDataset = [
    { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", campus: "LOGAN - Ashley Institute" },
    { id: 676, name: "Sanjay Verma", date: "2026-01-08", notify: "Daily", funding: "CSTA", campus: "LOGAN - Ashley Institute" },
    { id: 675, name: "Vanith S.", date: "2026-01-07", notify: "Daily", funding: "CSGP", campus: "NORTH LAKES - Ashley Institute" },
    { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", campus: "LOGAN - Ashley Institute" },
    { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", campus: "LOGAN - Ashley Institute" },
    { id: 701, name: "Michael Chen", date: "2026-01-15", notify: "Weekly", funding: "QILT", campus: "BRISBANE - Ashley Institute" },
    { id: 702, name: "Priya Kaur", date: "2026-01-14", notify: "Daily", funding: "CSGP", campus: "SUNNYBANK - Ashley Institute" },
    { id: 703, name: "David O'Connor", date: "2026-01-12", notify: "Weekly", funding: "CSTA", campus: "LOGAN - Ashley Institute" },
    { id: 704, name: "Zara Thompson", date: "2026-01-10", notify: "Daily", funding: "CSGP", campus: "NORTH LAKES - Ashley Institute" },
    { id: 705, name: "Liam Anderson", date: "2026-01-09", notify: "Daily", funding: "VET", campus: "GOLD COAST - Ashley Institute" }
  ];

  // Helper to render Notify Badge
  function renderNotifyBadge(type) {
    if (type === 'Daily') return '<span class="badge bg-amber-100 text-amber-800 px-3 py-1.5 rounded-full font-semibold">Daily</span>';
    return '<span class="badge bg-sky-100 text-sky-800 px-3 py-1.5 rounded-full font-semibold">Weekly</span>';
  }

  function renderFundingBadge(fund) {
    let colorClass = 'bg-purple-100 text-purple-800';
    if (fund === 'CSTA') colorClass = 'bg-indigo-100 text-indigo-800';
    if (fund === 'CSGP') colorClass = 'bg-emerald-100 text-emerald-800';
    return `<span class="badge ${colorClass} px-3 py-1.5 rounded-full font-medium">${fund}</span>`;
  }

  function renderActionPills() {
    // visually attractive but no backend JS actions (pure UI)
    return `<div class="action-group">
      <span class="action-pill bg-green-100 text-green-800 border-0">VAL</span>
      <span class="action-pill bg-blue-100 text-blue-800 border-0">DET</span>
      <span class="action-pill bg-yellow-100 text-yellow-800 border-0">LLN</span>
      <span class="action-pill bg-red-100 text-red-800 border-0">SP</span>
      <span class="action-pill bg-orange-100 text-orange-800 border-0">SA</span>
      <span class="action-pill bg-teal-100 text-teal-800 border-0">SOF</span>
      <span class="action-pill bg-pink-100 text-pink-800 border-0">POI</span>
      <span class="action-pill bg-gray-200 text-gray-800 border-0">BPO</span>
      <span class="action-pill bg-cyan-100 text-cyan-800 border-0">UCO</span>
    </div>`;
  }

  // Build data rows for DataTable
  let tableData = studentsDataset.map(student => [
    `<input type="checkbox" class="row-checkbox form-check-input" data-id="${student.id}">`,
    student.id,
    `<div class="flex items-center gap-2"><span class="font-medium">${student.name}</span></div>`,
    student.date,
    renderNotifyBadge(student.notify),
    renderFundingBadge(student.funding),
    `<span class="text-gray-700 text-sm"><i class="fa-solid fa-location-dot mr-1 text-yellow-600"></i>${student.campus}</span>`,
    renderActionPills()
  ]);

  // Append extra rows to show more students and richness
  const extraRows = [
    [706, "Sophia Martinez", "2026-01-05", "Weekly", "CSGP", "IPSWICH - Ashley Institute"],
    [707, "James Wilson", "2026-01-04", "Daily", "CSTA", "LOGAN - Ashley Institute"],
    [708, "Chloe Brown", "2026-01-03", "Daily", "VET", "BRISBANE - Ashley Institute"]
  ];
  extraRows.forEach(r => {
    tableData.push([
      `<input type="checkbox" class="row-checkbox form-check-input" data-id="${r[0]}">`,
      r[0],
      `<span class="font-medium">${r[1]}</span>`,
      r[2],
      renderNotifyBadge(r[3]),
      renderFundingBadge(r[4]),
      `<i class="fa-solid fa-building mr-1 text-yellow-600"></i>${r[5]}`,
      renderActionPills()
    ]);
  });

  let dataTable;

  // Initialize DataTable with beautiful styling and full responsive handling
  function initBeautifulTable() {
    if (dataTable) {
      dataTable.destroy();
    }
    dataTable = $('#pendingStudentsTable').DataTable({
      data: tableData,
      columns: [
        { title: '<input type="checkbox" id="selectAllCheckboxDT" class="select-all-global">', orderable: false },
        { title: 'ID' },
        { title: 'Student Name' },
        { title: 'Date' },
        { title: 'Notify' },
        { title: 'Funding' },
        { title: 'Campus' },
        { title: 'Actions', orderable: false }
      ],
      pageLength: 10,
      lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
      responsive: true,
      language: {
        search: "🔍 Search students...",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ pending",
        paginate: { next: "→", previous: "←" }
      },
      drawCallback: function() {
        // reattach the "select all" listener after table redraw
        $('.select-all-global').off('change').on('change', function() {
          let isChecked = $(this).prop('checked');
          $('.row-checkbox').prop('checked', isChecked);
        });
        // also sync individual checkboxes with global state
        $('.row-checkbox').off('change').on('change', function() {
          let allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
          $('.select-all-global').prop('checked', allChecked);
        });
      },
      initComplete: function() {
        // sync after initialization
        $('.select-all-global').off('change').on('change', function() {
          let isChecked = $(this).prop('checked');
          $('.row-checkbox').prop('checked', isChecked);
        });
      }
    });
  }

  // SIDEBAR TOGGLE (works on all devices: mobile / desktop)
  const sidebar = document.getElementById('mainSidebar');
  const overlay = document.getElementById('mobileOverlay');
  const mobileBtn = document.getElementById('mobileMenuBtn');
  
  function openSidebar() {
    if (window.innerWidth < 1024) {
      sidebar.classList.remove('-translate-x-full');
      sidebar.classList.add('translate-x-0');
      overlay.style.display = 'block';
      document.body.style.overflow = 'hidden';
    } else {
      sidebar.classList.remove('-translate-x-full');
      sidebar.classList.add('lg:translate-x-0');
    }
  }
  
  function closeSidebar() {
    if (window.innerWidth < 1024) {
      sidebar.classList.add('-translate-x-full');
      sidebar.classList.remove('translate-x-0');
      overlay.style.display = 'none';
      document.body.style.overflow = '';
    }
  }
  
  function toggleSidebarResponsive() {
    if (window.innerWidth < 1024) {
      if (sidebar.classList.contains('-translate-x-full')) {
        openSidebar();
      } else {
        closeSidebar();
      }
    } else {
      // on desktop just toggle visibility but keep default open
      if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
      } else {
        sidebar.classList.add('-translate-x-full');
      }
    }
  }
  
  if (mobileBtn) {
    mobileBtn.addEventListener('click', toggleSidebarResponsive);
  }
  
  window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
      overlay.style.display = 'none';
      document.body.style.overflow = '';
      sidebar.classList.remove('-translate-x-full');
      sidebar.classList.add('lg:translate-x-0');
    } else {
      if (!sidebar.classList.contains('-translate-x-full') && sidebar.classList.contains('translate-x-0')) {
        // keep as is
      } else {
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
      }
    }
  });
  
  // simple demo actions (UI notifications only)
  window.demoAction = function(actionType) {
    alert(`${actionType} — UI demo mode (no data mutation)`);
  };
  
  window.handleLogout = function() {
    alert("Logged out successfully (Demo UI)");
  };
  
  // dropdown toggle script (for sidebar dropdowns, fully UI)
  document.querySelectorAll('[data-toggle="slide"]').forEach(toggle => {
    toggle.addEventListener('click', function(e) {
      e.preventDefault();
      const parentSlide = this.closest('.slide');
      if (!parentSlide) return;
      const submenu = parentSlide.querySelector('.slide-menu');
      if (!submenu) return;
      if (parentSlide.classList.contains('is-expanded')) {
        parentSlide.classList.remove('is-expanded');
        submenu.style.display = 'none';
        submenu.classList.remove('open');
      } else {
        parentSlide.classList.add('is-expanded');
        submenu.style.display = 'block';
        submenu.classList.add('open');
      }
    });
  });
  
  // start DataTable
  initBeautifulTable();
  
  // ensure that selectAllCheckbox (if any outside) works in harmony
  $('#selectAllCheckbox').on('change', function() {
    let isChecked = $(this).prop('checked');
    $('.row-checkbox').prop('checked', isChecked);
    $('.select-all-global').prop('checked', isChecked);
  });
  
  // additional styling: set initial sidebar desktop visible
  if (window.innerWidth >= 1024) {
    sidebar.classList.remove('-translate-x-full');
  } else {
    sidebar.classList.add('-translate-x-full');
  }
</script>
</body>
</html>