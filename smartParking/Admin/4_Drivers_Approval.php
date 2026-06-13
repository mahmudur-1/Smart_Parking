<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Smart Parking - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e3b8a",
                        "secondary": "#10b981",
                        "background-light": "#f8fafc",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>

<body class="bg-background-light font-display text-slate-900 overflow-hidden">
    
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
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="3_Parking_Locations.php">
                    <span class="material-symbols-outlined text-[22px]">location_on</span>
                    <span class="text-sm font-medium">Parking Locations</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="4_Drivers_Approval.php">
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
                        <p class="text-sm font-medium truncate text-slate-800">System Admin</p>
                        <p class="text-xs text-slate-500 truncate">admin@smartparking.io</p>
                    </div>
                </a>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72 w-full flex flex-col h-screen overflow-y-auto min-w-0">
            
            <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-4 sticky top-0 z-10 flex flex-wrap justify-between items-center gap-4 flex-shrink-0">
                <div class="flex items-center gap-4 min-w-0">
                    <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight truncate">Driver Approval</h2>
                        <p class="text-slate-500 text-sm mt-1 hidden sm:block">Review and approve driver registrations.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 md:gap-3">
                    <button class="flex items-center gap-1 md:gap-2 px-3 md:px-4 py-2 border border-slate-200 rounded-lg bg-white text-xs md:text-sm font-medium hover:bg-slate-50 transition-all">
                        <span class="material-symbols-outlined text-sm hidden sm:block">filter_list</span>
                        <span>Pending</span>
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                    <div class="h-8 w-px bg-slate-200 mx-1 md:mx-2 hidden sm:block"></div>
                    <button onclick="alert('Exporting Report to CSV...')" class="bg-primary text-white px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm font-semibold hover:bg-primary/90 transition-all shadow-lg shadow-primary/20 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm hidden sm:block">download</span>
                        Export
                    </button>
                </div>
            </header>

            <div class="flex-1 overflow-auto p-4 md:p-8 flex flex-col">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex-1 flex flex-col min-h-[400px]">
                    <div class="overflow-x-auto w-full flex-1">
                        <table class="w-full text-left border-collapse min-w-[700px]">
                            <thead class="sticky top-0 bg-slate-50 z-10">
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">Driver Name</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">Vehicle Number</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 transition-colors row-item">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">AR</div>
                                            <span class="text-sm font-semibold text-slate-900">Ahmed Rahman</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded bg-slate-100 text-xs font-mono font-bold text-slate-700 border border-slate-200">DHK-3456</span>
                                    </td>
                                    <td class="px-6 py-5 status-cell">
                                        <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-bold transition-colors">
                                            <span class="status-dot w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span class="status-text">Pending</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 action-cell">
                                        <div class="flex items-center gap-2">
                                            <button onclick="approveDriver(this)" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all flex items-center justify-center" title="Approve">
                                                <span class="material-symbols-outlined text-lg">check_circle</span>
                                            </button>
                                            <button onclick="rejectDriver(this)" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center" title="Reject">
                                                <span class="material-symbols-outlined text-lg">cancel</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors row-item">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">SA</div>
                                            <span class="text-sm font-semibold text-slate-900">Sarah Ahmed</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded bg-slate-100 text-xs font-mono font-bold text-slate-700 border border-slate-200">DHA-1123</span>
                                    </td>
                                    <td class="px-6 py-5 status-cell">
                                        <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-bold transition-colors">
                                            <span class="status-dot w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span class="status-text">Pending</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 action-cell">
                                        <div class="flex items-center gap-2">
                                            <button onclick="approveDriver(this)" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all flex items-center justify-center" title="Approve">
                                                <span class="material-symbols-outlined text-lg">check_circle</span>
                                            </button>
                                            <button onclick="rejectDriver(this)" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center" title="Reject">
                                                <span class="material-symbols-outlined text-lg">cancel</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="px-4 md:px-6 py-4 border-t border-slate-100 flex items-center justify-between mt-auto bg-white">
                        <p class="text-xs text-slate-500 font-medium">Showing 1 to 2 of 24 entries</p>
                        <div class="flex items-center gap-2">
                            <button class="p-1.5 rounded border border-slate-200 text-slate-400 cursor-not-allowed hover:bg-slate-50 transition-colors"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
                            <button class="w-8 h-8 rounded bg-primary text-white text-xs font-bold">1</button>
                            <button class="w-8 h-8 rounded border border-slate-200 text-xs font-bold hover:bg-slate-50 transition-colors">2</button>
                            <button class="w-8 h-8 rounded border border-slate-200 text-xs font-bold hover:bg-slate-50 transition-colors">3</button>
                            <button class="p-1.5 rounded border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mt-8">
                    <div class="bg-gradient-to-br from-primary to-indigo-700 p-6 rounded-xl text-white shadow-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-primary-100/70 text-sm font-medium">Pending Approvals</p>
                                <h3 class="text-3xl font-black mt-1">12</h3>
                            </div>
                            <span class="material-symbols-outlined text-3xl opacity-50">pending_actions</span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-white/10 flex items-center gap-2 text-xs">
                            <span class="material-symbols-outlined text-xs">trending_up</span>
                            <span>4 new since yesterday</span>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hidden sm:block">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-slate-500 text-sm font-medium">Total Registered</p>
                                <h3 class="text-3xl font-black mt-1">1,248</h3>
                            </div>
                            <span class="material-symbols-outlined text-3xl text-primary/40">groups</span>
                        </div>
                        <p class="text-emerald-500 text-xs font-bold mt-4 flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">arrow_upward</span>
                            12% monthly growth
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hidden lg:block">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-slate-500 text-sm font-medium">Rejection Rate</p>
                                <h3 class="text-3xl font-black mt-1">2.4%</h3>
                            </div>
                            <span class="material-symbols-outlined text-3xl text-rose-400/40">block</span>
                        </div>
                        <p class="text-slate-400 text-xs font-medium mt-4">Maintaining system security</p>
                    </div>
                </div>
                
                <div class="mt-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto hidden sm:block">
                    <h2 class="text-xl font-bold mb-4">Driver Database Dump</h2>
                    <table class="w-full border text-sm text-left">
                        <tr class="bg-gray-100">
                            <th class="border p-2 border-slate-200">Name</th>
                            <th class="border p-2 border-slate-200">Email</th>
                            <th class="border p-2 border-slate-200">Status</th>
                        </tr>
                        <?php
                        $q = mysqli_query($conn,"SELECT * FROM drivers");
                        if($q && mysqli_num_rows($q) > 0) {
                            while($row=mysqli_fetch_assoc($q)){
                        ?>
                        <tr>
                            <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['email']); ?></td>
                            <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['status']); ?></td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='3' class='p-2 text-center text-slate-500 border border-slate-200'>No drivers found in database.</td></tr>"; } ?>
                    </table>
                </div>

            </div>
            
            <footer class="px-4 md:px-8 py-6 border-t border-slate-200 text-center flex-shrink-0">
                <p class="text-slate-500 text-xs font-medium uppercase tracking-widest">Smart Parking Admin Panel</p>
                <p class="text-slate-400 text-[10px] mt-1">© 2024 SmartParking SaaS solutions. All rights reserved.</p>
            </footer>
        </main>
    </div>

<script>
    // Mobile Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Interactive Action Buttons for Approving/Rejecting
    function approveDriver(button) {
        const row = button.closest('tr');
        updateRowStatus(row, 'Approved', 'bg-emerald-50 text-emerald-600', 'bg-emerald-500');
    }

    function rejectDriver(button) {
        const row = button.closest('tr');
        updateRowStatus(row, 'Rejected', 'bg-rose-50 text-rose-600', 'bg-rose-500');
    }

    function updateRowStatus(row, statusText, badgeClasses, dotClass) {
        // Update the Badge styling
        const badge = row.querySelector('.status-badge');
        badge.className = `status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition-colors ${badgeClasses}`;
        
        // Update the Dot inside the badge
        const dot = row.querySelector('.status-dot');
        dot.className = `status-dot w-1.5 h-1.5 rounded-full ${dotClass}`;
        
        // Update Text
        const text = row.querySelector('.status-text');
        text.innerText = statusText;

        // Replace Action Buttons with a 'View Profile' button once processed
        const actionCell = row.querySelector('.action-cell');
        actionCell.innerHTML = `
            <button onclick="alert('Viewing driver profile...')" class="px-4 py-1.5 rounded-lg border border-primary/20 bg-primary/5 text-primary text-xs font-bold hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                View Profile
            </button>
        `;
    }
</script>
</body>
</html>