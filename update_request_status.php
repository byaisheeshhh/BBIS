<?php
require "db_connect.php";

if (!isset($_GET['id'], $_GET['status'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);
$status = $_GET['status'];

$allowed = ["Pending", "Approved", "Rejected"];

if (!in_array($status, $allowed)) {
    die("Invalid status value.");
}

try {
    $stmt = $pdo->prepare("UPDATE document_requests SET status=? WHERE id=?");
    $stmt->execute([$status, $id]);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

header("Location: admin_request_manager.php");
exit();
