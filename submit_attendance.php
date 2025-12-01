<?php
require 'config.php';

$fullname = $_POST['fullname'];
$eventId = $_POST['event_id'];

$stmt = $pdo->prepare("
    INSERT INTO attendance (fullname, event_id)
    VALUES (?, ?)
");
$stmt->execute([$fullname, $eventId]);

echo "<h3>Attendance Submitted!</h3>";
echo "<a href='attendance_form.php?event_id=$eventId'>Go Back</a>";
?>
