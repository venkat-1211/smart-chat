<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • LuminaEdu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
    
    body {
      font-family: 'Inter', sans-serif;
    }
    .logo-font {
      font-family: 'Poppins', sans-serif;
    }

    .gradient-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .table-row {
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .table-row:hover {
      transform: scale(1.02) translateY(-8px);
      box-shadow: 0 30px 60px -15px rgb(0 0 0 / 0.3);
    }

    .tag {
      position: relative;
      overflow: hidden;
    }
    .tag::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 40%;
      height: 200%;
      background: linear-gradient(120deg, rgba(255,255,255,0.3), rgba(255,255,255,0));
      transform: skewX(-25deg);
      animation: shimmer 4s infinite;
    }

    @keyframes shimmer {
      100% { transform: translateX(400%); }
    }

    .card-hover {
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card-hover:hover {
      transform: translateY(-12px) rotate(1deg);
    }

    .floating {
      animation: float 3s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-zinc-950 text-white overflow-hidden">

  <div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-80 bg-zinc-900 border-r border-white/10 flex flex-col">
      <div class="p-8 gradient-bg h-32 flex items-end">
        <h1 class="logo-font text-5xl font-bold tracking-tighter text-white drop-shadow-xl">LUMINA</h1>
      </div>
      
      <div class="flex-1 p-6 space-y-2">
        <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl bg-white/10 backdrop-blur-xl text-white font-semibold shadow-inner">
          <i class="fa-solid fa-users"></i>
          Pending Students
        </a>
        <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-white/5 text-zinc-400 transition-all">Approved</a>
        <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-white/5 text-zinc-400 transition-all">In Review</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
      <header class="h-20 bg-zinc-900/80 backdrop-blur-2xl border-b border-white/10 px-10 flex items-center justify-between">
        <div class="flex items-center gap-6">
          <h2 class="text-4xl font-semibold tracking-tighter">Pending Students</h2>
          <div class="px-6 py-2 bg-white/10 rounded-3xl text-sm flex items-center gap-3">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
            </span>
            142 Applications
          </div>
        </div>

        <div class="flex items-center gap-6">
          <div class="relative w-96">
            <input type="text" id="search" 
                   class="w-full bg-zinc-800 border border-white/20 focus:border-pink-500 rounded-full py-5 px-6 pl-14 text-sm outline-none transition-all"
                   placeholder="🔍 Search students...">
          </div>
          
          <button onclick="toggleTheme()" class="text-2xl hover:scale-110 transition-transform">🌙</button>
          
          <div class="w-11 h-11 bg-gradient-to-br from-pink-500 to-violet-500 rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg floating">VK</div>
        </div>
      </header>

      <!-- Colorful Stats -->
      <div class="grid grid-cols-5 gap-6 px-10 pt-8">
        <div class="bg-gradient-to-br from-pink-500 to-rose-500 rounded-3xl p-7 card-hover text-white">
          <p class="opacity-75 text-sm">High Priority</p>
          <p class="text-6xl font-bold mt-4">42</p>
        </div>
        <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-3xl p-7 card-hover text-white">
          <p class="opacity-75 text-sm">Daily Notify</p>
          <p class="text-6xl font-bold mt-4">89</p>
        </div>
        <div class="bg-gradient-to-br from-cyan-400 to-blue-500 rounded-3xl p-7 card-hover text-white">
          <p class="opacity-75 text-sm">This Week</p>
          <p class="text-6xl font-bold mt-4">127</p>
        </div>
        <div class="bg-gradient-to-br from-emerald-400 to-teal-500 rounded-3xl p-7 card-hover text-white col-span-2 flex items-center justify-between">
          <div>
            <p class="opacity-75 text-sm">Conversion</p>
            <p class="text-6xl font-bold mt-2">74%</p>
          </div>
          <div class="text-7xl">📈</div>
        </div>
      </div>

      <!-- Main Table Card -->
      <div class="flex-1 p-10 overflow-auto">
        <div class="bg-zinc-900/70 backdrop-blur-3xl border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
          
          <!-- Toolbar -->
          <div class="flex justify-between items-center p-8 border-b border-white/10">
            <div class="flex gap-4">
              <select class="bg-zinc-800 border border-white/20 rounded-3xl px-8 py-4 focus:outline-none focus:border-violet-400">
                <option>Bulk Move to BDM...</option>
              </select>
              <button onclick="impersonate()" 
                      class="px-8 py-4 bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-3xl font-semibold flex items-center gap-3 hover:scale-105 active:scale-95 transition-all shadow-lg">
                <i class="fa-solid fa-user-secret"></i>
                Impersonate SSWO
              </button>
            </div>
            
            <div class="flex gap-4">
              <button onclick="addNew()" 
                      class="px-8 py-4 bg-white text-black rounded-3xl font-bold flex items-center gap-3 hover:bg-yellow-300 transition-all">
                <i class="fa-solid fa-plus"></i> Add New Student
              </button>
              <button onclick="deleteSelected()" 
                      class="px-8 py-4 bg-red-500 hover:bg-red-600 rounded-3xl font-bold flex items-center gap-3 transition-all">
                <i class="fa-solid fa-trash"></i> Delete
              </button>
            </div>
          </div>

          <!-- Table -->
          <table class="w-full">
            <thead>
              <tr class="border-b border-white/10">
                <th class="w-16 p-8"><input type="checkbox" class="w-6 h-6 accent-pink-500"></th>
                <th class="text-left p-8 font-medium text-zinc-400">ID</th>
                <th class="text-left p-8 font-medium text-zinc-400">Student</th>
                <th class="text-left p-8 font-medium text-zinc-400">Date</th>
                <th class="text-left p-8 font-medium text-zinc-400">Notify</th>
                <th class="text-left p-8 font-medium text-zinc-400">Funding</th>
                <th class="text-left p-8 font-medium text-zinc-400">Location</th>
                <th class="text-right p-8 pr-12 font-medium text-zinc-400">Actions</th>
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
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", color: "rose" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", color: "amber" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES", color: "cyan" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", color: "emerald" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", color: "violet" }
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';

      students.forEach((student, index) => {
        const row = document.createElement('tr');
        row.className = `table-row bg-zinc-900/50 hover:bg-white/5`;
        row.style.animationDelay = `${index * 100}ms`;
        
        row.innerHTML = `
          <td class="p-8"><input type="checkbox" class="w-6 h-6 accent-pink-500"></td>
          <td class="font-mono">${student.id}</td>
          <td class="font-semibold text-lg">${student.name}</td>
          <td class="text-zinc-400">${student.date}</td>
          <td>
            <span class="px-8 py-3 rounded-3xl text-sm font-bold ${student.notify === 'Daily' ? 'bg-gradient-to-r from-amber-400 to-orange-500 text-black' : 'bg-gradient-to-r from-sky-400 to-blue-500 text-black'}">
              ${student.notify}
            </span>
          </td>
          <td>
            <span class="px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl text-sm font-bold">${student.funding}</span>
          </td>
          <td class="text-zinc-400">${student.location}</td>
          <td class="text-right pr-12">
            <div class="flex flex-wrap gap-3 justify-end">
              <span onclick="animateTag(this)" class="tag cursor-pointer px-6 py-3 bg-white/10 hover:bg-white/20 rounded-3xl text-xs font-bold">VAL</span>
              <span onclick="animateTag(this)" class="tag cursor-pointer px-6 py-3 bg-white/10 hover:bg-white/20 rounded-3xl text-xs font-bold">DET</span>
              <span onclick="animateTag(this)" class="tag cursor-pointer px-6 py-3 bg-emerald-400 text-black rounded-3xl text-xs font-bold">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function animateTag(el) {
      el.style.transform = 'scale(1.4) rotate(8deg)';
      el.style.backgroundColor = '#22c55e';
      setTimeout(() => {
        el.style.transform = 'scale(1) rotate(0deg)';
        el.style.backgroundColor = '';
      }, 600);
    }

    function addNew() {
      alert("🎉 Beautiful Add Student Modal would pop up here!");
    }

    function deleteSelected() {
      alert("🗑️ Selected students deleted with animation!");
    }

    function impersonate() {
      alert("🔥 SSWO Impersonation Activated!");
    }

    function toggleTheme() {
      document.documentElement.classList.toggle('dark');
      alert("🌈 Theme switched (You can expand this further)");
    }

    // Initialize with delay for entrance animation
    window.onload = () => {
      renderTable();
    };
  </script>
</body>
</html>