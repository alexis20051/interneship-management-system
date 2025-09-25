<?php
session_start();
include 'db.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $role = $_POST["role"];

    // Validate inputs
    if (!$fullname || !$email || !$password || !$confirm_password || !$role) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $errors[] = "Email already registered.";
    }
    $check->close();

    // If no errors, register user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $hashed, $role);
        if ($stmt->execute()) {
            $_SESSION["user_id"] = $stmt->insert_id;
            $_SESSION["fullname"] = $fullname;
            $_SESSION["role"] = $role;
            // Redirect based on role
            if ($role === 'student') header("Location: student_dashboard.php");
            elseif ($role === 'supervisor') header("Location: supervisor_dashboard.php");
            elseif ($role === 'admin') header("Location: admin_dashboard.php");
            exit;
        } else {
            $errors[] = "Registration failed. Try again.";
        }
        $stmt->close();
    }
}
?>

<!-- HTML Form with Tailwind CSS -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 to-blue-700 min-h-screen flex items-center justify-center">

<div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full space-y-6">
  <div class="text-center">
    <h2 class="text-3xl font-extrabold text-indigo-800">Create an Account</h2>
    <p class="text-gray-500">Join the Internship Platform</p>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm">
      <ul class="list-disc pl-5">
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="" method="POST" class="space-y-5">

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
      <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-100">
        <i class="fas fa-user text-gray-400 mr-2"></i>
        <input type="text" name="fullname" required class="w-full bg-transparent focus:outline-none" placeholder="John Doe"
          value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
      <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-100">
        <i class="fas fa-envelope text-gray-400 mr-2"></i>
        <input type="email" name="email" required class="w-full bg-transparent focus:outline-none" placeholder="you@example.com"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-100">
        <i class="fas fa-lock text-gray-400 mr-2"></i>
        <input type="password" name="password" required class="w-full bg-transparent focus:outline-none" placeholder="••••••••" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
      <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-100">
        <i class="fas fa-lock text-gray-400 mr-2"></i>
        <input type="password" name="confirm_password" required class="w-full bg-transparent focus:outline-none" placeholder="••••••••" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Register As</label>
      <select name="role" required class="w-full px-3 py-2 bg-gray-100 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
        <option value="" disabled <?= empty($_POST['role']) ? 'selected' : '' ?>>Select role</option>
        <option value="student" <?= (($_POST['role'] ?? '') == 'student') ? 'selected' : '' ?>>Student</option>
        <option value="supervisor" <?= (($_POST['role'] ?? '') == 'supervisor') ? 'selected' : '' ?>>Supervisor</option>
        <option value="admin" <?= (($_POST['role'] ?? '') == 'admin') ? 'selected' : '' ?>>Admin</option>
      </select>
    </div>

    <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
      Register
    </button>
  </form>

  <p class="text-center text-sm text-gray-600">
    Already have an account?
    <a href="login.php" class="text-indigo-600 hover:underline font-medium">Login here</a>
  </p>
</div>

</body>
</html>
