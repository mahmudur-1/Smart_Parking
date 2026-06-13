<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Smart Parking - Admin Analytics & Reports</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e3b8a",
                        "background-light": "#f8fafc",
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
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>

<body class="bg-background-light text-slate-900 antialiased overflow-hidden">
    
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-72 bg-white border-r border-slate-200 flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out h-full">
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
            
            <nav class="flex-1 px-4 py-2 space-y-1 overflow-y-auto">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="1_Admin_Dashboard.php">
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
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="7_Reports_AdminPart.php">
                    <span class="material-symbols-outlined text-[22px]">bar_chart</span>
                    <span class="text-sm font-medium">Reports</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-slate-200 mt-auto">
                <a href="#profile" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition-colors">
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

        <main class="flex-1 lg:ml-72 flex flex-col h-screen overflow-y-auto w-full">
            
            <header class="h-20 bg-white border-b border-slate-200 flex items-center px-4 md:px-8 sticky top-0 z-10 flex-shrink-0">
                <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors mr-4" onclick="toggleSidebar()">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="flex items-center text-slate-500 text-sm">
                    <span class="hidden sm:inline">Admin</span>
                    <span class="material-symbols-outlined text-xs hidden sm:inline mx-1">chevron_right</span>
                    <span class="text-slate-900 font-bold text-lg md:text-xl">System Analytics</span>
                </div>
            </header>

            <div class="p-4 md:p-8 flex-1 flex flex-col max-w-[1200px] mx-auto w-full">
                <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div class="max-w-2xl">
                        <h2 class="text-slate-900 text-2xl md:text-3xl font-extrabold tracking-tight">System Reports & Analytics</h2>
                        <p class="text-slate-500 mt-1 text-sm md:text-base">View parking reservations, revenue statistics, and occupancy insights.</p>
                    </div>
                    <button onclick="alert('Downloading Comprehensive PDF Report...')" class="flex justify-center items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-bold shadow-md hover:bg-primary/90 hover:shadow-lg transition-all w-full sm:w-auto">
                        <span class="material-symbols-outlined text-xl">download</span>
                        <span>Export Full Report</span>
                    </button>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                                <span class="material-symbols-outlined">event_available</span>
                            </div>
                            <span class="flex items-center text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded text-xs font-bold">
                                <span class="material-symbols-outlined text-sm">trending_up</span> 12%
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Reservations</p>
                        <p class="text-slate-900 text-2xl md:text-3xl font-black mt-1">3,562</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
                                <span class="material-symbols-outlined">monetization_on</span>
                            </div>
                            <span class="flex items-center text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded text-xs font-bold">
                                <span class="material-symbols-outlined text-sm">trending_up</span> 8%
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Earnings</p>
                        <p class="text-slate-900 text-2xl md:text-3xl font-black mt-1">$18,450</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm sm:col-span-2 lg:col-span-1">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-purple-50 rounded-lg text-purple-600">
                                <span class="material-symbols-outlined">pie_chart</span>
                            </div>
                            <span class="flex items-center text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded text-xs font-bold">
                                <span class="material-symbols-outlined text-sm">trending_up</span> 5%
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Average Occupancy</p>
                        <p class="text-slate-900 text-2xl md:text-3xl font-black mt-1">72%</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 flex-1">
                    
                    <div class="lg:col-span-3 bg-white p-4 md:p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-slate-900 font-bold text-lg">Generated Reports</h3>
                            <button onclick="alert('Filtering Reports...')" class="text-primary text-sm font-bold hover:underline flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">filter_list</span>
                                Filter
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto w-full flex-1">
                            <table class="w-full text-left min-w-[600px]">
                                <thead>
                                    <tr class="text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                                        <th class="pb-4 px-4">Report Type</th>
                                        <th class="pb-4 px-4">Date Generated</th>
                                        <th class="pb-4 px-4">Status</th>
                                        <th class="pb-4 px-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-5 px-4 font-bold text-slate-700">Reservations Master Report</td>
                                        <td class="py-5 px-4 text-slate-500 text-sm">10 Mar 2026</td>
                                        <td class="py-5 px-4">
                                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold">Ready</span>
                                        </td>
                                        <td class="py-5 px-4 text-right">
                                            <button onclick="alert('Downloading Reservations Report CSV...')" class="text-primary p-2 hover:bg-primary/10 rounded-lg transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined">download</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-5 px-4 font-bold text-slate-700">Earnings & Revenue Report</td>
                                        <td class="py-5 px-4 text-slate-500 text-sm">9 Mar 2026</td>
                                        <td class="py-5 px-4">
                                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold">Ready</span>
                                        </td>
                                        <td class="py-5 px-4 text-right">
                                            <button onclick="alert('Downloading Earnings Report CSV...')" class="text-primary p-2 hover:bg-primary/10 rounded-lg transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined">download</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-5 px-4 font-bold text-slate-700">Occupancy & Traffic Report</td>
                                        <td class="py-5 px-4 text-slate-500 text-sm">8 Mar 2026</td>
                                        <td class="py-5 px-4">
                                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold">Ready</span>
                                        </td>
                                        <td class="py-5 px-4 text-right">
                                            <button onclick="alert('Downloading Occupancy Report CSV...')" class="text-primary p-2 hover:bg-primary/10 rounded-lg transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined">download</span>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <footer class="mt-auto pt-6 pb-2 border-t border-slate-200 text-center flex-shrink-0">
                    <p class="text-slate-500 text-sm font-medium">
                        © 2026 Smart Parking Reservation & Vehicle Management System – Admin Panel
                    </p>
                </footer>
            </div>
        </main>
    </div>

<script>
    // Mobile Sidebar Toggle Logic
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html>