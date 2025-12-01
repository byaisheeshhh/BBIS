<?php
session_start();
include 'db_connect.php'; // Your MySQLi connection

// Get parameters from URL (from QR scan)
$announcement_id = $_GET['announcement_id'] ?? null;
$user_id = $_GET['user_id'] ?? null;

// Validate inputs
if (!$announcement_id || !$user_id) {
    die("Invalid request. Missing announcement or user ID.");
}

// Auto-create attendance table if it doesn't exist
$conn->query("
    CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        announcement_id INT NOT NULL,
        timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_attendance (user_id, announcement_id)
    )
");

// Check if user has already attended this announcement
$result = $conn->query("SELECT id FROM attendance WHERE user_id = $user_id AND announcement_id = $announcement_id");
if ($result && $result->num_rows > 0) {
    echo "<h2>Attendance Already Marked</h2><p>You have already attended this announcement.</p>";
} else {
    // Insert new attendance record
    $stmt = $conn->prepare("INSERT INTO attendance (user_id, announcement_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $announcement_id);
    if ($stmt->execute()) {
        echo "<h2>Attendance Marked Successfully!</h2><p>Thank you for attending.</p>";
    } else {
        echo "<h2>Error</h2><p>Failed to mark attendance: " . $conn->error . "</p>";
    }
    $stmt->close();
}

$conn->close();
?>
