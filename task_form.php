<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$success = $error = '';

// Fetch internships with student names
$internships_sql = "
    SELECT i.id AS internship_id, u.fullname AS student_name, o.name AS org_name
    FROM internships i 
    JOIN students s ON i.student_id = s.user_id 
    JOIN users u ON s.user_id = u.id
    LEFT JOIN organizations o ON i.organization_id = o.id
";
$internships = mysqli_query($conn, $internships_sql);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $internship_id = $_POST['internship_id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?? '';

    if ($internship_id && $title && $description && $due_date) {
        $stmt = mysqli_prepare($conn, "INSERT INTO tasks (internship_id, title, description, due_date, status) VALUES (?, ?, ?, ?, 'pending')");
        mysqli_stmt_bind_param($stmt, "isss", $internship_id, $title, $description, $due_date);
        if (mysqli_stmt_execute($stmt)) {
            $success = "✅ Task assigned successfully.";
        } else {
            $error = "❌ Failed to assign task: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "⚠️ Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Task</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">Assign a Task to Student</h2>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded shadow space-y-4">
        <div>
            <label class="block text-gray-700 font-medium">Student (Internship)</label>
            <select name="internship_id" required class="w-full mt-1 p-2 border rounded">
                <option value="" disabled selected>Select Internship</option>
                <?php while ($i = mysqli_fetch_assoc($internships)): ?>
                    <option value="<?= $i['internship_id'] ?>">
                        <?= htmlspecialchars($i['student_name']) ?> – <?= htmlspecialchars($i['org_name'] ?? 'No Org') ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 font-medium">Task Title</label>
            <input type="text" name="title" required class="w-full mt-1 p-2 border rounded">
        </div>

        <div>
            <label class="block text-gray-700 font-medium">Description</label>
            <textarea name="description" rows="4" required class="w-full mt-1 p-2 border rounded"></textarea>
        </div>

        <div>
            <label class="block text-gray-700 font-medium">Due Date</label>
            <input type="date" name="due_date" required class="w-full mt-1 p-2 border rounded">
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Assign Task</button>
    </form>
</div>

</body>
</html>
