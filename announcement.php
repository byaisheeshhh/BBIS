<?php
session_start();
include 'db_connect.php';

// --- Check for QR code library ---
$qrAvailable = false;
$qrDir = __DIR__ . '/qrcodes';
if (file_exists(__DIR__ . '/phpqrcode/qrlib.php')) {
    require_once __DIR__ . '/phpqrcode/qrlib.php';
    $qrAvailable = true;
    if (!is_dir($qrDir)) mkdir($qrDir, 0777, true);
}

// --- Create announcements table if not exists ---
$conn->query("
    CREATE TABLE IF NOT EXISTS announcements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        date_posted DATETIME NOT NULL
    )
");

// --- Fetch events for dropdown ---
$events = [];
if($conn->query("SHOW TABLES LIKE 'events'")->num_rows > 0){
    $event_res = $conn->query("SELECT * FROM events ORDER BY id DESC");
    while ($row = $event_res->fetch_assoc()) $events[] = $row;
}

// --- Add Announcement ---
if (isset($_POST['save_announcement'])) {
    $title = !empty($_POST['event_id']) ?
        $conn->query("SELECT event_name FROM events WHERE id=".intval($_POST['event_id']))->fetch_assoc()['event_name'] :
        $conn->real_escape_string($_POST['title']);

    $content = $conn->real_escape_string($_POST['content']);
    $date = date("Y-m-d H:i:s");

    $conn->query("INSERT INTO announcements (title, content, date_posted) VALUES ('$title', '$content', '$date')");
    header("Location: announcement.php");
    exit();
}

// --- Delete Announcement ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM announcements WHERE id = $id");
    if ($qrAvailable) {
        $qrFile = "$qrDir/announcement_$id.png";
        if (file_exists($qrFile)) unlink($qrFile);
    }
    header("Location: announcement.php");
    exit();
}

// --- Fetch Announcements ---
$announcements = [];
$res = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");
while ($row = $res->fetch_assoc()) {
    $row['qr'] = ($qrAvailable)
        ? "qrcodes/announcement_" . $row['id'] . ".png"
        : false;
    $announcements[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Announcement</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
:root {
    --primary-color: #3498db;
}

body {
    margin: 0; font-family: 'Segoe UI', sans-serif; background: #f4f7fa;
}

/* HEADER */
header {
    width: 100%;
    background: var(--primary-color);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 25px;
    position: fixed;
    top: 0;
    z-index: 100;
}
header h1 { font-size: 18px; }

/* SIDEBAR */
.sidebar {
    width: 230px;
    background: #263043;
    color: white;
    padding-top: 20px;
    position: fixed;
    top: 60px;
    bottom: 0;
    overflow-y: auto;
    box-shadow: 2px 0 10px rgba(0,0,0,0.15);
}

/* Logo */
.sidebar-logo {
    text-align: center;
    padding: 15px 10px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    margin-bottom: 10px;
}
.sidebar-logo img {
    width: 80px; height: 80px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid var(--primary-color);
}
.sidebar-logo h2 {
    font-size: 15px;
    margin-top: 10px;
}

/* Menu */
.menu {
    margin-top: 10px;
}
.menu a {
    display: flex; align-items: center; gap: 12px;
    color: #bcc7d6;
    padding: 12px 22px;
    text-decoration: none;
    border-radius: 10px;
    margin: 6px 14px;
    transition: .2s;
    font-size: 14px;
}
.menu a:hover,
.menu a.active {
    background: var(--primary-color);
    color: #fff;
    box-shadow: 0 3px 10px rgba(0,0,0,0.25);
}
.menu a i { font-size: 18px; }

/* MAIN CONTENT */
.main {
    margin-left: 230px;
    padding: 100px 30px 30px 30px;
}

/* Announcement Cards */
.announcement-container{display:flex;flex-direction:column;gap:20px;}
.announcement-card{background:white;border-radius:10px;padding:15px 20px;box-shadow:0 1px 3px rgba(0,0,0,0.12);}
.announcement-card h3{margin:0 0 8px;font-size:1.15em;color:#2c3e50;}
.announcement-card p{color:#4b4f56;margin-bottom:10px;}
.announcement-card .date{font-size:12px;color:#777;}
.announcement-card .actions{display:flex;justify-content:space-between;margin-top:10px;}

.delete-btn {
    background:#e74c3c;border:none;color:white;
    padding:6px 12px;border-radius:5px;
}

/* Add Button */
.add-btn {
    background: var(--primary-color); color:white;
    padding:10px 15px; border:none; border-radius:8px;
    font-weight:bold; cursor:pointer;
    margin-bottom:15px;
}

.qr {width:70px;height:70px;border-radius:5px;}

/* MODAL */
.modal{display:none;position:fixed; inset:0; background:rgba(0,0,0,0.5);
    justify-content:center; align-items:center; z-index:200;}
.modal-content{background:white;width:380px;padding:20px;border-radius:10px;}
input,textarea,select{width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;}

.close-btn { float:right;background:#7f8c8d;color:white;border:none;padding:5px 10px;border-radius:5px; }

</style>
</head>
<body>

<header>
    <h1>Add Announcement</h1>
    <div>
        <a href="dashboard.php" style="color:white;"><i class="fa fa-house"></i></a>
    </div>
</header>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>

    <div class="menu">
        <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
        <a href="resident_records.php"><i class="fa fa-address-book"></i> Residents List</a>
        <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> Blotter Records</a>
        <a href="announcement.php" class="active"><i class="fa fa-bullhorn"></i> Add Announcement</a>
        <a href="view_announcement.php"><i class="fa fa-eye"></i> View Announcement</a>
        <a href="admin_attendance.php"><i class="fa fa-clipboard-check"></i> Attendance List</a>
        <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> Document Requests</a>
        <a href="archive_residents.php"><i class="fa fa-archive"></i> Archive Residents</a>
        <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>



<div class="main">
<button class="add-btn" onclick="document.getElementById('modal').style.display='flex'">
<i class="fa fa-plus"></i> Add Announcement
</button>

<div class="modal" id="modal">
<div class="modal-content">
<button class="close-btn" onclick="document.getElementById('modal').style.display='none'">X</button>
<h2>Add Announcement</h2>
<form method="POST">
<label>Choose Event (Optional)</label>
<select name="event_id">
<option value="">-- Select Event --</option>
<?php foreach ($events as $ev): ?>
<option value="<?= $ev['id'] ?>"><?= $ev['event_name'] ?></option>
<?php endforeach; ?>
</select>
<label>OR Enter Custom Title</label>
<input type="text" name="title" placeholder="Custom announcement title">
<label>Announcement Content</label>
<textarea name="content" rows="4" placeholder="Write announcement here..."></textarea>
<button type="submit" name="save_announcement" class="save-btn">Save</button>
</form>
</div>
</div>

<div class="announcement-container">
<?php if(count($announcements)==0): ?>
<p style="text-align:center;color:#888">No announcements found.</p>
<?php endif; ?>

<?php foreach ($announcements as $a): ?>
<div class="announcement-card">
<h3><?= htmlspecialchars($a['title']) ?></h3>
<p><?= htmlspecialchars(substr($a['content'],0,300)) ?>...</p>
<div class="date">Posted on <?= date("M d, Y h:i A", strtotime($a['date_posted'])) ?></div>
<div class="actions">
<?php if($a['qr']): ?>
<img src="<?= $a['qr'] ?>" class="qr">
<?php endif; ?>
<a href="announcement.php?delete=<?= $a['id'] ?>" onclick="return confirm('Delete this announcement?');">
<button class="delete-btn"><i class="fa fa-trash"></i> Delete</button>
</a>
</div>
</div>
<?php endforeach; ?>
</div>
</div>

</body>
</html>
