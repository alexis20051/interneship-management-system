<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $fullname, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["fullname"] = $fullname;
            $_SESSION["role"] = $role;

            if ($role === "student") {
                header("Location: homepage.php");
            } elseif ($role === "supervisor") {
                header("Location: supervisor_dashboard.php");
            } elseif ($role === "admin") {
                header("Location: admin_dashboard.php");
            }
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Account not found.";
    }

    $stmt->close();
}
?>

<!-- Frontend Form -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Internship Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 to-blue-700 min-h-screen flex items-center justify-center">

<div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full space-y-6">
  <div class="text-center">
    <h2 class="text-3xl font-extrabold text-indigo-800">Login to Your Account</h2>
    <p class="text-gray-500">Internship Management System</p>
  </div>

  <?php if ($error): ?>
    <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form action="login.html" method="POST" class="space-y-5">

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

    <div class="flex justify-between items-center text-sm">
      <label class="flex items-center space-x-2">
        <input type="checkbox" class="accent-indigo-600" />
        <span>Remember me</span>
      </label>
      <a href="#" class="text-indigo-600 hover:underline">Forgot password?</a>
    </div>

    <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
      Login
    </button>
  </form>

  <p class="text-center text-sm text-gray-600">
    Don’t have an account?
    <a href="register.php" class="text-indigo-600 hover:underline font-medium">Register</a>
  </p>
</div>

</body>
</html>
