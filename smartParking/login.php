<?php
session_start();
include 'config/db.php'; // Ensure this points to your correct db.php path

$error = "";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query) > 0){
        $_SESSION['admin_logged_in'] = true;
        header("Location: Admin/1_Admin_Dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Parking - Admin Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e3b8a",
                        "primary-hover": "#1e3a8a",
                        "background-light": "#f8fafc",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-background-light flex items-center justify-center min-h-screen relative overflow-hidden">
    
    <div class="absolute top-0 left-0 w-full h-96 bg-primary transform -skew-y-6 origin-top-left -z-10 shadow-lg"></div>
    
    <div class="w-full max-w-md px-4 relative z-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-white rounded-2xl shadow-md flex items-center justify-center text-primary mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl">local_parking</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Smart Parking</h1>
            <p class="text-blue-100 mt-2 font-medium tracking-wide uppercase text-sm">Admin Portal Login</p>
        </div>

        <form method="POST" class="bg-white p-6 md:p-8 rounded-2xl shadow-2xl border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-6">Welcome Back</h2>

            <?php if($error != ""){ ?>
            <div class="bg-red-50 text-red-600 p-4 mb-6 rounded-xl flex items-center gap-3 border border-red-100 transition-all">
                <span class="material-symbols-outlined text-red-500">error</span>
                <span class="text-sm font-semibold"><?php echo $error; ?></span>
            </div>
            <?php } ?>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                        <input type="text" name="username" placeholder="Enter admin username" required class="w-full bg-slate-50 border border-slate-200 rounded-xl h-12 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-slate-900 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                        <input type="password" name="password" placeholder="Enter password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl h-12 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-slate-900 transition-all">
                    </div>
                </div>
            </div>

            <button type="submit" name="login" class="w-full bg-primary hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-xl mt-8 transition-all shadow-lg shadow-primary/30 flex items-center justify-center gap-2 group">
                <span>Sign In</span>
                <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </button>
        </form>
        
        <p class="text-center text-slate-500 text-sm mt-8 font-medium">© 2024 Smart Parking Systems</p>
    </div>
</body>
</html>