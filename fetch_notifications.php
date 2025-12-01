<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

// New users today
$newUsersQuery = $conn->query("SELECT COUNT(*) AS total FROM residents WHERE DATE(date_registered) = CURDATE()");
$newUsers = $newUsersQuery->fetch_assoc()['total'];

// Pending document requests
$newDocsQuery = $conn->query("SELECT COUNT(*) AS total FROM document_requests WHERE status='Pending'");
$newDocs = $newDocsQuery->fetch_assoc()['total'];

$totalNotifications = $newUsers + $newDocs;

$response = [
    'total' => $totalNotifications,
    'newUsers' => $newUsers,
    'newDocs' => $newDocs
];

echo json_encode($response);
