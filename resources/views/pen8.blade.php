<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Ashley Institute • Pending Students</title>
  
  <!-- Tailwind + Bootstrap + Fonts -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <!-- Confetti library for effects -->
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap');
    
    * {
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    body {
      background: #f8fafc;
      overflow-y: auto !important;
      overflow-x: hidden;
      height: auto;
      min-height: 100vh;
    }

    /* SIDEBAR FIXED - exactly as original, no visual changes, only responsive toggle added */
    .sidebar {
      transition: transform 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      will-change: transform;
      z-index: 1000;
    }
    
    /* Side menu styling - exactly original preserved */
    .side-menu {
      list-style: none;
      padding: 1rem 0.75rem;
      margin: 0;
      background: transparent;
      font-family: system-ui, 'Segoe UI', 'Inter', sans-serif;
    }

    .side-menu .slide {
      margin-bottom: 0.25rem;
      border-radius: 1rem;
    }

    .side-menu__item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.85rem 1rem;
      color: #1f2937;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.2s ease;
      border-radius: 0.75rem;
      position: relative;
      cursor: pointer;
    }

    .side-menu__item:hover {
      background: rgba(0, 0, 0, 0.08);
      color: #1e3a8a;
    }

    .side-menu__icon {
      width: 1.6rem;
      font-size: 1.2rem;
      text-align: center;
      color: #854d0e;
      transition: color 0.2s;
    }

    .side-menu__item:hover .side-menu__icon {
      color: #1e3a8a;
    }

    .side-menu__label {
      flex: 1;
      font-size: 0.95rem;
    }

    .angle {
      font-size: 0.7rem;
      color: #854d0e;
      transition: transform 0.2s;
      margin-left: auto;
    }

    .slide.is-expanded > .side-menu__item .angle {
      transform: rotate(180deg);
      color: #1e3a8a;
    }

    .slide-menu {
      list-style: none;
      padding: 0.25rem 0 0.5rem 0;
      margin: 0 0 0 1.8rem;
      background: transparent;
      display: none;
    }

    .slide-menu.open {
      display: block;
    }

    .slide-item {
      display: flex;
      align-items: center;
      padding: 0.55rem 1rem 0.55rem 2rem;
      color: #422006;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 450;
      transition: all 0.2s;
      border-radius: 0.5rem;
      margin: 0.15rem 0;
    }

    .slide-item:hover {
      background: rgba(0, 0, 0, 0.06);
      color: #1e3a8a;
      padding-left: 2rem;
    }

    .side-menu .slide.is-expanded > .side-menu__item {
      background: rgba(30, 58, 138, 0.15);
      color: #1e3a8a;
      font-weight: 600;
    }

    .side-menu .slide.is-expanded > .side-menu__item .side-menu__icon {
      color: #1e3a8a;
    }

    /* Table enhancements */
/* Premium Table Container */
.premium-table-container {
      background: linear-gradient(135deg, #ffffff 0%, #fefce8 100%);
      border-radius: 28px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
      overflow: hidden;
      backdrop-filter: blur(2px);
    }

    /* Animated Header */
    .table thead th {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      color: white;
      font-weight: 600;
      font-size: 0.85rem;
      padding: 18px 12px;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      border-bottom: none;
      position: relative;
      overflow: hidden;
    }

    .table thead th::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s ease;
    }

    .table thead th:hover::before {
      left: 100%;
    }

    /* Premium Row Animation */
    .table tbody tr {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-bottom: 1px solid rgba(226, 232, 240, 0.6);
      animation: fadeInUp 0.4s ease backwards;
      animation-delay: calc(var(--index, 0) * 0.03s);
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .table tbody tr:hover {
      background: linear-gradient(90deg, #fef9e3 0%, #fffbeb 100%) !important;
      transform: scale(1.01) translateY(-2px);
      box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.15);
      cursor: pointer;
    }

    /* Premium Badges */
    .badge-premium {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 40px;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.3px;
      transition: all 0.2s ease;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .badge-daily {
      background: linear-gradient(135deg, #fef3c7, #fde68a);
      color: #92400e;
      border: 1px solid #fbbf24;
    }

    .badge-weekly {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      color: #1e40af;
      border: 1px solid #60a5fa;
    }

    .badge-funding {
      background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
      color: #6b21a5;
      border: 1px solid #c084fc;
    }

    /* Action Buttons Group - Premium Glassmorphism */
    .action-group {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      justify-content: flex-end;
    }

    .action-chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 5px 12px;
      border-radius: 30px;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      cursor: pointer;
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(4px);
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      border: 1px solid rgba(0,0,0,0.08);
    }

    .action-chip:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }

    .chip-val { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; } /* green color */
    .chip-det { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; }
    .chip-lln { background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; border: none; } /* purple color */
    .chip-sp { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; } /* red color */
    .chip-sa { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; }
    .chip-sof { background: linear-gradient(135deg, #facc15, #eab308); color: white; border: none; } /* yellow color */
    .chip-poi { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; }
    .chip-bpo { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; }
    .chip-uco { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; }

    /* Premium Checkbox */
    .premium-checkbox {
      width: 20px;
      height: 20px;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s ease;
      accent-color: #1e3a8a;
      transform: scale(1);
    }

    .premium-checkbox:hover {
      transform: scale(1.15);
      filter: drop-shadow(0 0 4px #3b82f6);
    }

    /* DataTables Custom Styling */
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 40px;
      padding: 8px 16px;
      border: 1px solid #e2e8f0;
      background: white;
      font-size: 0.85rem;
      transition: all 0.2s;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
      outline: none;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 40px !important;
      margin: 0 4px;
      transition: all 0.2s;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important;
      color: white !important;
      border: none !important;
      box-shadow: 0 2px 8px rgba(30,58,138,0.3);
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #f3f4f6 !important;
      transform: translateY(-2px);
    }

    /* Row Selection Animation */
    .row-selected {
      background: linear-gradient(90deg, #dbeafe, #eff6ff) !important;
      animation: pulseGlow 0.4s ease;
    }

    @keyframes pulseGlow {
      0% { box-shadow: 0 0 0 0 rgba(59,130,246,0.4); }
      70% { box-shadow: 0 0 0 6px rgba(59,130,246,0); }
      100% { box-shadow: 0 0 0 0 rgba(59,130,246,0); }
    }

    /* Loading Animation */
    .dataTables_processing {
      background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important;
      color: white !important;
      border-radius: 50px !important;
      font-weight: 600 !important;
    }

    /* Scrollbar Styling */
    .premium-table-container::-webkit-scrollbar {
      height: 8px;
      width: 8px;
    }

    .premium-table-container::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 10px;
    }

    .premium-table-container::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #cbd5e1, #94a3b8);
      border-radius: 10px;
    }

    /* Responsive table and stats */
    @media (max-width: 768px) {
      .dataTables_wrapper .dataTables_length,
      .dataTables_wrapper .dataTables_filter {
        margin-bottom: 1rem;
        text-align: left;
      }
      .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        margin-left: 0;
      }
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
      }
    }
    @media (max-width: 480px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .action-badge-group {
        justify-content: flex-start;
      }
    }
    .stat-card {
      transition: all 0.2s;
    }
    #overlay {
      backdrop-filter: blur(3px);
      transition: all 0.2s;
    }
  </style>

</head>
<body class="bg-gray-50">

  <div class="flex lg:h-screen lg:overflow-hidden relative">

    <!-- SIDEBAR - EXACTLY ORIGINAL STRUCTURE PRESERVED, only added responsive toggle classes -->
    <aside id="sidebar" class="sidebar w-72 bg-yellow-400 border-r border-yellow-500 shadow-2xl flex flex-col fixed lg:relative h-full z-50 transition-transform duration-300 -translate-x-full lg:translate-x-0">
      <div class="p-6 h-20 border-b border-yellow-300 bg-[#1e3a8a]">
        <img src="https://ash.edu.au/wp-content/uploads/2025/05/Asset-1@10000x-1-1-scaled.png" alt="Logo" class="h-12">
      </div>

      <div class="p-6 border-b border-yellow-300">
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Admin" class="w-12 h-12 rounded-2xl object-cover border-2 border-yellow-600">
          <div>
            <h4 class="font-semibold text-gray-900">Admin Wesley</h4>
            <p class="text-sm text-emerald-700">Welcome Admin</p>
          </div>
        </div>
      </div>

      <ul class="side-menu">
        <!-- Staff/BDM (Active/Expanded) -->
        <li class="slide is-expanded">
          <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon fa fa-sitemap"></i>
            <span class="side-menu__label">Staff/BDM</span>
            <i class="angle fa-solid fa-chevron-down"></i>
          </a>
          <ul class="slide-menu open" style="display: block;">
            <li><a class="slide-item" href="#">Staff/BDM Details</a></li>
            <li><a class="slide-item" href="#">Add Staff/BDM</a></li>
            <li><a class="slide-item" href="#">Manage Location</a></li>
            <li><a class="slide-item" href="#">Manage Fundings</a></li>
            <li><a class="slide-item" href="#">Manage Course</a></li>
            <li><a class="slide-item" href="#">Course Funding Matrix</a></li>
          </ul>
        </li>

        <!-- Students -->
        <li class="slide">
          <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon fas fa-user-graduate"></i>
            <span class="side-menu__label">Students</span>
            <i class="angle fa-solid fa-chevron-down"></i>
          </a>
          <ul class="slide-menu" style="display: none;">
            <li><a class="slide-item" href="#">Pending Students</a></li>
            <li><a class="slide-item" href="#">Completed Students</a></li>
            <li><a class="slide-item" href="#">Unsuccessful Students</a></li>
            <li><a class="slide-item" href="#">Add New Student</a></li>
          </ul>
        </li>

        <li class="slide">
          <a class="side-menu__item" href="#">
            <i class="side-menu__icon fa fa-file"></i>
            <span class="side-menu__label">Document Template Library</span>
          </a>
        </li>

        <li class="slide">
          <a class="side-menu__item" href="#">
            <i class="side-menu__icon fa fa-file-excel"></i>
            <span class="side-menu__label">Student Report</span>
          </a>
        </li>
      </ul>

      <div class="p-6 border-t border-yellow-300 mt-auto">
        <button onclick="logoutAction()" class="w-full flex items-center justify-center gap-3 bg-red-600 text-white hover:bg-red-700 py-3 rounded-2xl font-medium transition-all">
          <i class="fa-solid fa-power-off"></i> Logout
        </button>
      </div>
    </aside>

    <!-- Overlay for mobile -->
    <div id="overlay" onclick="closeSidebarOnMobile()" class="hidden lg:hidden fixed inset-0 bg-black/50 z-40"></div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col overflow-hidden w-full">
      <!-- HEADER with mobile toggle button -->
      <header class="h-20 bg-[#1e3a8a] text-white px-4 sm:px-6 flex items-center justify-between shadow-lg sticky top-0 z-30">
        <div class="flex items-center gap-3">
          <!-- Mobile menu toggle button (visible only on small screens) -->
          <button id="mobileMenuToggle" class="lg:hidden text-2xl focus:outline-none hover:bg-white/20 p-2 rounded-full transition">
            <i class="fa-solid fa-bars"></i>
          </button>
          <h1 class="text-xl sm:text-2xl font-semibold">Pending Students</h1>
          <span class="px-4 py-1 bg-white/20 text-white text-sm font-medium rounded-3xl hidden sm:inline-block">157 Applications</span>
        </div>

        <div class="flex items-center gap-3 sm:gap-6">
          <select class="bg-white/10 border border-white/30 text-white rounded-3xl px-4 py-2 outline-none text-sm hidden md:block">
            <option selected>Ashley Institute of Training</option>
          </select>
          <button onclick="launchConfetti()" class="text-xl sm:text-2xl hover:scale-110 transition-transform">✨</button>
          <div class="flex items-center gap-3">
            <div class="text-right hidden xs:block sm:block">
              <p class="font-medium text-sm">Admin</p>
              <p class="text-xs opacity-75">Administrator</p>
            </div>
            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-9 h-9 rounded-2xl border border-white/50 object-cover">
          </div>
        </div>
      </header>

      <!-- Stats Cards (fully responsive) -->
      <div class="stats-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 p-4 md:p-8">
  
        <!-- Card 1: High Priority -->
        <div class="stat-card rounded-3xl p-6 bg-white/90 backdrop-blur-sm border border-white/50 shadow-xl hover:shadow-2xl transition-all duration-500 group"
            onclick="animateCardClick(this, 'high-priority')">
          <div class="flex items-start justify-between mb-3">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 text-white shadow-lg">
              <i class="fa-solid fa-flag-checkered text-xl"></i>
            </div>
            <div class="text-right">
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-violet-100 text-violet-700 animate-pulse">🔥 Urgent</span>
            </div>
          </div>
          <p class="text-gray-500 text-sm font-medium tracking-wide mb-1">HIGH PRIORITY</p>
          <div class="stat-number text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-violet-600 to-purple-600 bg-clip-text text-transparent mt-1">
            52
          </div>
          <div class="flex items-center gap-2 mt-3">
            <i class="fa-solid fa-arrow-up text-emerald-500 text-sm"></i>
            <span class="text-xs text-emerald-600 font-semibold">+12%</span>
            <span class="text-xs text-gray-400">vs last week</span>
          </div>
          <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-violet-500 to-purple-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </div>

        <!-- Card 2: Daily Notify -->
        <div class="stat-card rounded-3xl p-6 bg-white/90 backdrop-blur-sm border border-white/50 shadow-xl hover:shadow-2xl transition-all duration-500 group"
            onclick="animateCardClick(this, 'daily-notify')">
          <div class="flex items-start justify-between mb-3">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-lg">
              <i class="fa-solid fa-bell text-xl"></i>
            </div>
            <div class="text-right">
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">📢 Active</span>
            </div>
          </div>
          <p class="text-gray-500 text-sm font-medium tracking-wide mb-1">DAILY NOTIFY</p>
          <div class="stat-number text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent mt-1">
            94
          </div>
          <div class="flex items-center gap-2 mt-3">
            <i class="fa-solid fa-arrow-up text-emerald-500 text-sm"></i>
            <span class="text-xs text-emerald-600 font-semibold">+8%</span>
            <span class="text-xs text-gray-400">new notifications</span>
          </div>
          <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </div>

        <!-- Card 3: This Week -->
        <div class="stat-card rounded-3xl p-6 bg-white/90 backdrop-blur-sm border border-white/50 shadow-xl hover:shadow-2xl transition-all duration-500 group"
            onclick="animateCardClick(this, 'this-week')">
          <div class="flex items-start justify-between mb-3">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-teal-500 text-white shadow-lg">
              <i class="fa-solid fa-calendar-week text-xl"></i>
            </div>
            <div class="text-right">
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">📊 Trending</span>
            </div>
          </div>
          <p class="text-gray-500 text-sm font-medium tracking-wide mb-1">THIS WEEK</p>
          <div class="stat-number text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent mt-1">
            138
          </div>
          <div class="flex items-center gap-2 mt-3">
            <i class="fa-solid fa-arrow-up text-emerald-500 text-sm"></i>
            <span class="text-xs text-emerald-600 font-semibold">+23%</span>
            <span class="text-xs text-gray-400">increase</span>
          </div>
          <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </div>

        <!-- Card 4: Conversion Rate (Premium Highlight) -->
        <div class="stat-card rounded-3xl p-6 bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 text-white shadow-xl hover:shadow-2xl transition-all duration-500 group relative overflow-hidden"
            onclick="animateCardClick(this, 'conversion')">
          <!-- Animated background particles -->
          <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-32 h-32 bg-white rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-40 h-40 bg-yellow-300 rounded-full blur-3xl animate-pulse delay-700"></div>
          </div>
          
          <div class="flex items-start justify-between mb-3 relative z-10">
            <div class="stat-icon bg-white/20 backdrop-blur-md text-white shadow-lg border border-white/30">
              <i class="fa-solid fa-chart-line text-xl"></i>
            </div>
            <div class="text-right">
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white">🏆 Record High</span>
            </div>
          </div>
          <p class="text-white/80 text-sm font-medium tracking-wide mb-1 relative z-10">CONVERSION RATE</p>
          <div class="stat-number text-5xl md:text-6xl font-extrabold text-white mt-1 relative z-10 flex items-baseline gap-1">
            82<span class="text-2xl">%</span>
          </div>
          <div class="flex items-center gap-2 mt-3 relative z-10">
            <i class="fa-solid fa-chart-simple text-emerald-300 text-sm"></i>
            <span class="text-xs text-emerald-200 font-semibold">+5.2%</span>
            <span class="text-xs text-white/60">conversion uplift</span>
          </div>
          <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/30 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
          
          <!-- Sparkle animation -->
          <div class="absolute top-2 right-2 text-yellow-300 animate-ping opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <i class="fa-solid fa-star text-xs"></i>
          </div>
        </div>

      </div>

      <!-- Filter & Action Bar -->
        <div class="p-5 border-b h-10 flex flex-col md:flex-row gap-4 justify-between items-start md:items-center bg-gray-300">
          <div class="flex flex-wrap gap-3 w-full md:w-auto">
            <select class="border bg-gray-200 border-gray-300 rounded-3xl px-5 py-2.5 text-sm focus:outline-none focus:border-violet-500">
              <option>Select a BDM to Impersonate</option>
              <option>John Carter</option>
              <option>Sarah Lee</option>
            </select>
            <select class="border bg-gray-200 border-gray-300 rounded-3xl px-5 py-2.5 text-sm focus:outline-none focus:border-violet-500">
              <option>Impersonate SSWO</option>
              <option>SSWO Amanda</option>
            </select>
          </div>
          <div class="flex gap-3 w-full md:w-auto">
            <button onclick="addNewStudent()" class="px-5 py-2.5 bg-black text-white rounded-3xl font-medium flex items-center gap-2 hover:bg-gray-800 transition-all text-sm">
              <i class="fa-solid fa-plus"></i> Add New
            </button>
            <button onclick="deleteSelectedRows()" class="px-5 py-2.5 bg-red-600 text-white rounded-3xl font-medium hover:bg-red-700 transition-all text-sm">
              Delete
            </button>
          </div>
        </div>

      <!-- Table Container -->
      <div class="flex-1 p-4 md:p-8 overflow-auto bg-gray-50">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
          <!-- DataTable with horizontal scroll on mobile -->
          <div class="premium-table-container overflow-x-auto w-full">
            <table id="premiumTable" class="table table-hover w-full mb-0">
              <thead>
                <tr>
                  <th class="w-10 text-center"><input type="checkbox" id="selectAllCheckbox" class="premium-checkbox"></th>
                  <th><i class="fa-solid fa-hashtag mr-2"></i> ID</th>
                  <th><i class="fa-solid fa-user-graduate mr-2"></i> Student Name</th>
                  <th><i class="fa-solid fa-calendar mr-2"></i> Date</th>
                  <th><i class="fa-solid fa-bell mr-2"></i> Notify</th>
                  <th><i class="fa-solid fa-coins mr-2"></i> Funding</th>
                  <th><i class="fa-solid fa-location-dot mr-2"></i> Campus</th>
                  <th><i class="fa-solid fa-bolt mr-2"></i> Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>

  <script>
    // Student dataset (original + few more)
    const studentsData = [
    { id: 682, name: "Ert O BRIEN", date: "2026-01-13", notify: "Weekly", funding: "CSGP", location: "LOGAN - Ashley Institute", priority: "high" },
    { id: 676, name: "Sanjay Verma", date: "2026-01-08", notify: "Daily", funding: "CSTA", location: "LOGAN - Ashley Institute", priority: "daily" },
    { id: 675, name: "Vanith Raj", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", priority: "daily" },
    { id: 674, name: "Vijiya Kumar", date: "2026-01-07", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", priority: "daily" },
    { id: 673, name: "Jaya SHREE", date: "2026-01-06", notify: "Daily", funding: "CSGP", location: "LOGAN - Ashley Institute", priority: "daily" },
    { id: 700, name: "Michael Chen", date: "2026-01-15", notify: "Weekly", funding: "VET", location: "BRISBANE - Ashley Institute", priority: "high" },
    { id: 701, name: "Sarah Johnson", date: "2026-01-14", notify: "Daily", funding: "CSGP", location: "SUNSHINE COAST", priority: "daily" },
    { id: 702, name: "Liam O'Connor", date: "2026-01-12", notify: "Weekly", funding: "CSTA", location: "LOGAN - Ashley Institute", priority: "high" },
    { id: 703, name: "Emma Watson", date: "2026-01-11", notify: "Daily", funding: "CSGP", location: "NORTH LAKES - Ashley Institute", priority: "daily" },
    { id: 704, name: "Oliver Twist", date: "2026-01-10", notify: "Weekly", funding: "VET", location: "BRISBANE - Ashley Institute", priority: "high" }
  ];

  let dataTable = null;

  // Premium Action Badges Render
  function renderPremiumActions() {
    return `<div class="action-group">
      <span class="action-chip chip-val" onclick="actionClick('VAL')"><i class="fa-solid fa-check-circle mr-1"></i> VAL</span>
      <span class="action-chip chip-det" onclick="actionClick('DET')"><i class="fa-solid fa-search mr-1"></i> DET</span>
      <span class="action-chip chip-lln" onclick="actionClick('LLN')"><i class="fa-solid fa-language mr-1"></i> LLN</span>
      <span class="action-chip chip-sp" onclick="actionClick('SP')"><i class="fa-solid fa-star mr-1"></i> SP</span>
      <span class="action-chip chip-sa" onclick="actionClick('SA')"><i class="fa-solid fa-shield mr-1"></i> SA</span>
      <span class="action-chip chip-sof" onclick="actionClick('SOF')"><i class="fa-solid fa-file-invoice mr-1"></i> SOF</span>
      <span class="action-chip chip-poi" onclick="actionClick('POI')"><i class="fa-solid fa-flag mr-1"></i> POI</span>
      <span class="action-chip chip-bpo" onclick="actionClick('BPO')"><i class="fa-solid fa-briefcase mr-1"></i> BPO</span>
      <span class="action-chip chip-uco" onclick="actionClick('UCO')"><i class="fa-solid fa-chart-line mr-1"></i> UCO</span>
    </div>`;
  }

  // Action click handler with animation
  window.actionClick = (action) => {
    // Ripple effect simulation
    const btn = event.target.closest('.action-chip');
    if (btn) {
      btn.style.transform = 'scale(0.95)';
      setTimeout(() => { btn.style.transform = ''; }, 150);
    }
    
    // Confetti on action
    canvasConfetti({
      particleCount: 30,
      spread: 45,
      origin: { y: 0.7 },
      colors: ['#10b981', '#3b82f6', '#8b5cf6']
    });
    
    console.log(`Action triggered: ${action}`);
    // You can replace with actual functionality
  };

  // Initialize Premium DataTable
  function initPremiumTable() {
    if ($.fn.DataTable.isDataTable('#premiumTable')) {
      dataTable.destroy();
    }
    
    dataTable = $('#premiumTable').DataTable({
      data: studentsData,
      columns: [
        { 
          data: null, 
          render: (data, type, row) => `<input type="checkbox" class="row-checkbox premium-checkbox" data-id="${row.id}">`,
          orderable: false,
          className: 'text-center'
        },
        { 
          data: 'id',
          render: (data) => `<span class="font-mono font-semibold text-indigo-600">#${data}</span>`
        },
        { 
          data: 'name',
          render: (data) => `<span class="font-semibold text-gray-800">${data}</span> <i class="fa-solid fa-verified text-blue-400 text-xs"></i>`
        },
        { 
          data: 'date',
          render: (data) => `<span class="text-gray-600"><i class="fa-regular fa-calendar-alt mr-1"></i> ${data}</span>`
        },
        { 
          data: 'notify', 
          render: (d) => `<span class="badge-premium ${d === 'Daily' ? 'badge-daily' : 'badge-weekly'}">
                            <i class="fa-solid ${d === 'Daily' ? 'fa-bell' : 'fa-clock'} mr-1"></i> ${d}
                          </span>`
        },
        { 
          data: 'funding', 
          render: (d) => `<span class="badge-premium badge-funding">
                            <i class="fa-solid fa-dollar-sign mr-1"></i> ${d}
                          </span>`
        },
        { 
          data: 'location',
          render: (data) => `<span class="text-gray-700"><i class="fa-solid fa-building mr-1 text-amber-600"></i> ${data}</span>`
        },
        { 
          data: null, 
          render: () => renderPremiumActions(),
          orderable: false,
          className: 'text-end'
        }
      ],
      pageLength: 8,
      responsive: false,
      scrollX: true,
      autoWidth: true,
      language: {
        search: "<i class='fa-solid fa-magnifying-glass mr-2'></i> Premium Search:",
        lengthMenu: "<i class='fa-solid fa-list mr-2'></i> Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ premium students",
        infoEmpty: "No students found",
        infoFiltered: "(filtered from _MAX_ total records)",
        paginate: {
          first: "<i class='fa-solid fa-angles-left'></i>",
          last: "<i class='fa-solid fa-angles-right'></i>",
          previous: "<i class='fa-solid fa-chevron-left'></i>",
          next: "<i class='fa-solid fa-chevron-right'></i>"
        },
        zeroRecords: "✨ No matching students found"
      },
      drawCallback: function(settings) {
        // Add animation delay to rows
        $('#premiumTable tbody tr').each(function(index) {
          $(this).css('animation-delay', `${index * 0.03}s`);
          $(this).attr('data-index', index);
        });
        
        attachSelectAllHandler();
        attachRowClickAnimation();
      },
      initComplete: function() {
        // Add premium styling to wrapper elements
        $('.dataTables_filter input').addClass('premium-search-input');
        $('.dataTables_length select').addClass('premium-select');
        $('.dataTables_info').addClass('text-sm text-gray-500 font-medium mt-3');
        $('.dataTables_paginate').addClass('mt-3');
      }
    });
  }

  // Row click animation
  function attachRowClickAnimation() {
    $('#premiumTable tbody tr').off('click').on('click', function(e) {
      // Don't trigger if clicking on checkbox or action buttons
      if ($(e.target).is('.row-checkbox') || $(e.target).closest('.action-chip').length) {
        return;
      }
      
      $(this).addClass('row-selected');
      setTimeout(() => {
        $(this).removeClass('row-selected');
      }, 400);
      
      // Small confetti burst on row click
      canvasConfetti({
        particleCount: 15,
        spread: 30,
        origin: { y: 0.6 },
        startVelocity: 8,
        colors: ['#fbbf24', '#3b82f6', '#10b981']
      });
    });
  }

  // Select All Handler with animation
  function attachSelectAllHandler() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    if (!selectAllCheckbox) return;
    
    const newCheckbox = selectAllCheckbox.cloneNode(true);
    selectAllCheckbox.parentNode.replaceChild(newCheckbox, selectAllCheckbox);
    const finalSelectAll = document.getElementById('selectAllCheckbox');
    
    finalSelectAll.addEventListener('change', function(e) {
      const isChecked = e.target.checked;
      $('.row-checkbox').prop('checked', isChecked);
      
      // Animate rows when select all
      if (isChecked) {
        $('.row-checkbox').each(function() {
          $(this).closest('tr').addClass('row-selected');
        });
        setTimeout(() => {
          $('.row-checkbox').closest('tr').removeClass('row-selected');
        }, 300);
      }
    });
    
    $('.row-checkbox').off('change').on('change', function() {
      const total = $('.row-checkbox').length;
      const checked = $('.row-checkbox:checked').length;
      if (finalSelectAll) {
        finalSelectAll.checked = (total === checked);
        finalSelectAll.indeterminate = (checked > 0 && checked < total);
      }
      
      // Animate individual row selection
      if ($(this).is(':checked')) {
        $(this).closest('tr').addClass('row-selected');
        setTimeout(() => {
          $(this).closest('tr').removeClass('row-selected');
        }, 250);
      }
    });
  }

  // Delete selected rows with animation
  window.deleteSelectedRows = function() {
    const selectedIds = [];
    $('.row-checkbox:checked').each(function() {
      const id = $(this).data('id');
      if (id) selectedIds.push(Number(id));
    });
    
    if (selectedIds.length === 0) {
      // Shake animation for no selection
      $('.premium-table-container').addClass('animate-shake');
      setTimeout(() => $('.premium-table-container').removeClass('animate-shake'), 500);
      alert("✨ Please select students to delete");
      return;
    }
    
    // Animate row removal
    $('.row-checkbox:checked').each(function() {
      const row = $(this).closest('tr');
      row.css({
        'animation': 'fadeOutUp 0.3s ease forwards'
      });
    });
    
    setTimeout(() => {
      const newData = studentsData.filter(s => !selectedIds.includes(s.id));
      studentsData.length = 0;
      studentsData.push(...newData);
      dataTable.clear();
      dataTable.rows.add(studentsData);
      dataTable.draw();
      
      // Celebration confetti on delete
      canvasConfetti({
        particleCount: 80,
        spread: 55,
        origin: { y: 0.5 },
        colors: ['#ef4444', '#fbbf24', '#ffffff']
      });
    }, 250);
  };

  // Add new student with animation
  window.addNewStudent = function() {
    canvasConfetti({
      particleCount: 120,
      spread: 70,
      origin: { y: 0.6 },
      colors: ['#10b981', '#3b82f6', '#fbbf24']
    });
    alert("✨ Add New Student - Premium Modal Opening");
  };

  // Trigger confetti celebration
  window.triggerConfetti = function() {
    canvasConfetti({
      particleCount: 200,
      spread: 100,
      origin: { y: 0.5 },
      startVelocity: 20,
      colors: ['#1e3a8a', '#3b82f6', '#fbbf24', '#10b981', '#8b5cf6']
    });
    setTimeout(() => {
      canvasConfetti({
        particleCount: 100,
        spread: 60,
        origin: { y: 0.3 },
        startVelocity: 15
      });
    }, 150);
  };

  // Add custom animation keyframes
  const styleSheet = document.createElement("style");
  styleSheet.textContent = `
    @keyframes fadeOutUp {
      from {
        opacity: 1;
        transform: translateY(0);
      }
      to {
        opacity: 0;
        transform: translateY(-20px);
      }
    }
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
    .animate-shake {
      animation: shake 0.3s ease-in-out;
    }
    .premium-search-input {
      border-radius: 40px !important;
      padding: 10px 20px !important;
      width: 280px !important;
      border: 2px solid #e2e8f0 !important;
      transition: all 0.3s !important;
    }
    .premium-search-input:focus {
      border-color: #3b82f6 !important;
      box-shadow: 0 0 0 4px rgba(59,130,246,0.15) !important;
      width: 320px !important;
    }
    .premium-select {
      border-radius: 40px !important;
      padding: 8px 16px !important;
      border: 2px solid #e2e8f0 !important;
      background: white;
    }
    .dataTables_wrapper .dataTables_filter {
      margin-bottom: 20px;
    }
    .dataTables_wrapper .dataTables_length {
      margin-bottom: 20px;
    }
  `;
  document.head.appendChild(styleSheet);

    function addNewStudent() {
      launchConfetti();
      alert("Add New Student modal opened");
    }

    function launchConfetti() {
      canvasConfetti({ particleCount: 150, spread: 70, origin: { y: 0.6 } });
    }

    function logoutAction() {
      launchConfetti();
      alert("Logged out successfully");
    }

    // Sidebar Toggle functionality (fully responsive, no UI break)
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    
    function openSidebarMobile() {
      if (window.innerWidth < 1024) {
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    }
    
    function closeSidebarOnMobile() {
      if (window.innerWidth < 1024) {
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
      }
    }
    
    if (mobileToggle) {
      mobileToggle.addEventListener('click', openSidebarMobile);
    }
    if (overlay) {
      overlay.addEventListener('click', closeSidebarOnMobile);
    }
    
    // Reset sidebar on window resize (LG screens)
    window.addEventListener('resize', function() {
      if (window.innerWidth >= 1024) {
        sidebar.classList.remove('-translate-x-full', 'translate-x-0');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
      } else {
        // If sidebar is open on resize keep it or close? keep consistent
        if (!sidebar.classList.contains('-translate-x-full') && !sidebar.classList.contains('translate-x-0')) {
          // do nothing
        }
      }
    });
    
    // Dropdown toggle for sidebar (original behavior preserved)
    document.querySelectorAll('[data-toggle="slide"]').forEach(toggle => {
      toggle.addEventListener('click', function(e) {
        e.preventDefault();
        const parentSlide = this.closest('.slide');
        if (!parentSlide) return;
        const submenu = parentSlide.querySelector('.slide-menu');
        if (!submenu) return;
        
        if (parentSlide.classList.contains('is-expanded')) {
          parentSlide.classList.remove('is-expanded');
          submenu.style.display = 'none';
          submenu.classList.remove('open');
        } else {
          parentSlide.classList.add('is-expanded');
          submenu.style.display = 'block';
          submenu.classList.add('open');
        }
      });
    });
    
    // Initialize submenu states
    document.querySelectorAll('.slide-menu').forEach(menu => {
      const parent = menu.closest('.slide');
      if (parent && parent.classList.contains('is-expanded')) {
        menu.style.display = 'block';
        menu.classList.add('open');
      } else {
        menu.style.display = 'none';
      }
    });
    
    // Initialize DataTable on load
    $(document).ready(function() {
      initPremiumTable();
    });
    
    // Expose globals
    window.addNewStudent = addNewStudent;
    window.deleteSelectedRows = deleteSelectedRows;
    window.launchConfetti = launchConfetti;
    window.logoutAction = logoutAction;
    window.closeSidebarOnMobile = closeSidebarOnMobile;


    // state card codes
    function animateNumber(element, target, duration = 800) {
    let start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const updateNumber = () => {
      current += increment;
      if (current < target) {
        element.textContent = Math.floor(current);
        requestAnimationFrame(updateNumber);
      } else {
        element.textContent = target;
      }
    };
    
    updateNumber();
  }

  // Trigger counter animations when cards come into view
  const observerOptions = {
    threshold: 0.3,
    rootMargin: '0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const card = entry.target;
        const numberElement = card.querySelector('.stat-number');
        if (numberElement && !card.dataset.animated) {
          card.dataset.animated = 'true';
          const originalText = numberElement.innerText;
          const targetNumber = parseInt(originalText.replace(/[^0-9]/g, ''));
          if (!isNaN(targetNumber)) {
            // Store original text but animate number
            const numberOnly = numberElement.cloneNode(true);
            animateNumber(numberOnly, targetNumber, 800);
            numberElement.textContent = targetNumber;
          }
        }
      }
    });
  }, observerOptions);
  
  // Card click animation with confetti
  function animateCardClick(element, cardType) {
    // Add ripple effect
    element.style.transform = 'scale(0.98)';
    setTimeout(() => {
      element.style.transform = '';
    }, 150);
    
    // Trigger confetti based on card type
    if (cardType === 'conversion') {
      canvasConfetti({
        particleCount: 150,
        spread: 70,
        origin: { y: 0.6 },
        colors: ['#a855f7', '#ec4899', '#fbbf24', '#ffffff'],
        startVelocity: 20
      });
    } else {
      canvasConfetti({
        particleCount: 60,
        spread: 45,
        origin: { y: 0.7 },
        colors: ['#8b5cf6', '#f59e0b', '#10b981']
      });
    }
    
    // Optional: Add console log for debugging
    console.log(`✨ Stats card clicked: ${cardType}`);
  }
  
  // Apply intersection observer to all stat cards
  document.querySelectorAll('.stat-card').forEach(card => {
    observer.observe(card);
    
    // Add hover sound effect visualization (visual only - no sound)
    card.addEventListener('mouseenter', () => {
      const icon = card.querySelector('.stat-icon');
      if (icon) {
        icon.style.transform = 'scale(1.1) rotate(5deg)';
      }
    });
    
    card.addEventListener('mouseleave', () => {
      const icon = card.querySelector('.stat-icon');
      if (icon) {
        icon.style.transform = 'scale(1) rotate(0deg)';
      }
    });
  });
  
  // Initialize counters on page load for visible cards
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.querySelectorAll('.stat-card').forEach(card => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          const numberElement = card.querySelector('.stat-number');
          if (numberElement && !card.dataset.animated) {
            card.dataset.animated = 'true';
            const targetNumber = parseInt(numberElement.innerText.replace(/[^0-9]/g, ''));
            if (!isNaN(targetNumber)) {
              animateNumber(numberElement, targetNumber, 800);
            }
          }
        }
      });
    }, 200);
  });
  
  // Optional: Hover particle effect for premium card
  const premiumCard = document.querySelector('.bg-gradient-to-br.from-violet-600');
  if (premiumCard) {
    premiumCard.addEventListener('mousemove', (e) => {
      const rect = premiumCard.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width) * 100;
      const y = ((e.clientY - rect.top) / rect.height) * 100;
      premiumCard.style.setProperty('--mouse-x', `${x}%`);
      premiumCard.style.setProperty('--mouse-y', `${y}%`);
    });
  }
  </script>
</body>
</html>