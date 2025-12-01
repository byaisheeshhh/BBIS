<?php
session_start();
include 'db_connect.php';  // PDO connection

$announcement_id = isset($_GET['announcement_id']) ? intval($_GET['announcement_id']) : 0;
if (!$announcement_id) die("Invalid announcement.");

// Fetch announcement title
$stmt = $pdo->prepare("SELECT title FROM announcements WHERE id = ?");
$stmt->execute([$announcement_id]);
$announcement = $stmt->fetch();
if (!$announcement) die("Announcement not found.");

// Handle form submission
$error = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    if ($fullname) {
        $stmt = $pdo->prepare("INSERT INTO attendance (fullname, announcement_id) VALUES (?, ?)");
        $stmt->execute([$fullname, $announcement_id]);
        $success = "✅ Attendance recorded for {$fullname}!";
    } else {
        $error = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f7fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }
    h2 {
        margin-bottom: 25px;
        color: #2c3e50;
        font-size: 1.5em;
    }
    input[type="text"] {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1em;
    }
    button {
        background-color: #3498db;
        color: #fff;
        padding: 12px 25px;
        font-size: 1em;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background-color: #2980b9;
    }
    .message {
        margin-bottom: 15px;
        font-weight: bold;
    }
    .error {
        color: #e74c3c;
    }
    .success {
        color: #27ae60;
    }
    a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #3498db;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Attendance for Announcement:</h2>
    <p><strong><?= htmlspecialchars($announcement['title']) ?></strong></p>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
        <a href="user_dashboard.php"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    <?php else: ?>
        <form method="POST">
            <input type="text" name="fullname" placeholder="Enter your full name" required>
            <button type="submit"><i class="fa fa-check"></i> Mark Attendance</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
