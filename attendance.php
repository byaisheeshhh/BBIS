<?php
// attendance.php
require 'db_connect.php'; // database connection

// Validate QR code parameters
if (!isset($_GET['announcement_id']) || !isset($_GET['user_id'])) {
    die("Invalid QR code data.");
}

$announcement_id = intval($_GET['announcement_id']);
$user_id = intval($_GET['user_id']);

// Check if attendance already recorded
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE announcement_id = ? AND user_id = ?");
$stmt->execute([$announcement_id, $user_id]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    $message = "You have already marked your attendance for this event.";
} else {
    // Insert new attendance record
    $stmt = $pdo->prepare("INSERT INTO attendance (announcement_id, user_id) VALUES (?, ?)");
    if ($stmt->execute([$announcement_id, $user_id])) {
        $message = "Attendance recorded successfully. Thank you!";
    } else {
        $message = "Failed to record attendance. Please try again.";
    }
}

// Fetch announcement title
$stmt = $pdo->prepare("SELECT title FROM announcements WHERE id = ?");
$stmt->execute([$announcement_id]);
$announcement = $stmt->fetch(PDO::FETCH_ASSOC);
$eventTitle = $announcement ? $announcement['title'] : "Event";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Confirmation</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f8f9fa; margin:0; color:#333; display:flex; justify-content:center; align-items:center; height:100vh; }
.card { background:#fff; padding:25px 30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center; max-width:400px; }
h2 { color:#509b50; margin-bottom:15px; }
p { font-size:14px; margin-bottom:20px; }
a { display:inline-block; padding:8px 16px; background:#509b50; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold; transition:0.3s; }
a:hover { background:#3d7a3d; }
</style>
</head>
<body>

<div class="card">
  <h2><?=htmlspecialchars($eventTitle)?></h2>
  <p><?=htmlspecialchars($message)?></p>
  <a href="homepage.php">Back to Dashboard</a>
</div>

</body>
</html>
