<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Students • Ashley Institute</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }

    .sidebar { transition: all 0.4s ease; }

    .table thead th {
      background: #f8fafc;
      color: #374151;
      font-weight: 600;
      padding: 16px 12px;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }
    .table tbody tr:hover {
      background: #f0f9ff !important;
      transform: translateY(2px);
    }

    .badge {
      padding: 6px 16px;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .action-btn {
      padding: 5px 12px;
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: 500;
      transition: all 0.2s;
    }
  </style>
</head>
<body class="bg-gray-50">

  <div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-72 bg-yellow-400 border-r border-yellow-500 shadow-2xl flex flex-col fixed lg:relative h-full z-50 lg:z-auto -translate-x-full lg:translate-x-0">
      <div class="p-6 h-20 border-b border-yellow-300 bg-[#1e3a8a]">
        <img src="https://ash.edu.au/wp-content/uploads/2025/05/Asset-1@10000x-1-1-scaled.png" alt="Logo" class="h-12">
      </div>

      <div class="p-6 border-b border-yellow-300">
        <div class="flex items-center gap-4">
          <img src="{{ asset('assets/img/download (14).jpg') }}" alt="Admin" class="w-12 h-12 rounded-2xl object-cover border-2 border-yellow-600">
          <div>
            <h4 class="font-semibold text-gray-900">Admin</h4>
            <p class="text-sm text-emerald-700">Welcome Admin</p>
          </div>
        </div>
      </div>

      <div class="flex-1 overflow-auto p-4 space-y-1">
        <a href="#" class="menu-active flex items-center gap-3 px-4 py-3 bg-white text-violet-700 rounded-2xl font-semibold shadow-sm whitespace-nowrap">
          <i class="fa-solid fa-user-clock"></i> Pending Students
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium whitespace-nowrap">
          <i class="fa-solid fa-check-circle"></i> Approved Students
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium whitespace-nowrap">
          <i class="fa-solid fa-users"></i> All Students
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-white/70 rounded-2xl transition-all text-gray-800 font-medium whitespace-nowrap">
          <i class="fa-solid fa-chart-bar"></i> Reports
        </a>
      </div>

      <div class="p-6 border-t border-yellow-300">
        <button onclick="logout()" class="w-full flex items-center justify-center gap-3 bg-red-600 text-white hover:bg-red-700 py-3 rounded-2xl font-medium transition-all">
          <i class="fa-solid fa-power-off"></i> Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

      <header class="h-20 bg-[#1e3a8a] text-white px-6 flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-4">
          <button onclick="toggleSidebar()" class="lg:hidden text-3xl"><i class="fa-solid fa-bars"></i></button>
          <h1 class="text-2xl font-semibold">Pending Students</h1>
          <span class="px-4 py-1 bg-white/20 text-white text-sm font-medium rounded-3xl">157 Applications</span>
        </div>

        <div class="flex items-center gap-6">
          <select class="bg-white/10 border border-white/30 text-white rounded-3xl px-5 py-2 outline-none hidden md:block">
            <option selected>Ashley Institute of Training</option>
          </select>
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
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 p-8 bg-white border-b">
        <div class="stat-card bg-gray-200 border border-gray-100 rounded-3xl p-6 text-center">
          <p class="text-gray-500 text-sm">High Priority</p>
          <p class="text-5xl font-bold text-violet-600 mt-2">52</p>
        </div>
        <div class="stat-card bg-gray-200 border border-gray-100 rounded-3xl p-6 text-center">
          <p class="text-gray-500 text-sm">Daily Notify</p>
          <p class="text-5xl font-bold text-amber-600 mt-2">94</p>
        </div>
        <div class="stat-card bg-gray-200 border border-gray-100 rounded-3xl p-6 text-center">
          <p class="text-gray-500 text-sm">This Week</p>
          <p class="text-5xl font-bold text-emerald-600 mt-2">138</p>
        </div>
        <div class="stat-card bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white rounded-3xl p-6 text-center">
          <p class="opacity-90 text-sm">Conversion Rate</p>
          <p class="text-5xl font-bold mt-2">82%</p>
        </div>
      </div>

      <!-- Table Container -->
      <div class="flex-1 p-8 overflow-auto">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
          
          <div class="p-6 border-b flex flex-wrap gap-4 justify-between items-center">
            <div class="flex gap-4">
              <select class="border bg-gray-200 border-gray-300 rounded-3xl px-6 py-3 focus:outline-none focus:border-violet-500">
                <option>Select a BDM to Impersonate</option>
              </select>
              <select class="border bg-gray-200 border-gray-300 rounded-3xl px-6 py-3 focus:outline-none focus:border-violet-500">
                <option>Impersonate SSWO</option>
              </select>
            </div>
            <div class="flex gap-4">
              <button onclick="addNew()" class="px-6 py-3 bg-black text-white rounded-3xl font-medium flex items-center gap-2 hover:bg-gray-800 transition-all">
                <i class="fa-solid fa-plus"></i> Add New
              </button>
              <button onclick="deleteSelected()" class="px-6 py-3 bg-red-600 text-white rounded-3xl font-medium hover:bg-red-700 transition-all">
                Delete
              </button>
            </div>
          </div>

          <table id="pendingTable" class="table table-hover w-full mb-0">
            <thead class="bg-gray-50">
              <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>ID</th>
                <th>Student Name</th>
                <th>Date</th>
                <th>Notify</th>
                <th>Funding</th>
                <th>Campus</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div id="overlay" onclick="toggleSidebar()" class="hidden lg:hidden fixed inset-0 bg-black/50 z-40"></div>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>

  <script>
    const students = [
      { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 676, name: "Sanjay", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute" },
      { id: 675, name: "Vanith", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute" },
      { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" },
      { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute" }
    ];

    let table;

    function initializeDataTable() {
      table = $('#pendingTable').DataTable({
        data: students,
        columns: [
          { data: null, render: () => `<input type="checkbox" class="form-check-input">` },
          { data: 'id' },
          { data: 'name' },
          { data: 'date' },
          { data: 'notify', render: d => `<span class="badge ${d === 'Daily' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700'}">${d}</span>` },
          { data: 'funding', render: d => `<span class="badge bg-purple-100 text-purple-700">${d}</span>` },
          { data: 'location' },
          { data: null, render: () => `
            <div class="flex gap-2 justify-end">
              <span class="badge bg-green-500 border-2 border-green-800 text-gray-700 px-3 py-1 cursor-pointer">VAL</span>
              <span class="badge bg-green-500 border-2 border-green-800 text-gray-700 px-3 py-1 cursor-pointer">DET</span>
              <span class="badge bg-green-500 border-2 border-green-800 text-gray-700 px-3 py-1 cursor-pointer">LLN</span>
              <span class="badge bg-red-500 border-2 border-red-800 text-gray-700 px-3 py-1 cursor-pointer">SP</span>
              <span class="badge bg-orange-500 border-2 border-orange-800 text-gray-700 px-3 py-1 cursor-pointer">SA</span>
              <span class="badge bg-green-500 border-2 border-green-800 text-gray-700 px-3 py-1 cursor-pointer">SOF</span>
              <span class="badge bg-red-500 border-2 border-red-800 text-gray-700 px-3 py-1 cursor-pointer">POI</span>
              <span class="badge bg-dark-500 border-2 border-green-800 text-gray-700 px-3 py-1 cursor-pointer">BPO</span>
              <span class="badge bg-emerald-500 border-2 border-green-800 text-emerald-700 px-3 py-1 cursor-pointer">UCO</span>
            </div>
          ` }
        ],
        pageLength: 10,
        responsive: true,
        language: { search: "Search Students" }
      });
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('-translate-x-full');
      document.getElementById('overlay').classList.toggle('hidden');
    }

    function launchConfetti() {
      confetti({ particleCount: 150, spread: 70 });
    }

    function addNew() { launchConfetti(); alert("Add New Student modal opened"); }
    function deleteSelected() { alert("Selected students deleted"); }
    function logout() { alert("Logged out successfully"); }

    window.onload = initializeDataTable;
  </script>
</body>
</html>