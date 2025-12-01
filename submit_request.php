<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$doc_type = $_POST['docType'] ?? '';
$purpose = $_POST['purpose'] ?? '';
$date_needed = $_POST['dateNeeded'] ?? '';

if (!$doc_type || !$purpose || !$date_needed) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit;
}

$date_requested = date('Y-m-d H:i:s');

// Insert into database
$stmt = $conn->prepare("INSERT INTO document_requests (user_id, document_type, purpose, date_needed, date_requested) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $doc_type, $purpose, $date_needed, $date_requested);

if ($stmt->execute()) {
    $request_id = $stmt->insert_id;

    // Return inserted request info
    $response = [
        'status' => 'success',
        'request' => [
            'id' => $request_id,
            'document_type' => $doc_type,
            'purpose' => $purpose,
            'date_needed' => $date_needed,
            'status' => 'Pending',
            'date_requested' => $date_requested
        ]
    ];
    echo json_encode($response);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database insert failed']);
}
?>
