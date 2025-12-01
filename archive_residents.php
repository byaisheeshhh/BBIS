<?php
session_start();
include 'db_connect.php';

// --- Handle Restore / Delete ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $resident_id = $_POST['resident_id'] ?? 0;

    if ($action === 'restore') {
        $stmt = $conn->prepare("UPDATE residents SET archived=0 WHERE id=?");
        $stmt->bind_param("i", $resident_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM residents WHERE id=?");
        $stmt->bind_param("i", $resident_id);
        $stmt->execute();
        $stmt->close();
    }
}

// --- Fetch archived residents ---
$stmt = $conn->prepare("SELECT * FROM residents WHERE archived=1 ORDER BY fullname ASC");
$stmt->execute();
$res = $stmt->get_result();
$archived_residents = $res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Archived Residents</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body { font-family: Arial, sans-serif; background:#f4f7f9; margin:0; }
/* Main content adjusted for right sidebar */
.main {
    margin-left: 250px; /* space for left sidebar */
    padding: 30px;
    background: #f4f7f9;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center; /* centers content horizontally */
    transition: all 0.3s;
}


.sidebar {
    width: 250px;
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 20px;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

/* Sidebar Logo */
.sidebar-logo {
    text-align: center;
    padding: 20px 10px 10px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 10px;
}
.sidebar-logo img {
    width: 85px;
    height: 85px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #3498db;
}
.sidebar-logo h2 {
    font-size: 15px;
    font-weight: 600;
    margin-top: 10px;
}

.sidebar a {
    display: block;
    color: #ecf0f1;
    padding: 12px 15px;
    margin-bottom: 5px;
    border-radius: 5px;
    text-decoration: none;
    transition: .3s;
}
.sidebar a:hover,
.sidebar a.active {
    background: #3498db;
    color: #fff;
}
h1 { text-align:center; margin-bottom:20px; color:#343a40; }
button { cursor:pointer; }
.table-responsive {
    width: 1000px; /* fixed width to make it centered */
    max-width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.table-responsive th, .table-responsive td { padding:12px 15px; text-align:left; border-bottom:1px solid #f0f0f0; }
.table-responsive th { background:#e9ecef; color:#343a40; font-weight:600; }
.table-responsive tbody tr:hover { background:#f7f9fb; }
.action-btn { padding:5px 10px; margin-right:5px; border:none; border-radius:6px; cursor:pointer; font-size:0.9em; }
.restore-btn { background:#28a745; color:white; }
.delete-btn { background:#dc3545; color:white; }
.primary-btn { background:#007bff; color:white; border:none; padding:10px 15px; border-radius:6px; font-size:1em; margin-bottom:20px; display:inline-block; text-decoration:none; }
</style>
</head>
<body>
    <div class="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>

    <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
    <a href="resident_records.php"><i class="fa fa-address-book"></i> Residents List</a>
    <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> Blotter Records</a>
    <a href="announcement.php"><i class="fa fa-bullhorn"></i> Add Announcement</a>
    <a href="view_announcement.php"><i class="fa fa-eye"></i> View Announcement</a>
    <a href="admin_attendance.php"><i class="fa fa-clipboard-check"></i> Attendance List</a>
<a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> Document Requests</a>

    <a href="admin_request_manager.php" class="active"><i class="fa fa-file-alt"></i> Archive Residents</a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
</div>
<div class="main">
<h1>Archived Residents</h1>

<a href="resident_records.php" class="primary-btn"><i class="fa fa-arrow-left"></i> Back to Active Residents</a>

<table class="table-responsive">
<thead>
<tr>
<th>ID</th><th>Full Name</th><th>Age</th><th>Gender</th><th>Status</th><th>Barangay</th><th>Voter</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php if(count($archived_residents) > 0): ?>
<?php foreach($archived_residents as $resident): ?>
<tr>
<td><?= $resident['id'] ?></td>
<td><?= htmlspecialchars($resident['fullname']) ?></td>
<td><?= $resident['age'] ?></td>
<td><?= $resident['gender'] ?></td>
<td><?= $resident['civil_status'] ?></td>
<td><?= $resident['barangay'] ?></td>
<td><?= $resident['voter_status'] ?></td>
<td>
<form method="POST" style="display:inline;">
<input type="hidden" name="resident_id" value="<?= $resident['id'] ?>">
<button class="action-btn restore-btn" name="action" value="restore"><i class="fa fa-undo"></i> Restore</button>
<button class="action-btn delete-btn" name="action" value="delete"><i class="fa fa-trash"></i> Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="8" style="text-align:center; padding:20px; font-style:italic; color:#6c757d;">No archived residents found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</body>
</html>
