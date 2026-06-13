<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Smart Parking - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e3b8a",
                        "background-light": "#f8fafc",
                        "emerald-accent": "#10b981",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="overflow-hidden bg-background-light">
    
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex h-screen overflow-hidden">
        <aside id="sidebar" class="w-72 fixed inset-y-0 left-0 bg-white border-r z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col h-full">
            <div class="p-6 flex items-center justify-between gap-3">
                <a href="1_Admin_Dashboard.php" class="flex items-center gap-3 group cursor-pointer">
                    <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white group-hover:bg-blue-800 transition-colors">
                        <span class="material-symbols-outlined">local_parking</span>
                    </div>
                    <div>
                        <h1 class="text-primary font-bold text-lg leading-tight group-hover:text-blue-800 transition-colors">Smart Parking</h1>
                        <p class="text-slate-500 text-xs font-medium">Admin Management</p>
                    </div>
                </a>
                <button class="lg:hidden text-slate-500 hover:text-slate-800" onclick="toggleSidebar()">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="1_Admin_Dashboard.php">
                    <span class="material-symbols-outlined text-[22px]">dashboard</span>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="2_Parking_Manager.php">
                    <span class="material-symbols-outlined text-[22px]">manage_accounts</span>
                    <span class="text-sm font-medium">Parking Managers</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="3_Parking_Locations.php">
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
                <a href="9_Admin_Profile.php" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden">
                        <img alt="Admin Avatar" src="https://ui-avatars.com/api/?name=System+Admin&background=1e3b8a&color=fff" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate text-slate-800">System Admin</p>
                        <p class="text-xs text-slate-500 truncate">admin@smartparking.io</p>
                    </div>
                </a>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72 w-full h-screen overflow-y-auto flex flex-col">
            <header class="h-20 bg-white text-slate-800 border-b border-slate-200 flex items-center justify-between px-4 md:px-8 flex-shrink-0 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <h2 class="text-xl font-bold text-slate-800">Admin Dashboard</h2>
                </div>
                
                <div class="flex items-center gap-4 md:gap-6">
                    <div class="relative hidden md:block w-64 lg:w-80">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                        <input class="w-full pl-10 pr-4 py-2 bg-slate-100 border-none rounded-lg text-sm focus:ring-2 focus:ring-primary/50" placeholder="Search reservations, drivers..." type="text" />
                    </div>
                    
                    <a href="8_Notifications.php" class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors cursor-pointer flex">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </a>
                    
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <a href="9_Admin_Profile.php" class="bg-slate-200 w-10 h-10 rounded-full bg-cover bg-center cursor-pointer hover:ring-2 hover:ring-primary/50 transition-all block" style="background-image: url('https://ui-avatars.com/api/?name=System+Admin&background=1e3b8a&color=fff')">
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 md:p-8 space-y-8 flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-primary/10 text-primary rounded-lg"><span class="material-symbols-outlined">person</span></div>
                            <span class="text-emerald-500 text-xs font-bold bg-emerald-50 px-2 py-1 rounded-full">+12%</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Drivers</p>
                        <p class="text-3xl font-bold mt-1 text-slate-800">1,248</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-primary/10 text-primary rounded-lg"><span class="material-symbols-outlined">book_online</span></div>
                            <span class="text-emerald-500 text-xs font-bold bg-emerald-50 px-2 py-1 rounded-full">+5%</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Reservations</p>
                        <p class="text-3xl font-bold mt-1 text-slate-800">3,562</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-primary/10 text-primary rounded-lg"><span class="material-symbols-outlined">account_balance_wallet</span></div>
                            <span class="text-emerald-500 text-xs font-bold bg-emerald-50 px-2 py-1 rounded-full">+18%</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Earnings</p>
                        <p class="text-3xl font-bold mt-1 text-slate-800">$18,450</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-primary/10 text-primary rounded-lg"><span class="material-symbols-outlined">sensor_window</span></div>
                            <span class="text-red-500 text-xs font-bold bg-red-50 px-2 py-1 rounded-full">-2%</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Parking Occupancy</p>
                        <p class="text-3xl font-bold mt-1 text-slate-800">72%</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-lg font-bold text-slate-800 truncate">Parking Occupancy Overview</h3>
                            <select class="bg-slate-50 text-slate-700 rounded-lg text-xs font-medium focus:ring-primary/50 ml-2">
                                <option>Last 7 Days</option>
                                <option>Last 30 Days</option>
                            </select>
                        </div>
                        <div class="flex items-end justify-between h-64 px-2 md:px-4">
                            <div class="flex flex-col items-center gap-4 w-full group">
                                <div class="bg-primary/20 hover:bg-primary w-8 md:w-12 rounded-t-lg transition-all duration-300" style="height: 85%;"></div>
                                <span class="text-[10px] md:text-xs font-semibold text-slate-500 truncate text-center">Downtown</span>
                            </div>
                            <div class="flex flex-col items-center gap-4 w-full group">
                                <div class="bg-primary/20 hover:bg-primary w-8 md:w-12 rounded-t-lg transition-all duration-300" style="height: 65%;"></div>
                                <span class="text-[10px] md:text-xs font-semibold text-slate-500 truncate text-center">Center</span>
                            </div>
                            <div class="flex flex-col items-center gap-4 w-full group">
                                <div class="bg-primary/20 hover:bg-primary w-8 md:w-12 rounded-t-lg transition-all duration-300" style="height: 45%;"></div>
                                <span class="text-[10px] md:text-xs font-semibold text-slate-500 truncate text-center">Mall</span>
                            </div>
                            <div class="flex flex-col items-center gap-4 w-full group">
                                <div class="bg-primary/20 hover:bg-primary w-8 md:w-12 rounded-t-lg transition-all duration-300" style="height: 75%;"></div>
                                <span class="text-[10px] md:text-xs font-semibold text-slate-500 truncate text-center">Airport</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Quick Actions</h3>
                        <div class="space-y-4">
                            <a href="3_Parking_Locations.php" class="w-full flex items-center gap-3 p-4 rounded-xl border-2 border-dashed border-slate-200 hover:border-primary/40 hover:bg-primary/5 transition-all group text-left cursor-pointer">
                                <div class="bg-primary/10 text-primary p-2 rounded-lg group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined">add_location</span>
                                </div>
                                <span class="font-semibold text-slate-700">Add Parking Location</span>
                            </a>
                            <a href="2_Parking_Manager.php" class="w-full flex items-center gap-3 p-4 rounded-xl border-2 border-dashed border-slate-200 hover:border-primary/40 hover:bg-primary/5 transition-all group text-left cursor-pointer">
                                <div class="bg-primary/10 text-primary p-2 rounded-lg group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined">person_add</span>
                                </div>
                                <span class="font-semibold text-slate-700">Add Parking Manager</span>
                            </a>
                            <a href="7_Reports_AdminPart.php" class="w-full flex items-center gap-3 p-4 rounded-xl border-2 border-dashed border-slate-200 hover:border-primary/40 hover:bg-primary/5 transition-all group text-left cursor-pointer">
                                <div class="bg-primary/10 text-primary p-2 rounded-lg group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined">summarize</span>
                                </div>
                                <span class="font-semibold text-slate-700">View Reports</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 md:px-8 py-6 border-b border-slate-200 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-800">Recent Reservations</h3>
                        <a href="7_Reports_AdminPart.php" class="text-primary text-sm font-bold hover:underline">View All</a>
                    </div>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left min-w-[700px]">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-bold">
                                <tr>
                                    <th class="px-6 md:px-8 py-4">Driver Name</th>
                                    <th class="px-6 md:px-8 py-4">Vehicle Number</th>
                                    <th class="px-6 md:px-8 py-4">Location</th>
                                    <th class="px-6 md:px-8 py-4">Time</th>
                                    <th class="px-6 md:px-8 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">AR</div>
                                            <span class="font-medium text-slate-800">Ahmed Rahman</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600 font-mono text-sm">DHK-3456</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">City Center Parking</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">2:00 PM – 4:00 PM</td>
                                    <td class="px-6 md:px-8 py-5">
                                        <button onclick="toggleStatus(this)" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span class="status-text">Confirmed</span>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">SM</div>
                                            <span class="font-medium text-slate-800">Sarah Malik</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600 font-mono text-sm">K-9022</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">Downtown Square</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">10:30 AM – 1:30 PM</td>
                                    <td class="px-6 md:px-8 py-5">
                                        <button onclick="toggleStatus(this)" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span class="status-text">Confirmed</span>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">JL</div>
                                            <span class="font-medium text-slate-800">John Lawson</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600 font-mono text-sm">CA-7788</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">Mall Underground</td>
                                    <td class="px-6 md:px-8 py-5 text-slate-600">5:15 PM – 7:45 PM</td>
                                    <td class="px-6 md:px-8 py-5">
                                        <button onclick="toggleStatus(this)" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            <span class="status-text">In-Progress</span>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <footer class="mt-auto py-6 px-4 md:px-8 border-t border-slate-200 text-center">
                <p class="text-sm text-slate-500">Smart Parking Reservation & Vehicle Management System – Admin Dashboard</p>
            </footer>
        </main>
    </div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // FIXED: Continuous cycle for status matching standard flow
    function toggleStatus(btn) {
        const span = btn.querySelector('.status-text');
        const dot = btn.querySelector('span:first-child');
        const currentStatus = span.innerText.trim();
        
        if (currentStatus === 'Pending') {
            span.innerText = 'Confirmed';
            btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500';
        } else if (currentStatus === 'Confirmed') {
            span.innerText = 'In-Progress';
            btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-blue-500';
        } else if (currentStatus === 'In-Progress') {
            span.innerText = 'Completed';
            btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-slate-500';
        } else {
            span.innerText = 'Pending';
            btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-600 text-xs font-bold uppercase tracking-wide cursor-pointer hover:opacity-80 transition-opacity';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-amber-500';
        }
    }
</script>
</body>
</html>