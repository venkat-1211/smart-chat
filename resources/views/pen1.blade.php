<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • EduForge</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Space Grotesk', sans-serif; }

    .table-row {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
      transform: translateY(-4px);
      box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    }

    .tag {
      transition: all 0.2s ease;
    }
    .tag:hover {
      transform: translateY(-2px) scale(1.05);
    }

    .glass {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(20px);
    }
    .dark .glass {
      background: rgba(15, 23, 42, 0.85);
    }
  </style>
</head>
<body class="bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100">

  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="w-72 bg-white dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-800 flex flex-col">
      <div class="p-6 border-b border-zinc-200 dark:border-zinc-800">
        <h1 class="text-3xl font-bold logo-font tracking-tighter bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 bg-clip-text text-transparent">
          EduForge
        </h1>
      </div>
      
      <div class="flex-1 overflow-auto p-4 space-y-1">
        <a href="#" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium">
          <i class="fa-solid fa-users"></i>
          Pending Students
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium">
          <i class="fa-solid fa-check-circle"></i>
          Approved
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium">
          <i class="fa-solid fa-clock"></i>
          In Progress
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <!-- Top Bar -->
      <header class="h-16 glass border-b border-zinc-200 dark:border-zinc-800 px-8 flex items-center justify-between z-50">
        <div class="flex items-center gap-6">
          <h2 class="text-2xl font-semibold tracking-tight">Pending Students</h2>
          <div class="px-4 py-1.5 bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-400 text-sm font-medium rounded-3xl flex items-center gap-2">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            142 Pending
          </div>
        </div>

        <div class="flex items-center gap-5">
          <div class="relative">
            <input type="text" id="search" placeholder="Search students..." 
                   class="w-80 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 focus:border-indigo-500 rounded-3xl py-3 px-5 pl-12 text-sm focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-3.5 text-zinc-400"></i>
          </div>

          <button onclick="toggleDark()" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-zinc-100 dark:hover:bg-zinc-800">
            <i class="fa-solid fa-moon text-lg"></i>
          </button>

          <div class="w-9 h-9 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center text-white font-bold cursor-pointer shadow-inner">VK</div>
        </div>
      </header>

      <!-- Stats Bar -->
      <div class="grid grid-cols-4 gap-4 px-8 pt-6">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-5 shadow-sm border border-zinc-100 dark:border-zinc-800">
          <p class="text-xs text-zinc-500">High Priority</p>
          <p class="text-4xl font-semibold mt-2">28</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-5 shadow-sm border border-zinc-100 dark:border-zinc-800">
          <p class="text-xs text-zinc-500">Daily Notify</p>
          <p class="text-4xl font-semibold mt-2 text-amber-600">67</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-5 shadow-sm border border-zinc-100 dark:border-zinc-800">
          <p class="text-xs text-zinc-500">This Week</p>
          <p class="text-4xl font-semibold mt-2">94</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-5 shadow-sm border border-zinc-100 dark:border-zinc-800">
          <p class="text-xs text-zinc-500">Avg. Response</p>
          <p class="text-4xl font-semibold mt-2">2.4 <span class="text-sm font-normal text-zinc-400">days</span></p>
        </div>
      </div>

      <!-- Controls + Table -->
      <div class="flex-1 p-8 overflow-auto">
        <div class="glass rounded-3xl shadow-xl border border-zinc-100 dark:border-zinc-800 overflow-hidden">
          
          <!-- Action Bar -->
          <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 px-8 py-5">
            <div class="flex items-center gap-4">
              <select class="bg-transparent border border-zinc-300 dark:border-zinc-700 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:border-indigo-500">
                <option>Move to BDM...</option>
              </select>
              <button onclick="impersonate()" 
                      class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-2xl font-medium flex items-center gap-2 hover:shadow-lg transition-all">
                <i class="fa-solid fa-user-secret"></i>
                Impersonate SSWO
              </button>
            </div>

            <div class="flex gap-3">
              <button onclick="addNew()" 
                      class="px-6 py-3 bg-black dark:bg-white dark:text-black text-white rounded-2xl font-semibold flex items-center gap-2 hover:scale-105 transition-all">
                <i class="fa-solid fa-plus"></i> Add Student
              </button>
              <button onclick="deleteSelected()" 
                      class="px-6 py-3 bg-red-600 text-white rounded-2xl font-semibold flex items-center gap-2 hover:scale-105 transition-all">
                <i class="fa-solid fa-trash"></i> Delete
              </button>
            </div>
          </div>

          <!-- Table -->
          <table class="w-full">
            <thead class="bg-zinc-50 dark:bg-zinc-900 sticky top-0 z-10">
              <tr class="border-b border-zinc-200 dark:border-zinc-800">
                <th class="w-12 p-6"><input type="checkbox" class="w-5 h-5 accent-indigo-600"></th>
                <th class="text-left py-6 font-semibold text-zinc-500">ID</th>
                <th class="text-left py-6 font-semibold text-zinc-500">Student Name</th>
                <th class="text-left py-6 font-semibold text-zinc-500">Date</th>
                <th class="text-left py-6 font-semibold text-zinc-500">Notify</th>
                <th class="text-left py-6 font-semibold text-zinc-500">Funding</th>
                <th class="text-left py-6 font-semibold text-zinc-500">Location</th>
                <th class="text-right py-6 pr-8 font-semibold text-zinc-500">Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-zinc-100 dark:divide-zinc-800"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    const students = [
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", color: "blue" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", color: "amber" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", color: "violet" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", color: "emerald" },
    ];

    function renderTable() {
      const tbody = document.getElementById('tableBody');
      tbody.innerHTML = '';

      students.forEach(student => {
        const row = document.createElement('tr');
        row.className = `table-row bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800`;
        
        row.innerHTML = `
          <td class="p-6"><input type="checkbox" class="w-5 h-5 accent-indigo-600"></td>
          <td class="font-mono text-zinc-500">${student.id}</td>
          <td class="font-semibold">${student.name}</td>
          <td class="text-zinc-500">${student.date}</td>
          <td>
            <span class="px-5 py-2 rounded-3xl text-xs font-medium ${student.notify === 'Daily' ? 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300'}">
              ${student.notify}
            </span>
          </td>
          <td>
            <span class="px-5 py-2 bg-gradient-to-r from-purple-100 to-fuchsia-100 dark:from-purple-900 dark:to-fuchsia-900 text-purple-700 dark:text-purple-300 text-xs font-semibold rounded-3xl">
              ${student.funding}
            </span>
          </td>
          <td class="text-sm text-zinc-600 dark:text-zinc-400">${student.location}</td>
          <td class="text-right pr-8">
            <div class="flex flex-wrap gap-1 justify-end">
              <span class="tag px-4 py-1.5 text-xs font-bold rounded-2xl bg-zinc-100 dark:bg-zinc-800">VAL</span>
              <span class="tag px-4 py-1.5 text-xs font-bold rounded-2xl bg-zinc-100 dark:bg-zinc-800">DET</span>
              <span class="tag px-4 py-1.5 text-xs font-bold rounded-2xl bg-zinc-100 dark:bg-zinc-800">LLN</span>
              <span class="tag px-4 py-1.5 text-xs font-bold rounded-2xl bg-emerald-100 text-emerald-700">UCO</span>
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function toggleDark() {
      document.documentElement.classList.toggle('dark');
    }

    function addNew() {
      alert("Add New Student form would open here");
    }

    function deleteSelected() {
      alert("Selected students deleted (Demo)");
    }

    function impersonate() {
      alert("Impersonation Mode Activated");
    }

    window.onload = renderTable;
  </script>
</body>
</html>