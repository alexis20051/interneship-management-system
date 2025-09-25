<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];

// Get internship ID
$intern = $conn->query("SELECT id FROM internships WHERE student_id = $user_id LIMIT 1")->fetch_assoc();
$internship_id = $intern['id'] ?? 0;

$tasks = $conn->query("SELECT * FROM tasks WHERE internship_id = $internship_id ORDER BY due_date");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4 text-indigo-700">My Tasks</h1>

    <div class="bg-white shadow rounded p-4">
        <table class="w-full table-auto">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="p-2 text-left">Title</th>
                    <th class="p-2 text-left">Description</th>
                    <th class="p-2">Due Date</th>
                    <th class="p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($tasks->num_rows): ?>
                    <?php while ($task = $tasks->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2"><?= htmlspecialchars($task['title']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($task['description']) ?></td>
                            <td class="p-2 text-center"><?= $task['due_date'] ?></td>
                            <td class="p-2 text-center">
                                <span class="px-2 py-1 rounded text-sm 
                                    <?= $task['status'] === 'completed' ? 'bg-green-200 text-green-700' : 'bg-yellow-200 text-yellow-700' ?>">
                                    <?= ucfirst($task['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No tasks assigned.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
