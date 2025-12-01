<?php
session_start();
include 'db_connect.php';

// AUTO-CREATE REQUEST TABLE
$conn->query("
    CREATE TABLE IF NOT EXISTS document_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        document_type VARCHAR(100) NOT NULL,
        purpose TEXT NOT NULL,
        date_needed DATE NOT NULL,
        status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
        date_requested DATETIME NOT NULL
    )
");

// Fetch User Info
$userId = $_SESSION['user_id'] ?? 1;
$user = [];
$res = $conn->query("SELECT fullname, profile_pic FROM users WHERE id = $userId");
if ($res && $row = $res->fetch_assoc()) $user = $row;

// Fetch User Requests
$requests = [];
$result = $conn->query("SELECT * FROM document_requests WHERE user_id = $userId ORDER BY date_requested DESC");
if ($result) while($row = $result->fetch_assoc()) $requests[] = $row;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Document Requests</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
/* GLOBAL */
* { margin:0; padding:0; box-sizing:border-box; font-family: "Poppins", sans-serif; }
body {
    background: #eef2f3;  
}

/* LAYOUT */
.wrapper { display:flex; }

/* SIDEBAR */
.sidebar {
    width:260px;
    background:#0F2027;
    height:100vh;
    position:fixed;
    left:-260px;
    top:0;
    color:white;
    padding:20px 0;
    transition:.3s;
}
.sidebar.show { left:0; }

.logo-box {
    text-align:center; 
    padding:20px;
}
.logo-box img {
    width:85px; 
    height:85px; 
    border-radius:50%; 
    border:3px solid #1abc9c;
}
.logo-box h3 {
    margin-top:10px;
    font-size:18px;
}
.sidebar a {
    display:block;
    padding:14px 25px;
    color:white;
    text-decoration:none;
    font-size:15px;
    border-left:4px solid transparent;
    transition:.3s;
}
.sidebar a:hover, .sidebar a.active {
    background:rgba(255,255,255,0.08);
    border-left:4px solid #1abc9c;
}

/* HAMBURGER */
.menu-btn {
    position:fixed;
    top:15px;
    left:15px;
    font-size:22px;
    padding:10px;
    border:none;
    background:#0F2027;
    color:white;
    border-radius:6px;
    cursor:pointer;
    z-index:999;
}

/* MAIN CONTENT */
.content {
    flex:1;
    margin-left:0;
    padding:30px;
    transition:.3s;
}
@media(min-width:768px) {
    .content { margin-left:270px; }
}

/* HEADER */
.header {
    background:white;
    padding:18px 25px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    box-shadow:0 2px 12px rgba(0,0,0,0.08);
}
.header h1 {
    font-size:24px;
}

/* BUTTONS */
.btn-primary {
    padding:10px 16px;
    background:#1abc9c;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
    transition:.3s;
}
.btn-primary:hover {
    background:#17a085;
}

/* REQUEST CARD */
.card {
    background:white;
    padding:20px;
    margin-bottom:18px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    transition:.3s;
}
.card:hover {
    transform:translateY(-3px);
    box-shadow:0 3px 14px rgba(0,0,0,0.12);
}
.card-title {
    font-size:18px;
    margin-bottom:10px;
    font-weight:600;
}

/* STATUS COLORS */
.status-pending { color: #ffa502; font-weight:bold; }
.status-approved { color: #2ecc71; font-weight:bold; }
.status-rejected { color: #e74c3c; font-weight:bold; }

/* DELETE BUTTON */
.btn-delete {
    background:#e74c3c;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:6px;
    cursor:pointer;
    margin-top:10px;
}
.btn-delete:hover {
    background:#c0392b;
}

/* MODAL */
.modal {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}
.modal.show { display:flex; }

.modal-box {
    background:white;
    width:90%;
    max-width:450px;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 15px rgba(0,0,0,0.2);
}

.modal-box h2{ margin-bottom:20px; }

label { font-weight:600; margin-top:15px; display:block; }
select, textarea, input {
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-top:6px;
}
textarea { height:100px; }

</style>
</head>
<body>

<button class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="logo-box">
        <img src="<?= $user['profile_pic'] ?? 'https://via.placeholder.com/100' ?>">
        <h3><?= $user['fullname'] ?? "User" ?></h3>
    </div>

    <a href="user_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="user_profile.php"><i class="fas fa-user"></i> My Profile</a>
    <a class="active" href="user_req_doc.php"><i class="fas fa-file-alt"></i> Request Documents</a>
    <a href="user_helpcenter.php"><i class="fas fa-question-circle"></i> Help Center</a>
    <a href="user_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

    <div class="header">
        <h1><i class="fas fa-file-signature"></i> Document Requests</h1>
        <button class="btn-primary" onclick="openModal()">+ New Request</button>
    </div>

    <!-- DOCUMENT CARDS -->
    <?php foreach($requests as $req): ?>
        <div class="card">
            <div class="card-title"><i class="fas fa-file"></i> <?= $req['document_type'] ?></div>

            <p><strong>Purpose:</strong> <?= $req['purpose'] ?></p>
            <p><strong>Date Needed:</strong> <?= $req['date_needed'] ?></p>
            <p><strong>Status:</strong> 
                <span class="status-<?= strtolower($req['status']) ?>"><?= $req['status'] ?></span>
            </p>
            <p><strong>Requested On:</strong> <?= date("M d, Y", strtotime($req['date_requested'])) ?></p>

            <button class="btn-delete" onclick="deleteRequest(<?= $req['id'] ?>)">Delete</button>
        </div>
    <?php endforeach; ?>

</div>
</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-box">
        <h2>Request New Document</h2>

        <form id="reqForm">
            <label>Document Type</label>
            <select name="docType" required>
                <option value="">Select...</option>
                <option>Barangay Clearance</option>
                <option>Certificate of Residency</option>
                <option>Certificate of Indigency</option>
            </select>

            <label>Purpose</label>
            <textarea name="purpose" required></textarea>

            <label>Date Needed</label>
            <input type="date" name="dateNeeded" required>

            <br><br>
            <button class="btn-primary" type="submit">Submit Request</button>
        </form>
    </div>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}
function openModal(){ document.getElementById("modal").classList.add("show"); }
function closeModal(){ document.getElementById("modal").classList.remove("show"); }

document.getElementById("modal").addEventListener("click", function(e){
    if(e.target === this){ closeModal(); }
});

// AJAX SUBMIT
document.getElementById("reqForm").onsubmit = function(e){
    e.preventDefault();
    let data = new FormData(this);

    fetch("submit_request.php", { method:"POST", body:data })
    .then(res => res.json())
    .then(d => {
        if(d.status == "success"){
            alert("Request submitted!");
            location.reload();
        } else {
            alert("Error submitting.");
        }
    });
}

// DELETE FUNCTION
function deleteRequest(id){
    if(!confirm("Delete this request?")) return;

    fetch("delete_request.php?id="+id)
    .then(res => res.text())
    .then(() => location.reload());
}
</script>

</body>
</html>
