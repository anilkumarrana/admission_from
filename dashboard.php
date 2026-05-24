<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: admission_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Admission Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-['Inter']">
    <nav class="bg-white shadow-sm border-b border-slate-200 px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-slate-800">Admission Portal</h1>
        <div class="flex items-center space-x-4">
            <span class="text-slate-600">Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
            <a href="logout.php" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-100 transition-colors">Logout</a>
        </div>
    </nav>

    <main class="container mx-auto mt-10 px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Application Status</h3>
                <p class="text-2xl font-bold text-blue-600 mt-2">Under Review</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Student ID</h3>
                <p class="text-2xl font-bold text-slate-800 mt-2">#<?php echo $_SESSION['user_id']; ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Document Checklist</h3>
                <p class="text-2xl font-bold text-amber-600 mt-2">2 Pending</p>
            </div>
        </div>
    </main>
</body>
</html>