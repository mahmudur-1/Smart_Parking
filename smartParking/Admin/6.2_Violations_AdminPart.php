<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Smart Parking Admin - Violation Categories</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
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
    </style>
</head>

<body class="bg-background-light font-display text-slate-900 antialiased overflow-hidden">
    
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-72 bg-white border-r border-slate-200 flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out h-full">
            <div class="p-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">local_parking</span>
                    </div>
                    <div>
                        <h1 class="text-primary font-bold text-lg leading-tight">Smart Parking</h1>
                        <p class="text-xs text-slate-500 mt-1">Admin Management</p>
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
                <div class="flex items-center gap-3 p-2 bg-slate-50 rounded-xl cursor-pointer">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary overflow-hidden">
                        <img class="w-full h-full object-cover" alt="Admin Profile" src="https://ui-avatars.com/api/?name=Alex+Rivera&background=1e378a&color=fff" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate">Alex Rivera</p>
                        <p class="text-xs text-slate-500 truncate">System Admin</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-400 hover:text-primary transition-colors">logout</span>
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
                    <a href="6.1_Violations_AdminPart.php" class="hidden sm:inline hover:underline hover:text-primary transition-colors">Violations Management</a>
                    <span class="material-symbols-outlined text-xs hidden sm:inline">chevron_right</span>
                    <span class="text-slate-900 font-medium">Add Category</span>
                </div>
                <div class="flex items-center gap-4 md:gap-6">
                    <button onclick="alert('No new alerts.')" class="relative hover:bg-slate-100 p-2 rounded-full transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-slate-400">notifications</span>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div class="h-8 w-[1px] bg-slate-200 hidden sm:block"></div>
                    <button class="flex items-center gap-2 text-slate-600 hover:text-primary transition-colors p-2 rounded-full hover:bg-slate-100">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                </div>
            </header>

            <div class="p-4 md:p-8 flex-1 flex flex-col justify-center items-center bg-slate-50/50">
                <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl overflow-hidden border border-slate-200">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-accent-orange/20 text-accent-orange flex items-center justify-center">
                                <span class="material-symbols-outlined">post_add</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">Add New Category</h3>
                        </div>
                        <button onclick="window.location.href='6.1_Violations_AdminPart.php'" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-md hover:bg-slate-200">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                    
                    <form class="p-6 md:p-8 space-y-6" onsubmit="event.preventDefault(); alert('Category Added Successfully!'); window.location.href='6.1_Violations_AdminPart.php';">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Category Name</label>
                            <input required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-slate-900 outline-none" placeholder="e.g. Improper Loading" type="text" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                            <textarea required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-slate-900 outline-none resize-none" placeholder="Provide a brief description of this violation..." rows="4"></textarea>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                            <button class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-100 border border-transparent hover:border-slate-200 transition-all" type="button" onclick="window.location.href='6.1_Violations_AdminPart.php'">
                                Cancel
                            </button>
                            <button class="w-full sm:w-auto px-6 py-2.5 bg-accent-emerald hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transition-all flex items-center justify-center gap-2" type="submit">
                                <span class="material-symbols-outlined text-sm">check</span>
                                Add Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="px-4 md:px-8 pb-8">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto hidden sm:block">
                    <h2 class="text-xl font-bold mb-4 text-slate-800">Violations Database</h2>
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
                        <?php } } else { echo "<tr><td colspan='3' class='p-2 text-center text-slate-500 border border-slate-200'>No DB records found.</td></tr>"; } ?>
                    </table>
                </div>
            </div>

            <footer class="py-6 px-8 bg-white border-t border-slate-200 text-center flex-shrink-0">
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