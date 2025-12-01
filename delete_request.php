<?php
session_start();
include 'db_connect.php';

$userId = $_SESSION['user_id'] ?? 0;
$id = $_POST['id'] ?? 0;

if($userId && $id){
    $stmt = $conn->prepare("DELETE FROM document_requests WHERE id=? AND user_id=?");
    $stmt->bind_param("ii",$id,$userId);
    if($stmt->execute()){
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Could not delete request']);
    }
} else {
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
}
?>
