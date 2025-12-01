<?php
require_once "phpqrcode/qrlib.php";

$eventId = $_GET["event_id"];

$link = "http://localhost/attendance_form.php?event_id=" . $eventId;

// Display QR directly
header('Content-Type: image/png');
QRcode::png($link);
?>
