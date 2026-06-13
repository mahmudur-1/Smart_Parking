<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Smart Parking Admin - Violation Categories</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e378a",
                        "accent-orange": "#F59E0B",
                        "accent-emerald": "#10B981",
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
        .sidebar-item-active { @apply bg-primary/10 text-primary border-r-4 border-primary; }
    </style>
</head>

<body class="bg-background-light font-display text-slate-900 antialiased overflow-hidden">
    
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
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="4_Drivers_Approval.php">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1">verified_user</span>
                    <span class="text-sm font-semibold">Drivers Approval</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="5_Pricing_Rules.php">
                    <span class="material-symbols-outlined text-[22px]">payments</span>
                    <span class="text-sm font-medium">Pricing Rules</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="6.1_Violations_AdminPart.php">
                    <span class="material-symbols-outlined text-[22px]">report_problem</span>
                    <span class="text-sm font-medium">Violations</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors" href="7_Reports_AdminPart.php">
                    <span class="material-symbols-outlined text-[22px]">bar_chart</span>
                    <span class="text-sm font-medium">Reports</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-slate-200 mt-auto">
                <div class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden">
                        <img alt="Admin Avatar" src="https://ui-avatars.com/api/?name=System+Admin&background=1e378a&color=fff" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">System Admin</p>
                        <p class="text-xs text-slate-500 truncate">admin@smartparking.io</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72 w-full flex flex-col h-screen overflow-y-auto">
            
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-10 flex-shrink-0">
                <div class="flex items-center gap-4 text-slate-500 text-sm">
                    <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <span class="hidden sm:inline">Admin</span>
                    <span class="material-symbols-outlined text-xs hidden sm:inline">chevron_right</span>
                    <span class="text-slate-900 font-medium">Violations Management</span>
                </div>
                <div class="flex items-center gap-4 md:gap-6">
                    <div class="relative cursor-pointer hover:bg-slate-100 p-2 rounded-full transition-colors" onclick="alert('No new alerts.')">
                        <span class="material-symbols-outlined text-slate-400">notifications</span>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="h-8 w-[1px] bg-slate-200 hidden sm:block"></div>
                    <button class="flex items-center gap-2 text-slate-600 hover:text-primary transition-colors p-2 rounded-full hover:bg-slate-100">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                </div>
            </header>
            
            <div class="p-4 md:p-8 flex-1 flex flex-col">
                <div class="max-w-6xl mx-auto w-full flex-1 flex flex-col">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                        <div>
                            <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900">Violation Categories</h2>
                            <p class="text-slate-500 mt-1 text-sm md:text-base">Manage and configure different types of parking violations in the system.</p>
                        </div>
                        <button onclick="window.location.href='6.2_Violations_AdminPart.php'" class="bg-accent-orange hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-lg transition-all shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 w-full sm:w-auto">
                            <span class="material-symbols-outlined">add</span>
                            Add Category
                        </button>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col flex-1 max-h-[600px]">
                        <div class="overflow-x-auto w-full flex-1">
                            <table class="w-full text-left min-w-[600px]">
                                <thead class="sticky top-0 bg-slate-50 z-10">
                                    <tr class="border-b border-slate-200">
                                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Category Name</th>
                                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Description</th>
                                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr class="hover:bg-slate-50/80 transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center text-red-600 flex-shrink-0">
                                                    <span class="material-symbols-outlined text-sm">local_parking</span>
                                                </div>
                                                <span class="font-semibold text-slate-900">Illegal Parking</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-slate-500 italic text-sm">Parking in unauthorized or restricted areas</td>
                                        <td class="px-6 py-5 text-right space-x-2">
                                            <button onclick="alert('Routing to edit modal...')" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button onclick="confirm('Are you sure you want to delete this category?')" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 flex-shrink-0">
                                                    <span class="material-symbols-outlined text-sm">schedule</span>
                                                </div>
                                                <span class="font-semibold text-slate-900">Overstay</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-slate-500 italic text-sm">Vehicle stayed longer than reserved time slot</td>
                                        <td class="px-6 py-5 text-right space-x-2">
                                            <button onclick="alert('Routing to edit modal...')" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button onclick="confirm('Are you sure you want to delete this category?')" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                                    <span class="material-symbols-outlined text-sm">block</span>
                                                </div>
                                                <span class="font-semibold text-slate-900">Blocking</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-slate-500 italic text-sm">Blocking other vehicles or designated parking lanes</td>
                                        <td class="px-6 py-5 text-right space-x-2">
                                            <button onclick="alert('Routing to edit modal...')" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button onclick="confirm('Are you sure you want to delete this category?')" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 md:px-6 py-4 bg-slate-50/50 border-t border-slate-200 flex justify-between items-center mt-auto">
                            <span class="text-xs text-slate-500">Showing 3 of 3 categories</span>
                            <div class="flex gap-2">
                                <button class="px-3 py-1 border border-slate-200 rounded text-xs disabled:opacity-50 text-slate-400 bg-white" disabled>Previous</button>
                                <button class="px-3 py-1 bg-primary text-white rounded text-xs">1</button>
                                <button class="px-3 py-1 border border-slate-200 rounded text-xs bg-white hover:bg-slate-50">Next</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto hidden sm:block">
                        <h2 class="text-xl font-bold mb-4 text-slate-800">Live Violations Database</h2>
                        <table class="w-full border text-left text-sm">
                            <tr class="bg-slate-100">
                                <th class="border border-slate-200 p-2">Driver</th>
                                <th class="border border-slate-200 p-2">Violation</th>
                                <th class="border border-slate-200 p-2">Fine</th>
                            </tr>

                            <?php
                            $q = mysqli_query($conn,"SELECT * FROM violations");
                            if($q && mysqli_num_rows($q) > 0) {
                                while($row=mysqli_fetch_assoc($q)){
                            ?>
                            <tr>
                                <td class="border border-slate-200 p-2"><?php echo htmlspecialchars($row['driver_name']); ?></td>
                                <td class="border border-slate-200 p-2"><?php echo htmlspecialchars($row['violation_type']); ?></td>
                                <td class="border border-slate-200 p-2">$<?php echo htmlspecialchars($row['fine_amount']); ?></td>
                            </tr>
                            <?php } } else { echo "<tr><td colspan='3' class='p-2 text-center text-slate-500 border border-slate-200'>No violations found.</td></tr>"; } ?>
                        </table>
                    </div>

                </div>
            </div>
            
            <footer class="mt-auto py-6 px-4 md:px-8 bg-white border-t border-slate-200 text-center flex-shrink-0">
                <p class="text-slate-400 text-sm">Smart Parking Reservation & Vehicle Management System – Admin Panel © 2024</p>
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
</script>
</body>
</html>