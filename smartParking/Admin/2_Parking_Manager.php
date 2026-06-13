<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Panel - Smart Parking Reservation</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1E3A8A",
                        "secondary": "#10B981",
                        "accent-start": "#3B82F6",
                        "accent-end": "#8B5CF6",
                        "cta": "#F59E0B",
                        "background-light": "#F8FAFC",
                    },
                    fontFamily: { "display": ["Inter", "sans-serif"] },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-gradient-accent { background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%); }
    </style>
</head>

<body class="overflow-hidden bg-background-light">
    
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-72 fixed inset-y-0 left-0 bg-white border-r z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col h-full">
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
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="2_Parking_Manager.php">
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
                <a href="#admin-profile" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg transition-colors cursor-pointer">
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

        <main class="flex-1 lg:ml-72 w-full flex flex-col h-screen overflow-y-auto">
            
            <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-4 md:py-6 sticky top-0 z-10 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center gap-4">
                    <button class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" onclick="toggleSidebar()">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">Manage Parking Managers</h2>
                        <p class="text-slate-500 mt-1 hidden sm:block text-sm">Add, edit, or remove parking managers responsible for locations.</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <button onclick="alert('You have 3 new notifications!')" class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors hidden sm:block">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button onclick="openAddModal()" class="bg-gradient-accent hover:opacity-90 text-white px-4 md:px-5 py-2.5 rounded-lg flex items-center gap-2 font-bold shadow-lg transition-all transform active:scale-95 text-sm md:text-base">
                        <span class="material-symbols-outlined">add</span>
                        <span class="hidden sm:inline">Add Manager</span>
                    </button>
                </div>
            </header>

            <div class="p-4 md:p-8 space-y-8 flex-1">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full max-h-[600px]">
                    <div class="overflow-x-auto w-full flex-1">
                        <table class="w-full text-left min-w-[500px]">
                            <thead class="sticky top-0 bg-slate-50 z-10">
                                <tr class="bg-slate-50/50 border-b border-slate-200">
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Name</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Email</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">JC</div>
                                        <span class="text-sm font-semibold">John Carter</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">john@example.com</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button onclick="alert('Routing to Edit Manager view...')" class="p-1.5 text-slate-400 hover:text-primary hover:bg-primary/10 rounded-md transition-all">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </button>
                                            <button onclick="openDeleteModal()" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-md transition-all">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary font-bold text-xs">SA</div>
                                        <span class="text-sm font-semibold">Sarah Ahmed</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">sarah@example.com</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button onclick="alert('Routing to Edit Manager view...')" class="p-1.5 text-slate-400 hover:text-primary hover:bg-primary/10 rounded-md transition-all">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </button>
                                            <button onclick="openDeleteModal()" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-md transition-all">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                        <p>Showing 2 of 12 managers</p>
                        <div class="flex gap-2">
                            <button class="px-3 py-1 border border-slate-200 rounded hover:bg-slate-50 cursor-not-allowed text-slate-400">Previous</button>
                            <button class="px-3 py-1 border border-slate-200 rounded hover:bg-slate-50">Next</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <footer class="py-6 px-8 border-t border-slate-200 text-center flex-shrink-0">
                <p class="text-sm text-slate-500">Smart Parking Reservation & Vehicle Management System – Admin Panel</p>
            </footer>
        </main>
    </div>

    <div id="addManagerModal" class="fixed inset-0 bg-slate-900/50 z-50 hidden flex items-center justify-center px-4">
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 md:p-8 w-full max-w-lg transform transition-all relative">
            <button onclick="closeModals()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
            <div class="flex items-center gap-2 mb-6">
                <span class="material-symbols-outlined text-primary">person_add</span>
                <h3 class="text-lg font-bold">Add New Manager</h3>
            </div>
            <form class="space-y-4" onsubmit="event.preventDefault(); alert('Manager added successfully!'); closeModals();">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Manager Name</label>
                    <input class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary h-11 px-3 border outline-none" placeholder="e.g. Robert Smith" type="text" required />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary h-11 px-3 border outline-none" placeholder="robert@parking.com" type="email" required />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                        <input class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary h-11 px-3 border outline-none" placeholder="+1 234 567 890" type="tel" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Assigned Location</label>
                        <select class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary h-11 px-3 border outline-none">
                            <option>Downtown Plaza</option>
                            <option>North Wing Terminal</option>
                            <option>East Side Garage</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModals()" class="flex-1 bg-slate-100 text-slate-700 font-bold py-2.5 rounded-lg hover:bg-slate-200 transition-all">Cancel</button>
                    <button type="submit" class="flex-1 bg-primary text-white font-bold py-2.5 rounded-lg hover:bg-primary/90 transition-all shadow-lg">Add Manager</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 bg-slate-900/50 z-50 hidden flex items-center justify-center px-4">
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-8 w-full max-w-md flex flex-col justify-center items-center text-center transform transition-all relative">
            <button onclick="closeModals()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center text-red-500 mb-4">
                <span class="material-symbols-outlined text-[32px]">warning</span>
            </div>
            <h3 class="text-xl font-bold mb-2">Confirm Removal</h3>
            <p class="text-slate-500 mb-8 max-w-[320px]">Are you sure you want to remove this parking manager? This action cannot be undone.</p>
            <div class="flex flex-col sm:flex-row gap-3 w-full">
                <button onclick="closeModals()" class="flex-1 bg-slate-100 text-slate-700 font-bold py-2.5 rounded-lg hover:bg-slate-200 transition-all">Cancel</button>
                <button onclick="alert('Manager successfully removed.'); closeModals();" class="flex-1 bg-red-600 text-white font-bold py-2.5 rounded-lg hover:bg-red-700 transition-all shadow-lg">Confirm Remove</button>
            </div>
        </div>
    </div>

<script>
    // 1. Mobile Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // 2. Modal Controllers
    function openAddModal() {
        document.getElementById('addManagerModal').classList.remove('hidden');
    }
    
    function openDeleteModal() {
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeModals() {
        document.getElementById('addManagerModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
</body>
</html>