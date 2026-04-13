<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • NEXUS VIBES</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap');
    
    body {
      font-family: 'Inter', sans-serif;
    }
    .logo-font {
      font-family: 'Space Grotesk', sans-serif;
    }

    .ultra-bg {
      background: linear-gradient(135deg, 
        #ff00cc 0%, #00ffff 20%, #ccff00 40%, 
        #ff00ff 60%, #00ffcc 80%, #ffff00 100%);
      background-size: 600% 600%;
      animation: ultraRainbow 8s ease infinite;
    }

    @keyframes ultraRainbow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(40px);
      border: 1px solid rgba(255,255,255,0.25);
    }

    .table-row {
      transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .table-row:hover {
      transform: scale(1.08) translateY(-20px) rotate(2deg);
      box-shadow: 0 50px 100px -20px rgba(255, 0, 255, 0.6);
    }

    .neon-glow {
      text-shadow: 0 0 20px #fff, 0 0 40px #ff00ff, 0 0 60px #00ffff;
    }

    .tag {
      transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    .tag:hover {
      transform: scale(1.4) rotate(12deg);
      box-shadow: 0 0 40px #ffff00;
    }

    .particle {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      animation: particleRise 12s linear infinite;
    }

    @keyframes particleRise {
      0% { transform: translateY(100vh) scale(0.5); opacity: 0.9; }
      100% { transform: translateY(-100vh) scale(0); opacity: 0; }
    }
  </style>
</head>
<body class="bg-black text-white overflow-hidden">

  <!-- Background Layer -->
  <div id="bg-particles" class="fixed inset-0 z-0 overflow-hidden"></div>

  <div class="flex h-screen relative z-10">
    <!-- Sidebar -->
    <div class="w-80 ultra-bg flex flex-col shadow-2xl">
      <div class="p-10">
        <h1 class="logo-font text-6xl font-bold tracking-[-4px] neon-glow">NEXUS</h1>
        <p class="text-yellow-300 text-2xl -mt-3">VIBES</p>
      </div>
      
      <div class="flex-1 px-6 space-y-4">
        <a href="#" class="flex items-center gap-5 px-8 py-7 rounded-3xl bg-white/20 shadow-2xl text-xl font-bold">🌟 Pending Students</a>
        <a href="#" class="flex items-center gap-5 px-8 py-7 rounded-3xl hover:bg-white/10 text-xl transition-all">✅ Approved</a>
        <a href="#" class="flex items-center gap-5 px-8 py-7 rounded-3xl hover:bg-white/10 text-xl transition-all">📊 Live Analytics</a>
      </div>
    </div>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
      <header class="h-28 glass flex items-center justify-between px-12 border-b border-white/20">
        <div class="flex items-center gap-6">
          <h2 class="text-5xl font-bold tracking-tighter neon-glow">Pending Students</h2>
          <div class="px-8 py-4 bg-white/20 rounded-3xl text-xl flex items-center gap-4 backdrop-blur-xl">
            <span class="animate-ping">🔥</span>
            <span>148 Applications Blazing</span>
          </div>
        </div>

        <div class="flex items-center gap-8">
          <div class="relative w-[420px]">
            <input id="searchInput" type="text" 
                   class="w-full bg-white/10 border border-white/30 rounded-full py-7 px-8 pl-16 text-xl outline-none focus:border-yellow-400 transition-all"
                   placeholder="🔎 Search the universe of students...">
          </div>
          
          <button onclick="launchConfetti()" class="text-5xl hover:rotate-12 transition-transform">🚀</button>
          <div onclick="toggleTheme()" class="w-16 h-16 bg-gradient-to-br from-pink-500 via-yellow-400 to-cyan-400 rounded-3xl flex items-center justify-center text-4xl cursor-pointer shadow-2xl hover:scale-125 transition-all">🌈</div>
        </div>
      </header>

      <!-- Stats -->
      <div class="grid grid-cols-5 gap-6 px-12 pt-8">
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-all">
          <p class="text-pink-400 text-xl">Priority</p>
          <p class="text-7xl font-bold mt-4">52</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-all">
          <p class="text-amber-400 text-xl">Daily</p>
          <p class="text-7xl font-bold mt-4">103</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-all">
          <p class="text-cyan-400 text-xl">Weekly</p>
          <p class="text-7xl font-bold mt-4">45</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-all col-span-2 bg-gradient-to-r from-violet-500 to-fuchsia-500">
          <p class="text-3xl font-bold">81% Conversion</p>
          <div class="h-3 bg-white/30 rounded-full mt-6 overflow-hidden">
            <div class="h-3 w-[81%] bg-white rounded-full"></div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="flex-1 p-12 overflow-auto">
        <div class="glass rounded-3xl overflow-hidden">
          <div class="p-10 flex justify-between items-center border-b border-white/20">
            <select class="bg-transparent border border-white/30 rounded-3xl px-10 py-6 text-xl focus:outline-none">
              <option>Bulk Magic Actions...</option>
            </select>
            <button onclick="impersonate()" class="px-12 py-6 bg-gradient-to-r from-fuchsia-500 to-pink-500 rounded-3xl text-xl font-bold flex items-center gap-4 hover:scale-110 transition-all">
              <i class="fa-solid fa-mask"></i> Impersonate SSWO
            </button>
            <div class="flex gap-5">
              <button onclick="addNew()" class="px-12 py-6 bg-white text-black rounded-3xl text-xl font-bold flex items-center gap-4 hover:bg-yellow-300 transition-all">+ Add Student</button>
              <button onclick="deleteSelected()" class="px-12 py-6 bg-red-600 rounded-3xl text-xl font-bold flex items-center gap-4">🗑️ Delete</button>
            </div>
          </div>

          <table class="w-full">
            <thead>
              <tr class="border-b border-white/20">
                <th class="w-20 p-10"><input type="checkbox" class="w-8 h-8 accent-yellow-400"></th>
                <th class="text-left p-10 text-white/70">ID</th>
                <th class="text-left p-10 text-white/70">Student</th>
                <th class="text-left p-10 text-white/70">Date</th>
                <th class="text-left p-10 text-white/70">Notify</th>
                <th class="text-left p-10 text-white/70">Funding</th>
                <th class="text-left p-10 text-white/70">Campus</th>
                <th class="text-right p-10 pr-16 text-white/70">Vibes</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-white/20"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  <script>
    // Ultra colorful background particles
    function createUltraParticles() {
      const container = document.getElementById('bg-particles');
      for (let i = 0; i < 120; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.width = p.style.height = Math.random() * 9 + 4 + 'px';
        p.style.background = `hsl(${Math.random()*360}, 100%, 75%)`;
        p.style.animationDuration = (Math.random() * 15 + 8) + 's';
        p.style.animationDelay = '-' + Math.random() * 20 + 's';
        p.style.opacity = Math.random() * 0.7 + 0.3;
        container.appendChild(p);
      }
    }

    const students = [
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN" }
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';

      students.forEach((s, i) => {
        const row = document.createElement('tr');
        row.className = 'table-row group';
        
        row.innerHTML = `
          <td class="p-10"><input type="checkbox" class="w-8 h-8 accent-yellow-400"></td>
          <td class="font-mono text-3xl">${s.id}</td>
          <td class="font-bold text-3xl">${s.name}</td>
          <td class="text-white/70">${s.date}</td>
          <td><span class="px-12 py-5 rounded-3xl text-xl font-bold ${s.notify === 'Daily' ? 'bg-gradient-to-r from-orange-400 to-red-500' : 'bg-gradient-to-r from-cyan-400 to-blue-500'}">${s.notify}</span></td>
          <td><span class="px-12 py-5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl text-xl font-bold">${s.funding}</span></td>
          <td class="text-white/70 text-2xl">${s.location}</td>
          <td class="text-right pr-16">
            <div class="flex gap-4 justify-end">
              <span onclick="sparkleTag(this)" class="tag cursor-pointer px-8 py-5 bg-white/10 rounded-3xl text-lg font-bold">VAL</span>
              <span onclick="sparkleTag(this)" class="tag cursor-pointer px-8 py-5 bg-white/10 rounded-3xl text-lg font-bold">DET</span>
              <span onclick="sparkleTag(this)" class="tag cursor-pointer px-8 py-5 bg-emerald-400 text-black rounded-3xl text-lg font-bold">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function sparkleTag(el) {
      el.style.transform = 'scale(1.8) rotate(25deg)';
      el.style.boxShadow = '0 0 60px #ffff00';
      setTimeout(() => {
        el.style.transform = '';
        el.style.boxShadow = '';
      }, 700);
    }

    function launchConfetti() {
      confetti({ particleCount: 400, spread: 120, origin: { y: 0.6 } });
      confetti({ particleCount: 200, angle: 60, spread: 70, origin: { x: 0.1 } });
      confetti({ particleCount: 200, angle: 120, spread: 70, origin: { x: 0.9 } });
    }

    function addNew() {
      launchConfetti();
      alert("🌈 NEW STUDENT ADDED WITH RAINBOW ANIMATION!");
    }

    function deleteSelected() {
      alert("💥 Students deleted with explosive effect!");
    }

    function impersonate() {
      launchConfetti();
      alert("🔥 SSWO IMPERSONATION MODE — FULL NEON ACTIVATED!");
    }

    function toggleTheme() {
      launchConfetti();
      alert("🌟 Theme switched to maximum vibes!");
    }

    // Initialize
    window.onload = () => {
      createUltraParticles();
      renderTable();
    };
  </script>
</body>
</html>