<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>LUMINA CRM | Student Flow Intelligence</title>
  <!-- Premium Fonts: Satoshi & Clash Display -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 + Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(145deg, #f6f9fc 0%, #eef2f8 100%);
      min-height: 100vh;
      overflow-x: auto;
    }

    /* animated gradient orb background */
    .orb-bg {
      position: fixed;
      top: -20%;
      right: -10%;
      width: 60%;
      height: 80%;
      background: radial-gradient(circle, rgba(99,102,241,0.08) 0%, rgba(139,92,246,0.04) 70%, transparent 100%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
    }

    .dashboard-wrapper {
      max-width: 1600px;
      margin: 0 auto;
      padding: 2rem 2rem;
      position: relative;
      z-index: 2;
    }

    /* glassmorphism premium */
    .glass-royal {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(0px);
      border-radius: 2rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255,255,255,0.6);
      transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    }

    .glass-royal:hover {
      box-shadow: 0 30px 55px -14px rgba(0, 0, 0, 0.16);
    }

    /* gradient button */
    .btn-cosmic {
      background: linear-gradient(115deg, #1e293b 0%, #0f172a 100%);
      border: none;
      color: white;
      border-radius: 60px;
      padding: 0.6rem 1.6rem;
      font-weight: 600;
      letter-spacing: 0.2px;
      transition: all 0.3s;
      box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.3);
    }

    .btn-cosmic:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px -10px rgba(15, 23, 42, 0.4);
      background: linear-gradient(115deg, #0f172a 0%, #0b1120 100%);
    }

    .btn-soft-lavender {
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      border-radius: 60px;
      padding: 0.5rem 1.4rem;
      font-weight: 500;
      transition: 0.2s;
    }

    .btn-soft-lavender:hover {
      background: #eef2ff;
      border-color: #cbd5e1;
      transform: scale(0.97);
    }

    /* stat cards premium */
    .stat-card-luxury {
      background: white;
      border-radius: 2rem;
      padding: 1.4rem 1.5rem;
      transition: all 0.3s;
      border: 1px solid rgba(203, 213, 225, 0.3);
      box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.02);
    }

    .stat-card-luxury:hover {
      transform: translateY(-6px);
      border-color: #cbdffc;
      box-shadow: 0 25px 35px -16px rgba(0, 0, 0, 0.1);
    }

    /* elegant table */
    .table-ethereal {
      border-collapse: separate;
      border-spacing: 0 12px;
    }

    .table-ethereal thead th {
      background: transparent;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      color: #5b6e8c;
      padding: 0.6rem 1rem;
      border: none;
    }

    .table-ethereal tbody tr {
      background: white;
      border-radius: 1.5rem;
      transition: all 0.25s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .table-ethereal tbody tr:hover {
      background: #ffffff;
      box-shadow: 0 18px 30px -12px rgba(0, 0, 0, 0.1);
      transform: scale(1.003);
    }

    .table-ethereal td {
      padding: 1rem 1rem;
      vertical-align: middle;
      border-top: none;
      border-bottom: 1px solid #f1f5f9;
      font-weight: 500;
      color: #1e293b;
    }

    /* action badges - futuristic */
    .action-nebula {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: linear-gradient(135deg, #f8fafc, #ffffff);
      padding: 0.3rem 0.9rem;
      border-radius: 40px;
      font-size: 0.7rem;
      font-weight: 700;
      color: #1e293b;
      transition: all 0.2s;
      cursor: pointer;
      border: 1px solid #eef2ff;
      letter-spacing: 0.2px;
    }

    .action-nebula i {
      font-size: 0.7rem;
      opacity: 0.7;
    }

    .action-nebula:hover {
      background: #eef2ff;
      border-color: #a5b4fc;
      transform: translateY(-2px);
      color: #0f172a;
      box-shadow: 0 4px 12px rgba(99,102,241,0.15);
    }

    /* filter chips */
    .filter-chip-group {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .filter-chip {
      background: #f8fafc;
      border-radius: 100px;
      padding: 0.3rem 1.2rem;
      font-size: 0.8rem;
      font-weight: 500;
      transition: all 0.2s;
      cursor: default;
    }

    /* custom scrollbar */
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }
    ::-webkit-scrollbar-track {
      background: #eef2fa;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
      background: #bfcfe7;
      border-radius: 10px;
    }

    .avatar-premium {
      width: 38px;
      height: 38px;
      background: linear-gradient(145deg, #eef2ff, #ffffff);
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 0.85rem;
      color: #1e3a8a;
      margin-right: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.02);
      border: 1px solid #eef2ff;
    }

    .funding-pill {
      background: #f1f5f9;
      padding: 0.2rem 1rem;
      border-radius: 50px;
      font-weight: 600;
      font-size: 0.75rem;
    }

    @media (max-width: 992px) {
      .dashboard-wrapper {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>
<div class="orb-bg"></div>

<div class="dashboard-wrapper">
  <!-- HEADER with brand -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-5" data-aos="fade-up" data-aos-duration="700">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <div class="rounded-4 p-2" style="background: linear-gradient(135deg, #e0e7ff, #f3e8ff);"><i class="bi bi-sparkles fs-3" style="color:#4f46e5;"></i></div>
        <h1 class="display-5 fw-bold" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%); -webkit-background-clip: text; background-clip: text; color: transparent;">lumina<span style="font-weight: 500;">/pending</span></h1>
      </div>
      <p class="text-secondary-emphasis mt-1" style="font-size: 0.85rem;"><i class="bi bi-cursor-fill me-1"></i> Orchestrate student assignments with precision</p>
    </div>
    <div class="d-flex gap-3 mt-2 mt-sm-0">
      <div class="dropdown">
        <button class="btn btn-soft-lavender dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-people me-1"></i> Move to BDM</button>
        <ul class="dropdown-menu shadow-xl border-0 rounded-3 p-2">
          <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-star-fill text-warning"></i> Eleanor Vance (Senior)</a></li>
          <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-person-badge"></i> David Kim (BDM West)</a></li>
          <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-people"></i> Rachel Adebayo (BDM East)</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-soft-lavender dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-incognito"></i> Impersonate SSWO</button>
        <ul class="dropdown-menu shadow-sm border-0">
          <li><a class="dropdown-item" href="#">✨ Olivia Hart (SSWO Lead)</a></li>
          <li><a class="dropdown-item" href="#">✨ Marcus Thorne (SSWO Support)</a></li>
        </ul>
      </div>
      <button class="btn btn-cosmic" id="addStudentBtn"><i class="bi bi-plus-circle me-1"></i> New Student</button>
    </div>
  </div>

  <!-- KPI Cards with micro animations -->
  <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="100">
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card-luxury">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary text-uppercase small fw-semibold">Pending flow</span><h2 class="fw-bold mt-1 mb-0" style="font-size: 2.2rem;" id="totalCountDisplay">0</h2></div>
          <div class="rounded-4 p-3" style="background: #eef2ff;"><i class="bi bi-hourglass-bottom fs-2" style="color:#2c3e66;"></i></div>
        </div>
        <div class="mt-2"><span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill"><i class="bi bi-graph-up"></i> +4 new this week</span></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card-luxury">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-semibold">Avg. SLA</span><h2 class="fw-bold mt-1 mb-0">2.4d</h2></div>
          <div class="rounded-4 p-3" style="background: #e6f7ec;"><i class="bi bi-timer fs-2" style="color:#2b7e3a;"></i></div>
        </div>
        <div class="mt-2 text-success small"><i class="bi bi-arrow-down-short"></i> 22% faster response</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card-luxury">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-semibold">CSGP Allocation</span><h2 class="fw-bold mt-1 mb-0">$63.4k</h2></div>
          <div class="rounded-4 p-3" style="background: #fef5e7;"><i class="bi bi-cash-coin fs-2" style="color:#c27e2e;"></i></div>
        </div>
        <div class="mt-2 small text-warning-emphasis"><i class="bi bi-pie-chart"></i> 7 active profiles</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card-luxury">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-semibold">Urgent flags</span><h2 class="fw-bold mt-1 mb-0">3</h2></div>
          <div class="rounded-4 p-3" style="background: #fee9e6;"><i class="bi bi-exclamation-triangle-fill fs-2" style="color:#c9422a;"></i></div>
        </div>
        <div class="mt-2 small text-danger"><i class="bi bi-flag-fill"></i> DET/LLN intervention needed</div>
      </div>
    </div>
  </div>

  <!-- FILTER & HIDE SECTION : ultra premium -->
  <div class="glass-royal p-4 mb-4" data-aos="fade-up" data-aos-delay="150">
    <div class="row g-4 align-items-end">
      <div class="col-lg-5">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-layout-sidebar-inset"></i> Toggle visibility</label>
        <div class="filter-chip-group">
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-id" id="colId" checked><label class="form-check-label small" for="colId">ID</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-name" id="colName" checked><label class="form-check-label small" for="colName">Name</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-appdate" id="colAppDate" checked><label class="form-check-label small" for="colAppDate">App Date</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-notify" id="colNotify" checked><label class="form-check-label small" for="colNotify">Notify</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-funding" id="colFunding" checked><label class="form-check-label small" for="colFunding">Funding</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-location" id="colLocation" checked><label class="form-check-label small" for="colLocation">Location</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-actions" id="colActions" checked><label class="form-check-label small" for="colActions">Actions</label></div>
        </div>
      </div>
      <div class="col-lg-4">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-search-heart"></i> Quantum search</label>
        <div class="d-flex align-items-center bg-white rounded-5 px-3 py-2 border" style="box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
          <i class="bi bi-search text-secondary me-2"></i>
          <input type="text" id="globalSearch" class="form-control border-0 bg-transparent p-1" placeholder="Name, ID, location, funding...">
        </div>
      </div>
      <div class="col-lg-3 text-lg-end d-flex gap-2 justify-content-lg-end">
        <button class="btn btn-outline-danger rounded-5 px-4" style="border-color: #ffcdc7; color:#b91c1c;" id="deleteSelectedBtn"><i class="bi bi-trash3"></i> Delete</button>
        <button class="btn btn-secondary rounded-5 px-4 bg-white text-dark border" id="resetAllBtn"><i class="bi bi-arrow-repeat"></i> Reset</button>
      </div>
    </div>
  </div>

  <!-- MAIN TABLE : ethereal design -->
  <div class="glass-royal p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
    <div class="table-responsive" style="border-radius: 2rem;">
      <table class="table table-ethereal mb-0" id="studentMasterTable">
        <thead>
          <tr>
            <th style="width: 45px;"><input class="form-check-input" type="checkbox" id="selectAllCheck"></th>
            <th class="col-id">ID</th>
            <th class="col-name">Student</th>
            <th class="col-appdate">Application Date</th>
            <th class="col-notify">Notify</th>
            <th class="col-funding">Funding</th>
            <th class="col-location">Location</th>
            <th class="col-actions">Workflow actions</th>
          </tr>
        </thead>
        <tbody id="tableBodyDynamic"></tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center p-3 border-top bg-transparent">
      <div><i class="bi bi-magic text-secondary"></i> <span class="small fw-medium">Click any action badge to simulate workflow</span></div>
      <div><span id="rowCountDisplay" class="fw-bold bg-light px-3 py-1 rounded-5 shadow-sm">0 students</span></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 650, once: true, offset: 10 });

  // ----- LUXURY DATA (14 records)
  const studentData = [
    { id: 682, name: "Ert O'BRIEN", appDate: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","HFR","SA","SOF","POI","IC","UCO"] },
    { id: 676, name: "Sanjay", appDate: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 675, name: "Vanith", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 674, name: "Vijiya Kumar", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 673, name: "Jaya SHREE", appDate: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 601, name: "Test PP", appDate: "2025-01-17", notify: "Daily", funding: "C3G", location: "Other", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 514, name: "IM TESTING", appDate: "2024-07-24", notify: "Daily", funding: "UC", location: "SALISBURY (Head Office)", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","IC","UCO"] },
    { id: 411, name: "dsfgdswftg", appDate: "2023-09-10", notify: "Daily", funding: "UC", location: "COLLOCATE", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 721, name: "Amira Fadel", appDate: "2026-02-12", notify: "Weekly", funding: "CSGP", location: "BRISBANE - West End", actions: ["VAL","LLN","SP","HFR","POI"] },
    { id: 839, name: "Lucas Wei", appDate: "2026-02-09", notify: "Daily", funding: "CSTA", location: "SUNNYBANK - Campus", actions: ["VAL","DET","SA","SOF","IC"] },
    { id: 907, name: "Zara Montgomery", appDate: "2026-02-05", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","UCO"] },
    { id: 654, name: "Ethan Clarke", appDate: "2025-12-18", notify: "Weekly", funding: "UC", location: "Other", actions: ["VAL","SA","SOF","POI"] },
    { id: 388, name: "Maya Singh", appDate: "2026-01-29", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","HFR"] },
    { id: 267, name: "Oscar Knightley", appDate: "2026-01-22", notify: "Monthly", funding: "CSTA", location: "SALISBURY (Head Office)", actions: ["SP","SA","POI","IC"] }
  ];

  let masterStudents = [...studentData];
  let filteredStudents = [...masterStudents];

  function getInitials(name) {
    return name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase();
  }

  function renderActionChips(actionsArray) {
    let chips = `<div class="d-flex flex-wrap gap-2">`;
    actionsArray.slice(0, 6).forEach(act => {
      chips += `<span class="action-nebula" data-act="${act}"><i class="bi bi-stars"></i> ${act}</span>`;
    });
    if(actionsArray.length > 6) chips += `<span class="action-nebula">+${actionsArray.length-6}</span>`;
    chips += `</div>`;
    return chips;
  }

  function renderTable() {
    const searchTerm = document.getElementById('globalSearch').value.toLowerCase();
    filteredStudents = masterStudents.filter(s => 
      s.name.toLowerCase().includes(searchTerm) ||
      s.id.toString().includes(searchTerm) ||
      s.location.toLowerCase().includes(searchTerm) ||
      s.funding.toLowerCase().includes(searchTerm)
    );
    document.getElementById('totalCountDisplay').innerText = filteredStudents.length;
    document.getElementById('rowCountDisplay').innerHTML = `<i class="bi bi-table"></i> ${filteredStudents.length} records`;

    const tbody = document.getElementById('tableBodyDynamic');
    if(filteredStudents.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-secondary"><i class="bi bi-emoji-frown fs-1"></i><br/>No students match</td></tr>`;
      return;
    }
    let html = '';
    filteredStudents.forEach(std => {
      html += `<tr data-student-id="${std.id}">
        <td><input class="form-check-input studentCheckbox" type="checkbox" value="${std.id}"></td>
        <td class="col-id fw-semibold">${std.id}</td>
        <td class="col-name"><div class="d-flex align-items-center"><div class="avatar-premium">${getInitials(std.name)}</div>${escapeHtml(std.name)}</div></td>
        <td class="col-appdate">${std.appDate}</td>
        <td class="col-notify"><span class="badge rounded-pill ${std.notify === 'Weekly' ? 'bg-info bg-opacity-15 text-info' : 'bg-primary bg-opacity-10 text-primary'} px-3 py-1">${std.notify}</span></td>
        <td class="col-funding"><span class="funding-pill">${std.funding}</span></td>
        <td class="col-location"><i class="bi bi-pin-map-fill me-1 text-secondary"></i> ${escapeHtml(std.location)}</td>
        <td class="col-actions">${renderActionChips(std.actions)}</td>
      </tr>`;
    });
    tbody.innerHTML = html;

    // attach action chip events with elegant toast
    document.querySelectorAll('.action-nebula').forEach(chip => {
      chip.addEventListener('click', (e) => {
        e.stopPropagation();
        const actionVal = chip.innerText.trim().replace(/\+.*/, '').trim();
        const studentRow = chip.closest('tr');
        const studentNameElem = studentRow.querySelector('.col-name');
        const studentName = studentNameElem ? studentNameElem.innerText.trim() : 'Student';
        showCosmicToast(`✨ ${studentName} · action [${actionVal}] executed`, '#1e293b');
      });
    });
    attachCheckboxEvents();
    updateColumnVisibility();
  }

  function showCosmicToast(msg, bgDark) {
    const toastDiv = document.createElement('div');
    toastDiv.className = 'position-fixed bottom-0 end-0 m-3 text-white px-4 py-2 rounded-4 shadow-lg d-flex align-items-center gap-2';
    toastDiv.style.background = bgDark;
    toastDiv.style.zIndex = '9999';
    toastDiv.style.backdropFilter = 'blur(8px)';
    toastDiv.style.border = '1px solid rgba(255,255,255,0.2)';
    toastDiv.innerHTML = `<i class="bi bi-check2-circle fs-6"></i> ${msg}`;
    document.body.appendChild(toastDiv);
    setTimeout(() => toastDiv.remove(), 2000);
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

  // Column visibility handler
  function updateColumnVisibility() {
    const toggles = document.querySelectorAll('.toggle-col');
    toggles.forEach(toggle => {
      const colClass = toggle.value;
      const isVisible = toggle.checked;
      document.querySelectorAll(`.${colClass}`).forEach(el => el.style.display = isVisible ? '' : 'none');
      document.querySelectorAll(`thead th.${colClass}`).forEach(th => th.style.display = isVisible ? '' : 'none');
    });
  }

  function attachCheckboxEvents() {
    const selectAll = document.getElementById('selectAllCheck');
    const allCheckboxes = document.querySelectorAll('.studentCheckbox');
    if(selectAll) {
      selectAll.onclick = () => {
        document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = selectAll.checked);
      };
    }
    document.querySelectorAll('.studentCheckbox').forEach(cb => {
      cb.onchange = () => {
        if(selectAll) {
          const total = document.querySelectorAll('.studentCheckbox').length;
          const checked = document.querySelectorAll('.studentCheckbox:checked').length;
          selectAll.checked = (total === checked);
        }
      };
    });
  }

  // Bulk delete
  document.getElementById('deleteSelectedBtn').addEventListener('click', () => {
    const selected = document.querySelectorAll('.studentCheckbox:checked');
    if(selected.length === 0) { showCosmicToast('⚠️ Please select students to delete', '#b91c1c'); return; }
    const idsToDelete = Array.from(selected).map(cb => parseInt(cb.value));
    masterStudents = masterStudents.filter(s => !idsToDelete.includes(s.id));
    renderTable();
    const selectAllBox = document.getElementById('selectAllCheck');
    if(selectAllBox) selectAllBox.checked = false;
    showCosmicToast(`🗑️ ${idsToDelete.length} student(s) removed`, '#2c3e66');
  });

  // Search listener
  document.getElementById('globalSearch').addEventListener('input', () => renderTable());

  // Reset filters & columns
  document.getElementById('resetAllBtn').addEventListener('click', () => {
    document.getElementById('globalSearch').value = '';
    const toggles = document.querySelectorAll('.toggle-col');
    toggles.forEach(t => { if(!t.checked) t.checked = true; });
    const changeEvent = new Event('change');
    toggles.forEach(t => t.dispatchEvent(changeEvent));
    renderTable();
    showCosmicToast('🔄 View reset to default', '#334155');
  });

  // Add new student dynamic
  document.getElementById('addStudentBtn').addEventListener('click', () => {
    const newId = Math.floor(Math.random() * 9000) + 1000;
    const newStudent = {
      id: newId,
      name: "Aurora Nova",
      appDate: new Date().toISOString().slice(0,10),
      notify: "Daily",
      funding: "Pending",
      location: "Awaiting assignment",
      actions: ["VAL","LLN","SP"]
    };
    masterStudents.unshift(newStudent);
    renderTable();
    showCosmicToast(`🌟 "${newStudent.name}" added to pending queue`, '#0f172a');
  });

  // column toggle listeners
  document.querySelectorAll('.toggle-col').forEach(t => t.addEventListener('change', updateColumnVisibility));

  // dropdown interactions for beauty
  document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', (e) => {
      const selected = e.target.innerText;
      showCosmicToast(`🚀 Assigned: ${selected} (demo mode)`, '#2d3a5e');
    });
  });

  renderTable();
</script>
</body>
</html>