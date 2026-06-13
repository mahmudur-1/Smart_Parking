<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Parking Locations Management | Smart Parking Admin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1e3b8a', 
            secondary: '#10B981', 
            background: '#F8FAFC', 
          },
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          borderRadius: {
            'custom': '8px', 
          }
        }
      }
    }
  </script>
  <style data-purpose="custom-layout">
    body { background-color: #F8FAFC; }
    .sidebar-active { background-color: rgba(30, 59, 138, 0.1); border-left: 4px solid #1e3b8a; }
    .gradient-btn { background: linear-gradient(135deg, #1e3b8a 0%, #10B981 100%); }
    .table-row-hover:hover { background-color: #F1F5F9; }
  </style>
</head>

<body class="font-sans text-slate-900 overflow-hidden bg-background">
  
  <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

  <div class="flex h-screen overflow-hidden">
    
    <aside id="sidebar" class="w-72 fixed inset-y-0 left-0 bg-white border-r border-slate-200 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col h-full">
      <div class="p-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white">
            <span class="material-symbols-outlined">local_parking</span>
          </div>
          <div>
            <h1 class="text-primary font-bold text-lg leading-tight">Smart Parking</h1>
            <p class="text-slate-500 text-xs font-medium">Admin Management</p>
          </div>
        </div>
        <button class="lg:hidden text-slate-500 hover:text-slate-800" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="1_Admin_Dashboard.php">
          <span class="material-symbols-outlined text-[22px]">dashboard</span>
          <span class="text-sm font-medium">Dashboard</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="2_Parking_Manager.php">
          <span class="material-symbols-outlined text-[22px]">manage_accounts</span>
          <span class="text-sm font-medium">Parking Managers</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors sidebar-active" href="3_Parking_Locations.php">
          <span class="material-symbols-outlined text-[22px]">location_on</span>
          <span class="text-sm font-medium">Parking Locations</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="4_Drivers_Approval.php">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1">verified_user</span>
          <span class="text-sm font-semibold">Drivers Approval</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="5_Pricing_Rules.php">
          <span class="material-symbols-outlined text-[22px]">payments</span>
          <span class="text-sm font-medium">Pricing Rules</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="6.1_Violations_AdminPart.php">
          <span class="material-symbols-outlined text-[22px]">report_problem</span>
          <span class="text-sm font-medium">Violations</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="7_Reports_AdminPart.php">
          <span class="material-symbols-outlined text-[22px]">bar_chart</span>
          <span class="text-sm font-medium">Reports</span>
        </a>
      </nav>

      <div class="p-4 border-t border-slate-200 mt-auto">
        <a href="#admin-profile" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition-colors">
          <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden">
            <img alt="Admin Avatar" src="https://ui-avatars.com/api/?name=System+Admin&background=1e3b8a&color=fff" />
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium truncate">System Admin</p>
            <p class="text-xs text-slate-500 truncate">admin@smartparking.io</p>
          </div>
        </a>
      </div>
    </aside>

    <main class="flex-1 lg:ml-72 w-full flex flex-col h-screen overflow-y-auto">
      
      <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-4 sticky top-0 z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 flex-shrink-0" data-purpose="header">
        <div class="flex items-center gap-4">
            <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" onclick="toggleSidebar()">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Parking Locations Management</h1>
                <p class="text-slate-500 mt-1 text-sm hidden sm:block">Manage parking areas, total spaces, and pricing information.</p>
            </div>
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <div class="relative flex-1 md:w-64 hidden sm:block">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
              <input class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-custom text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" placeholder="Search locations..." type="text" />
            </div>
            <button onclick="alert('Routing to Add New Location Form...')" class="gradient-btn text-white px-4 py-2 rounded-custom font-semibold flex items-center justify-center gap-2 shadow-lg shadow-blue-900/10 hover:opacity-90 transition-opacity w-full sm:w-auto">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
              Add Location
            </button>
        </div>
      </header>

      <div class="p-4 md:p-8 flex-1 flex flex-col">
          <section class="bg-white rounded-custom border border-slate-200 shadow-sm flex flex-col h-full max-h-[600px] overflow-hidden" data-purpose="locations-table-card">
            
            <div class="overflow-x-auto w-full flex-1">
              <table class="w-full text-left border-collapse min-w-[700px]" id="pricing-table">
                <thead class="sticky top-0 bg-slate-50 z-10 shadow-sm">
                  <tr class="border-b border-slate-200">
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Location</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Spaces</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Price (per hour)</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr class="table-row-hover transition-colors">
                    <td class="px-6 py-4">
                      <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-50 text-primary rounded-custom flex-shrink-0">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                          </svg>
                        </div>
                        <div>
                          <p class="font-semibold text-slate-800">Downtown Parking</p>
                          <p class="text-xs text-slate-400">123 Main St, Central District</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Active</span>
                    </td>
                    <td class="px-6 py-4"><span class="text-slate-700 font-medium">120</span></td>
                    <td class="px-6 py-4"><span class="text-primary font-bold">$3.00/hr</span></td>
                    <td class="px-6 py-4 text-right space-x-2">
                      <button onclick="alert('Routing to Edit Location form...')" class="p-2 text-slate-400 hover:text-primary transition-colors bg-transparent border-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                          <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                      </button>
                      <button onclick="confirm('Are you sure you want to remove this location?')" class="p-2 text-slate-400 hover:text-red-500 transition-colors bg-transparent border-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                          <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                      </button>
                    </td>
                  </tr>
                  <tr class="table-row-hover transition-colors">
                    <td class="px-6 py-4">
                      <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-50 text-primary rounded-custom flex-shrink-0">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                          </svg>
                        </div>
                        <div>
                          <p class="font-semibold text-slate-800">City Mall Parking</p>
                          <p class="text-xs text-slate-400">45 Commerce Blvd, Mall District</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Active</span>
                    </td>
                    <td class="px-6 py-4"><span class="text-slate-700 font-medium">80</span></td>
                    <td class="px-6 py-4"><span class="text-primary font-bold">$2.50/hr</span></td>
                    <td class="px-6 py-4 text-right space-x-2">
                      <button onclick="alert('Routing to Edit Location form...')" class="p-2 text-slate-400 hover:text-primary transition-colors bg-transparent border-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                          <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                      </button>
                      <button onclick="confirm('Are you sure you want to remove this location?')" class="p-2 text-slate-400 hover:text-red-500 transition-colors bg-transparent border-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                          <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-between items-center mt-auto">
              <span class="text-xs text-slate-500">Showing 1 to 2 of 4 results</span>
              <div class="flex gap-2">
                <button class="px-3 py-1 text-xs border border-slate-300 rounded-custom text-slate-400 cursor-not-allowed hover:bg-slate-100 transition-colors">Previous</button>
                <button class="px-3 py-1 text-xs border border-slate-300 rounded-custom text-slate-600 bg-white hover:bg-slate-100 transition-colors">Next</button>
              </div>
            </div>
          </section>

          <div class="mt-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto hidden sm:block">
            <h2 class="text-xl font-bold mb-4">Parking Locations Database Dump</h2>
            <table class="w-full border text-sm text-left">
              <tr class="bg-gray-100">
                <th class="border p-2 border-slate-200">Location Name</th>
                <th class="border p-2 border-slate-200">Capacity</th>
              </tr>
              <?php
              $q = mysqli_query($conn,"SELECT * FROM parking_locations");
              if($q && mysqli_num_rows($q) > 0){
                  while($row=mysqli_fetch_assoc($q)){
              ?>
              <tr>
                <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['location_name']); ?></td>
                <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['capacity']); ?></td>
              </tr>
              <?php } } else { echo "<tr><td colspan='2' class='p-2 text-center text-slate-500 border border-slate-200'>No locations found in database.</td></tr>"; } ?>
            </table>
          </div>

      </div>

      <footer class="mt-auto py-6 px-4 md:px-8 border-t border-slate-200 text-center flex-shrink-0">
        <p class="text-sm text-slate-400">Smart Parking Reservation & Vehicle Management System – Admin Panel</p>
        <p class="text-xs text-slate-300 mt-1">© 2024 SmartPark Inc. All rights reserved.</p>
      </footer>
    </main>
  </div>

<script>
    // 1. Mobile Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html>