<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>✨ CHROMA CRM | Vibrant Student Pipeline ✨</title>
  <!-- Google Fonts: Outfit (modern geometric) -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 + Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- AOS + Anime.js for extra micro-animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Outfit', sans-serif;
      background: linear-gradient(145deg, #f9f3ff 0%, #eef2ff 50%, #fff7ed 100%);
      min-height: 100vh;
      overflow-x: auto;
      position: relative;
    }

    /* animated gradient blobs */
    .blob-1 {
      position: fixed;
      top: -20%;
      left: -10%;
      width: 70%;
      height: 70%;
      background: radial-gradient(circle, rgba(255,126,179,0.15) 0%, rgba(255,183,77,0.08) 70%, transparent 100%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
      animation: floatBlob 24s infinite alternate ease-in-out;
    }

    .blob-2 {
      position: fixed;
      bottom: -15%;
      right: -5%;
      width: 60%;
      height: 60%;
      background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, rgba(139,92,246,0.06) 60%, transparent 100%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
      animation: floatBlob2 20s infinite alternate ease-in-out;
    }

    @keyframes floatBlob {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(4%, 6%) scale(1.08); }
    }
    @keyframes floatBlob2 {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(-5%, -8%) scale(1.12); }
    }

    .dashboard-container {
      max-width: 1600px;
      margin: 0 auto;
      padding: 1.8rem 2rem;
      position: relative;
      z-index: 2;
    }

    /* vibrant glass card with border gradient */
    .glass-vibrant {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(8px);
      border-radius: 2rem;
      box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255,255,255,0.7);
      transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    }

    .glass-vibrant:hover {
      box-shadow: 0 30px 55px -14px rgba(0, 0, 0, 0.18);
      transform: translateY(-2px);
    }

    /* gradient rainbow buttons */
    .btn-rainbow {
      background: linear-gradient(115deg, #ff6b6b, #f06595, #cc5de8, #5f3dc4);
      background-size: 200% 200%;
      border: none;
      color: white;
      border-radius: 60px;
      padding: 0.6rem 1.8rem;
      font-weight: 700;
      letter-spacing: 0.3px;
      transition: all 0.3s;
      animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .btn-rainbow:hover {
      transform: scale(1.02) translateY(-2px);
      box-shadow: 0 12px 28px -8px rgba(93, 63, 211, 0.5);
    }

    .btn-glow-pink {
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      border: none;
      color: #2d1b4e;
      font-weight: 700;
      border-radius: 60px;
      padding: 0.5rem 1.4rem;
      transition: 0.2s;
    }

    .btn-glow-pink:hover {
      transform: scale(0.97);
      box-shadow: 0 8px 20px rgba(255, 154, 158, 0.4);
    }

    /* stat cards with neon accents */
    .stat-card-chroma {
      background: white;
      border-radius: 1.8rem;
      padding: 1.4rem 1.3rem;
      transition: all 0.3s;
      border-left: 5px solid;
      box-shadow: 0 12px 28px -12px rgba(0, 0, 0, 0.08);
    }

    .stat-card-chroma:nth-child(1) { border-left-color: #ff6b6b; }
    .stat-card-chroma:nth-child(2) { border-left-color: #4ecdc4; }
    .stat-card-chroma:nth-child(3) { border-left-color: #ffe66d; }
    .stat-card-chroma:nth-child(4) { border-left-color: #c77dff; }

    .stat-card-chroma:hover {
      transform: translateY(-8px);
      box-shadow: 0 25px 35px -16px rgba(0, 0, 0, 0.2);
    }

    /* ultra colorful table */
    .table-chroma {
      border-collapse: separate;
      border-spacing: 0 12px;
    }

    .table-chroma thead th {
      background: transparent;
      font-size: 0.7rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: #6c5b7b;
      padding: 0.8rem 1rem;
      border: none;
    }

    .table-chroma tbody tr {
      background: white;
      border-radius: 1.5rem;
      transition: all 0.25s;
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.03);
      animation: fadeSlideUp 0.4s ease backwards;
    }

    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .table-chroma tbody tr:hover {
      background: #ffffff;
      box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.12);
      transform: scale(1.004);
    }

    .table-chroma td {
      padding: 1rem 1rem;
      vertical-align: middle;
      border: none;
      font-weight: 500;
      color: #2d1b4e;
    }

    /* rainbow action chips */
    .action-rainbow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: linear-gradient(135deg, #fdfbfb, #f0f0ff);
      padding: 0.3rem 1rem;
      border-radius: 40px;
      font-size: 0.7rem;
      font-weight: 800;
      color: #3a2c5a;
      transition: all 0.2s;
      cursor: pointer;
      border: 1px solid rgba(203, 213, 225, 0.5);
      box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .action-rainbow:hover {
      background: linear-gradient(135deg, #ffe6f0, #e0e7ff);
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 6px 14px rgba(207, 106, 255, 0.25);
      border-color: #c084fc;
    }

    /* filter chips with colors */
    .filter-chip-color {
      background: linear-gradient(145deg, #ffffff, #fef9ff);
      border-radius: 100px;
      padding: 0.3rem 1.2rem;
      font-weight: 600;
      font-size: 0.75rem;
      transition: 0.2s;
      cursor: default;
      border: 1px solid #f0e6ff;
    }

    .avatar-glow {
      width: 40px;
      height: 40px;
      background: linear-gradient(145deg, #ffecd2, #fcb69f);
      border-radius: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 0.85rem;
      color: #4a2b2b;
      margin-right: 12px;
      box-shadow: 0 4px 10px rgba(252, 182, 159, 0.3);
      border: 1px solid rgba(255,255,240,0.6);
    }

    .funding-badge-color {
      padding: 0.25rem 1rem;
      border-radius: 50px;
      font-weight: 700;
      font-size: 0.7rem;
      display: inline-block;
    }

    /* custom scrollbar colorful */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #f1e6ff;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(145deg, #c084fc, #f0a3ff);
      border-radius: 10px;
    }
  </style>
</head>
<body>
<div class="blob-1"></div>
<div class="blob-2"></div>

<div class="dashboard-container">
  <!-- header animated -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-5" data-aos="fade-up" data-aos-duration="800">
    <div>
      <div class="d-flex align-items-center gap-2 mb-2">
        <div class="rounded-4 p-2" style="background: linear-gradient(145deg, #ffdde1, #ee9ca7);"><i class="bi bi-palette-fill fs-2" style="color:#ff6b6b;"></i></div>
        <h1 class="display-5 fw-black" style="background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad0c4, #a1c4fd); -webkit-background-clip: text; background-clip: text; color: transparent;">chroma<span style="font-weight: 600;">/pipeline</span></h1>
      </div>
      <p class="text-purple-emphasis" style="font-size: 0.85rem;"><i class="bi bi-sparkles text-warning"></i> Vibrant student orchestration · animate your workflow</p>
    </div>
    <div class="d-flex gap-3 mt-2 mt-sm-0">
      <div class="dropdown">
        <button class="btn btn-glow-pink dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-people-fill me-1"></i> Move to BDM</button>
        <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-star-fill text-warning"></i> ✨ Zoe Rainbow (Lead)</a></li>
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-person-badge"></i> 💜 Ethan Iris (BDM)</a></li>
          <li><a class="dropdown-item rounded-3" href="#"><i class="bi bi-people"></i> 💖 Mia Sol (BDM East)</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-glow-pink dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-incognito"></i> Impersonate SSWO</button>
        <ul class="dropdown-menu shadow-sm border-0">
          <li><a class="dropdown-item" href="#">🌈 Luna Hart (SSWO)</a></li>
          <li><a class="dropdown-item" href="#">🌟 Nova Prime (SSWO Senior)</a></li>
        </ul>
      </div>
      <button class="btn btn-rainbow" id="addAnimatedStudent"><i class="bi bi-plus-circle-fill me-1"></i> Add Student</button>
    </div>
  </div>

  <!-- stats row with glowing colors -->
  <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="100">
    <div class="col-sm-6 col-xl-3"><div class="stat-card-chroma"><div class="d-flex justify-content-between"><div><span class="text-secondary small fw-bold">🎨 Pending Flow</span><h2 class="fw-black mt-1 mb-0" style="font-size: 2rem;" id="statTotal">0</h2></div><div class="rounded-4 p-3" style="background:#ffe0f0;"><i class="bi bi-hourglass-split fs-2" style="color:#ff6b6b;"></i></div></div><div class="mt-2"><span class="badge bg-success bg-opacity-15 text-success">✨ +6 new this week</span></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card-chroma"><div class="d-flex justify-content-between"><div><span class="text-secondary small fw-bold">⏱️ Avg SLA</span><h2 class="fw-black mt-1 mb-0">2.1d</h2></div><div class="rounded-4 p-3" style="background:#e0f7fa;"><i class="bi bi-timer fs-2" style="color:#4ecdc4;"></i></div></div><div class="mt-2 text-success"><i class="bi bi-arrow-down-short"></i> 28% faster</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card-chroma"><div class="d-flex justify-content-between"><div><span class="text-secondary small fw-bold">💰 Funding Pool</span><h2 class="fw-black mt-1 mb-0">$82k</h2></div><div class="rounded-4 p-3" style="background:#fff3cf;"><i class="bi bi-cash-coin fs-2" style="color:#ffe66d;"></i></div></div><div class="mt-2 small text-warning">CSGP / CSTA mix</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card-chroma"><div class="d-flex justify-content-between"><div><span class="text-secondary small fw-bold">⚡ Urgent flags</span><h2 class="fw-black mt-1 mb-0">4</h2></div><div class="rounded-4 p-3" style="background:#f3e8ff;"><i class="bi bi-exclamation-triangle-fill fs-2" style="color:#c77dff;"></i></div></div><div class="mt-2 small text-danger"><i class="bi bi-flag-fill"></i> DET/LLN action needed</div></div></div>
  </div>

  <!-- filter section vibrant -->
  <div class="glass-vibrant p-4 mb-4" data-aos="fade-up" data-aos-delay="150">
    <div class="row g-3 align-items-end">
      <div class="col-lg-5">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-brush-fill"></i> Hide Columns</label>
        <div class="d-flex flex-wrap gap-2">
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-id" checked><label class="form-check-label">ID</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-name" checked><label>Name</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-appdate" checked><label>App Date</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-notify" checked><label>Notify</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-funding" checked><label>Funding</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-location" checked><label>Location</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-actions" checked><label>Actions</label></div>
        </div>
      </div>
      <div class="col-lg-4">
        <label class="fw-bold small text-secondary mb-2"><i class="bi bi-search-heart-fill text-danger"></i> Rainbow Search</label>
        <div class="d-flex align-items-center bg-white rounded-5 px-3 py-2 border" style="box-shadow: 0 2px 12px rgba(0,0,0,0.05);">
          <i class="bi bi-search-heart text-pink-500 me-2"></i>
          <input type="text" id="searchGlow" class="form-control border-0 bg-transparent" placeholder="Name, ID, location, funding...">
        </div>
      </div>
      <div class="col-lg-3 text-lg-end d-flex gap-2 justify-content-lg-end">
        <button class="btn btn-outline-danger rounded-5 px-4" style="background:#fff0f3; border-color:#ffb3ba; color:#c7362b;" id="deleteRainbow"><i class="bi bi-trash3-fill"></i> Delete</button>
        <button class="btn btn-outline-secondary rounded-5 px-4 bg-white" id="resetVibrant"><i class="bi bi-arrow-repeat"></i> Reset</button>
      </div>
    </div>
  </div>

  <!-- main table - super colorful animated -->
  <div class="glass-vibrant p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
    <div class="table-responsive">
      <table class="table table-chroma mb-0" id="mainTable">
        <thead>
          <tr><th style="width: 45px;"><input class="form-check-input" type="checkbox" id="selectAllRainbow"></th>
            <th class="col-id">✨ ID</th><th class="col-name">🌈 Student</th><th class="col-appdate">📅 App Date</th>
            <th class="col-notify">🔔 Notify</th><th class="col-funding">💰 Funding</th><th class="col-location">📍 Location</th><th class="col-actions">⚡ Actions</th>
          </tr>
        </thead>
        <tbody id="tableRainbowBody"></tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center p-3 border-top bg-white bg-opacity-50">
      <div class="small fw-semibold"><i class="bi bi-magic text-info"></i> Click any badge → magical animation</div>
      <div><span id="rowCountGlow" class="fw-bold bg-gradient-to-r from-pink-100 to-purple-100 px-3 py-1 rounded-5">0 students</span></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 700, once: true });

  // colorful dataset
  const colorData = [
    { id: 682, name: "Ert O'BRIEN", appDate: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","HFR","SA","SOF","POI","IC","UCO"] },
    { id: 676, name: "Sanjay", appDate: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 675, name: "Vanith", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 674, name: "Vijiya Kumar", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 673, name: "Jaya SHREE", appDate: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 601, name: "Test PP", appDate: "2025-01-17", notify: "Daily", funding: "C3G", location: "Other", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 514, name: "IM TESTING", appDate: "2024-07-24", notify: "Daily", funding: "UC", location: "SALISBURY (Head Office)", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","IC","UCO"] },
    { id: 411, name: "dsfgdswftg", appDate: "2023-09-10", notify: "Daily", funding: "UC", location: "COLLOCATE", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 789, name: "Celeste Moon", appDate: "2026-02-14", notify: "Weekly", funding: "CSGP", location: "BRISBANE - West", actions: ["VAL","LLN","SP","HFR","POI"] },
    { id: 891, name: "Phoenix Ray", appDate: "2026-02-11", notify: "Daily", funding: "CSTA", location: "SUNNYBANK", actions: ["VAL","DET","SA","SOF","IC"] },
    { id: 923, name: "Lyra Vega", appDate: "2026-02-08", notify: "Daily", funding: "CSGP", location: "LOGAN", actions: ["VAL","DET","LLN","SP","UCO"] },
    { id: 512, name: "Orion Starling", appDate: "2025-12-20", notify: "Weekly", funding: "UC", location: "Other", actions: ["VAL","SA","SOF","POI"] },
    { id: 377, name: "Iris Bloom", appDate: "2026-01-30", notify: "Daily", funding: "CSGP", location: "NORTH LAKES", actions: ["VAL","DET","LLN","HFR"] },
    { id: 254, name: "Silas Knight", appDate: "2026-01-24", notify: "Monthly", funding: "CSTA", location: "SALISBURY", actions: ["SP","SA","POI","IC"] }
  ];

  let masterList = [...colorData];
  let currentFiltered = [...masterList];

  function getInitialsColor(name) {
    return name.split(' ').map(n=>n[0]).join('').substring(0,2).toUpperCase();
  }

  function renderActionChipsRainbow(actions) {
    let chipHtml = `<div class="d-flex flex-wrap gap-2">`;
    actions.slice(0,5).forEach(act => {
      chipHtml += `<span class="action-rainbow" data-action="${act}"><i class="bi bi-stars"></i> ${act}</span>`;
    });
    if(actions.length > 5) chipHtml += `<span class="action-rainbow">+${actions.length-5}</span>`;
    chipHtml += `</div>`;
    return chipHtml;
  }

  function renderTable() {
    const searchVal = document.getElementById('searchGlow').value.toLowerCase();
    currentFiltered = masterList.filter(s => s.name.toLowerCase().includes(searchVal) || s.id.toString().includes(searchVal) || s.location.toLowerCase().includes(searchVal) || s.funding.toLowerCase().includes(searchVal));
    document.getElementById('statTotal').innerText = currentFiltered.length;
    document.getElementById('rowCountGlow').innerHTML = `<i class="bi bi-emoji-sunglasses"></i> ${currentFiltered.length} colorful records`;

    const tbody = document.getElementById('tableRainbowBody');
    if(currentFiltered.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5"><i class="bi bi-emoji-dizzy fs-1"></i><br/>No prismatic matches</td></tr>`;
      return;
    }
    let rows = '';
    currentFiltered.forEach(std => {
      rows += `<tr data-student-id="${std.id}" class="animate-row">
        <td><input class="form-check-input studentCheckbox" type="checkbox" value="${std.id}"></td>
        <td class="col-id fw-bold">${std.id}</td>
        <td class="col-name"><div class="d-flex align-items-center"><div class="avatar-glow">${getInitialsColor(std.name)}</div>${escapeHtml(std.name)}</div></td>
        <td class="col-appdate">${std.appDate}</td>
        <td class="col-notify"><span class="badge rounded-pill ${std.notify === 'Weekly' ? 'bg-warning bg-opacity-25 text-warning-emphasis' : 'bg-info bg-opacity-25'} px-3 py-1">${std.notify}</span></td>
        <td class="col-funding"><span class="funding-badge-color" style="background:#f3e8ff; color:#6d28d9;">${std.funding}</span></td>
        <td class="col-location"><i class="bi bi-pin-map-fill me-1 text-pink-400"></i> ${escapeHtml(std.location)}</td>
        <td class="col-actions">${renderActionChipsRainbow(std.actions)}</td>
      </tr>`;
    });
    tbody.innerHTML = rows;

    document.querySelectorAll('.action-rainbow').forEach(chip => {
      chip.addEventListener('click', (e) => {
        e.stopPropagation();
        const act = chip.innerText.trim().replace(/\+.*/,'').trim();
        const row = chip.closest('tr');
        const sName = row.querySelector('.col-name')?.innerText.trim() || 'Student';
        showFloatyMessage(`🎉 ${sName} → action [${act}] triggered`, '#9b59b6');
        chip.style.transform = 'scale(1.1)';
        setTimeout(() => chip.style.transform = '', 200);
      });
    });
    attachCheckboxEventsGlow();
    updateColVisibility();
  }

  function showFloatyMessage(msg, colorHex) {
    let toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 start-50 translate-middle-x m-3 text-white px-5 py-2 rounded-5 shadow-lg d-flex gap-2 align-items-center';
    toast.style.background = colorHex;
    toast.style.zIndex = '9999';
    toast.style.animation = 'fadeSlideUp 0.3s ease';
    toast.innerHTML = `<i class="bi bi-emoji-sunglasses-fill"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2100);
  }

  function escapeHtml(str) { if(!str) return ''; return str.replace(/[&<>]/g, function(m){ if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }

  function attachCheckboxEventsGlow() {
    const selectAll = document.getElementById('selectAllRainbow');
    const allBox = document.querySelectorAll('.studentCheckbox');
    if(selectAll) selectAll.onclick = () => document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = selectAll.checked);
    document.querySelectorAll('.studentCheckbox').forEach(cb => cb.onchange = () => { if(selectAll){ const total = document.querySelectorAll('.studentCheckbox').length; const ch = document.querySelectorAll('.studentCheckbox:checked').length; selectAll.checked = total === ch; } });
  }

  function updateColVisibility() {
    document.querySelectorAll('.toggle-col').forEach(toggle => {
      let colClass = toggle.value;
      let isVisible = toggle.checked;
      document.querySelectorAll(`.${colClass}`).forEach(el => el.style.display = isVisible ? '' : 'none');
      document.querySelectorAll(`thead th.${colClass}`).forEach(th => th.style.display = isVisible ? '' : 'none');
    });
  }

  document.getElementById('deleteRainbow').addEventListener('click', () => {
    const selected = document.querySelectorAll('.studentCheckbox:checked');
    if(selected.length === 0) { showFloatyMessage('🌈 select some students first!', '#e67e22'); return; }
    const ids = Array.from(selected).map(cb => parseInt(cb.value));
    masterList = masterList.filter(s => !ids.includes(s.id));
    renderTable();
    document.getElementById('selectAllRainbow').checked = false;
    showFloatyMessage(`✨ ${ids.length} student(s) vanished with sparkles`, '#e84393');
  });

  document.getElementById('searchGlow').addEventListener('input', () => renderTable());
  document.getElementById('resetVibrant').addEventListener('click', () => {
    document.getElementById('searchGlow').value = '';
    document.querySelectorAll('.toggle-col').forEach(t => { if(!t.checked) t.checked = true; });
    updateColVisibility();
    renderTable();
    showFloatyMessage('🌀 portal reset to default radiance', '#3498db');
  });

  document.getElementById('addAnimatedStudent').addEventListener('click', () => {
    const newId = Math.floor(Math.random() * 9000) + 1000;
    const newStd = { id: newId, name: "🌈 Nova Chroma", appDate: new Date().toISOString().slice(0,10), notify: "Daily", funding: "CSGP", location: "Dream Campus", actions: ["VAL","LLN","SP","GLOW"] };
    masterList.unshift(newStd);
    renderTable();
    showFloatyMessage(`🌟 ${newStd.name} joined the rainbow pipeline`, '#f39c12');
  });

  document.querySelectorAll('.toggle-col').forEach(t => t.addEventListener('change', updateColVisibility));
  document.querySelectorAll('.dropdown-item').forEach(d => d.addEventListener('click', (e) => showFloatyMessage(`💜 ${e.target.innerText} assigned (demo mode)`, '#8e44ad')));
  renderTable();
</script>
</body>
</html>