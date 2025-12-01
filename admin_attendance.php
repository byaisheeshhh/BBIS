<?php
session_start();
include 'db_connect.php'; // PDO connection as $pdo

// Fetch all announcements for dropdown
try {
    $stmt_all = $pdo->prepare("SELECT id, title FROM announcements ORDER BY title ASC");
    $stmt_all->execute();
    $all_announcements = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_announcements = [];
    $fetch_error = "Error fetching announcements: " . $e->getMessage();
}

// Sanitize and get selected announcement (if any)
$selected_announcement = isset($_GET['announcement']) ? intval($_GET['announcement']) : 0;
$action_message = "";

// Delete entire announcement and its attendees
if (isset($_GET['delete_announcement']) && $selected_announcement > 0) {
    try {
        $pdo->beginTransaction();
        // Delete attendees
        $stmt_del_att = $pdo->prepare("DELETE FROM attendance WHERE announcement_id = ?");
        $stmt_del_att->execute([$selected_announcement]);
        // Delete announcement
        $stmt_del_ann = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        $stmt_del_ann->execute([$selected_announcement]);
        $pdo->commit();
        $action_message = "Announcement and its attendees deleted.";
        header("Location: admin_attendance.php?action_message=" . urlencode($action_message));
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        $action_message = "Error deleting announcement: " . $e->getMessage();
    }
}

// If we have a selected announcement, fetch it and its attendees
$announcement = null;
$attendees = [];
if ($selected_announcement > 0) {
    try {
        $stmt_ann = $pdo->prepare("SELECT id, title FROM announcements WHERE id = ?");
        $stmt_ann->execute([$selected_announcement]);
        $announcement = $stmt_ann->fetch(PDO::FETCH_ASSOC);
        if ($announcement) {
            $stmt_att = $pdo->prepare("SELECT id, fullname, attendance_time FROM attendance WHERE announcement_id = ? ORDER BY attendance_time DESC");
            $stmt_att->execute([$selected_announcement]);
            $attendees = $stmt_att->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $selected_announcement = 0;
        }
    } catch (PDOException $e) {
        $action_message = "Error fetching data: " . $e->getMessage();
    }
}

// If redirected with message
if (isset($_GET['action_message']) && !empty($_GET['action_message'])) {
    $action_message = htmlspecialchars($_GET['action_message']);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - Attendance</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{
    --bg:#eef3f9;
    --card:#ffffff;
    --accent:#1f2d3d;
    --muted:#6c7a89;
    --danger:#e74c3c;
    --primary:#007bff;
}
*{box-sizing:border-box; margin:0; padding:0;}
body{
    font-family:Inter, "Segoe UI", Arial, sans-serif;
    background:var(--bg);
    color:var(--accent);
}

/* HEADER */
.header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:14px 22px;
    background:#fff;
    border-bottom:1px solid #dfe7ef;
    position:sticky;
    top:0;
    z-index:200;
}
.brand h1{
    font-size:1.25rem;
    font-weight:700;
}
.hamb{
    display:none;
    font-size:22px;
    cursor:pointer;
}

/* SIDEBAR */
/* Sidebar Styles - MATCH WITH BLOTTER STYLE */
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

.sidebar a {
    display: block;
    color: #ecf0f1;
    text-decoration: none;
    padding: 12px 15px;
    margin-bottom: 5px;
    border-radius: 5px;
    transition: background 0.3s, color 0.3s;
    font-size: 15px;
}
.sidebar a:hover, .sidebar a.active {
    background-color: #3498db;
    color: white;
}
.sidebar a i {
    margin-right: 10px;
}

/* Sidebar Logo Style */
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
    border: 3px solid #3498db;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
.sidebar-logo h2 {
    color: white;
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
}

/* Adjust Main Content */
.main {
    margin-left: 250px;
    padding: 28px;
}

/* Responsive */
@media(max-width:900px){
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    .main {
        margin-left: 0;
    }
}


.card{
    background:var(--card);
    border-radius:12px;
    padding:20px;
    box-shadow:0 3px 15px rgba(0,0,0,0.06);
    margin-bottom:20px;
}

/* Controls */
.controls-row select,
.controls-row button{
    padding:8px 14px;
    border-radius:6px;
    border:1px solid #dde5ee;
    font-size:0.95rem;
}
.btn{
    cursor:pointer;
    border:none;
    padding:10px 18px;
    border-radius:6px;
    font-weight:600;
}
.btn.primary{background:var(--primary); color:#fff;}
.btn.danger{background:var(--danger); color:#fff;}

.msg{
    background:#dff3ff;
    color:#065a82;
    padding:10px 14px;
    border-left:4px solid var(--primary);
    border-radius:6px;
    margin-bottom:10px;
}

/* TABLE */
.table-wrap{overflow:auto; margin-top:14px;}
table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:#f2f6fa;
    text-align:left;
    padding:12px;
    font-size:0.9rem;
    font-weight:700;
}
td{
    padding:12px;
    border-bottom:1px solid #eef3f9;
}
tr:hover td{
    background:#f9fbff;
}

/* Responsive */
@media(max-width:900px){
    .hamb{display:block;}
    .sidebar{
        position:fixed;
        left:-260px;
        transition:0.3s;
        z-index:300;
    }
    .sidebar.open{left:0;}
    .main{margin-left:0; margin-top:60px;}
}

</style>
</head>
<body>

<header class="header">
        <div class="controls">
        <?php if (!empty($action_message)): ?>
            <div class="msg"><?= htmlspecialchars($action_message) ?></div>
        <?php endif; ?>
    </div>
</header>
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
    <a href="admin_attendance.php" class="active"><i class="fa fa-clipboard-check"></i> Attendance List</a>
    <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> Document Requests</a>
    <a href="archive_residents.php"><i class="fa fa-archive"></i> Archive Residents</a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
</div>

    <main class="main">
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div style="width:100%; text-align:center">
                    <h2 style="margin:0"><?= $announcement ? htmlspecialchars($announcement['title']) : "Select an Announcement" ?></h2>
                    <div class="small" style="margin-top:6px">
                        <?= $announcement ? "Showing attendees for the selected announcement." : "Please choose an announcement to view its attendees." ?>
                    </div>
                </div>

                <div class="controls-row">
                    <!-- Announcement select -->
                    <form id="annForm" method="get" style="display:inline-block; margin:0;">
                        <select name="announcement" onchange="document.getElementById('annForm').submit();">
                            <option value="0">-- Choose Announcement --</option>
                            <?php foreach ($all_announcements as $ann): ?>
                                <option value="<?= intval($ann['id']) ?>" <?= ($selected_announcement == intval($ann['id'])) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ann['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <?php if ($selected_announcement > 0 && $announcement): ?>
                        <button class="btn primary" onclick="printAttendance()"><i class="fa fa-print"></i> Print</button>

                        <a href="admin_attendance.php?announcement=<?= $selected_announcement ?>&delete_announcement=1"
                           onclick="return confirm('Delete the entire announcement and all its attendees? This cannot be undone.')">
                           <button class="btn danger">Delete Announcement</button>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($fetch_error)): ?>
            <div class="card"><div class="msg"> <?= htmlspecialchars($fetch_error) ?> </div></div>
        <?php endif; ?>

        <?php if ($selected_announcement <= 0 || !$announcement): ?>
            <div class="card">
                <p class="small">No announcement selected. Use the dropdown above to pick one. If there are no announcements listed, please add announcements first via the announcements admin page.</p>
                <?php if (empty($all_announcements)): ?>
                    <p class="small" style="color:var(--muted)">No announcements found in the database.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Attendees Table -->
            <div class="card">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <h3 style="margin:0">Attendees (<?= count($attendees) ?>)</h3>
                    <div class="small">Announcement: <?= htmlspecialchars($announcement['title']) ?></div>
                </div>

                <div class="table-wrap" style="margin-top:12px;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:60%">Full Name</th>
                                <th style="width:40%">Attendance Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($attendees): ?>
                                <?php foreach ($attendees as $att): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($att['fullname']) ?></td>
                                        <td><?= htmlspecialchars(date("M d, Y h:i A", strtotime($att['attendance_time']))) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" style="text-align:center; padding:18px;">No attendees yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('hidden');
}

function printAttendance(){
    const tableNode = document.querySelector('.table-wrap');
    if (!tableNode) { alert('No attendance table to print.'); return; }
    const printable = tableNode.innerHTML;
    const title = "<?= $announcement ? addslashes(htmlspecialchars($announcement['title'])) : 'Attendance' ?>";
    const orig = document.body.innerHTML;
    document.body.innerHTML = '<div style="padding:20px;font-family:Arial"><h2>' + title + '</h2>' + printable + '</div>';
    window.print();
    document.body.innerHTML = orig;
    location.reload();
}
</script>

</body>
</html>
