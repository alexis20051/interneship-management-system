<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
include 'db.php';

// Fetch student internship data
$user_id = $_SESSION['user_id'];
$internship = $conn->query("SELECT i.*, o.name AS org_name, s.user_id AS supervisor_id, u.fullname AS supervisor_name 
    FROM internships i 
    JOIN organizations o ON i.organization_id = o.id 
    JOIN supervisors s ON i.supervisor_id = s.user_id 
    JOIN users u ON s.user_id = u.id 
    WHERE i.student_id = $user_id LIMIT 1")->fetch_assoc();

// Count tasks
$task_count = $conn->query("SELECT COUNT(*) AS total FROM tasks WHERE internship_id = {$internship['id']}")->fetch_assoc()['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- Header -->
<header class="bg-indigo-700 text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Student Dashboard</h1>
    <div>
        Hello, <?= htmlspecialchars($_SESSION['fullname']) ?> |
        <a href="logout.php" class="underline text-sm">Logout</a>
    </div>
</header>

<!-- Main -->
<div class="max-w-6xl mx-auto p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Internship Info -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-indigo-600 mb-2">Internship Info</h2>
            <?php if ($internship): ?>
                <p><strong>Organization:</strong> <?= htmlspecialchars($internship['org_name']) ?></p>
                <p><strong>Start:</strong> <?= $internship['start_date'] ?></p>
                <p><strong>End:</strong> <?= $internship['end_date'] ?></p>
                <p><strong>Supervisor:</strong> <?= htmlspecialchars($internship['supervisor_name']) ?></p>
            <?php else: ?>
                <p>No internship assigned yet.</p>
            <?php endif; ?>
        </div>

        <!-- Tasks -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-indigo-600 mb-2">Tasks</h2>
            <p>You have <strong><?= $task_count ?></strong> tasks assigned.</p>
            <a href="student_tasks.php" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View Tasks</a>
        </div>

        <!-- Reports -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-indigo-600 mb-2">Reports</h2>
            <p>You have submitted <strong><?= $report_count ?></strong> reports.</p>
            <a href="submit_report.php" class="mt-2 inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Submit Report</a>
        </div>
    </div>

    <!-- Extra Section -->
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold text-indigo-600 mb-4">Quick Links</h2>
        <div class="flex flex-wrap gap-4">
            <a href="contact_supervisor.php" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Contact Supervisor</a>
            <a href="internship_documents.php" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">View Documents</a>
        </div>
    </div>
</div>

</body>
</html>
