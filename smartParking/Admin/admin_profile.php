<?php include '../includes/auth.php'; include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-4">Admin Profile</h2>
        <div class="space-y-4">
            <p><strong>Username:</strong> admin</p>
            <p><strong>Email:</strong> admin@smartparking.io</p>
            <a href="1_Admin_Dashboard.php" class="block text-primary font-bold mt-4">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>