<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • Advanced Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
      font-family: 'Inter', system-ui, sans-serif;
    }
    
    .table-row {
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .table-row:hover {
      background-color: #f8fafc;
      transform: translateX(4px);
    }
    
    .dark .table-row:hover {
      background-color: #1f2937;
    }
    
    .tag {
      transition: all 0.2s ease;
    }
    
    .tag:hover {
      transform: scale(1.08);
      box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    }
    
    .glass {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(16px);
    }
    
    .dark .glass {
      background: rgba(30, 41, 59, 0.95);
    }
  </style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 min-h-screen">
  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar (optional modern touch) -->
    <div class="w-72 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 hidden lg:flex flex-col">
      <div class="p-6 border-b border-gray-200 dark:border-gray-800">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">EduManage</h1>
      </div>
      <div class="p-4">
        <div class="space-y-1">
          <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-700 dark:text-blue-300">
            <i class="fa-solid fa-users"></i>
            Pending Students
          </a>
          <!-- More nav items... -->
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- Top Navbar -->
      <nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-8 py-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <h1 class="text-3xl font-semibold tracking-tight">Pending Students</h1>
          <span class="px-3 py-1 text-xs font-medium bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 rounded-full">142 total</span>
        </div>
        
        <div class="flex items-center gap-4">
          <!-- Search -->
          <div class="relative w-80">
            <input type="text" id="searchInput" 
                   class="w-full bg-gray-100 dark:bg-gray-800 border border-transparent focus:border-blue-500 rounded-2xl py-3 px-5 pl-12 text-sm focus:outline-none transition-all"
                   placeholder="Search students...">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-3.5 text-gray-400"></i>
          </div>

          <button onclick="toggleDarkMode()" 
                  class="w-11 h-11 flex items-center justify-center rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
            <i class="fa-solid fa-moon text-xl"></i>
          </button>

          <div class="w-9 h-9 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center text-white font-semibold cursor-pointer">VK</div>
        </div>
      </nav>

      <!-- Controls Bar -->
      <div class="glass border-b border-gray-200 dark:border-gray-800 px-8 py-6 flex flex-wrap gap-4 items-center justify-between">
        <div class="flex flex-wrap gap-4 items-center">
          <!-- Bulk Action -->
          <div class="flex items-center gap-2 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-2xl px-2 py-1">
            <select id="bulkAction" 
                    class="bg-transparent border-0 focus:ring-0 text-sm font-medium py-2 px-4 rounded-xl">
              <option value="">Move to selected BDM...</option>
              <option value="bdm1">BDM - John Doe</option>
              <option value="bdm2">BDM - Sarah Smith</option>
            </select>
          </div>

          <!-- Impersonate -->
          <div class="flex items-center gap-2 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-2xl px-2 py-1">
            <select class="bg-transparent border-0 focus:ring-0 text-sm font-medium py-2 px-4 rounded-xl">
              <option>Select a BDM to Impersonate</option>
            </select>
          </div>

          <button onclick="impersonateSSWO()" 
                  class="px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl text-sm font-semibold flex items-center gap-2 hover:shadow-lg transition-all active:scale-95">
            <i class="fa-solid fa-user-secret"></i>
            Impersonate SSWO
          </button>
        </div>

        <div class="flex items-center gap-3">
          <button onclick="addNewStudent()" 
                  class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-semibold flex items-center gap-2 transition-all active:scale-95 shadow-md">
            <i class="fa-solid fa-plus"></i>
            Add New
          </button>
          
          <button onclick="deleteSelected()" 
                  class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-semibold flex items-center gap-2 transition-all active:scale-95 shadow-md">
            <i class="fa-solid fa-trash"></i>
            Delete
          </button>
        </div>
      </div>

      <!-- Table Container -->
      <div class="flex-1 overflow-auto p-8">
        <!-- Column Toggles -->
        <div class="mb-6 flex items-center justify-between">
          <div class="flex items-center gap-6 text-sm">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 accent-blue-600">
              <span class="text-gray-600 dark:text-gray-400">ID</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 accent-blue-600">
              <span class="text-gray-600 dark:text-gray-400">Name</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 accent-blue-600">
              <span class="text-gray-600 dark:text-gray-400">Application Date</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 accent-blue-600">
              <span class="text-gray-600 dark:text-gray-400">Notify</span>
            </label>
            <!-- Add more toggles as needed -->
          </div>
          
          <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
            <span>Showing <span class="font-semibold text-gray-900 dark:text-white">10</span> of 142</span>
            <div class="flex border border-gray-300 dark:border-gray-700 rounded-xl overflow-hidden">
              <button class="px-4 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">10</button>
              <button class="px-4 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">25</button>
              <button class="px-4 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">50</button>
            </div>
          </div>
        </div>

        <!-- Modern Table -->
        <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-xl shadow-gray-200/50 dark:shadow-none overflow-hidden border border-gray-100 dark:border-gray-800">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-100 dark:border-gray-800">
                <th class="px-6 py-5 text-left w-12"><input type="checkbox" class="w-4 h-4 accent-blue-600"></th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">ID</th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">Student Name</th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">Application Date</th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">Notify</th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">Funding</th>
                <th class="px-6 py-5 text-left font-semibold text-gray-500 dark:text-gray-400">Location</th>
                <th class="px-6 py-5 text-right font-semibold text-gray-500 dark:text-gray-400">Actions</th>
              </tr>
            </thead>
            <tbody id="studentTable" class="divide-y divide-gray-100 dark:divide-gray-800">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex items-center justify-between text-sm">
          <div class="text-gray-500">Page 1 of 15</div>
          <div class="flex gap-2">
            <button class="px-5 py-2 border border-gray-300 dark:border-gray-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-800">Previous</button>
            <button class="px-5 py-2 bg-blue-600 text-white rounded-2xl">1</button>
            <button class="px-5 py-2 border border-gray-300 dark:border-gray-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-800">2</button>
            <button class="px-5 py-2 border border-gray-300 dark:border-gray-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-800">3</button>
            <button class="px-5 py-2 border border-gray-300 dark:border-gray-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-800">Next</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Tailwind script already included via CDN
    function toggleDarkMode() {
      document.documentElement.classList.toggle('dark');
    }

    // Sample data (you can expand this)
    const students = [
      {
        id: 682,
        name: "Ert O BRIEN",
        date: "2026-01-13",
        notify: "Weekly",
        funding: "CSGP",
        location: "LOGAN - Ashley Institute",
        tags: ["VAL", "DET", "LLN", "SP", "HPR", "SA", "SOF", "POI", "IC", "UCO"]
      },
      {
        id: 676,
        name: "Sanjay",
        date: "2026-01-08",
        notify: "Daily",
        funding: "CSTA",
        location: "LOGAN - Ashley Institute",
        tags: ["VAL", "DET", "LLN", "SP", "SA", "SOF", "POI", "IC", "UCO"]
      },
      // Add more as needed...
    ];

    function renderTable() {
      const tbody = document.getElementById('studentTable');
      tbody.innerHTML = '';

      students.forEach(student => {
        const row = document.createElement('tr');
        row.className = 'table-row border-b border-gray-100 dark:border-gray-800 last:border-none';
        
        row.innerHTML = `
          <td class="px-6 py-5"><input type="checkbox" class="w-4 h-4 accent-blue-600"></td>
          <td class="px-6 py-5 font-mono text-gray-500">${student.id}</td>
          <td class="px-6 py-5 font-semibold">${student.name}</td>
          <td class="px-6 py-5 text-gray-500">${student.date}</td>
          <td class="px-6 py-5">
            <span class="inline-flex items-center px-3 py-1 rounded-2xl text-xs font-medium ${student.notify === 'Daily' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300'}">
              ${student.notify}
            </span>
          </td>
          <td class="px-6 py-5">
            <span class="px-4 py-1 bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-2xl">${student.funding}</span>
          </td>
          <td class="px-6 py-5 text-sm text-gray-600 dark:text-gray-400">${student.location}</td>
          <td class="px-6 py-5">
            <div class="flex flex-wrap gap-1 justify-end">
              ${student.tags.map(tag => `
                <span onclick="handleTagClick(this)" class="tag cursor-pointer text-[10px] font-bold px-3 py-1 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 text-gray-700 dark:text-gray-300 hover:from-blue-100 hover:to-indigo-100 dark:hover:from-blue-900 dark:hover:to-indigo-900 transition-all">
                  ${tag}
                </span>
              `).join('')}
            </div>
          </td>
        `;
        tbody.appendChild(row);
      });
    }

    function handleTagClick(el) {
      el.style.background = 'linear-gradient(to right, #22c55e, #86efac)';
      el.style.color = '#052e16';
      setTimeout(() => {
        el.style.background = '';
        el.style.color = '';
      }, 800);
    }

    function addNewStudent() {
      alert("🚀 Add New Student modal would open here (implement with Tailwind modal)");
    }

    function deleteSelected() {
      if (confirm("Delete selected students?")) {
        alert("✅ Selected records deleted (demo)");
      }
    }

    function impersonateSSWO() {
      alert("🔄 Impersonation mode activated (demo)");
    }

    // Initialize
    window.onload = () => {
      renderTable();
      
      // Live search
      document.getElementById('searchInput').addEventListener('input', (e) => {
        // In real app, filter the table rows here
        console.log('Searching for:', e.target.value);
      });
    };
  </script>
</body>
</html>