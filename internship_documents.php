<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];
$intern = $conn->query("SELECT id FROM internships WHERE student_id = $user_id LIMIT 1")->fetch_assoc();
$internship_id = $intern['id'] ?? 0;

;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">My Submitted Reports</h1>

    <div class="bg-white p-4 shadow rounded">
        <table class="w-full">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="p-2 text-left">Description</th>
                    <th class="p-2 text-left">File</th>
                    <th class="p-2 text-center">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reports->num_rows): ?>
                    <?php while ($r = $reports->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2"><?= htmlspecialchars($r['description']) ?></td>
                            <td class="p-2">
                                <a href="uploads/<?= $r['file_path'] ?>" target="_blank" class="text-blue-600 underline">View</a>
                            </td>
                            <td class="p-2 text-center"><?= $r['submitted_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center text-gray-500 p-4">No reports submitted.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
