<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • Lumora</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Playfair Display', sans-serif; }

    .sidebar {
      transition: all 0.4s ease;
    }

    .table-row {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.1);
      background: #f8fafc;
    }

    .tag:hover {
      transform: translateY(-3px) scale(1.08);
      box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">

  <div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-72 bg-yellow-400 border-r border-yellow-500 shadow-xl flex flex-col fixed lg:relative h-full z-50 lg:z-auto -translate-x-full lg:translate-x-0">
      
      <div class="p-6 border-b h-20 border-yellow-300 bg-[#1e3a8a]">
        <img src="https://ash.edu.au/wp-content/uploads/2025/05/Asset-1@10000x-1-1-scaled.png" alt="Logo" class="h-12">
      </div>

      <!-- User Profile -->
      <div class="p-6 border-b border-yellow-300">
        <div class="flex items-center gap-4">
          <img src="{{ asset('assets/img/download (14).jpg') }}" alt="User" class="w-12 h-12 rounded-2xl object-cover border-2 border-yellow-600">
          <div>
            <h4 class="font-semibold text-gray-900">Admin</h4>
            <p class="text-sm text-emerald-700 font-medium">Welcome Admin</p>
          </div>
        </div>
      </div>

      <!-- Menu -->
      <div class="flex-1 overflow-auto p-4 space-y-1">
        <a href="#" class="flex items-center gap-3 px-5 py-4 bg-white text-violet-700 rounded-2xl font-semibold shadow-sm">
          <i class="fa-solid fa-user-clock"></i>
          Pending Students
        </a>
        <a href="#" class="flex items-center gap-3 px-5 py-4 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium">
          <i class="fa-solid fa-check-circle"></i>
          Approved Students
        </a>
        <a href="#" class="flex items-center gap-3 px-5 py-4 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium">
          <i class="fa-solid fa-users"></i>
          All Students
        </a>
        <a href="#" class="flex items-center gap-3 px-5 py-4 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium">
          <i class="fa-solid fa-chart-bar"></i>
          Reports
        </a>
      </div>

      <div class="p-6 border-t border-yellow-300">
        <button onclick="logout()" class="w-full flex items-center justify-center gap-3 bg-red-600 text-white hover:bg-red-700 py-3 rounded-2xl font-medium transition-all">
          <i class="fa-solid fa-power-off"></i>
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Top Header -->
      <header class="h-20 bg-[#1e3a8a] text-white px-6 flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-4">
          <button onclick="toggleSidebar()" class="lg:hidden text-3xl">
            <i class="fa-solid fa-bars"></i>
          </button>
          <h1 class="text-2xl font-semibold">Pending Students</h1>
          <span class="hidden sm:inline px-4 py-1 bg-white/20 text-white text-sm font-medium rounded-3xl">157 Applications</span>
        </div>

        <div class="flex items-center gap-6">
          <div class="relative w-72 hidden md:block">
            <!-- <input type="text" id="search" 
                   class="w-full bg-white/10 border border-white/30 focus:border-white rounded-3xl py-3 px-6 pl-12 outline-none transition-all"
                   placeholder="Search students...">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-3.5"></i> -->
            <select class="border bg-[#1e3a8a] border-gray-300 rounded-3xl px-6 py-3 focus:outline-none focus:border-violet-500">
              <option value="1" selected="">Ashley Institute of Training</option>
              <option value="2">Integracom</option>
              <option value="3">AIVD-VIC</option>
              <option value="4">TRACMIN</option>
              <option value="5">NIOT</option>
              <option value="6">AIVD-NSW</option>
            </select>
          </div>

          <button onclick="launchConfetti()" class="text-2xl hover:scale-110 transition-transform">✨</button>
          
          <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
              <p class="font-medium text-sm">Admin</p>
              <p class="text-xs opacity-75">Administrator</p>
            </div>
            <img src="{{ asset('assets/img/download (14).jpg') }}" class="w-9 h-9 rounded-2xl border border-white/50">
          </div>
        </div>
      </header>

      <!-- Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-6 lg:p-8 bg-white border-b">
        <div class="stat-card bg-white border border-gray-200 rounded-3xl p-6 hover:border-violet-300 transition-all">
          <p class="text-gray-500">High Priority</p>
          <p class="text-4xl font-bold mt-3 text-violet-700">52</p>
        </div>
        <div class="stat-card bg-white border border-gray-200 rounded-3xl p-6 hover:border-amber-300 transition-all">
          <p class="text-gray-500">Daily Notify</p>
          <p class="text-4xl font-bold mt-3 text-amber-600">94</p>
        </div>
        <div class="stat-card bg-white border border-gray-200 rounded-3xl p-6 hover:border-cyan-300 transition-all">
          <p class="text-gray-500">This Week</p>
          <p class="text-4xl font-bold mt-3">138</p>
        </div>
        <div class="stat-card bg-white border border-gray-200 rounded-3xl p-6 hover:border-cyan-300 transition-all">
          <p class="text-gray-500">Conversion Rate</p>
          <p class="text-4xl font-bold mt-3">82%</p>
        </div>
      </div>

      <!-- Table -->
      <div class="flex-1 p-6 lg:p-8 overflow-auto">
        <div class="bg-white rounded-3xl shadow border border-gray-100 overflow-hidden">
          <div class="p-6 border-b flex flex-wrap gap-4 items-center justify-between">
            <div class="flex gap-4">
              <select class="border border-gray-300 rounded-3xl px-6 py-3 focus:outline-none focus:border-violet-500">
                <option>Select a BDM to Impersonate</option>
                <option>Test User 1</option>
                <option>Test User 2</option>
              </select>
              <!-- <button onclick="impersonate()" class="px-6 py-3 bg-violet-700 text-white rounded-3xl font-medium flex items-center gap-2 hover:bg-violet-800 transition-all">
                <i class="fa-solid fa-mask"></i> Impersonate SSWO
              </button> -->
              <select class="border border-gray-300 rounded-3xl px-6 py-3 focus:outline-none focus:border-violet-500">
                <option>Impersonate SSWO</option>
                <option>Test User 1</option>
                <option>Test User 2</option>
              </select>
            </div>
            <div class="flex gap-4">
              <button onclick="addNew()" class="px-6 py-3 bg-black text-white rounded-3xl font-medium flex items-center gap-2 hover:bg-gray-800">
                <i class="fa-solid fa-plus"></i> Add New
              </button>
              <button onclick="deleteSelected()" class="px-6 py-3 bg-red-600 text-white rounded-3xl font-medium">Delete</button>
            </div>
          </div>

          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="w-12 p-6"><input type="checkbox" class="w-5 h-5 accent-violet-600"></th>
                <th class="text-left p-6 font-medium text-gray-600">ID</th>
                <th class="text-left p-6 font-medium text-gray-600">Student Name</th>
                <th class="text-left p-6 font-medium text-gray-600">Date</th>
                <th class="text-left p-6 font-medium text-gray-600">Notify</th>
                <th class="text-left p-6 font-medium text-gray-600">Funding</th>
                <th class="text-left p-6 font-medium text-gray-600">Campus</th>
                <th class="text-right p-6 pr-12 font-medium text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Overlay for mobile -->
  <div id="overlay" onclick="toggleSidebar()" class="hidden lg:hidden fixed inset-0 bg-black/50 z-40"></div>

  <script>
    const students = [ /* same data */ 
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" }
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';
      students.forEach(student => {
        const row = document.createElement('tr');
        row.className = 'table-row';
        row.innerHTML = `
          <td class="p-6"><input type="checkbox" class="w-5 h-5 accent-violet-600"></td>
          <td class="font-mono">${student.id}</td>
          <td class="font-semibold">${student.name}</td>
          <td class="text-gray-600">${student.date}</td>
          <td><span class="px-6 py-2 rounded-3xl text-sm font-medium ${student.notify === 'Daily' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700'}">${student.notify}</span></td>
          <td><span class="px-6 py-2 bg-violet-100 text-violet-700 text-sm font-medium rounded-3xl">${student.funding}</span></td>
          <td class="text-gray-600">${student.location}</td>
          <td class="text-right pr-12">
            <div class="flex gap-2 justify-end">
              <span onclick="animateTag(this)" class="tag cursor-pointer px-5 py-2 bg-gray-100 hover:bg-violet-100 rounded-3xl text-xs font-medium">VAL</span>
              <span onclick="animateTag(this)" class="tag cursor-pointer px-5 py-2 bg-gray-100 hover:bg-violet-100 rounded-3xl text-xs font-medium">DET</span>
              <span onclick="animateTag(this)" class="tag cursor-pointer px-5 py-2 bg-emerald-100 text-emerald-700 rounded-3xl text-xs font-medium">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function animateTag(el) {
      el.style.backgroundColor = '#a5b4fc';
      el.style.color = '#312e81';
      setTimeout(() => { el.style.backgroundColor = ''; el.style.color = ''; }, 700);
    }

    function launchConfetti() {
      confetti({ particleCount: 150, spread: 70 });
    }

    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.toggle('-translate-x-full');
      overlay.classList.toggle('hidden');
    }

    function addNew() { launchConfetti(); alert("Add New Student modal opened"); }
    function deleteSelected() { alert("Selected students deleted"); }
    function impersonate() { launchConfetti(); alert("SSWO Impersonation Activated"); }
    function logout() { alert("Logged out successfully"); }

    window.onload = renderTable;
  </script>
</body>
</html>