<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- Header -->
<header class="bg-indigo-700 text-white p-4 flex justify-between items-center">
  <h1 class="text-2xl font-bold">Internship Admin Dashboard</h1>
  <div>
    Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?> |
    <a href="logout.php" class="text-sm underline">Logout</a>
  </div>
</header>

<!-- Main Content -->
<div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php
  $entities = [
    'Users' => "SELECT COUNT(*) FROM users",
    'Students' => "SELECT COUNT(*) FROM students",
    'Supervisors' => "SELECT COUNT(*) FROM supervisors",
    'Organizations' => "SELECT COUNT(*) FROM organizations",
    'Internships' => "SELECT COUNT(*) FROM internships",
    'Tasks' => "SELECT COUNT(*) FROM tasks",
    'Evaluations' => "SELECT COUNT(*) FROM evaluations"
  ];

  foreach ($entities as $name => $query) {
      $result = $conn->query($query);
      $count = $result->fetch_row()[0];
      echo "
      <div class='bg-white shadow-md rounded-xl p-6 text-center'>
        <h2 class='text-lg font-semibold text-gray-700'>$name</h2>
        <p class='text-4xl font-bold text-indigo-700 mt-2'>$count</p>
      </div>";
  }
  ?>
</div>

</body>
</html>
