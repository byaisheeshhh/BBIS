<?php
session_start();
include 'db_connect.php'; // Your MySQLi connection
require('fpdf.php'); // Make sure fpdf.php is in the same folder

// Get request ID from URL
$requestId = $_GET['request_id'] ?? null;
$userId = $_SESSION['user_id'] ?? 1; // Default user_id for testing

if(!$requestId) {
    die("Invalid request.");
}

// Fetch request info
$stmt = $conn->prepare("SELECT * FROM document_requests WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $requestId, $userId);
$stmt->execute();
$result = $stmt->get_result();
$request = $result->fetch_assoc();

if(!$request) {
    die("Request not found.");
}

// Build the same attendance URL as in your user dashboard QR
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$baseUrl = $scheme.'://'.$host.$scriptDir;

// This URL is exactly what your dashboard QR uses
$attendanceUrl = $baseUrl."/attendance_form.php?announcement_id=".$request['id']."&user_id=".$userId;

// Generate QR code using API
$qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=".urlencode($attendanceUrl);

// Save temp QR image
$qrTempFile = tempnam(sys_get_temp_dir(), 'qr') . '.png';
file_put_contents($qrTempFile, file_get_contents($qrImageUrl));

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// Title
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,"Barangay Document Request",0,1,'C');
$pdf->Ln(5);

// Request Info
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,"Document Type:",0,0);
$pdf->Cell(0,10,$request['document_type'],0,1);
$pdf->Cell(50,10,"Purpose:",0,0);
$pdf->MultiCell(0,10,$request['purpose']);
$pdf->Cell(50,10,"Date Needed:",0,0);
$pdf->Cell(0,10,$request['date_needed'],0,1);
$pdf->Cell(50,10,"Status:",0,0);
$pdf->Cell(0,10,$request['status'],0,1);
$pdf->Cell(50,10,"Date Requested:",0,0);
$pdf->Cell(0,10,date('M d, Y', strtotime($request['date_requested'])),0,1);

$pdf->Ln(10);

// Insert QR code (same as user dashboard QR)
$pdf->Image($qrTempFile, ($pdf->GetPageWidth()-60)/2, $pdf->GetY(), 60, 60);

$pdf->Ln(65);
$pdf->SetFont('Arial','I',12);
$pdf->Cell(0,10,"Scan this QR code to mark attendance.",0,0,'C');

// Output PDF inline
$pdf->Output('I', 'document_request_'.$requestId.'.pdf');

// Delete temp QR image
unlink($qrTempFile);
?>
