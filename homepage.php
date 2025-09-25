<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Internship Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Fixed Header -->
  <header class="bg-blue-800 text-white shadow w-full fixed top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold">Internship Management System</h1>
      <nav class="space-x-4">
        <a href="#" class="hover:underline">Home</a>
        <a href="login.html" class="hover:underline">Login</a>
        <a href="register.php" class="hover:underline">Register</a>
      </nav>
    </div>
  </header>

  <!-- Main Content (adjusted for fixed header & footer) -->
  <main class="pt-24 pb-24">
    <!-- Hero Section -->
    <section class="text-center py-20 bg-white">
      <h2 class="text-4xl font-bold mb-4 text-blue-900">Manage Internships with Ease</h2>
      <p class="text-lg mb-6 max-w-2xl mx-auto text-gray-600">Our system streamlines the process of assigning, tracking, and evaluating student internships for both supervisors and students.</p>
      <a href="home.php" class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
        Get Started
      </a>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold text-blue-700 mb-2">For Students</h3>
          <p>Track tasks, submit reports, and communicate with supervisors.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold text-blue-700 mb-2">For Supervisors</h3>
          <p>Assign tasks, review student progress, and evaluate performance.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold text-blue-700 mb-2">For Admin</h3>
          <p>Manage users, generate reports, and oversee the internship process.</p>
        </div>
      </div>
    </section>
  </main>

  <!-- Fixed Footer -->
  <footer class="bg-blue-800 text-white w-full fixed bottom-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center">
      <p>&copy; 2025 Internship Management System</p>
      <div class="mt-2 sm:mt-0 text-sm sm:text-base text-center sm:text-right">
        <p>📍 Location: ABC University, City Name</p>
        <p>📞 Contact: +123 456 7890 | ✉️ info@internship.edu</p>
      </div>
    </div>
  </footer>

</body>
</html>
