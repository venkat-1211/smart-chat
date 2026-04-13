<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Aether CRM | Student Pipeline Intelligence</title>
  <!-- Google Fonts: Plus Jakarta Sans (modern premium font) -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 + Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- AOS Library for scroll animations (subtle) -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Chart.js CDN for advanced analytics chart -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: radial-gradient(circle at 10% 20%, rgba(248, 250, 255, 1) 0%, rgba(240, 244, 252, 1) 100%);
      min-height: 100vh;
    }

    /* modern glassmorphism + smooth shadows */
    .glass-premium {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(2px);
      border-radius: 2rem;
      box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.6);
      transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    }

    .glass-premium:hover {
      box-shadow: 0 30px 50px -18px rgba(0, 0, 0, 0.12);
    }

    .dashboard-container {
      max-width: 1600px;
      margin: 0 auto;
      padding: 1.8rem 2rem;
    }

    /* Gradient text & premium buttons */
    .gradient-text {
      background: linear-gradient(135deg, #1A2A4F 0%, #2C3E6D 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .btn-glow {
      background: linear-gradient(105deg, #1e2f55 0%, #142044 100%);
      border: none;
      color: white;
      border-radius: 60px;
      padding: 0.6rem 1.8rem;
      font-weight: 600;
      letter-spacing: 0.3px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 14px rgba(28, 45, 85, 0.25);
    }

    .btn-glow:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 22px rgba(28, 45, 85, 0.35);
      background: linear-gradient(105deg, #142857 0%, #0f1a3a 100%);
      color: white;
    }

    .btn-outline-premium {
      border-radius: 60px;
      border: 1px solid #cdd9ff;
      background: white;
      padding: 0.5rem 1.4rem;
      font-weight: 600;
      transition: 0.2s;
    }

    .btn-outline-premium:hover {
      background: #f5f9ff;
      border-color: #8aa4df;
      transform: scale(0.97);
    }

    /* stat card premium */
    .stat-card-premium {
      background: white;
      border-radius: 1.8rem;
      padding: 1.4rem 1.3rem;
      transition: all 0.25s ease;
      border: 1px solid #edf2f9;
      box-shadow: 0 8px 20px -8px rgba(0, 0, 0, 0.05);
    }

    .stat-card-premium:hover {
      transform: translateY(-5px);
      border-color: #cddefc;
      box-shadow: 0 20px 28px -12px rgba(30, 50, 90, 0.12);
    }

    /* Table - ultra modern clean */
    .table-ultra {
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    .table-ultra thead th {
      background: transparent;
      font-size: 0.7rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #5b6f94;
      padding: 0.8rem 0.8rem;
      border: none;
    }

    .table-ultra tbody tr {
      background: white;
      border-radius: 1.2rem;
      transition: all 0.2s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.02);
    }

    .table-ultra tbody tr:hover {
      background: #ffffff;
      box-shadow: 0 12px 22px -12px rgba(0, 0, 0, 0.12);
      transform: scale(1.002);
    }

    .table-ultra td {
      padding: 1rem 0.8rem;
      vertical-align: middle;
      border-top: none;
      border-bottom: 1px solid #f0f4fc;
      font-weight: 500;
      color: #1f2a4e;
    }

    /* Action chips - beautiful interactive */
    .action-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #f8faff;
      padding: 0.3rem 0.85rem;
      border-radius: 50px;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.3px;
      color: #2b3f6e;
      transition: all 0.15s;
      cursor: pointer;
      border: 1px solid #eef2fe;
    }

    .action-chip i {
      font-size: 0.7rem;
      opacity: 0.7;
    }

    .action-chip:hover {
      background: #eef3ff;
      border-color: #c7d6fe;
      transform: translateY(-2px);
      color: #102a4c;
    }

    .filter-group-modern {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .pill-check {
      background: #f1f5f9;
      border-radius: 100px;
      padding: 0.3rem 1rem;
      transition: all 0.2s;
    }

    /* custom scroll */
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }

    ::-webkit-scrollbar-track {
      background: #eef2fa;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: #b9c8f0;
      border-radius: 10px;
    }

    /* avatar / gradient initials */
    .student-avatar {
      width: 36px;
      height: 36px;
      background: linear-gradient(145deg, #e9effa, #ffffff);
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 0.85rem;
      color: #1f3a6b;
      margin-right: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
      border: 1px solid #eef2ff;
    }

    .status-badge {
      padding: 0.25rem 0.9rem;
      border-radius: 60px;
      font-weight: 600;
      font-size: 0.7rem;
    }

    @media (max-width: 992px) {
      .dashboard-container {
        padding: 1rem;
      }
      .action-chip {
        padding: 0.2rem 0.6rem;
        font-size: 0.65rem;
      }
    }
  </style>
</head>
<body>

<div class="dashboard-container">
  <!-- header with wave effect -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-5" data-aos="fade-up">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <div class="rounded-4 p-2" style="background: #eef3ff;"><i class="bi bi-stars fs-4" style="color:#1f3a7c;"></i></div>
        <h1 class="display-6 fw-bold gradient-text" style="font-weight: 800;">Student <span style="background: linear-gradient(125deg,#2c3e6d,#4b6a9b); -webkit-background-clip:text; background-clip:text; color:transparent;">Pipeline</span></h1>
      </div>
      <p class="text-secondary-emphasis" style="font-size: 0.85rem; letter-spacing: -0.2px;"><i class="bi bi-grid-3x3-gap-fill me-1"></i> Move, impersonate & take intelligent actions</p>
    </div>
    <div class="d-flex gap-3 mt-2 mt-sm-0">
      <div class="dropdown">
        <button class="btn btn-outline-premium dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-arrow-left-right me-1"></i> Move to BDM</button>
        <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-person-check"></i> Olivia Chen (Lead)</a></li>
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-person-badge"></i> Marcus Wright (BDM North)</a></li>
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-person"></i> Elena Rossi (BDM South)</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-outline-premium dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-incognito"></i> Impersonate SSWO</button>
        <ul class="dropdown-menu shadow-sm">
          <li><a class="dropdown-item" href="#">✨ Sophia Martinez (SSWO)</a></li>
          <li><a class="dropdown-item" href="#">✨ James Carter (SSWO Senior)</a></li>
        </ul>
      </div>
      <button class="btn btn-glow"><i class="bi bi-plus-lg me-1"></i> Add Student</button>
    </div>
  </div>

  <!-- Enhanced Stats Row with micro chart -->
  <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="50">
    <div class="col-md-6 col-xl-3">
      <div class="stat-card-premium">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary text-uppercase small fw-bold">Pending review</span><h2 class="fw-extrabold mt-1 mb-0" style="font-size: 2.2rem;">14</h2></div>
          <div class="rounded-4 p-3" style="background: #eef2ff;"><i class="bi bi-hourglass-split fs-3" style="color:#2c3e6d;"></i></div>
        </div>
        <div class="mt-2"><span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill"><i class="bi bi-arrow-up-short"></i> +23% vs last week</span></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat-card-premium">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-bold">Avg. touchpoint</span><h2 class="fw-bold mt-1 mb-0">2.8d</h2></div>
          <div class="rounded-4 p-3" style="background: #e6f7ec;"><i class="bi bi-clock fs-3" style="color:#2c7a4b;"></i></div>
        </div>
        <div class="mt-2 text-success small"><i class="bi bi-graph-down"></i> faster by 1.2d</div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat-card-premium">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-bold">CSGP Funding</span><h2 class="fw-bold mt-1 mb-0">$48.2k</h2></div>
          <div class="rounded-4 p-3" style="background: #fef5e7;"><i class="bi bi-cash-stack fs-3" style="color:#c27e2e;"></i></div>
        </div>
        <div class="mt-2 small">6 active allocations</div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat-card-premium">
        <div class="d-flex align-items-center justify-content-between">
          <div><span class="text-secondary small fw-bold">Urgent actions</span><h2 class="fw-bold mt-1 mb-0">5</h2></div>
          <div class="rounded-4 p-3" style="background: #fee9e6;"><i class="bi bi-exclamation-diamond fs-3" style="color:#c9422a;"></i></div>
        </div>
        <div class="mt-2 small text-danger"><i class="bi bi-flag-fill"></i> LLN / DET pending review</div>
      </div>
    </div>
  </div>

  <!-- filter & hide columns row with modern glass -->
  <div class="glass-premium p-4 mb-4" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-4">
      <div class="col-lg-5">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-layout-three-columns"></i> Hide Columns</label>
        <div class="filter-group-modern">
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-id" id="colId" checked><label class="form-check-label" for="colId">ID</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-name" id="colName" checked><label class="form-check-label" for="colName">Name</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-date" id="colDate" checked><label class="form-check-label" for="colDate">App Date</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-notify" id="colNotify" checked><label class="form-check-label" for="colNotify">Notify</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-fund" id="colFund" checked><label class="form-check-label" for="colFund">Funding</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-loc" id="colLoc" checked><label class="form-check-label" for="colLoc">Location</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-actions" id="colActions" checked><label class="form-check-label" for="colActions">Actions</label></div>
        </div>
      </div>
      <div class="col-lg-4">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-search-heart"></i> Smart Search</label>
        <div class="d-flex align-items-center bg-white rounded-5 px-3 py-2 border" style="box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
          <i class="bi bi-search text-secondary me-2"></i>
          <input type="text" id="smartSearch" class="form-control border-0 bg-transparent p-1" placeholder="Name, ID, location, funding...">
        </div>
      </div>
      <div class="col-lg-3 text-lg-end d-flex gap-2 align-items-end justify-content-lg-end">
        <button class="btn btn-danger rounded-5 px-4" style="background: #fff2f0; border:1px solid #ffcdc7; color:#b91c1c;" id="bulkDeleteBtn"><i class="bi bi-trash3"></i> Delete</button>
        <button class="btn btn-light border rounded-5 px-4" id="resetViewBtn"><i class="bi bi-arrow-repeat"></i> Reset</button>
      </div>
    </div>
  </div>

  <!-- Premium table section -->
  <div class="glass-premium p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="150">
    <div class="table-responsive" style="border-radius: 2rem;">
      <table class="table table-ultra mb-0" id="mainStudentTable">
        <thead>
          <tr>
            <th style="width: 40px;"><input class="form-check-input" type="checkbox" id="selectAllMaster"></th>
            <th class="col-id">ID</th>
            <th class="col-name">Student</th>
            <th class="col-date">App. Date</th>
            <th class="col-notify">Notify</th>
            <th class="col-fund">Funding</th>
            <th class="col-loc">Location</th>
            <th class="col-actions">Quick Actions</th>
          </tr>
        </thead>
        <tbody id="dynamicStudentBody"></tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center p-3 border-top bg-white bg-opacity-40">
      <div><i class="bi bi-info-circle-fill text-secondary me-1"></i> <span class="small">Click on action badges to trigger workflow</span></div>
      <div><span id="resultCount" class="fw-bold bg-white px-3 py-1 rounded-5 shadow-sm">0 students</span></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 600, once: true, offset: 10 });

  // ---------- PREMIUM DATA SET (more vibrant) ----------
  const studentDatabase = [
    { id: 682, name: "Ert O'BRIEN", appDate: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","HFR","SA","SOF","POI","IC","UCO"] },
    { id: 676, name: "Sanjay", appDate: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 675, name: "Vanith", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 674, name: "Vijiya Kumar", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 673, name: "Jaya SHREE", appDate: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 601, name: "Test PP", appDate: "2025-01-17", notify: "Daily", funding: "C3G", location: "Other", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 514, name: "IM TESTING", appDate: "2024-07-24", notify: "Daily", funding: "UC", location: "SALISBURY (Head Office)", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","IC","UCO"] },
    { id: 411, name: "dsfgdswftg", appDate: "2023-09-10", notify: "Daily", funding: "UC", location: "COLLOCATE", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 799, name: "Amara Okonkwo", appDate: "2026-02-10", notify: "Weekly", funding: "CSGP", location: "BRISBANE - CBD", actions: ["VAL","LLN","SP","HFR","POI"] },
    { id: 888, name: "Leo Zhang", appDate: "2026-02-05", notify: "Daily", funding: "CSTA", location: "SUNNYBANK - Hub", actions: ["VAL","DET","SA","SOF","IC"] },
    { id: 902, name: "Isabella Rossi", appDate: "2026-02-01", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","UCO"] },
    { id: 645, name: "Nathaniel Cole", appDate: "2025-12-12", notify: "Weekly", funding: "UC", location: "Other", actions: ["VAL","SA","SOF","POI"] },
    { id: 370, name: "Mia Chen", appDate: "2026-01-28", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","HFR"] },
    { id: 251, name: "Oliver Knight", appDate: "2026-01-19", notify: "Monthly", funding: "CSTA", location: "SALISBURY (Head Office)", actions: ["SP","SA","POI","IC"] }
  ];

  let masterStudents = [...studentDatabase];
  let filteredArray = [...masterStudents];

  // Helper: generate initials avatar
  function getInitials(name) {
    return name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase();
  }

  // render actions as chips
  function renderActionChips(actionsArray) {
    let chipHtml = `<div class="d-flex flex-wrap gap-2">`;
    actionsArray.slice(0,5).forEach(act => {
      chipHtml += `<span class="action-chip" data-act="${act}"><i class="bi bi-lightning-charge-fill"></i> ${act}</span>`;
    });
    if(actionsArray.length > 5) chipHtml += `<span class="action-chip">+${actionsArray.length-5}</span>`;
    chipHtml += `</div>`;
    return chipHtml;
  }

  function renderTable() {
    const tbody = document.getElementById('dynamicStudentBody');
    const searchTerm = document.getElementById('smartSearch').value.toLowerCase();
    filteredArray = masterStudents.filter(s => 
      s.name.toLowerCase().includes(searchTerm) || 
      s.id.toString().includes(searchTerm) ||
      s.location.toLowerCase().includes(searchTerm) ||
      s.funding.toLowerCase().includes(searchTerm)
    );
    document.getElementById('resultCount').innerHTML = `${filteredArray.length} students • <i class="bi bi-database"></i>`;
    if(filteredArray.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-secondary"><i class="bi bi-inbox fs-1"></i><br/>No matching records</td></tr>`;
      return;
    }
    let htmlRows = '';
    filteredArray.forEach(std => {
      htmlRows += `<tr data-student-id="${std.id}">
        <td><input class="form-check-input studentCheckbox" type="checkbox" value="${std.id}"></td>
        <td class="col-id fw-semibold">${std.id}</td>
        <td class="col-name"><div class="d-flex align-items-center"><div class="student-avatar">${getInitials(std.name)}</div>${escapeHtml(std.name)}</div></td>
        <td class="col-date">${std.appDate}</td>
        <td class="col-notify"><span class="status-badge ${std.notify === 'Weekly' ? 'bg-info bg-opacity-15 text-info' : 'bg-primary bg-opacity-10 text-primary'}">${std.notify}</span></td>
        <td class="col-fund"><span class="fw-semibold" style="background:#ecf3fa; padding:0.2rem 0.8rem; border-radius:30px;">${std.funding}</span></td>
        <td class="col-loc"><i class="bi bi-geo-alt-fill me-1 text-secondary" style="font-size:0.7rem;"></i> ${escapeHtml(std.location)}</td>
        <td class="col-actions">${renderActionChips(std.actions)}</td>
      </tr>`;
    });
    tbody.innerHTML = htmlRows;

    // attach chip events (beautiful toast)
    document.querySelectorAll('.action-chip').forEach(chip => {
      chip.addEventListener('click', (e) => {
        e.stopPropagation();
        const actionText = chip.innerText.trim().replace(/\+.*/, '').trim();
        const row = chip.closest('tr');
        const studentName = row.querySelector('.col-name')?.innerText.trim() || 'Student';
        showFloatingToast(`✨ ${studentName} | Action "${actionText}" triggered`, '#1e2f55');
      });
    });
    attachCheckEvents();
  }

  function showFloatingToast(msg, bgColor = '#1f2a44') {
    let toastDiv = document.createElement('div');
    toastDiv.className = 'position-fixed bottom-0 end-0 m-3 text-white px-4 py-2 rounded-4 shadow-lg d-flex align-items-center gap-2';
    toastDiv.style.background = bgColor;
    toastDiv.style.zIndex = '9999';
    toastDiv.style.backdropFilter = 'blur(8px)';
    toastDiv.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${msg}`;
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

  // column toggle
  function initColumnToggle() {
    const toggles = document.querySelectorAll('.toggle-col');
    function updateColumns() {
      toggles.forEach(t => {
        const colClass = t.value;
        const visible = t.checked;
        document.querySelectorAll(`.${colClass}`).forEach(el => el.style.display = visible ? '' : 'none');
        document.querySelectorAll(`thead th.${colClass}`).forEach(th => th.style.display = visible ? '' : 'none');
      });
    }
    toggles.forEach(t => t.addEventListener('change', updateColumns));
    updateColumns();
  }

  let currentSelectAll = false;
  function attachCheckEvents() {
    const selectAllCheck = document.getElementById('selectAllMaster');
    const allBoxes = document.querySelectorAll('.studentCheckbox');
    if(selectAllCheck) {
      selectAllCheck.onclick = (e) => {
        const isChecked = selectAllCheck.checked;
        document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = isChecked);
      };
    }
    document.querySelectorAll('.studentCheckbox').forEach(cb => {
      cb.onchange = () => {
        const total = document.querySelectorAll('.studentCheckbox').length;
        const checked = document.querySelectorAll('.studentCheckbox:checked').length;
        if(selectAllCheck) selectAllCheck.checked = (total === checked);
      };
    });
  }

  // delete bulk
  document.getElementById('bulkDeleteBtn').addEventListener('click', () => {
    const selectedBoxes = document.querySelectorAll('.studentCheckbox:checked');
    if(selectedBoxes.length === 0) { showFloatingToast('⚠️ No student selected', '#b3422d'); return; }
    const idsToDelete = Array.from(selectedBoxes).map(cb => parseInt(cb.value));
    masterStudents = masterStudents.filter(s => !idsToDelete.includes(s.id));
    renderTable();
    const masterSelect = document.getElementById('selectAllMaster');
    if(masterSelect) masterSelect.checked = false;
    showFloatingToast(`✅ ${idsToDelete.length} student(s) removed`, '#2a5c4a');
  });

  document.getElementById('smartSearch').addEventListener('input', () => renderTable());
  document.getElementById('resetViewBtn').addEventListener('click', () => {
    document.getElementById('smartSearch').value = '';
    document.querySelectorAll('.toggle-col').forEach(t => { if(!t.checked) t.checked = true; });
    const evt = new Event('change');
    document.querySelectorAll('.toggle-col').forEach(t => t.dispatchEvent(evt));
    renderTable();
  });

  document.querySelector('.btn-glow').addEventListener('click', () => {
    const newId = Math.floor(Math.random() * 9000) + 1000;
    const newEntry = {
      id: newId,
      name: "New Prospect",
      appDate: new Date().toISOString().slice(0,10),
      notify: "Daily",
      funding: "Pending",
      location: "Awaiting assignment",
      actions: ["VAL","LLN"]
    };
    masterStudents.unshift(newEntry);
    renderTable();
    showFloatingToast(`🌟 New student added: ${newEntry.name} (ID: ${newId})`, '#1f4a6e');
  });

  // additional move / impersonate dropdowns demo
  document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', (e) => {
      const selectedOption = e.target.innerText;
      showFloatingToast(`🚀 Demo: ${selectedOption} selected (integration ready)`, '#2c3e6d');
    });
  });

  renderTable();
  initColumnToggle();
</script>
</body>
</html>