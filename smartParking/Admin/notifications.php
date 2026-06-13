<?php include '../includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-4">Notifications</h2>
        <ul class="space-y-2">
            <li class="p-3 border-b">New driver registration pending approval.</li>
            <li class="p-3 border-b">New parking violation reported.</li>
        </ul>
        <a href="1_Admin_Dashboard.php" class="block text-primary font-bold mt-4">← Back to Dashboard</a>
    </div>
</body>
</html>