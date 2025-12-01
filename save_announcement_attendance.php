<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$announcement_id = $_POST['announcement_id'];

// Check duplicate again for safety
$check = mysqli_query($conn, 
    "SELECT * FROM announcement_attendance 
     WHERE user_id='$user_id' AND announcement_id='$announcement_id'"
);

if (mysqli_num_rows($check) > 0) {
    echo "<h3>You already submitted attendance!</h3>";
    exit;
}

// Insert new attendance
$query = "INSERT INTO announcement_attendance 
        (announcement_id, user_id, name, time_in) 
        VALUES ('$announcement_id', '$user_id', '$name', NOW())";

if (mysqli_query($conn, $query)) {
    echo "<h3>Attendance Submitted Successfully!</h3>";
} else {
    echo "Error!";
}
?>
