<?php
session_start();
include 'db_connect.php';

// Handle archive, restore, delete actions
if (isset($_POST['action']) && isset($_POST['resident_id'])) {
    $resident_id = intval($_POST['resident_id']);
    $action = $_POST['action'];

    if ($action === 'archive') {
        $stmt = $conn->prepare("UPDATE residents SET archived=1 WHERE id=?");
        $stmt->bind_param("i", $resident_id);
        $stmt->execute();
    } elseif ($action === 'restore') {
        $stmt = $conn->prepare("UPDATE residents SET archived=0 WHERE id=?");
        $stmt->bind_param("i", $resident_id);
        $stmt->execute();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM residents WHERE id=?");
        $stmt->bind_param("i", $resident_id);
        $stmt->execute();
    }
}

// Fetch active residents
$stmt = $conn->prepare("SELECT * FROM residents WHERE archived=0 ORDER BY fullname ASC");
$stmt->execute();
$res = $stmt->get_result();
$residents = $res->fetch_all(MYSQLI_ASSOC);

// Fetch archived residents
$stmt2 = $conn->prepare("SELECT * FROM residents WHERE archived=1 ORDER BY fullname ASC");
$stmt2->execute();
$res2 = $stmt2->get_result();
$archived_residents = $res2->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Residents List</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
    /* --- Sidebar Logo Design --- */
.sidebar-logo {
    text-align: center;
    padding: 20px 10px 10px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 10px;
}

.sidebar-logo img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid var(--primary-color);
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}

.sidebar-logo h2 {
    color: white;
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
}

/* Collapsed Sidebar Logo Behavior */
.sidebar.collapsed .sidebar-logo h2 {
    display: none;
}
.sidebar.collapsed .sidebar-logo img {
    width: 45px;
    height: 45px;
    margin: 0 auto;
}
/* Unified Sidebar Style from Dashboard */
.menu {
    display: flex;
    flex-direction: column;
    margin-top: 5px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #d1d9e6;
    padding: 14px 25px;
    text-decoration: none;
    font-size: 14px;
    border-radius: 10px;
    margin: 5px 12px;
    transition: 0.25s;
}

.menu a i {
    font-size: 18px;
}

.menu a.active,
.menu a:hover {
    background-color: var(--primary-color);
    color: #fff;
    box-shadow: 0 3px 10px rgba(0,0,0,0.25);
}


:root {
    --primary-color: #007bff; 
    --accent-color: #28a745; 
    --danger-color: #dc3545; 
    --background-light: #f4f7f9; 
    --background-dark: #343a40;
    --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
    --table-header: #e9ecef;
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background-color: var(--background-light);
    color: #333;
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar { width:260px; background-color: var(--background-dark); color:white; height:100vh; display:flex; flex-direction:column; position:fixed; box-shadow: 4px 0 10px rgba(0,0,0,0.15);}
.sidebar .logo-section { text-align:center; padding:20px 10px 20px; border-bottom:1px solid rgba(255,255,255,0.1);}
.sidebar .logo-section h2 { margin:0; font-size:1.2em; }
.sidebar .menu a { display:flex; align-items:center; color:#B9C6D9; padding:15px 25px; text-decoration:none; font-size:15px; border-radius:10px; margin:8px 15px; }
.sidebar .menu a i { width:25px; margin-right:15px; }
.sidebar .menu a.active, .sidebar .menu a:hover { background: var(--primary-color); color:white; }

/* Hamburger & Overlay */
.hamburger { display:none; position:fixed; top:20px; left:20px; z-index:1001; background: var(--background-dark); color:white; border:none; padding:10px 15px; border-radius:8px; cursor:pointer;}
.overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:999; backdrop-filter:blur(2px); }

/* Main content */
.main { margin-left:260px; padding:30px; flex:1; }
.main h1 { font-size:2rem; margin-bottom:20px; text-align:center; }
.action-bar { display:flex; justify-content:flex-end; margin-bottom:20px; }
.primary-menu-btn { background-color: var(--accent-color); color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; font-weight:600; }

/* Table */
.table-container { background:white; padding:20px; border-radius:15px; box-shadow: var(--card-shadow); overflow-x:auto; }
.table-responsive { width:100%; border-collapse:collapse; min-width:800px; }
.table-responsive th, .table-responsive td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
.table-responsive th { background: var(--table-header); font-weight:600; }

/* Status badge */
.status-badge { padding:4px 8px; border-radius:12px; font-size:0.8em; color:white; font-weight:600; text-align:center; }
.status-badge.voter-yes { background: var(--accent-color); }
.status-badge.voter-no { background: var(--danger-color); }

/* Action buttons */
.action-btn { padding:5px 8px; margin-right:5px; border:none; border-radius:5px; cursor:pointer; font-size:0.85em; }
.edit-btn { background: var(--primary-color); color:white; }
.delete-btn { background: var(--danger-color); color:white; }
.archive-btn { background:orange; color:white; }

/* Modal */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:2000; justify-content:center; align-items:center; }
.modal-content { background:white; padding:15px 20px; border-radius:10px; width:400px; max-width:90%; position:relative; }
.modal-close { position:absolute; top:8px; right:12px; font-size:1.2em; cursor:pointer; color:#333; }
.modal-content h2 { margin-top:0; margin-bottom:12px; text-align:center; font-size:1.4em; }
.modal-content .form-group { margin-bottom:10px; }
.modal-content .form-group label { display:block; margin-bottom:4px; font-size:0.9em; }
.modal-content .form-group input, .modal-content .form-group select { width:100%; padding:6px 8px; border-radius:5px; border:1px solid #ccc; font-size:0.9em; }
.modal-submit { background: var(--accent-color); color:white; padding:8px 12px; border:none; border-radius:6px; cursor:pointer; width:100%; font-weight:600; font-size:0.95em; }

/* Responsive */
@media(max-width:768px) {
    .hamburger { display:block; }
    .sidebar { transform:translateX(-100%); width:200px; position:fixed; }
    .sidebar.show { transform:translateX(0); }
    .overlay.show { display:block; }
    .main { margin-left:0; padding:20px; }
}
</style>
</head>
<body>

<button class="hamburger" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>

    <div class="menu">
        <a href="dashboard.php"><i class="fa fa-house"></i> <span>Dashboard</span></a>
        <a href="resident_records.php" class="active"><i class="fa fa-address-book"></i> <span>Residents List</span></a>
        <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> <span>Blotter Records</span></a>
        <a href="announcement.php"><i class="fa fa-bullhorn"></i> <span>Add Announcement</span></a>
        <a href="view_announcement.php"><i class="fa fa-eye"></i> <span>View Announcement</span></a>
        <a href="admin_attendance.php"><i class="fa fa-clipboard-check"></i> <span>Attendance List</span></a>
        <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> <span>Document Requests</span></a>
        <a href="archive_residents.php"><i class="fa fa-archive"></i> <span>Archive Residents</span></a>
        <a href="logout.php"><i class="fa fa-right-from-bracket"></i> <span>Logout</span></a>
    </div>
</div>


<div class="main">
    <h1><i class="fa fa-address-book"></i> Residents Records</h1>
    <div class="action-bar">
        <button class="primary-menu-btn" onclick="openModal()"><i class="fa fa-user-plus"></i> Add New Resident</button>
    </div>

    <div class="table-container">
        <table class="table-responsive">
            <thead>
                <tr>
                    <th>ID</th><th>Full Name</th><th>Age</th><th>Gender</th><th>Status</th><th>Barangay</th><th>Voter</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($residents)>0): ?>
                    <?php foreach($residents as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['id']) ?></td>
                            <td><?= htmlspecialchars($r['fullname']) ?></td>
                            <td><?= htmlspecialchars($r['age']) ?></td>
                            <td><?= htmlspecialchars($r['gender']) ?></td>
                            <td><?= htmlspecialchars($r['civil_status']) ?></td>
                            <td><?= htmlspecialchars($r['barangay']) ?></td>
                            <td><span class="status-badge voter-<?= strtolower($r['voter_status']) ?>"><?= htmlspecialchars($r['voter_status']) ?></span></td>
                            <td>
                                <a href="?archive_id=<?= $r['id'] ?>" class="action-btn archive-btn" onclick="return confirm('Archive this resident?')"><i class="fa fa-archive"></i></a>
                                <a href="?delete_id=<?= $r['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Delete this resident permanently?')"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center; padding:20px; font-style:italic;">No resident records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h2>Add New Resident</h2>
        <form method="POST">
            <div class="form-group"><label>Full Name</label><input type="text" name="fullname" required></div>
            <div class="form-group"><label>Address</label><input type="text" name="address" required></div>
            <div class="form-group"><label>Age</label><input type="number" name="age" required></div>
            <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" required></div>
            <div class="form-group"><label>Gender</label>
                <select name="gender" required><option value="Male">Male</option><option value="Female">Female</option></select>
            </div>
            <div class="form-group"><label>Civil Status</label>
                <select name="civil_status" required><option value="Single">Single</option><option value="Married">Married</option><option value="Widowed">Widowed</option></select>
            </div>
            <div class="form-group"><label>Barangay</label><input type="text" name="barangay" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Voter Status</label>
                <select name="voter_status" required><option value="Yes">Yes</option><option value="No">No</option></select>
            </div>
            <button type="submit" class="modal-submit" name="add_resident">Add Resident</button>
        </form>
    </div>
</div>

<script>
function toggleSidebar() { const sidebar = document.getElementById('sidebar'); const overlay = document.getElementById('overlay'); sidebar.classList.toggle('show'); overlay.classList.toggle('show'); }
function openModal() { document.getElementById('addModal').style.display='flex'; }
function closeModal() { document.getElementById('addModal').style.display='none'; }
window.onclick = function(e){ if(e.target==document.getElementById('addModal')) closeModal(); }
</script>

</body>
</html>
