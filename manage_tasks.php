<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Mark task as completed
if (isset($_GET['complete'])) {
    $taskId = intval($_GET['complete']);
    $conn->query("UPDATE tasks SET status='completed' WHERE id=$taskId");
    header("Location: manage_tasks.php");
    exit;
}

// Delete a task
if (isset($_GET['delete'])) {
    $taskId = intval($_GET['delete']);
    $conn->query("DELETE FROM tasks WHERE id=$taskId");
    header("Location: manage_tasks.php");
    exit;
}

// Fetch all tasks with related student info
$query = "
SELECT 
    tasks.id, tasks.title, tasks.description, tasks.due_date, tasks.status,
    users.fullname AS student_name
FROM tasks
JOIN internships ON tasks.internship_id = internships.id
JOIN students ON internships.student_id = students.user_id
JOIN users ON students.user_id = users.id
ORDER BY tasks.due_date DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tasks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-indigo-700 mb-6">Manage Tasks</h1>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full table-auto">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Due Date</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                    <?php while ($task = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><?= htmlspecialchars($task['student_name']) ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($task['title']) ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($task['due_date']) ?></td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $task['status'] === 'completed' ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' ?>">
                                    <?= ucfirst($task['status']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center space-x-3">
                                <?php if ($task['status'] !== 'completed'): ?>
                                    <a href="?complete=<?= $task['id'] ?>" class="text-green-600 font-semibold hover:underline">Complete</a>
                                <?php endif; ?>
                                <a href="?delete=<?= $task['id'] ?>" class="text-red-600 font-semibold hover:underline" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows == 0): ?>
                        <tr><td colspan="5" class="text-center px-4 py-6 text-gray-400">No tasks found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
