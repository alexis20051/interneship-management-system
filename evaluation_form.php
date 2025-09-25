<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$success = "";
$error = "";

// Fetch student internships
$internships = $conn->query("
    SELECT i.id AS internship_id, u.fullname AS student_name
    FROM internships i
    JOIN students s ON i.student_id = s.user_id
    JOIN users u ON s.user_id = u.id
");

// Submit evaluation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $internship_id = $_POST['internship_id'];
    $score = $_POST['score'];
    $comments = trim($_POST['comments']);

    if ($internship_id && $score && $comments) {
        $stmt = $conn->prepare("INSERT INTO evaluations (internship_id, score, comments, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $internship_id, $score, $comments);
        $stmt->execute();
        $success = "Evaluation submitted.";
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Evaluation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-xl mx-auto">
        <h2 class="text-2xl font-bold text-indigo-700 mb-4">Evaluate Student</h2>

        <?php if ($success): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="bg-white shadow p-6 rounded space-y-4">
            <div>
                <label class="block text-gray-700 font-medium">Select Student</label>
                <select name="internship_id" required class="w-full p-2 border rounded mt-1">
                    <option value="">Choose Student</option>
                    <?php while ($i = $internships->fetch_assoc()): ?>
                        <option value="<?= $i['internship_id'] ?>"><?= htmlspecialchars($i['student_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Score (0–100)</label>
                <input type="number" name="score" min="0" max="100" required class="w-full p-2 border rounded mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Comments</label>
                <textarea name="comments" required rows="4" class="w-full p-2 border rounded mt-1"></textarea>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Submit</button>
        </form>
    </div>
</body>
</html>
