<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • COSMIC VIBES</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Space Grotesk', sans-serif; }

    .cosmic-bg {
      background: linear-gradient(135deg, 
        #ff00ff 0%, #00ffff 15%, #ffff00 30%, 
        #ff0088 45%, #00ff88 60%, #8800ff 75%, #ff8800 100%);
      background-size: 800% 800%;
      animation: cosmicFlow 6s ease infinite;
    }

    @keyframes cosmicFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(50px);
      border: 1px solid rgba(255,255,255,0.3);
    }

    .table-row {
      transition: all 0.7s cubic-bezier(0.23, 1, 0.32, 1.2);
    }
    .table-row:hover {
      transform: scale(1.12) translateY(-25px) rotate(3deg);
      box-shadow: 0 60px 120px -30px rgba(255, 0, 255, 0.8);
    }

    .super-tag {
      transition: all 0.4s cubic-bezier(0.68, -0.6, 0.32, 1.6);
    }
    .super-tag:hover {
      transform: scale(1.6) rotate(20deg);
      box-shadow: 0 0 60px #ffff00, 0 0 90px #00ffff;
    }

    .particle {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      box-shadow: 0 0 15px currentColor;
    }

    .orbit {
      position: absolute;
      border: 2px solid rgba(255,255,255,0.2);
      border-radius: 50%;
      animation: orbitSpin 25s linear infinite;
    }
  </style>
</head>
<body class="bg-black text-white overflow-hidden">

  <!-- Epic Background -->
  <div id="cosmic-bg" class="fixed inset-0 cosmic-bg z-0"></div>
  <div id="particles" class="fixed inset-0 z-0 pointer-events-none"></div>
  <div id="orbits" class="fixed inset-0 z-0 pointer-events-none"></div>

  <div class="flex h-screen relative z-10">
    <!-- Neon Sidebar -->
    <div class="w-80 cosmic-bg flex flex-col shadow-[0_0_80px_rgba(255,0,255,0.6)]">
      <div class="p-10">
        <h1 class="logo-font text-7xl font-bold tracking-[-6px] text-white drop-shadow-2xl">COSMIC</h1>
        <p class="text-yellow-300 text-3xl -mt-4 tracking-widest">VIBES</p>
      </div>
      
      <div class="flex-1 px-6 space-y-4">
        <a href="#" class="flex items-center gap-5 px-8 py-8 rounded-3xl bg-white/30 text-2xl font-bold shadow-2xl backdrop-blur-xl">🌌 Pending Students</a>
        <a href="#" class="flex items-center gap-5 px-8 py-8 rounded-3xl hover:bg-white/20 text-2xl transition-all">✨ Approved</a>
        <a href="#" class="flex items-center gap-5 px-8 py-8 rounded-3xl hover:bg-white/20 text-2xl transition-all">🚀 Analytics</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <header class="h-28 glass flex items-center justify-between px-12 border-b border-white/30">
        <div class="flex items-center gap-8">
          <h2 class="text-6xl font-bold tracking-tighter">Pending Students</h2>
          <div class="px-10 py-5 bg-white/20 rounded-3xl text-2xl flex items-center gap-4">
            <span class="animate-pulse text-3xl">✦</span>
            157 Cosmic Applications
          </div>
        </div>

        <div class="flex items-center gap-8">
          <div class="relative w-[460px]">
            <input id="search" type="text" 
                   class="w-full bg-white/10 border-2 border-white/40 focus:border-yellow-400 rounded-full py-7 px-10 pl-20 text-2xl outline-none transition-all"
                   placeholder="Search across the cosmos...">
            <i class="fa-solid fa-magnifying-glass absolute left-8 top-8 text-3xl"></i>
          </div>
          
          <button onclick="megaConfetti()" class="text-6xl hover:scale-125 transition-transform">🌈</button>
          <div onclick="toggleTheme()" class="w-20 h-20 bg-gradient-to-br from-pink-400 via-cyan-400 to-yellow-400 rounded-3xl flex items-center justify-center text-5xl cursor-pointer shadow-[0_0_60px_#fff]">🌀</div>
        </div>
      </header>

      <!-- Stats -->
      <div class="grid grid-cols-5 gap-6 px-12 pt-8">
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-transform">
          <p class="text-pink-400">Priority</p>
          <p class="text-7xl font-bold mt-3">63</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-transform">
          <p class="text-orange-400">Daily</p>
          <p class="text-7xl font-bold mt-3">112</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center hover:scale-110 transition-transform">
          <p class="text-cyan-400">Weekly</p>
          <p class="text-7xl font-bold mt-3">49</p>
        </div>
        <div class="glass rounded-3xl p-8 col-span-2 bg-gradient-to-r from-violet-600 to-fuchsia-600 flex items-center justify-between">
          <div>
            <p class="text-4xl font-bold">87% Success</p>
          </div>
          <div class="text-8xl">🌟</div>
        </div>
      </div>

      <!-- Table -->
      <div class="flex-1 p-12 overflow-auto">
        <div class="glass rounded-3xl overflow-hidden">
          <div class="p-10 flex justify-between border-b border-white/30">
            <select class="bg-transparent border-2 border-white/40 rounded-3xl px-12 py-7 text-2xl">
              <option>Bulk Cosmic Actions...</option>
            </select>
            <button onclick="impersonate()" 
                    class="px-14 py-7 bg-gradient-to-r from-fuchsia-500 via-pink-500 to-yellow-400 rounded-3xl text-2xl font-bold flex items-center gap-5 hover:scale-110 transition-all">
              <i class="fa-solid fa-mask"></i> Impersonate SSWO
            </button>
            <div class="flex gap-6">
              <button onclick="addNew()" class="px-14 py-7 bg-white text-black rounded-3xl text-2xl font-bold flex items-center gap-4">+ New Student</button>
              <button onclick="deleteSelected()" class="px-14 py-7 bg-red-600 rounded-3xl text-2xl font-bold">Delete</button>
            </div>
          </div>

          <table class="w-full">
            <thead>
              <tr class="border-b border-white/30">
                <th class="w-24 p-10"><input type="checkbox" class="w-9 h-9 accent-yellow-400"></th>
                <th class="text-left p-10 text-white/70 text-2xl">ID</th>
                <th class="text-left p-10 text-white/70 text-2xl">Student</th>
                <th class="text-left p-10 text-white/70 text-2xl">Date</th>
                <th class="text-left p-10 text-white/70 text-2xl">Notify</th>
                <th class="text-left p-10 text-white/70 text-2xl">Funding</th>
                <th class="text-left p-10 text-white/70 text-2xl">Campus</th>
                <th class="text-right p-10 pr-16 text-white/70 text-2xl">Vibes</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-white/30"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Create insane particle system
    function createParticles() {
      const container = document.getElementById('particles');
      for (let i = 0; i < 180; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.top = Math.random() * 100 + '%';
        p.style.width = p.style.height = (Math.random() * 8 + 3) + 'px';
        p.style.background = `hsl(${Math.random()*360}, 100%, 85%)`;
        p.style.animation = `particleRise ${Math.random()*18 + 10}s linear infinite`;
        p.style.animationDelay = `-${Math.random()*20}s`;
        container.appendChild(p);
      }
    }

    // Create orbiting rings
    function createOrbits() {
      const container = document.getElementById('orbits');
      for (let i = 1; i <= 4; i++) {
        const orbit = document.createElement('div');
        orbit.className = 'orbit';
        orbit.style.width = orbit.style.height = (300 + i*180) + 'px';
        orbit.style.top = '50%';
        orbit.style.left = '50%';
        orbit.style.transform = 'translate(-50%, -50%)';
        orbit.style.animationDuration = (30 + i*8) + 's';
        container.appendChild(orbit);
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
        row.className = 'table-row';
        
        row.innerHTML = `
          <td class="p-10"><input type="checkbox" class="w-9 h-9 accent-yellow-400"></td>
          <td class="font-mono text-4xl">${s.id}</td>
          <td class="font-bold text-4xl">${s.name}</td>
          <td class="text-3xl text-white/70">${s.date}</td>
          <td><span class="px-14 py-6 rounded-3xl text-2xl font-bold ${s.notify === 'Daily' ? 'bg-gradient-to-r from-orange-400 to-red-500 text-black' : 'bg-gradient-to-r from-cyan-400 to-blue-500 text-black'}">${s.notify}</span></td>
          <td><span class="px-14 py-6 bg-gradient-to-r from-purple-500 via-pink-500 to-yellow-400 rounded-3xl text-2xl font-bold">${s.funding}</span></td>
          <td class="text-3xl text-white/70">${s.location}</td>
          <td class="text-right pr-16">
            <div class="flex gap-5 justify-end">
              <span onclick="explodeTag(this)" class="super-tag cursor-pointer px-9 py-6 bg-white/10 rounded-3xl text-2xl font-bold">VAL</span>
              <span onclick="explodeTag(this)" class="super-tag cursor-pointer px-9 py-6 bg-white/10 rounded-3xl text-2xl font-bold">DET</span>
              <span onclick="explodeTag(this)" class="super-tag cursor-pointer px-9 py-6 bg-emerald-400 text-black rounded-3xl text-2xl font-bold">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function explodeTag(el) {
      el.style.transform = 'scale(2.2) rotate(35deg)';
      el.style.boxShadow = '0 0 100px #ffff00';
      confetti({ particleCount: 80, spread: 70, origin: { element: el } });
      setTimeout(() => {
        el.style.transform = '';
        el.style.boxShadow = '';
      }, 800);
    }

    function megaConfetti() {
      confetti({ particleCount: 600, spread: 180, origin: { y: 0.7 } });
      confetti({ particleCount: 400, angle: 60, spread: 90 });
      confetti({ particleCount: 400, angle: 120, spread: 90 });
    }

    function addNew() {
      megaConfetti();
      alert("🌌 NEW STUDENT ENTERED THE COSMOS!");
    }

    function deleteSelected() {
      alert("💥 Deleted with supernova explosion!");
    }

    function impersonate() {
      megaConfetti();
      alert("🔥 FULL COSMIC IMPERSONATION MODE ACTIVATED!");
    }

    function toggleTheme() {
      megaConfetti();
      alert("🌈 MAXIMUM VIBES UNLOCKED!");
    }

    // Initialize everything
    window.onload = () => {
      createParticles();
      createOrbits();
      renderTable();
    };
  </script>
</body>
</html>