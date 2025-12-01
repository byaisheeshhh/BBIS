<?php
require "db_connect.php";

// Fetch requests with user info
$sql = "SELECT document_requests.*, users.fullname 
        FROM document_requests
        LEFT JOIN users ON document_requests.user_id = users.id
        ORDER BY document_requests.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Request Manager</title>

<style>
:root{
    --bg:#f4f6f9; --card:#fff; --accent:#2c3e50; --primary:#3498db; 
    --danger:#c0392b; --success:#27ae60; --muted:#6c7a89;
}
body {
    font-family: Arial, sans-serif;
    margin:0;
    background: var(--bg);
    display:flex;
}

/* Sidebar */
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

/* FIXED — Main Content Spacing */
/* Main content */
/* Main content */
.main {
    margin-left: 270px;  /* Space so sidebar doesn't cover */
    padding: 25px 40px; /* Add more breathing space */
    width: calc(100% - 270px);
    box-sizing: border-box;
    overflow-x: auto; /* Avoid any content cut-off */
}

/* Table */
table {
    width: 100%;
    min-width: 1000px; /* Ensures long layout for full info */
    border-collapse: collapse;
    background: var(--card);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

th, td {
    padding: 14px 10px; /* More breathing room for long text */
    border-bottom: 1px solid #ddd;
    font-size: 15px;
    text-align: center; /* Optional: center align cells */
}

th {
    background: var(--accent);
    color: #fff;
}

tr:hover {
    background: #f4f4f4;
}

/* Mobile Responsive */
@media (max-width: 900px) {
    .main {
        margin-left: 0;
        width: 100%;
        padding: 20px;
    }
    table {
        min-width: 850px;
    }
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}
th {
    background: var(--accent);
    color: white;
}
tr:hover {
    background: #f1f1f1;
}

.status-pending { color: orange; font-weight: bold; }
.status-approved { color: var(--success); font-weight: bold; }
.status-rejected { color: var(--danger); font-weight: bold; }

.btn {
    padding: 6px 10px;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 13px;
    border-radius: 5px;
}
.btn-approve { background: var(--success); }
.btn-reject { background: var(--danger); }
.btn:hover { opacity: 0.8; }

h1 {
    text-align:center;
    margin-bottom:15px;
    font-size: 24px;
}

@media(max-width:900px){
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }
    .main {
        margin-left: 0;
    }
}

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
<a href="admin_request_manager.php" class="active"><i class="fa fa-file-alt"></i> Document Requests</a>

    <a href="archive_residents.php"><i class="fa fa-archive"></i> Archive Residents</a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
</div>


<div class="main">
    <h1>📄 Document Request Manager</h1>

    <div class="table-wrapper">
        <table>
       <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Document</th>
            <th>Purpose</th>
            <th>Date Needed</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php if ($requests): ?>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['fullname']) ?></td>
                    <td><?= htmlspecialchars($r['document_type']) ?></td>
                    <td><?= htmlspecialchars($r['purpose']) ?></td>
                    <td><?= $r['date_needed'] ?></td>

                    <td>
                        <?php if ($r['status'] == "Pending"): ?>
                            <span class="status-pending">Pending</span>
                        <?php elseif ($r['status'] == "Approved"): ?>
                            <span class="status-approved">Approved</span>
                        <?php else: ?>
                            <span class="status-rejected">Rejected</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($r['status'] == "Pending"): ?>
                            
                            <a href="update_request_status.php?id=<?= $r['id'] ?>&status=Approved">
                                <button class="btn btn-approve">Approve</button>
                            </a>

                            <a href="update_request_status.php?id=<?= $r['id'] ?>&status=Rejected">
                                <button class="btn btn-reject">Reject</button>
                            </a>

                        <?php elseif ($r['status'] == "Approved"): ?>
                            <span class="status-approved">✔ Approved</span>

                        <?php elseif ($r['status'] == "Rejected"): ?>
                            <span class="status-rejected">✖ Rejected</span>

                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No requests found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
