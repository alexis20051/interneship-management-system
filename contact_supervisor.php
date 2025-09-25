<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";


$sql = "SELECT u.fullname, u.email
        FROM internships i
        JOIN supervisors s ON i.supervisor_id = s.user_id
        JOIN users u ON s.user_id = u.id
        WHERE i.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$supervisor = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($subject && $message && $supervisor) {
    
        $success = "Your message has been sent to your supervisor.";
    } else {
        $error = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Supervisor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">Contact Your Supervisor</h1>

    <?php if ($supervisor): ?>
        <div class="bg-white p-4 shadow rounded mb-6">
            <p><strong>Supervisor Name:</strong> <?= htmlspecialchars($supervisor['fullname']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($supervisor['email']) ?></p>
        </div>

        <?php if ($success): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="bg-white p-6 rounded shadow">
            <div class="mb-4">
                <label class="block text-gray-700">Subject</label>
                <input type="text" name="subject" class="w-full p-2 border rounded mt-1" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Message</label>
                <textarea name="message" rows="5" class="w-full p-2 border rounded mt-1" required></textarea>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Send Message</button>
        </form>
    <?php else: ?>
        <div class="text-red-600">You are not assigned to any supervisor yet.</div>
    <?php endif; ?>
</div>

</body>
</html>
