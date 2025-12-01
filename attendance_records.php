<?php
require 'config.php';

$eventId = $_GET['event_id'];

// Get event name
$eventStmt = $pdo->prepare("SELECT event_name FROM events WHERE id = ?");
$eventStmt->execute([$eventId]);
$event = $eventStmt->fetch();

// Fetch attendees
$attStmt = $pdo->prepare("
    SELECT fullname, attendance_time
    FROM attendance
    WHERE event_id = ?
    ORDER BY attendance_time DESC
");
$attStmt->execute([$eventId]);
$attendances = $attStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <style>
        body { font-family:Arial; padding:20px; }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:10px; border:1px solid #ccc; }
        th { background:#2c3e50; color:white; }
    </style>
</head>
<body>

<h2>Attendance for: <?= htmlspecialchars($event['event_name']) ?></h2>

<table>
    <tr>
        <th>Name</th>
        <th>Time</th>
    </tr>

    <?php foreach ($attendances as $a): ?>
    <tr>
        <td><?= htmlspecialchars($a['fullname']) ?></td>
        <td><?= htmlspecialchars($a['attendance_time']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
