<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • AetherForge</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Playfair Display', sans-serif; }

    .premium-bg {
      background: linear-gradient(135deg, #1a0033 0%, #0f172a 30%, #1e0a4d 70%, #2a1b5f 100%);
      background-size: 400% 400%;
      animation: premiumFlow 25s ease infinite;
    }

    @keyframes premiumFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255, 255, 255, 0.09);
      backdrop-filter: blur(40px);
      border: 1px solid rgba(255,255,255,0.18);
    }

    .table-row {
      transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
      transform: translateY(-12px);
      box-shadow: 0 35px 70px -20px rgba(139, 92, 246, 0.5);
      background: rgba(255,255,255,0.05);
    }

    .tag {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .tag:hover {
      transform: translateY(-4px) scale(1.1);
      box-shadow: 0 0 25px rgba(167, 139, 250, 0.6);
    }

    .stat-card {
      transition: all 0.5s cubic-bezier(0.4, 0.0, 0.2, 1);
    }
    .stat-card:hover {
      transform: translateY(-15px) scale(1.03);
    }

    .floating {
      animation: float 6s ease-in-out infinite;
    }
  </style>
</head>
<body class="premium-bg text-white min-h-screen overflow-hidden">

  <div class="flex h-screen relative">
    <!-- Elegant Sidebar -->
    <div class="w-80 glass border-r border-white/10 flex flex-col z-20">
      <div class="p-10 border-b border-white/10">
        <h1 class="logo-font text-5xl font-bold tracking-tight bg-gradient-to-r from-violet-300 via-fuchsia-300 to-cyan-300 bg-clip-text text-transparent">
          AetherForge
        </h1>
        <p class="text-violet-300 text-sm mt-1">Student Success Platform</p>
      </div>
      
      <div class="flex-1 p-6 space-y-2">
        <a href="#" class="flex items-center gap-4 px-6 py-6 rounded-3xl bg-white/10 text-white font-semibold text-lg">
          <i class="fa-solid fa-users"></i>
          Pending Students
        </a>
        <a href="#" class="flex items-center gap-4 px-6 py-6 rounded-3xl hover:bg-white/5 text-white/70 font-medium text-lg transition-all">Approved Applications</a>
        <a href="#" class="flex items-center gap-4 px-6 py-6 rounded-3xl hover:bg-white/5 text-white/70 font-medium text-lg transition-all">Analytics & Insights</a>
      </div>
      
      <div class="p-8 border-t border-white/10">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-gradient-to-br from-violet-400 to-fuchsia-500 rounded-2xl flex items-center justify-center text-2xl font-bold floating">VK</div>
          <div>
            <p class="font-semibold">Venkatesh K</p>
            <p class="text-xs text-violet-300">Administrator • Coimbatore</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <!-- Top Header -->
      <header class="h-20 glass border-b border-white/10 px-12 flex items-center justify-between z-30">
        <div class="flex items-center gap-6">
          <h2 class="text-4xl font-semibold tracking-tight">Pending Students</h2>
          <div class="px-6 py-2 bg-emerald-500/10 border border-emerald-400/30 rounded-3xl text-emerald-300 text-sm font-medium flex items-center gap-2">
            <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
            157 Active
          </div>
        </div>

        <div class="flex items-center gap-6">
          <div class="relative w-96">
            <input id="search" type="text" 
                   class="w-full bg-white/10 border border-white/20 focus:border-violet-400 rounded-3xl py-4 px-6 pl-14 text-lg outline-none transition-all"
                   placeholder="Search students...">
            <i class="fa-solid fa-magnifying-glass absolute left-6 top-4.5 text-violet-300"></i>
          </div>
          
          <button onclick="launchConfetti()" class="text-3xl hover:scale-110 transition-transform">✨</button>
          <div onclick="toggleTheme()" class="w-12 h-12 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-3xl flex items-center justify-center cursor-pointer shadow-xl">🌟</div>
        </div>
      </header>

      <!-- Professional Stats -->
      <div class="grid grid-cols-4 gap-6 px-12 pt-8">
        <div class="stat-card glass rounded-3xl p-8">
          <div class="text-violet-300 text-sm font-medium">High Priority</div>
          <div class="text-6xl font-semibold mt-4">47</div>
          <div class="text-emerald-400 text-sm mt-2">↑ 18 this week</div>
        </div>
        <div class="stat-card glass rounded-3xl p-8">
          <div class="text-amber-300 text-sm font-medium">Daily Notify</div>
          <div class="text-6xl font-semibold mt-4">89</div>
        </div>
        <div class="stat-card glass rounded-3xl p-8">
          <div class="text-cyan-300 text-sm font-medium">Avg. Response</div>
          <div class="text-6xl font-semibold mt-4">2.1 <span class="text-base font-normal">days</span></div>
        </div>
        <div class="stat-card glass rounded-3xl p-8 bg-gradient-to-br from-violet-600/30 to-fuchsia-600/30">
          <div class="flex justify-between">
            <div>
              <div class="text-sm font-medium">Conversion Rate</div>
              <div class="text-6xl font-semibold mt-4">79%</div>
            </div>
            <div class="text-6xl">📈</div>
          </div>
        </div>
      </div>

      <!-- Main Table -->
      <div class="flex-1 p-12 overflow-auto">
        <div class="glass rounded-3xl overflow-hidden shadow-2xl">
          <!-- Toolbar -->
          <div class="px-12 py-8 border-b border-white/10 flex items-center justify-between">
            <div class="flex items-center gap-6">
              <select class="bg-white/10 border border-white/20 rounded-3xl px-8 py-5 focus:outline-none focus:border-violet-400 text-lg">
                <option>Bulk Assign to BDM...</option>
              </select>
              <button onclick="impersonateSSWO()" 
                      class="px-10 py-5 bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-3xl font-semibold flex items-center gap-3 hover:shadow-2xl transition-all">
                <i class="fa-solid fa-user-secret"></i>
                Impersonate SSWO
              </button>
            </div>
            
            <div class="flex gap-4">
              <button onclick="addNewStudent()" 
                      class="px-10 py-5 bg-white text-black rounded-3xl font-semibold flex items-center gap-3 hover:bg-amber-300 transition-all">
                <i class="fa-solid fa-plus"></i> Add New
              </button>
              <button onclick="deleteSelected()" 
                      class="px-10 py-5 bg-red-500/90 hover:bg-red-600 rounded-3xl font-semibold flex items-center gap-3 transition-all">
                <i class="fa-solid fa-trash"></i> Delete
              </button>
            </div>
          </div>

          <!-- Table -->
          <table class="w-full">
            <thead>
              <tr class="border-b border-white/10">
                <th class="w-16 p-8"><input type="checkbox" class="w-6 h-6 accent-violet-400"></th>
                <th class="text-left p-8 font-medium text-white/70">ID</th>
                <th class="text-left p-8 font-medium text-white/70">Student Name</th>
                <th class="text-left p-8 font-medium text-white/70">Application Date</th>
                <th class="text-left p-8 font-medium text-white/70">Notify</th>
                <th class="text-left p-8 font-medium text-white/70">Funding</th>
                <th class="text-left p-8 font-medium text-white/70">Location</th>
                <th class="text-right p-8 pr-12 font-medium text-white/70">Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-white/10"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    const students = [
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" }
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';

      students.forEach((student, index) => {
        const row = document.createElement('tr');
        row.className = `table-row`;
        
        row.innerHTML = `
          <td class="p-8"><input type="checkbox" class="w-6 h-6 accent-violet-400"></td>
          <td class="font-mono text-xl">${student.id}</td>
          <td class="font-semibold text-2xl">${student.name}</td>
          <td class="text-white/70">${student.date}</td>
          <td>
            <span class="px-8 py-3 rounded-3xl text-sm font-semibold ${student.notify === 'Daily' ? 'bg-amber-400 text-black' : 'bg-sky-400 text-black'}">
              ${student.notify}
            </span>
          </td>
          <td>
            <span class="px-8 py-3 bg-gradient-to-r from-violet-400 to-fuchsia-400 rounded-3xl text-sm font-semibold">${student.funding}</span>
          </td>
          <td class="text-white/70">${student.location}</td>
          <td class="text-right pr-12">
            <div class="flex gap-3 justify-end">
              <span onclick="handleTag(this)" class="tag cursor-pointer px-6 py-3 bg-white/10 rounded-3xl text-sm font-medium">VAL</span>
              <span onclick="handleTag(this)" class="tag cursor-pointer px-6 py-3 bg-white/10 rounded-3xl text-sm font-medium">DET</span>
              <span onclick="handleTag(this)" class="tag cursor-pointer px-6 py-3 bg-emerald-400 text-black rounded-3xl text-sm font-medium">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function handleTag(el) {
      el.style.backgroundColor = '#a5b4fc';
      el.style.color = '#1e1b4b';
      setTimeout(() => {
        el.style.backgroundColor = '';
        el.style.color = '';
      }, 800);
    }

    function launchConfetti() {
      confetti({ particleCount: 250, spread: 80, origin: { y: 0.6 } });
    }

    function addNewStudent() {
      launchConfetti();
      alert("New Student form opened with elegant animation");
    }

    function deleteSelected() {
      if (confirm("Delete selected students?")) {
        alert("Selected students moved to archive");
      }
    }

    function impersonateSSWO() {
      launchConfetti();
      alert("SSWO Impersonation Mode Activated");
    }

    function toggleTheme() {
      launchConfetti();
      alert("Theme toggled (Professional dark mode active)");
    }

    window.onload = () => {
      renderTable();
    };
  </script>
</body>
</html>