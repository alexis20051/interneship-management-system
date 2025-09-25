<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
include 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into users table
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $role);
    if ($stmt->execute()) {
        $message = "User created successfully.";

        // Get inserted user ID
        $user_id = $stmt->insert_id;

        // Insert into respective profile table
        if ($role === 'student') {
            $conn->query("INSERT INTO students (user_id, matric_no) VALUES ($user_id, 'AUTO-GEN')");
        } elseif ($role === 'supervisor') {
            $conn->query("INSERT INTO supervisors (user_id, designation) VALUES ($user_id, 'Supervisor')");
        } elseif ($role === 'admin') {
            $conn->query("INSERT INTO admins (user_id, title) VALUES ($user_id, 'Admin')");
        }

    } else {
        $message = "Error creating user: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-indigo-700">Add New User</h2>

    <?php if ($message): ?>
        <div class="mb-4 text-green-700 font-semibold"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Full Name</label>
            <input type="text" name="fullname" required class="w-full border border-gray-300 p-2 rounded" />
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded" />
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Role</label>
            <select name="role" required class="w-full border border-gray-300 p-2 rounded">
                <option value="">-- Select Role --</option>
                <option value="student">Student</option>
                <option value="supervisor">Supervisor</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required class="w-full border border-gray-300 p-2 rounded" />
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700">Create User</button>
    </form>
</div>

</body>
</html>
