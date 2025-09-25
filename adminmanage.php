<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
include 'db.php';

// Fetch all users
$users = $conn->query("SELECT id, fullname, email, role FROM users ORDER BY role, fullname");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Manage Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<header class="bg-indigo-700 text-white p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold">Admin Dashboard</h1>
    <div>
        Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?> |
        <a href="logout.php" class="text-sm underline">Logout</a>
    </div>
</header>

<!-- Main Content -->
<div class="p-6 max-w-7xl mx-auto">
    <h2 class="text-xl font-semibold text-gray-700 mb-4">User Management</h2>

    <table class="min-w-full bg-white rounded shadow overflow-hidden">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="text-left p-3">#</th>
                <th class="text-left p-3">Full Name</th>
                <th class="text-left p-3">Email</th>
                <th class="text-left p-3">Role</th>
                <th class="text-center p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users->num_rows > 0): ?>
                <?php $i = 1; while ($row = $users->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3"><?= $i++ ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['fullname']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="p-3 capitalize"><?= htmlspecialchars($row['role']) ?></td>
                        <td class="p-3 text-center space-x-2">
                            <a href="edit_user.php?id=<?= $row['id'] ?>" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">Edit</a>
                            <a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center p-4">No users found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-6 text-right">
        <a href="usersform.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Add New User</a>
    </div>
</div>

</body>
</html>
