<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Entity Count Queries
$entities = [
    'Users' => "SELECT COUNT(*) AS count FROM users",
    'Students' => "SELECT COUNT(*) AS count FROM students",
    'Supervisors' => "SELECT COUNT(*) AS count FROM supervisors",
    'Organizations' => "SELECT COUNT(*) AS count FROM organizations",
    'Internships' => "SELECT COUNT(*) AS count FROM internships",
    'Tasks' => "SELECT COUNT(*) AS count FROM tasks",
    'Evaluations' => "SELECT COUNT(*) AS count FROM evaluations"
];

$counts = [];
foreach ($entities as $name => $query) {
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $counts[$name] = $row['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Internship Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigation Bar -->
<nav class="bg-indigo-700 text-white p-4 shadow">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">Internship Management Dashboard</h1>
        <div>
            <a href="task_form.php" class="bg-white text-indigo-700 px-3 py-1 rounded hover:bg-indigo-100">Assign Task</a>
            <a href="logout.php" class="ml-4 text-white hover:underline">Logout</a>
        </div>
    </div>
</nav>

<!-- Dashboard Summary Cards -->
<div class="max-w-7xl mx-auto mt-6 px-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($counts as $label => $count): ?>
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition">
                <h2 class="text-lg font-semibold text-gray-600"><?= $label ?></h2>
                <p class="text-3xl font-bold text-indigo-700 mt-2"><?= $count ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="max-w-4xl mx-auto mt-10 px-4">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Quick Links</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="task_form.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg text-center font-semibold hover:bg-indigo-700 transition">➕ Assign New Task</a>
        <a href="manage_tasks.php" class="bg-green-600 text-white px-6 py-3 rounded-lg text-center font-semibold hover:bg-green-700 transition">📋 Manage Tasks</a>
        <a href="usersform.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg text-center font-semibold hover:bg-blue-700 transition">👤 Add User</a>
        <a href="evaluation_form.php" class="bg-purple-600 text-white px-6 py-3 rounded-lg text-center font-semibold hover:bg-purple-700 transition">📝 Submit Evaluation</a>
    </div>
</div>

</body>
</html>
