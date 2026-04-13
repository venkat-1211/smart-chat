<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Nexus CRM | Student Pipeline Dashboard</title>
  <!-- Google Fonts + Font Awesome + Bootstrap Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Bootstrap 5 CSS + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Chart.js CDN (lightweight analytics) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #f0f2f8;
      overflow-x: auto;
    }

    /* custom scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #e9ecef;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
      background: #adb5bd;
      border-radius: 10px;
    }

    .dashboard-wrapper {
      max-width: 1600px;
      margin: 0 auto;
      padding: 1.5rem 1.8rem;
    }

    /* modern card design */
    .glass-card {
      background: rgba(255,255,255,0.96);
      backdrop-filter: blur(0px);
      border-radius: 28px;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.02);
      transition: all 0.2s ease;
      border: 1px solid rgba(255,255,255,0.5);
    }

    .stats-card {
      background: white;
      border-radius: 28px;
      padding: 1.2rem 1.2rem;
      transition: transform 0.2s, box-shadow 0.2s;
      border: 1px solid #eef2f6;
    }
    .stats-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1);
    }

    .badge-soft {
      background: #f0f3fa;
      color: #1e2a5e;
      font-weight: 500;
      padding: 0.4rem 0.9rem;
      border-radius: 40px;
      font-size: 0.75rem;
    }

    .btn-soft-primary {
      background: #eef2ff;
      color: #1e3a8a;
      border-radius: 40px;
      padding: 0.45rem 1.2rem;
      font-weight: 500;
      transition: all 0.2s;
    }
    .btn-soft-primary:hover {
      background: #e0e7ff;
      color: #0f2b6d;
      transform: scale(0.97);
    }

    .btn-gradient {
      background: linear-gradient(105deg, #1e2a5e 0%, #14204a 100%);
      border: none;
      color: white;
      border-radius: 40px;
      padding: 0.5rem 1.5rem;
      font-weight: 500;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .btn-gradient:hover {
      background: linear-gradient(105deg, #14204a 0%, #0e173b 100%);
      color: white;
      transform: translateY(-1px);
    }

    .table-custom {
      border-collapse: separate;
      border-spacing: 0 8px;
      margin-top: -8px;
    }
    .table-custom thead th {
      border: none;
      background: transparent;
      font-weight: 600;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #5b6e8c;
      padding: 0.75rem 0.5rem;
    }
    .table-custom tbody tr {
      background: white;
      border-radius: 20px;
      transition: all 0.2s;
      box-shadow: 0 2px 6px rgba(0,0,0,0.02), 0 1px 2px rgba(0,0,0,0.03);
    }
    .table-custom tbody tr:hover {
      background: #ffffff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transform: scale(1.002);
    }
    .table-custom td {
      padding: 1rem 0.5rem;
      vertical-align: middle;
      border-top: none;
      border-bottom: 1px solid #edf2f7;
      font-size: 0.85rem;
      font-weight: 500;
      color: #1f2a48;
    }
    .action-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }
    .action-icon {
      background: #f8fafc;
      border-radius: 30px;
      padding: 6px 10px;
      font-size: 0.7rem;
      font-weight: 600;
      color: #2c3e66;
      transition: all 0.15s;
      cursor: pointer;
      border: 1px solid #eef2f9;
    }
    .action-icon i {
      font-size: 0.75rem;
      margin-right: 4px;
    }
    .action-icon:hover {
      background: #eef2ff;
      border-color: #cdd9ff;
      color: #0f3b7a;
    }

    .filter-check-group {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      row-gap: 8px;
    }
    .form-check-input:checked {
      background-color: #1e2a5e;
      border-color: #1e2a5e;
    }

    /* mini chart container */
    .chart-container {
      max-height: 100px;
    }

    .search-input-group {
      border-radius: 60px;
      background: white;
      border: 1px solid #e2e8f0;
      transition: all 0.2s;
    }
    .search-input-group:focus-within {
      border-color: #8aa1d9;
      box-shadow: 0 0 0 3px rgba(30,42,94,0.1);
    }

    @media (max-width: 992px) {
      .dashboard-wrapper {
        padding: 1rem;
      }
      .action-buttons {
        flex-wrap: wrap;
        min-width: 160px;
      }
    }
  </style>
</head>
<body>

<div class="dashboard-wrapper">
  <!-- HEADER SECTION -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
      <h1 class="fw-bold" style="color: #0a1c3a; letter-spacing: -0.3px;"><i class="bi bi-people-fill me-2" style="color: #2c3e66;"></i>Pending Students</h1>
      <p class="text-secondary-emphasis mt-1" style="font-size: 0.85rem;">Manage assignments, review applications & take action</p>
    </div>
    <div class="d-flex gap-3 mt-2 mt-sm-0">
      <div class="dropdown">
        <button class="btn btn-light border rounded-pill px-4 py-2 fw-semibold dropdown-toggle" type="button" data-bs-toggle="dropdown" style="background: white; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
          <i class="bi bi-person-badge me-1"></i> Move to BDM
        </button>
        <ul class="dropdown-menu shadow-sm border-0 rounded-4 mt-2">
          <li><a class="dropdown-item" href="#">Sarah Chen (Senior BDM)</a></li>
          <li><a class="dropdown-item" href="#">Michael Okonkwo (BDM East)</a></li>
          <li><a class="dropdown-item" href="#">Jessica Ray (BDM West)</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="#">Unassigned pool</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold dropdown-toggle" type="button" data-bs-toggle="dropdown" style="background: white; border-color: #dee2e6;">
          <i class="bi bi-incognito me-1"></i> Impersonate SSWO
        </button>
        <ul class="dropdown-menu shadow-sm">
          <li><a class="dropdown-item" href="#">Emma Watson (SSWO Lead)</a></li>
          <li><a class="dropdown-item" href="#">James Carter (SSWO Support)</a></li>
        </ul>
      </div>
      <button class="btn btn-gradient rounded-pill"><i class="bi bi-plus-circle me-1"></i>Add New</button>
    </div>
  </div>

  <!-- STATS ROW (advanced insight) -->
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="stats-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <span class="text-secondary text-uppercase small fw-semibold">Total Pending</span>
            <h2 class="fw-bold mt-1 mb-0" style="font-size: 2rem;">12</h2>
          </div>
          <div class="rounded-circle p-3" style="background: #eef2ff;"><i class="bi bi-clock-history fs-4" style="color:#1e2a5e;"></i></div>
        </div>
        <div class="mt-2"><span class="badge bg-warning bg-opacity-10 text-warning-dark px-2 py-1 rounded-pill">+2 this week</span></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stats-card">
        <div class="d-flex justify-content-between">
          <div><span class="text-secondary small fw-semibold">Avg. Response</span><h2 class="fw-bold mt-1 mb-0">3.2d</h2></div>
          <div class="rounded-circle p-3" style="background: #e6f7ec;"><i class="bi bi-hourglass-split fs-4" style="color:#2b7e3a;"></i></div>
        </div>
        <div class="mt-2 text-success small"><i class="bi bi-arrow-down-short"></i> 0.8d vs last month</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stats-card">
        <div class="d-flex justify-content-between">
          <div><span class="text-secondary small fw-semibold">CSGP Funding</span><h2 class="fw-bold mt-1 mb-0">5</h2></div>
          <div class="rounded-circle p-3" style="background: #fff0db;"><i class="bi bi-cash-stack fs-4" style="color:#c46b2e;"></i></div>
        </div>
        <div class="mt-2 small">41% of pending cohort</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stats-card">
        <div class="d-flex justify-content-between">
          <div><span class="text-secondary small fw-semibold">Action Required</span><h2 class="fw-bold mt-1 mb-0">7</h2></div>
          <div class="rounded-circle p-3" style="background: #fee9e6;"><i class="bi bi-exclamation-triangle-fill fs-4" style="color:#c23d22;"></i></div>
        </div>
        <div class="mt-2 small text-danger"><i class="bi bi-flag"></i> LLN / DET pending</div>
      </div>
    </div>
  </div>

  <!-- ACTION BAR : Filters + Hide columns + Search -->
  <div class="glass-card p-3 p-xl-4 mb-4">
    <div class="row align-items-end g-3">
      <div class="col-lg-5">
        <label class="fw-semibold small text-secondary mb-1"><i class="bi bi-eye-slash me-1"></i>Hide Columns</label>
        <div class="filter-check-group">
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-id" id="hideId" checked><label class="form-check-label small" for="hideId">ID</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-name" id="hideName" checked><label class="form-check-label small" for="hideName">Name</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-appdate" id="hideAppDate" checked><label class="form-check-label small" for="hideAppDate">App Date</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-notify" id="hideNotify" checked><label class="form-check-label small" for="hideNotify">Notify</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-funding" id="hideFunding" checked><label class="form-check-label small" for="hideFunding">Funding</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-location" id="hideLocation" checked><label class="form-check-label small" for="hideLocation">Location</label></div>
          <div class="form-check"><input class="form-check-input toggle-column" type="checkbox" value="col-action" id="hideAction" checked><label class="form-check-label small" for="hideAction">Action</label></div>
        </div>
      </div>
      <div class="col-lg-4">
        <label class="fw-semibold small text-secondary mb-1"><i class="bi bi-search"></i> Global Search</label>
        <div class="search-input-group d-flex align-items-center px-3 py-1 bg-white rounded-pill">
          <i class="bi bi-search text-secondary me-2"></i>
          <input type="text" id="globalSearchInput" class="form-control border-0 bg-transparent p-2" placeholder="Search by name, ID, location...">
        </div>
      </div>
      <div class="col-lg-3 text-lg-end">
        <button class="btn btn-danger rounded-pill px-4 me-2" style="background:#fff0f0; color:#b91c1c; border:none;" id="deleteSelectedBtn"><i class="bi bi-trash3 me-1"></i>Delete</button>
        <button class="btn btn-soft-primary" id="resetFiltersBtn"><i class="bi bi-arrow-repeat"></i> Reset</button>
      </div>
    </div>
  </div>

  <!-- Student Table (advanced with action chips) -->
  <div class="glass-card p-0 overflow-hidden" style="border-radius: 28px;">
    <div class="table-responsive" style="border-radius: 28px;">
      <table class="table table-custom mb-0 w-100" id="studentTable">
        <thead>
          <tr>
            <th style="width: 35px;"><input class="form-check-input" type="checkbox" id="selectAllCheckbox"></th>
            <th class="col-id">ID</th>
            <th class="col-name">Name</th>
            <th class="col-appdate">Application Date</th>
            <th class="col-notify">Notify</th>
            <th class="col-funding">Funding</th>
            <th class="col-location">Location</th>
            <th class="col-action">Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <!-- dynamic rows from JS -->
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top bg-light bg-opacity-25 d-flex justify-content-between align-items-center">
      <small class="text-secondary"><i class="bi bi-info-circle-fill"></i> Click action badges: VAL, DET, LLN, SP, SA, SOF, POI, IC, UCO etc.</small>
      <small id="rowCounter" class="fw-semibold">0 students displayed</small>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // ======================== DATA MODEL =========================
  const studentsData = [
    { id: 682, name: "Ert O'BRIEN", appDate: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","HFR","SA","SOF","POI","IC","UCO"] },
    { id: 676, name: "Sanjay", appDate: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 675, name: "Vanith", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 674, name: "Vijiya Kumar", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 673, name: "Jaya SHREE", appDate: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 601, name: "Test PP", appDate: "2025-01-17", notify: "Daily", funding: "C3G", location: "Other", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 514, name: "IM TESTING", appDate: "2024-07-24", notify: "Daily", funding: "UC", location: "SALISBURY (Head Office)", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","IC","UCO"] },
    { id: 411, name: "dsfgdswftg", appDate: "2023-09-10", notify: "Daily", funding: "UC", location: "COLLOCATE", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] }
  ];

  // additional pending student to match count 12 (just for realistic demo)
  const extraData = [
    { id: 711, name: "Aisha Khan", appDate: "2026-02-01", notify: "Weekly", funding: "CSGP", location: "BRISBANE - Southbank", actions: ["VAL","DET","LLN","SP","SA","SOF"] },
    { id: 689, name: "Liam O'Connor", appDate: "2026-01-28", notify: "Daily", funding: "CSTA", location: "GOLD COAST - Ashmore", actions: ["VAL","LLN","SP","HFR","POI"] },
    { id: 702, name: "Maya Patel", appDate: "2026-01-25", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","SA","SOF","UCO"] },
    { id: 666, name: "Zane Eriksson", appDate: "2026-01-20", notify: "Monthly", funding: "UC", location: "Other", actions: ["VAL","SP","POI","IC"] }
  ];
  let masterStudents = [...studentsData, ...extraData]; // total 12
  let filteredStudents = [...masterStudents];

  // Helper: render action badges as clickable chips
  function renderActionChips(actionsArray) {
    let chipsHtml = `<div class="action-buttons">`;
    actionsArray.forEach(act => {
      chipsHtml += `<span class="action-icon" data-action="${act}"><i class="bi bi-tag-fill"></i> ${act}</span>`;
    });
    chipsHtml += `</div>`;
    return chipsHtml;
  }

  // render table
  function renderTable() {
    const tbody = document.getElementById('tableBody');
    const searchTerm = document.getElementById('globalSearchInput').value.toLowerCase();
    // Apply search filter on master
    let dataToRender = masterStudents.filter(student => 
      student.name.toLowerCase().includes(searchTerm) || 
      student.id.toString().includes(searchTerm) || 
      student.location.toLowerCase().includes(searchTerm) ||
      student.funding.toLowerCase().includes(searchTerm)
    );
    filteredStudents = dataToRender;
    // update counter
    document.getElementById('rowCounter').innerText = `${filteredStudents.length} student(s) displayed`;

    if(filteredStudents.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-secondary">No matching students found</td></tr>`;
      return;
    }
    let html = '';
    filteredStudents.forEach(std => {
      const isChecked = false; // individual check will be managed by js state, but we will not store persistent, we add checkbox manually
      html += `<tr data-student-id="${std.id}">
        <td><input class="form-check-input student-checkbox" type="checkbox" value="${std.id}"></td>
        <td class="col-id">${std.id}</td>
        <td class="col-name fw-semibold">${escapeHtml(std.name)}</td>
        <td class="col-appdate">${std.appDate}</td>
        <td class="col-notify"><span class="badge rounded-pill ${std.notify === 'Weekly' ? 'bg-info bg-opacity-10 text-info-emphasis' : 'bg-primary bg-opacity-10 text-primary-emphasis'} px-3 py-1">${std.notify}</span></td>
        <td class="col-funding"><span class="badge-soft">${std.funding}</span></td>
        <td class="col-location"><i class="bi bi-geo-alt-fill me-1 text-secondary"></i> ${escapeHtml(std.location)}</td>
        <td class="col-action">${renderActionChips(std.actions)}</td>
      </tr>`;
    });
    tbody.innerHTML = html;

    // re-attach action click listeners for fun alerts (demonstration of interactivity)
    document.querySelectorAll('.action-icon').forEach(el => {
      el.addEventListener('click', (e) => {
        e.stopPropagation();
        const action = el.getAttribute('data-action');
        const row = el.closest('tr');
        const studentName = row.querySelector('.col-name')?.innerText || 'Student';
        // Show mini notification style (toast-less, just simple alert but we do better: console + tooltip style)
        const toastDiv = document.createElement('div');
        toastDiv.className = 'position-fixed bottom-0 end-0 m-3 bg-dark text-white px-3 py-2 rounded-4 shadow-lg';
        toastDiv.style.zIndex = '9999';
        toastDiv.innerHTML = `<i class="bi bi-check2-circle me-1"></i> ${studentName} | Action: ${action} triggered`;
        document.body.appendChild(toastDiv);
        setTimeout(() => toastDiv.remove(), 1800);
      });
    });

    // Re-attach select all integration later
    attachCheckboxEvents();
  }

  function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, function(m) {
      if(m === '&') return '&amp;';
      if(m === '<') return '&lt;';
      if(m === '>') return '&gt;';
      return m;
    });
  }

  // toggle columns visibility based on checkboxes
  function initColumnToggles() {
    const toggles = document.querySelectorAll('.toggle-column');
    function applyToggle() {
      toggles.forEach(toggle => {
        const colClass = toggle.value;
        const isChecked = toggle.checked;
        const cells = document.querySelectorAll(`.${colClass}`);
        const headerCells = document.querySelectorAll(`thead th.${colClass}`);
        cells.forEach(cell => cell.style.display = isChecked ? '' : 'none');
        headerCells.forEach(header => header.style.display = isChecked ? '' : 'none');
      });
    }
    toggles.forEach(t => t.addEventListener('change', applyToggle));
    applyToggle();
  }

  // Select All / Delete logic
  function attachCheckboxEvents() {
    const selectAll = document.getElementById('selectAllCheckbox');
    if(!selectAll) return;
    selectAll.onclick = (e) => {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = selectAll.checked);
    };
    // individual update selectAll state
    document.querySelectorAll('.student-checkbox').forEach(cb => {
      cb.onchange = () => {
        const all = document.querySelectorAll('.student-checkbox');
        const allChecked = Array.from(all).every(c => c.checked);
        if(selectAll) selectAll.checked = allChecked;
      };
    });
  }

  // Delete selected rows
  document.getElementById('deleteSelectedBtn').addEventListener('click', () => {
    const selectedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
    if(selectedCheckboxes.length === 0) {
      alert("No students selected for deletion.");
      return;
    }
    const idsToDelete = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));
    // remove from masterStudents
    masterStudents = masterStudents.filter(s => !idsToDelete.includes(s.id));
    // reset search/filter context
    document.getElementById('globalSearchInput').value = '';
    renderTable();
    // uncheck select all after deletion
    const selectAll = document.getElementById('selectAllCheckbox');
    if(selectAll) selectAll.checked = false;
    // update row count automatically
  });

  // search input event
  document.getElementById('globalSearchInput').addEventListener('input', () => {
    renderTable();
  });

  // reset filters: clear search & reset toggles for columns? also reset column vis to default
  document.getElementById('resetFiltersBtn').addEventListener('click', () => {
    document.getElementById('globalSearchInput').value = '';
    // reset column toggles to all visible
    const toggles = document.querySelectorAll('.toggle-column');
    toggles.forEach(t => { t.checked = true; });
    // trigger column visibility refresh
    const event = new Event('change');
    toggles.forEach(t => t.dispatchEvent(event));
    renderTable();
  });

  // optional "Move to BDM" interactive demonstration (soft)
  document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', (e) => {
      const bdmName = e.target.innerText;
      if (bdmName && !bdmName.includes('Unassigned')) {
        alert(`✨ Demo: Selected students would be moved to ${bdmName}. (Integration ready)`);
      } else if(bdmName.includes('Unassigned')) {
        alert(`♻️ Moved to unassigned pool.`);
      }
    });
  });

  // init all
  renderTable();
  initColumnToggles();
  // minor: attach add new button
  document.querySelector('.btn-gradient').addEventListener('click', () => {
    const newId = Date.now() % 10000;
    const newStudent = {
      id: newId,
      name: "New Prospect",
      appDate: new Date().toISOString().slice(0,10),
      notify: "Daily",
      funding: "Pending",
      location: "Select location",
      actions: ["VAL","LLN","SP"]
    };
    masterStudents.unshift(newStudent);
    renderTable();
    alert(`➕ Demo: New student "${newStudent.name}" added with ID ${newId}`);
  });
</script>

</body>
</html>