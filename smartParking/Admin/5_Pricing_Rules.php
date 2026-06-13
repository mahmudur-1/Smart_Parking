<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Smart Parking - Pricing Configuration</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1E3A8A",
                        "secondary": "#10B981",
                        "accent": "#F59E0B",
                        "background-light": "#F8FAFC",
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
        .material-symbols-outlined { font-size: 20px; }
    </style>
</head>

<body class="bg-background-light text-slate-900 font-display overflow-hidden">
    
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-72 bg-white border-r border-slate-200 fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col h-full">
            <div class="p-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">local_parking</span>
                    </div>
                    <div>
                        <h1 class="text-primary font-bold text-lg leading-tight">Smart Parking</h1>
                        <p class="text-slate-500 text-xs font-medium uppercase tracking-wider">Admin System</p>
                    </div>
                </div>
                <button class="lg:hidden text-slate-500 hover:text-slate-800" onclick="toggleSidebar()">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <nav class="flex-1 px-4 py-2 space-y-1 overflow-y-auto">
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="1_Admin_Dashboard.php">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="2_Parking_Manager.php">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    <span class="text-sm font-semibold">Parking Managers</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="3_Parking_Locations.php">
                    <span class="material-symbols-outlined">location_on</span>
                    <span class="text-sm font-semibold">Parking Locations</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="4_Drivers_Approval.php">
                    <span class="material-symbols-outlined">verified_user</span>
                    <span class="text-sm font-semibold">Drivers Approval</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 bg-primary/10 text-primary rounded-lg transition-colors group" href="5_Pricing_Rules.php">
                    <span class="material-symbols-outlined">payments</span>
                    <span class="text-sm font-semibold">Pricing Rules</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="6.1_Violations_AdminPart.php">
                    <span class="material-symbols-outlined">report_problem</span>
                    <span class="text-sm font-semibold">Violations</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors group" href="7_Reports_AdminPart.php">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <span class="text-sm font-semibold">Reports</span>
                </a>
            </nav>

            <div class="p-4 mt-auto border-t border-slate-200">
                <div class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer">
                    <div class="w-10 h-10 rounded-full bg-slate-200 bg-cover bg-center" style='background-image: url("https://ui-avatars.com/api/?name=Alex+Thompson&background=1e3b8a&color=fff");'></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold truncate">Alex Thompson</p>
                        <p class="text-xs text-slate-500 truncate">System Administrator</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-400">settings</span>
                </div>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72 w-full flex flex-col h-screen overflow-y-auto">
            
            <header class="h-20 bg-white border-b border-slate-200 px-4 md:px-8 flex items-center justify-between sticky top-0 z-10 flex-shrink-0">
                <div class="flex items-center gap-4">
                    <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">Pricing Rules</h2>
                        <p class="text-sm text-slate-500 hidden sm:block">Configure hourly pricing and peak hour rates.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button onclick="alert('No pending pricing alerts.')" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-50 rounded-full transition-colors cursor-pointer">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <div class="h-8 w-[1px] bg-slate-200 mx-2 hidden sm:block"></div>
                    <span class="text-sm font-medium text-slate-600 hidden sm:block">Last updated: Just now</span>
                </div>
            </header>

            <div class="p-4 md:p-8 max-w-[1100px] w-full mx-auto flex-1 flex flex-col">
                
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                    <div class="p-4 md:p-6 border-b border-slate-100 flex items-center gap-3 bg-slate-50">
                        <span class="material-symbols-outlined text-primary">edit_calendar</span>
                        <h3 class="font-bold text-lg text-slate-800">Pricing Configuration Form</h3>
                    </div>
                    <form class="p-4 md:p-8" onsubmit="event.preventDefault(); alert('Pricing rules successfully updated!');">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="col-span-1 md:col-span-full">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Select Location / Vehicle Type</label>
                                <div class="relative">
                                    <select class="w-full bg-slate-50 border border-slate-200 rounded-lg h-12 px-4 appearance-none focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-slate-900 transition-all cursor-pointer">
                                        <option>Downtown Parking - Car</option>
                                        <option>Downtown Parking - Bike</option>
                                        <option>City Mall Parking - Car</option>
                                        <option>City Mall Parking - Bike</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">expand_more</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Base Price per Hour ($)</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">payments</span>
                                    <input required class="w-full bg-slate-50 border border-slate-200 rounded-lg h-12 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-slate-900 transition-all" placeholder="e.g. 3.00" type="number" step="0.01" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Peak Hour Pricing ($)</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">trending_up</span>
                                    <input required class="w-full bg-slate-50 border border-slate-200 rounded-lg h-12 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-slate-900 transition-all" placeholder="e.g. 5.00" type="number" step="0.01" />
                                </div>
                            </div>
                        </div>
                        <div class="flex items-start md:items-center justify-between p-4 bg-accent/5 rounded-lg border border-accent/10 mb-8 gap-3">
                            <span class="material-symbols-outlined text-accent mt-0.5 md:mt-0 flex-shrink-0">info</span>
                            <p class="text-sm text-accent font-medium flex-1">Peak hour pricing applies automatically during high demand periods (8:00 AM - 10:00 AM & 5:00 PM - 7:00 PM).</p>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="w-full sm:w-auto bg-accent hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg shadow-accent/20">
                                <span class="material-symbols-outlined">save</span>
                                Save Pricing Rules
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                    <div class="p-4 md:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-secondary">table_chart</span>
                            <h3 class="font-bold text-lg text-slate-800">Current Base Pricing Summary</h3>
                        </div>
                        <button onclick="alert('Exporting pricing_rules.csv...')" class="text-primary text-sm font-bold flex items-center justify-center gap-1 hover:underline w-full sm:w-auto bg-primary/5 sm:bg-transparent p-2 rounded-lg sm:p-0">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            Export CSV
                        </button>
                    </div>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left min-w-[600px]">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 md:px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Location / Vehicle</th>
                                    <th class="px-6 md:px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Base Price</th>
                                    <th class="px-6 md:px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Peak Price</th>
                                    <th class="px-6 md:px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-md bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                                                <span class="material-symbols-outlined text-[18px]">directions_car</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Downtown Parking - Car</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-slate-600 font-medium">$3.00/hr</span></td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-accent font-bold">$5.00/hr</span></td>
                                    <td class="px-6 md:px-8 py-5 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-secondary/10 text-secondary">Active</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-md bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                                                <span class="material-symbols-outlined text-[18px]">two_wheeler</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Downtown Parking - Bike</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-slate-600 font-medium">$1.50/hr</span></td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-accent font-bold">$2.50/hr</span></td>
                                    <td class="px-6 md:px-8 py-5 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-secondary/10 text-secondary">Active</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 md:px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-md bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                                                <span class="material-symbols-outlined text-[18px]">directions_car</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Airport Terminal - Car</span>
                                        </div>
                                    </td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-slate-600 font-medium">$4.00/hr</span></td>
                                    <td class="px-6 md:px-8 py-5"><span class="text-accent font-bold">$6.00/hr</span></td>
                                    <td class="px-6 md:px-8 py-5 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-secondary/10 text-secondary">Active</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto hidden sm:block">
                    <h2 class="text-xl font-bold mb-4">Pricing Rules Database Dump</h2>
                    <table class="w-full border text-sm text-left">
                        <tr class="bg-gray-100">
                            <th class="border p-2 border-slate-200">Vehicle Type</th>
                            <th class="border p-2 border-slate-200">Price</th>
                        </tr>
                        <?php
                        $q = mysqli_query($conn,"SELECT * FROM pricing_rules");
                        if($q && mysqli_num_rows($q) > 0) {
                            while($row=mysqli_fetch_assoc($q)){
                        ?>
                        <tr>
                            <td class="border p-2 border-slate-200"><?php echo htmlspecialchars($row['vehicle_type']); ?></td>
                            <td class="border p-2 border-slate-200">$<?php echo htmlspecialchars($row['price']); ?></td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='2' class='p-2 text-center text-slate-500 border border-slate-200'>No pricing rules found.</td></tr>"; } ?>
                    </table>
                </div>

                <footer class="mt-auto py-6 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center text-slate-400 text-sm gap-4 text-center md:text-left">
                    <p>Smart Parking Admin Panel © 2024</p>
                    <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                        <a class="hover:text-primary transition-colors" href="#">Help Center</a>
                        <a class="hover:text-primary transition-colors" href="#">API Docs</a>
                        <a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
                    </div>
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