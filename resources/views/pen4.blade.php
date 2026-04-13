<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • VIVIDFLOW</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
    
    body {
      font-family: 'Inter', sans-serif;
    }
    .logo-font {
      font-family: 'Playfair Display', sans-serif;
    }

    .hero-bg {
      background: linear-gradient(135deg, #ff00cc, #00ffcc, #cc00ff, #ffff00, #00ffff);
      background-size: 500% 500%;
      animation: rainbowShift 12s ease infinite;
    }

    @keyframes rainbowShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(30px);
      border: 1px solid rgba(255,255,255,0.15);
    }

    .table-row {
      transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }
    .table-row:hover {
      transform: scale(1.03) translateY(-12px) rotate(1deg);
      box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.5);
    }

    .neon-tag {
      position: relative;
      transition: all 0.4s ease;
    }
    .neon-tag:hover {
      transform: scale(1.25) rotate(8deg);
      box-shadow: 0 0 25px #fff, 0 0 40px #ff00ff;
    }

    .floating-particle {
      position: absolute;
      width: 6px;
      height: 6px;
      background: #fff;
      border-radius: 50%;
      animation: particleFloat 8s linear infinite;
      opacity: 0.6;
    }

    @keyframes particleFloat {
      0% { transform: translateY(0) scale(1); opacity: 0.8; }
      100% { transform: translateY(-800px) scale(0); opacity: 0; }
    }

    .stat-card {
      transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .stat-card:hover {
      transform: translateY(-20px) scale(1.05);
    }
  </style>
</head>
<body class="bg-black text-white overflow-hidden">

  <div class="flex h-screen relative">
    <!-- Dynamic Background Particles -->
    <div id="particles" class="absolute inset-0 pointer-events-none overflow-hidden z-0"></div>

    <!-- Sidebar -->
    <div class="w-80 hero-bg relative z-10 flex flex-col shadow-2xl">
      <div class="p-10">
        <h1 class="logo-font text-6xl font-bold tracking-tighter text-white drop-shadow-2xl">VIVID<span class="text-yellow-300">FLOW</span></h1>
      </div>
      
      <div class="flex-1 px-6 space-y-3">
        <a href="#" class="block px-8 py-6 rounded-3xl bg-white/20 text-white font-semibold flex items-center gap-4 shadow-xl">
          <i class="fa-solid fa-fire-flame-curved text-2xl"></i>
          Pending Students
        </a>
        <a href="#" class="block px-8 py-6 rounded-3xl hover:bg-white/10 transition-all flex items-center gap-4 text-white/70">Approved Applications</a>
        <a href="#" class="block px-8 py-6 rounded-3xl hover:bg-white/10 transition-all flex items-center gap-4 text-white/70">Analytics Dashboard</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col relative z-10">
      <!-- Header -->
      <header class="h-24 glass flex items-center justify-between px-12 border-b border-white/10">
        <div>
          <h2 class="text-4xl font-bold tracking-tighter">Pending Students</h2>
          <p class="text-emerald-400 text-sm mt-1 flex items-center gap-2">
            <span class="animate-pulse">●</span> 142 applications live right now
          </p>
        </div>

        <div class="flex items-center gap-8">
          <div class="relative w-96">
            <input id="search" type="text" 
                   class="w-full bg-white/10 border border-white/30 focus:border-white rounded-3xl py-6 px-8 pl-16 text-lg outline-none placeholder:text-white/40"
                   placeholder="Search by name, ID or campus...">
            <i class="fa-solid fa-magnifying-glass absolute left-7 top-7 text-2xl"></i>
          </div>

          <button onclick="triggerConfetti()" class="text-4xl hover:scale-125 transition-transform">🎉</button>
          <div onclick="toggleTheme()" class="w-14 h-14 bg-gradient-to-br from-pink-500 via-purple-500 to-cyan-500 rounded-3xl flex items-center justify-center text-3xl cursor-pointer shadow-2xl">🌈</div>
        </div>
      </header>

      <!-- Super Colorful Stats -->
      <div class="grid grid-cols-5 gap-6 px-12 pt-8">
        <div class="stat-card bg-gradient-to-br from-pink-500 to-purple-600 rounded-3xl p-8 text-white shadow-2xl">
          <p class="text-lg opacity-80">High Priority</p>
          <p class="text-7xl font-bold mt-6">48</p>
        </div>
        <div class="stat-card bg-gradient-to-br from-amber-400 to-red-500 rounded-3xl p-8 text-white shadow-2xl">
          <p class="text-lg opacity-80">Daily Notify</p>
          <p class="text-7xl font-bold mt-6">96</p>
        </div>
        <div class="stat-card bg-gradient-to-br from-cyan-400 to-blue-600 rounded-3xl p-8 text-white shadow-2xl">
          <p class="text-lg opacity-80">This Week</p>
          <p class="text-7xl font-bold mt-6">134</p>
        </div>
        <div class="stat-card bg-gradient-to-br from-emerald-400 to-teal-500 rounded-3xl p-8 text-white shadow-2xl col-span-2 flex items-center justify-between">
          <div>
            <p class="text-lg opacity-80">Success Rate</p>
            <p class="text-7xl font-bold mt-6">81%</p>
          </div>
          <div class="text-8xl opacity-80">✨</div>
        </div>
      </div>

      <!-- Main Table -->
      <div class="flex-1 p-12 overflow-auto">
        <div class="glass rounded-3xl overflow-hidden shadow-inner">
          <div class="p-8 flex justify-between items-center border-b border-white/10">
            <select class="bg-transparent border border-white/30 rounded-3xl px-10 py-5 text-lg focus:outline-none">
              <option>Bulk Assign to BDM →</option>
            </select>
            <button onclick="impersonateSSWO()" 
                    class="px-10 py-5 bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-3xl font-bold text-lg flex items-center gap-4 hover:scale-110 active:scale-95 transition-all">
              <i class="fa-solid fa-mask"></i> Impersonate SSWO
            </button>
            <div class="flex gap-4">
              <button onclick="addNewStudent()" 
                      class="px-10 py-5 bg-white text-black rounded-3xl font-bold text-lg flex items-center gap-3 hover:bg-yellow-300 transition-all">
                <i class="fa-solid fa-plus"></i> Add Student
              </button>
              <button onclick="deleteSelected()" 
                      class="px-10 py-5 bg-red-600 rounded-3xl font-bold text-lg flex items-center gap-3 hover:bg-red-700 transition-all">
                <i class="fa-solid fa-trash"></i> Delete
              </button>
            </div>
          </div>

          <table class="w-full">
            <thead>
              <tr class="border-b border-white/10">
                <th class="w-20 p-8"><input type="checkbox" class="w-7 h-7 accent-pink-500"></th>
                <th class="text-left p-8 text-white/70">ID</th>
                <th class="text-left p-8 text-white/70">Student Name</th>
                <th class="text-left p-8 text-white/70">Applied</th>
                <th class="text-left p-8 text-white/70">Notify</th>
                <th class="text-left p-8 text-white/70">Funding</th>
                <th class="text-left p-8 text-white/70">Campus</th>
                <th class="text-right p-8 pr-12 text-white/70">Quick Tags</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-white/10"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  <script>
    // Create floating colorful particles
    function createParticles() {
      const container = document.getElementById('particles');
      for (let i = 0; i < 80; i++) {
        const particle = document.createElement('div');
        particle.className = 'floating-particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDuration = (Math.random() * 8 + 6) + 's';
        particle.style.animationDelay = Math.random() * -15 + 's';
        particle.style.background = `hsl(${Math.random()*360}, 100%, 80%)`;
        container.appendChild(particle);
      }
    }

    const students = [
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" }
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';

      students.forEach((student, i) => {
        const row = document.createElement('tr');
        row.className = `table-row group`;
        row.style.animationDelay = i * 80 + 'ms';
        
        row.innerHTML = `
          <td class="p-8"><input type="checkbox" class="w-7 h-7 accent-pink-500"></td>
          <td class="font-mono text-xl">${student.id}</td>
          <td class="font-bold text-2xl">${student.name}</td>
          <td class="text-white/60">${student.date}</td>
          <td>
            <span class="inline-block px-10 py-4 rounded-3xl text-lg font-bold ${student.notify === 'Daily' ? 'bg-gradient-to-r from-amber-400 to-orange-500 text-black' : 'bg-gradient-to-r from-cyan-400 to-blue-500 text-black'}">
              ${student.notify}
            </span>
          </td>
          <td>
            <span class="inline-block px-10 py-4 bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 rounded-3xl text-lg font-bold">${student.funding}</span>
          </td>
          <td class="text-white/70">${student.location}</td>
          <td class="text-right pr-12">
            <div class="flex gap-4 justify-end">
              <span onclick="clickTag(this)" class="neon-tag cursor-pointer px-7 py-4 bg-white/10 text-sm font-bold rounded-3xl">VAL</span>
              <span onclick="clickTag(this)" class="neon-tag cursor-pointer px-7 py-4 bg-white/10 text-sm font-bold rounded-3xl">DET</span>
              <span onclick="clickTag(this)" class="neon-tag cursor-pointer px-7 py-4 bg-emerald-400 text-black text-sm font-bold rounded-3xl">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function clickTag(el) {
      el.style.transform = 'scale(1.6) rotate(15deg)';
      el.style.background = 'linear-gradient(to right, #22ff88, #00ffcc)';
      setTimeout(() => {
        el.style.transform = '';
        el.style.background = '';
      }, 800);
    }

    function triggerConfetti() {
      confetti({
        particleCount: 300,
        spread: 100,
        origin: { y: 0.6 }
      });
    }

    function addNewStudent() {
      triggerConfetti();
      alert("🎨 Beautiful Add Student Modal would appear here with rainbow animation!");
    }

    function deleteSelected() {
      alert("🗑️ Records deleted with explosive animation!");
    }

    function impersonateSSWO() {
      triggerConfetti();
      alert("🔥 Impersonation Mode Activated with Neon Glow!");
    }

    function toggleTheme() {
      document.documentElement.classList.toggle('dark');
      triggerConfetti();
    }

    // Initialize everything
    window.onload = () => {
      createParticles();
      renderTable();
    };
  </script>
</body>
</html>