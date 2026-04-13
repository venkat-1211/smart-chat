<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>🌈 PRISM FLOW | Hyper-Animated Student Pipeline ✨</title>
  <!-- Google Fonts: Space Grotesk (futuristic) -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome + Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- GSAP for silky animations -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Space Grotesk', sans-serif;
      background: radial-gradient(ellipse at 20% 30%, #0a0f2a, #030617);
      min-height: 100vh;
      overflow-x: auto;
      position: relative;
    }

    /* animated particle canvas style overlay */
    .particle-field {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
      background: repeating-radial-gradient(circle at 20% 30%, rgba(255,255,255,0.03) 0px, rgba(255,255,255,0.03) 2px, transparent 2px, transparent 8px);
    }

    /* floating neon orbs */
    .orb-1, .orb-2, .orb-3 {
      position: fixed;
      border-radius: 50%;
      filter: blur(70px);
      opacity: 0.5;
      pointer-events: none;
      z-index: 0;
      animation: floatOrb 18s infinite alternate ease-in-out;
    }
    .orb-1 { width: 60vw; height: 60vw; background: radial-gradient(circle, #ff6ec7, #ff3b6f); top: -20%; left: -20%; }
    .orb-2 { width: 50vw; height: 50vw; background: radial-gradient(circle, #3b82f6, #a855f7); bottom: -20%; right: -15%; animation-duration: 22s; }
    .orb-3 { width: 40vw; height: 40vw; background: radial-gradient(circle, #fbbf24, #f97316); top: 40%; left: 60%; animation-duration: 25s; opacity: 0.3; }

    @keyframes floatOrb {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(5%, 8%) scale(1.1); }
    }

    .dashboard-universe {
      max-width: 1600px;
      margin: 0 auto;
      padding: 1.8rem 2rem;
      position: relative;
      z-index: 10;
    }

    /* hyperglass with neon border */
    .hyperglass {
      background: rgba(10, 20, 40, 0.65);
      backdrop-filter: blur(12px);
      border-radius: 2.5rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 25px 40px -12px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.05);
      transition: all 0.3s;
    }

    .hyperglass:hover {
      border-color: rgba(255, 182, 255, 0.4);
      box-shadow: 0 30px 55px -14px rgba(0, 0, 0, 0.5);
    }

    /* gradient animated buttons */
    .btn-neon {
      background: linear-gradient(105deg, #ff2d75, #ff8c42, #f9c80e);
      background-size: 200% 200%;
      border: none;
      color: white;
      font-weight: 700;
      border-radius: 60px;
      padding: 0.7rem 1.8rem;
      animation: gradientWave 3s ease infinite;
      transition: transform 0.2s;
    }
    @keyframes gradientWave { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
    .btn-neon:hover { transform: scale(1.03) translateY(-2px); box-shadow: 0 0 20px rgba(255,45,117,0.6); }

    .btn-aurora {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 60px;
      padding: 0.5rem 1.4rem;
      font-weight: 600;
      color: white;
      transition: 0.2s;
    }
    .btn-aurora:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); }

    /* stat cards - glassmorphic vibrant */
    .stat-prism {
      background: rgba(20, 30, 55, 0.6);
      backdrop-filter: blur(12px);
      border-radius: 1.8rem;
      padding: 1.3rem;
      border: 1px solid rgba(255,255,255,0.15);
      transition: all 0.3s;
      animation: cardGlowPulse 4s infinite alternate;
    }
    @keyframes cardGlowPulse {
      0% { box-shadow: 0 0 5px rgba(255,110,199,0.2); border-color: rgba(255,255,255,0.1);}
      100% { box-shadow: 0 0 20px rgba(59,130,246,0.4); border-color: rgba(168,85,247,0.5);}
    }
    .stat-prism:hover { transform: translateY(-6px); }

    /* table with holographic effect */
    .table-holo {
      border-collapse: separate;
      border-spacing: 0 12px;
    }
    .table-holo thead th {
      background: transparent;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 2px;
      color: #b9c7ff;
      text-transform: uppercase;
      border: none;
    }
    .table-holo tbody tr {
      background: rgba(15, 25, 45, 0.7);
      backdrop-filter: blur(4px);
      border-radius: 1.5rem;
      transition: all 0.25s;
      animation: rowGlowIn 0.4s ease backwards;
    }
    @keyframes rowGlowIn {
      from { opacity: 0; transform: translateX(-8px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .table-holo tbody tr:hover {
      background: rgba(35, 50, 85, 0.85);
      transform: scale(1.008);
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    .table-holo td {
      padding: 1rem 1rem;
      border: none;
      color: #f0f3ff;
      font-weight: 500;
    }

    /* action chips - neon vibrant */
    .chip-neon {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 100, 200, 0.2));
      backdrop-filter: blur(4px);
      padding: 0.3rem 1rem;
      border-radius: 40px;
      font-size: 0.7rem;
      font-weight: 700;
      color: #ffe6f0;
      cursor: pointer;
      transition: all 0.2s;
      border: 1px solid rgba(255,255,200,0.2);
    }
    .chip-neon:hover {
      background: #ff5f9e;
      color: white;
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 0 18px #ff5f9e;
      border-color: #fff0f5;
    }

    .avatar-crystal {
      width: 42px;
      height: 42px;
      background: linear-gradient(145deg, #ff9a5f, #ff4d6d);
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      margin-right: 12px;
      box-shadow: 0 4px 15px rgba(255,77,109,0.4);
    }

    .funding-neon {
      background: rgba(0, 255, 255, 0.15);
      padding: 0.2rem 1rem;
      border-radius: 50px;
      font-weight: 600;
      border: 1px solid cyan;
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: #0a0f2a; }
    ::-webkit-scrollbar-thumb { background: #ff6ec7; border-radius: 10px; }
  </style>
</head>
<body>
<div class="particle-field"></div>
<div class="orb-1"></div><div class="orb-2"></div><div class="orb-3"></div>

<div class="dashboard-universe">
  <!-- header with kinetic text -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-5" id="heroHeader">
    <div>
      <div class="d-flex align-items-center gap-3 mb-2">
        <div class="rounded-4 p-2" style="background: linear-gradient(145deg, #ff7eb3, #ff758c);"><i class="bi bi-gem fs-2" style="color:white;"></i></div>
        <h1 class="display-4 fw-bold" style="background: linear-gradient(135deg, #FFD6FF, #E7C6FF, #C8B6FF, #B8C0FF); -webkit-background-clip: text; background-clip: text; color: transparent;">PRISM<span style="font-weight: 500;">/STUDIO</span></h1>
      </div>
      <p class="text-light opacity-75"><i class="bi bi-magic-wand-fill text-warning"></i> Hyperdimensional student orchestration • realtime prismatic flow</p>
    </div>
    <div class="d-flex gap-3 mt-2 mt-sm-0">
      <div class="dropdown"><button class="btn btn-aurora dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-stars"></i> Move to BDM</button>
        <ul class="dropdown-menu dropdown-menu-dark bg-dark border-0 rounded-4"><li><a class="dropdown-item" href="#">✨ Nova Flux (Lead)</a></li><li><a class="dropdown-item" href="#">💜 Iris Zenith</a></li></ul>
      </div>
      <div class="dropdown"><button class="btn btn-aurora dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-incognito"></i> Impersonate SSWO</button>
        <ul class="dropdown-menu dropdown-menu-dark"><li><a class="dropdown-item" href="#">🌀 Luna Prism</a></li><li><a class="dropdown-item" href="#">⚡ Stellar Ray</a></li></ul>
      </div>
      <button class="btn btn-neon" id="addSuperStudent"><i class="bi bi-plus-circle-fill me-1"></i> Add Prism Student</button>
    </div>
  </div>

  <!-- KPI CARDS animated -->
  <div class="row g-4 mb-5">
    <div class="col-md-6 col-xl-3"><div class="stat-prism"><div class="d-flex justify-content-between"><div><span class="text-light-emphasis small fw-bold">🌀 PENDING FLOW</span><h2 class="fw-bold text-white mt-1" id="kpiTotal">0</h2></div><div class="rounded-4 p-2 bg-white bg-opacity-10"><i class="bi bi-hourglass-split fs-2 text-info"></i></div></div><div class="mt-2"><span class="badge bg-success bg-opacity-25 text-success">✨ +8 this week</span></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="stat-prism"><div class="d-flex justify-content-between"><div><span class="text-light-emphasis small fw-bold">⚡ AVG VELOCITY</span><h2 class="fw-bold text-white">1.9d</h2></div><div><i class="bi bi-lightning-charge-fill fs-2 text-warning"></i></div></div><div class="mt-2 text-success small"><i class="bi bi-arrow-up-short"></i> 32% faster</div></div></div>
    <div class="col-md-6 col-xl-3"><div class="stat-prism"><div class="d-flex justify-content-between"><div><span class="text-light-emphasis small fw-bold">💰 FUNDING ARC</span><h2 class="fw-bold text-white">$94.2k</h2></div><div><i class="bi bi-cash-coin fs-2 text-warning"></i></div></div><div class="mt-2 small text-cyan">CSGP • CSTA mix</div></div></div>
    <div class="col-md-6 col-xl-3"><div class="stat-prism"><div class="d-flex justify-content-between"><div><span class="text-light-emphasis small fw-bold">🌋 URGENT FLAGS</span><h2 class="fw-bold text-white">3</h2></div><div><i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i></div></div><div class="mt-2 small text-danger">DET/LLN critical</div></div></div>
  </div>

  <!-- filter zone futuristic -->
  <div class="hyperglass p-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-lg-5"><label class="fw-bold small text-light mb-2"><i class="bi bi-eye-slash-fill"></i> HIDE DIMENSIONS</label>
        <div class="d-flex flex-wrap gap-3">
          <div class="form-check"><input class="form-check-input toggle-col bg-dark" type="checkbox" value="col-id" checked><label class="form-check-label text-light">ID</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-name" checked><label class="text-light">Name</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-date" checked><label class="text-light">App Date</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-notify" checked><label class="text-light">Notify</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-fund" checked><label class="text-light">Funding</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-loc" checked><label class="text-light">Location</label></div>
          <div class="form-check"><input class="form-check-input toggle-col" type="checkbox" value="col-act" checked><label class="text-light">Actions</label></div>
        </div>
      </div>
      <div class="col-lg-4"><label class="fw-bold small text-light mb-2"><i class="bi bi-search-heart-fill text-pink"></i> NEON SEARCH</label>
        <div class="d-flex align-items-center bg-black bg-opacity-50 rounded-5 px-3 py-2 border border-white border-opacity-10"><i class="bi bi-search text-info me-2"></i><input type="text" id="neonSearch" class="form-control bg-transparent border-0 text-white" placeholder="Quantum search..."></div>
      </div>
      <div class="col-lg-3 text-lg-end d-flex gap-2"><button class="btn btn-outline-info rounded-5" id="deleteNeon"><i class="bi bi-trash3-fill"></i> Delete</button><button class="btn btn-outline-light rounded-5" id="resetNeon"><i class="bi bi-arrow-repeat"></i> Reset</button></div>
    </div>
  </div>

  <!-- main table holographic -->
  <div class="hyperglass p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table table-holo mb-0" id="prismTable">
        <thead><tr><th style="width:40px"><input class="form-check-input" type="checkbox" id="selectAllNeon"></th><th class="col-id">ID</th><th class="col-name">STUDENT</th><th class="col-date">APPLICATION DATE</th><th class="col-notify">NOTIFY</th><th class="col-fund">FUNDING</th><th class="col-loc">LOCATION</th><th class="col-act">⚡ ACTION RUNES</th></tr></thead>
        <tbody id="tableNeonBody"></tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between p-3 border-top border-white border-opacity-10"><div><i class="bi bi-radioactive text-warning"></i> <span class="text-light small">Click action badges → prismatic burst</span></div><div><span id="rowCounterNeon" class="badge bg-white bg-opacity-20 text-light px-3 py-2 rounded-5">0 entities</span></div></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // prismatic dataset (vivid)
  const prismData = [
    { id: 682, name: "Ert O'BRIEN", appDate: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","HFR","SA","SOF","POI","IC","UCO"] },
    { id: 676, name: "Sanjay", appDate: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 675, name: "Vanith", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 674, name: "Vijiya Kumar", appDate: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 673, name: "Jaya SHREE", appDate: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 601, name: "Test PP", appDate: "2025-01-17", notify: "Daily", funding: "C3G", location: "Other", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 514, name: "IM TESTING", appDate: "2024-07-24", notify: "Daily", funding: "UC", location: "SALISBURY", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","IC","UCO"] },
    { id: 411, name: "dsfgdswftg", appDate: "2023-09-10", notify: "Daily", funding: "UC", location: "COLLOCATE", actions: ["VAL","DET","LLN","SP","SA","SOF","POI","I2","UCO"] },
    { id: 777, name: "Astra Lumina", appDate: "2026-02-15", notify: "Weekly", funding: "CSGP", location: "BRISBANE NEBULA", actions: ["VAL","LLN","SP","HFR","POI"] },
    { id: 888, name: "Vega Starlight", appDate: "2026-02-12", notify: "Daily", funding: "CSTA", location: "SUNNYBANK", actions: ["VAL","DET","SA","SOF","IC"] },
    { id: 999, name: "Lyra Solis", appDate: "2026-02-09", notify: "Daily", funding: "CSGP", location: "LOGAN", actions: ["VAL","DET","LLN","SP","UCO"] },
    { id: 321, name: "Orion Pax", appDate: "2025-12-22", notify: "Weekly", funding: "UC", location: "Other", actions: ["VAL","SA","SOF","POI"] },
    { id: 567, name: "Selene Dream", appDate: "2026-02-01", notify: "Daily", funding: "CSGP", location: "NORTH LAKES", actions: ["VAL","DET","LLN","HFR"] },
    { id: 890, name: "Kai Zenith", appDate: "2026-01-26", notify: "Monthly", funding: "CSTA", location: "SALISBURY", actions: ["SP","SA","POI","IC"] }
  ];
  let masterList = [...prismData];
  let filtered = [...masterList];

  function getInitials(name) { return name.split(' ').map(n=>n[0]).join('').substring(0,2).toUpperCase(); }
  function renderChips(actions) {
    let h = `<div class="d-flex flex-wrap gap-2">`;
    actions.slice(0,5).forEach(a => { h += `<span class="chip-neon" data-act="${a}"><i class="bi bi-flower2"></i> ${a}</span>`; });
    if(actions.length>5) h+= `<span class="chip-neon">+${actions.length-5}</span>`;
    h+=`</div>`; return h;
  }

  function renderTable() {
    const searchTerm = document.getElementById('neonSearch').value.toLowerCase();
    filtered = masterList.filter(s => s.name.toLowerCase().includes(searchTerm) || s.id.toString().includes(searchTerm) || s.location.toLowerCase().includes(searchTerm) || s.funding.toLowerCase().includes(searchTerm));
    document.getElementById('kpiTotal').innerText = filtered.length;
    document.getElementById('rowCounterNeon').innerHTML = `<i class="bi bi-gem"></i> ${filtered.length} prismatic records`;
    const tbody = document.getElementById('tableNeonBody');
    if(filtered.length === 0) { tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-light">🌀 No dimensional matches</td></tr>`; return; }
    let rows = '';
    filtered.forEach(std => {
      rows += `<tr data-id="${std.id}">
        <td><input class="form-check-input studentCheck" type="checkbox" value="${std.id}"></td>
        <td class="col-id fw-bold text-info">${std.id}</td>
        <td class="col-name"><div class="d-flex align-items-center"><div class="avatar-crystal">${getInitials(std.name)}</div>${escapeHtml(std.name)}</div></td>
        <td class="col-date">${std.appDate}</td>
        <td class="col-notify"><span class="badge rounded-pill bg-gradient-to-r from-cyan-500 to-purple-500 px-3">${std.notify}</span></td>
        <td class="col-fund"><span class="funding-neon">${std.funding}</span></td>
        <td class="col-loc"><i class="bi bi-geo-alt-fill me-1 text-pink-400"></i> ${escapeHtml(std.location)}</td>
        <td class="col-act">${renderChips(std.actions)}</td>
      </tr>`;
    });
    tbody.innerHTML = rows;
    attachChipEvents();
    attachCheckboxEvents();
    updateColumnVisibility();
    gsap.fromTo('.table-holo tbody tr', { opacity: 0, y: 10 }, { opacity: 1, y: 0, stagger: 0.03, duration: 0.4 });
  }

  function attachChipEvents() {
    document.querySelectorAll('.chip-neon').forEach(chip => {
      chip.addEventListener('click', (e) => {
        e.stopPropagation();
        const act = chip.innerText.trim().replace(/\+.*/,'').trim();
        const row = chip.closest('tr');
        const sName = row.querySelector('.col-name')?.innerText.trim() || 'Entity';
        showPrismToast(`✨ ${sName} • action [${act}] triggered hyperflow`, '#ff2d75');
        chip.style.transform = 'scale(1.2)';
        setTimeout(() => chip.style.transform = '', 200);
      });
    });
  }

  function showPrismToast(msg, color) {
    let t = document.createElement('div');
    t.className = 'position-fixed bottom-0 end-0 m-3 text-white px-4 py-2 rounded-4 shadow-lg d-flex align-items-center gap-2';
    t.style.background = color;
    t.style.zIndex = 9999;
    t.style.borderLeft = '5px solid gold';
    t.innerHTML = `<i class="bi bi-stars"></i> ${msg}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2000);
  }

  function attachCheckboxEvents() {
    const selectAll = document.getElementById('selectAllNeon');
    if(selectAll) selectAll.onclick = () => document.querySelectorAll('.studentCheck').forEach(cb => cb.checked = selectAll.checked);
    document.querySelectorAll('.studentCheck').forEach(cb => cb.onchange = () => { if(selectAll){ let total = document.querySelectorAll('.studentCheck').length; let checked = document.querySelectorAll('.studentCheck:checked').length; selectAll.checked = total === checked; } });
  }

  function updateColumnVisibility() {
    document.querySelectorAll('.toggle-col').forEach(t => {
      let col = t.value;
      let visible = t.checked;
      document.querySelectorAll(`.${col}`).forEach(el => el.style.display = visible ? '' : 'none');
      document.querySelectorAll(`thead th.${col}`).forEach(th => th.style.display = visible ? '' : 'none');
    });
  }

  function escapeHtml(str) { if(!str) return ''; return str.replace(/[&<>]/g, function(m){ if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }

  document.getElementById('deleteNeon').addEventListener('click', () => {
    let selected = document.querySelectorAll('.studentCheck:checked');
    if(selected.length === 0) { showPrismToast('🌀 select shimmering students first', '#f97316'); return; }
    let ids = Array.from(selected).map(cb => parseInt(cb.value));
    masterList = masterList.filter(s => !ids.includes(s.id));
    renderTable();
    document.getElementById('selectAllNeon').checked = false;
    showPrismToast(`💥 ${ids.length} entity(s) dissolved into stardust`, '#ff3b6f');
  });

  document.getElementById('neonSearch').addEventListener('input', () => renderTable());
  document.getElementById('resetNeon').addEventListener('click', () => {
    document.getElementById('neonSearch').value = '';
    document.querySelectorAll('.toggle-col').forEach(t => { if(!t.checked) t.checked = true; });
    updateColumnVisibility();
    renderTable();
    showPrismToast('🌀 Dimension reset complete', '#3b82f6');
  });

  document.getElementById('addSuperStudent').addEventListener('click', () => {
    const newId = Math.floor(Math.random() * 8000) + 2000;
    const newStd = { id: newId, name: "✨ Prism Entity", appDate: new Date().toISOString().slice(0,10), notify: "Daily", funding: "CSGP", location: "Aether Campus", actions: ["VAL","LLN","SP","GLOW","PRISM"] };
    masterList.unshift(newStd);
    renderTable();
    showPrismToast(`🌟 ${newStd.name} materialized in pipeline`, '#8b5cf6');
    gsap.fromTo('#addSuperStudent', { scale: 0.9 }, { scale: 1, duration: 0.2, yoyo: true, repeat: 1 });
  });

  document.querySelectorAll('.toggle-col').forEach(t => t.addEventListener('change', updateColumnVisibility));
  document.querySelectorAll('.dropdown-item').forEach(d => d.addEventListener('click', (e) => showPrismToast(`✨ ${e.target.innerText} assigned (astral demo)`, '#a855f7')));
  renderTable();
</script>
</body>
</html>