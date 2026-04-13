<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • ApexEdu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap');
    
    body { font-family: 'Inter', system_ui, sans-serif; }
    .logo-font { font-family: 'Space Grotesk', sans-serif; }
    
    .hero-gradient {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    }
    
    .table-row {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
      transform: translateY(-6px);
      box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.15);
    }
    
    .glass {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(24px);
    }
    .dark .glass {
      background: rgba(15, 23, 42, 0.92);
    }
    
    .tag {
      transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
    }
    .tag:hover {
      transform: scale(1.12) translateY(-2px);
      box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    }
  </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen overflow-hidden">

  <div class="flex h-screen">
    <!-- Modern Sidebar -->
    <div class="w-72 bg-zinc-900 border-r border-zinc-800 flex flex-col">
      <div class="p-8 border-b border-zinc-800">
        <h1 class="logo-font text-4xl font-bold tracking-tighter bg-gradient-to-r from-indigo-400 via-violet-400 to-fuchsia-400 bg-clip-text text-transparent">
          ApexEdu
        </h1>
        <p class="text-zinc-500 text-sm mt-1">Student Management</p>
      </div>
      
      <div class="flex-1 px-4 py-6 space-y-2 overflow-auto">
        <a href="#" class="flex items-center gap-4 px-6 py-4 rounded-3xl bg-white/10 text-white font-medium">
          <i class="fa-solid fa-user-clock text-xl"></i>
          <span>Pending Students</span>
        </a>
        <a href="#" class="flex items-center gap-4 px-6 py-4 rounded-3xl hover:bg-white/5 text-zinc-400 font-medium transition-colors">
          <i class="fa-solid fa-circle-check text-xl"></i>
          <span>Approved</span>
        </a>
        <a href="#" class="flex items-center gap-4 px-6 py-4 rounded-3xl hover:bg-white/5 text-zinc-400 font-medium transition-colors">
          <i class="fa-solid fa-chart-pie text-xl"></i>
          <span>Analytics</span>
        </a>
      </div>
      
      <div class="p-6 border-t border-zinc-800">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-2xl flex items-center justify-center text-xl font-bold">VK</div>
          <div>
            <p class="font-semibold">Venkatesh K</p>
            <p class="text-xs text-zinc-500">Admin • Coimbatore</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col">
      <!-- Top Navigation -->
      <header class="h-20 glass border-b border-zinc-800 px-10 flex items-center justify-between z-50">
        <div class="flex items-center gap-8">
          <h2 class="text-3xl font-semibold tracking-tight">Pending Students</h2>
          <div class="px-5 py-2 bg-emerald-500/10 text-emerald-400 text-sm font-medium rounded-3xl flex items-center gap-2 border border-emerald-500/20">
            <div class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></div>
            142 Active Applications
          </div>
        </div>

        <div class="flex items-center gap-6">
          <div class="relative w-96">
            <input id="searchInput" type="text" 
                   class="w-full bg-zinc-900 border border-zinc-700 focus:border-violet-500 rounded-3xl py-4 px-6 pl-14 text-sm focus:outline-none transition-all"
                   placeholder="Search by name, ID or location...">
            <i class="fa-solid fa-magnifying-glass absolute left-6 top-4 text-zinc-500"></i>
          </div>

          <button onclick="toggleDarkMode()" class="w-12 h-12 flex items-center justify-center rounded-3xl hover:bg-white/10 text-xl transition-all">
            <i class="fa-solid fa-moon"></i>
          </button>

          <button onclick="exportData()" 
                  class="flex items-center gap-3 bg-white/10 hover:bg-white/20 px-7 py-4 rounded-3xl font-medium transition-all">
            <i class="fa-solid fa-download"></i>
            Export
          </button>
        </div>
      </header>

      <!-- Stats -->
      <div class="grid grid-cols-5 gap-6 px-10 pt-8">
        <div class="bg-zinc-900/70 border border-zinc-800 rounded-3xl p-6 hover:border-violet-500/50 transition-colors">
          <p class="text-xs text-zinc-500">High Priority</p>
          <p class="text-5xl font-semibold mt-3">37</p>
          <p class="text-emerald-400 text-sm mt-1">↑ 12 this week</p>
        </div>
        <div class="bg-zinc-900/70 border border-zinc-800 rounded-3xl p-6 hover:border-amber-500/50 transition-colors">
          <p class="text-xs text-zinc-500">Daily Notify</p>
          <p class="text-5xl font-semibold mt-3 text-amber-400">81</p>
        </div>
        <div class="bg-zinc-900/70 border border-zinc-800 rounded-3xl p-6 hover:border-sky-500/50 transition-colors">
          <p class="text-xs text-zinc-500">Avg Processing</p>
          <p class="text-5xl font-semibold mt-3">2.8 <span class="text-base font-normal text-zinc-500">days</span></p>
        </div>
        <div class="bg-zinc-900/70 border border-zinc-800 rounded-3xl p-6 hover:border-fuchsia-500/50 transition-colors col-span-2">
          <div class="flex justify-between items-end">
            <div>
              <p class="text-xs text-zinc-500">Conversion Rate</p>
              <p class="text-5xl font-semibold mt-3">68%</p>
            </div>
            <div class="text-right">
              <div class="text-emerald-400 text-sm">+4.2%</div>
              <div class="h-2 w-32 bg-zinc-800 rounded-full mt-4 overflow-hidden">
                <div class="h-2 w-[68%] bg-gradient-to-r from-emerald-400 to-violet-400"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Section -->
      <div class="flex-1 p-10 overflow-auto">
        <div class="glass border border-zinc-800 rounded-3xl overflow-hidden shadow-2xl">
          
          <!-- Toolbar -->
          <div class="flex items-center justify-between px-10 py-7 border-b border-zinc-800">
            <div class="flex items-center gap-4">
              <select id="bulkAction" class="bg-zinc-900 border border-zinc-700 rounded-3xl px-7 py-4 text-sm focus:outline-none focus:border-violet-500">
                <option>Bulk Actions...</option>
                <option>Assign to BDM</option>
                <option>Mark as Reviewed</option>
              </select>
              <button onclick="impersonateSSWO()" 
                      class="px-8 py-4 bg-gradient-to-r from-violet-600 to-fuchsia-600 rounded-3xl font-semibold flex items-center gap-3 hover:brightness-110 transition-all">
                <i class="fa-solid fa-mask"></i>
                Impersonate SSWO
              </button>
            </div>
            
            <div class="flex gap-4">
              <button onclick="addNewStudent()" 
                      class="px-8 py-4 bg-white text-zinc-900 rounded-3xl font-semibold flex items-center gap-3 hover:scale-105 active:scale-95 transition-all shadow-lg shadow-white/20">
                <i class="fa-solid fa-plus"></i>
                New Student
              </button>
              <button onclick="deleteSelected()" 
                      class="px-8 py-4 bg-red-600/90 hover:bg-red-600 rounded-3xl font-semibold flex items-center gap-3 transition-all">
                <i class="fa-solid fa-trash"></i>
                Delete
              </button>
            </div>
          </div>

          <!-- Table -->
          <table class="w-full">
            <thead>
              <tr class="border-b border-zinc-800">
                <th class="w-14 p-7"><input type="checkbox" class="w-5 h-5 accent-violet-500"></th>
                <th class="text-left p-7 font-medium text-zinc-400">ID</th>
                <th class="text-left p-7 font-medium text-zinc-400">Student</th>
                <th class="text-left p-7 font-medium text-zinc-400">Applied On</th>
                <th class="text-left p-7 font-medium text-zinc-400">Notify</th>
                <th class="text-left p-7 font-medium text-zinc-400">Funding</th>
                <th class="text-left p-7 font-medium text-zinc-400">Campus</th>
                <th class="text-right p-7 pr-12 font-medium text-zinc-400">Quick Actions</th>
              </tr>
            </thead>
            <tbody id="studentTable" class="divide-y divide-zinc-800"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    const students = [
      { id: 682, name: "Ert O BRIEN", avatar: "EO", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 676, name: "Sanjay", avatar: "SA", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute" },
      { id: 675, name: "Vanith", avatar: "VA", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute" },
      { id: 674, name: "Vijiya Kumar", avatar: "VK", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 673, name: "Jaya SHREE", avatar: "JS", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" }
    ];

    function renderTable() {
      const tbody = document.getElementById('studentTable');
      tbody.innerHTML = '';

      students.forEach(student => {
        const row = document.createElement('tr');
        row.className = 'table-row bg-zinc-900 hover:bg-zinc-800/80';
        
        row.innerHTML = `
          <td class="p-7"><input type="checkbox" class="w-5 h-5 accent-violet-500"></td>
          <td class="font-mono text-zinc-400">${student.id}</td>
          <td class="flex items-center gap-4">
            <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center font-bold text-lg">${student.avatar}</div>
            <div class="font-semibold">${student.name}</div>
          </td>
          <td class="text-zinc-400">${student.date}</td>
          <td>
            <span class="px-6 py-2.5 rounded-3xl text-xs font-semibold ${student.notify === 'Daily' ? 'bg-amber-500/10 text-amber-400' : 'bg-sky-500/10 text-sky-400'}">
              ${student.notify}
            </span>
          </td>
          <td>
            <span class="px-6 py-2.5 bg-gradient-to-r from-purple-500/10 to-fuchsia-500/10 text-purple-400 text-xs font-semibold rounded-3xl border border-purple-500/20">
              ${student.funding}
            </span>
          </td>
          <td class="text-zinc-400 text-sm">${student.location}</td>
          <td class="text-right pr-12">
            <div class="inline-flex gap-2">
              <button onclick="quickAction(this)" class="tag px-5 py-3 bg-white/5 hover:bg-white/10 rounded-3xl text-sm">VAL</button>
              <button onclick="quickAction(this)" class="tag px-5 py-3 bg-white/5 hover:bg-white/10 rounded-3xl text-sm">DET</button>
              <button onclick="quickAction(this)" class="tag px-5 py-3 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded-3xl text-sm">UCO</button>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function quickAction(el) {
      el.style.backgroundColor = '#22c55e';
      el.style.color = '#052e16';
      setTimeout(() => {
        el.style.backgroundColor = '';
        el.style.color = '';
      }, 1200);
    }

    function toggleDarkMode() {
      document.documentElement.classList.toggle('dark');
    }

    function addNewStudent() {
      alert("✨ New student form opening... (Premium modal would appear here)");
    }

    function deleteSelected() {
      if (confirm("Delete selected pending students?")) {
        alert("🗑️ Selected records have been moved to trash.");
      }
    }

    function impersonateSSWO() {
      alert("🔐 SSWO Impersonation Mode Activated");
    }

    function exportData() {
      alert("📤 Exporting data as Excel + PDF (Demo)");
    }

    window.onload = () => {
      renderTable();
      
      // Live search filter
      document.getElementById('searchInput').addEventListener('keyup', function() {
        console.log('Filtering for:', this.value);
      });
    };
  </script>
</body>
</html>