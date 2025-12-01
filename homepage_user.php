<?php
session_start();
include 'db_connect.php'; // Make sure $conn is MySQLi

// Check if user is logged in
$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header("Location: loginForm.php");
    exit();
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch total announcements
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM announcements");
$totalRow = $totalResult->fetch_assoc();
$totalAnnouncements = $totalRow['total'];
$totalPages = ceil($totalAnnouncements / $limit);

// Fetch announcements with pagination
$query = "SELECT * FROM announcements ORDER BY date_posted DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
$announcements = [];
while($row = $result->fetch_assoc()) {
    $announcements[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Announcements - Barangay System</title>
<style>
/* Sidebar */
.sidebar { position: fixed; left:0; top:0; width:230px; height:100vh; background:#2c3e50; padding:20px 0; color:#fff; }
.sidebar h2 { text-align:center; margin-bottom:25px; }
.sidebar a { display:block; padding:12px 20px; color:#fff; text-decoration:none; margin:8px 0; transition:0.3s; }
.sidebar a:hover, .sidebar a.active { background:#1abc9c; }
/* Main content */
.main-content { margin-left:230px; padding:20px; }
.header { background:#fff; padding:15px 20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); margin-bottom:20px; }
/* Announcements */
.announcements { display:flex; flex-direction:column; gap:20px; }
.announcement-card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1); display:flex; justify-content:space-between; align-items:center; }
.announcement-info { max-width:70%; }
.announcement-info h3 { margin-bottom:8px; color:#2c3e50; }
.announcement-info p { color:#555; font-size:14px; }
.announcement-info .date { margin-top:6px; font-size:12px; color:#888; }
.qr-code img { width:100px; height:100px; cursor:pointer; }
.footer { text-align:center; margin-top:30px; padding:10px; color:#555; }
/* Pagination */
.pagination { margin-top:20px; }
.pagination a { display:inline-block; padding:8px 12px; margin:0 4px; background:#ddd; color:#000; border-radius:5px; text-decoration:none; }
.pagination a.active { background:#1abc9c; color:#fff; }
@media(max-width:600px){ .announcement-card{flex-direction:column; align-items:flex-start;} .announcement-info{max-width:100%; margin-bottom:10px;} }
</style>
</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">🏠 Dashboard</a>
    <a href="user_profile.php">📄 My Profile</a>
    <a href="homepage_user.php" class="active">📢 Announcements</a>
    <a href="user_req_doc.php">📝 Request Documents</a>
    <a href="user_helpcenter.php">❓ Help Center</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main-content">
    <div class="header">
        <h1>Barangay Announcements</h1>
        <p>Stay updated with the latest events and notices.</p>
    </div>

    <div class="announcements">
        <?php if($announcements): ?>
            <?php foreach($announcements as $a): ?>
                <div class="announcement-card">
                    <div class="announcement-info">
                        <h3><?=htmlspecialchars($a['title'])?></h3>
                        <p><?=htmlspecialchars($a['content'])?></p>
                        <div class="date">Posted: <?=date('M d, Y h:i A', strtotime($a['date_posted']))?></div>
                    </div>
                    <div class="qr-code">
                        <?php
                        // QR code links to attendance page for this user & announcement
                        $attendanceUrl = "https://yourdomain/attendance_popup.php?announcement_id=1&user_id=42";
                        ?>
                        <a href="<?= $attendanceUrl ?>" target="_blank">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($attendanceUrl) ?>" alt="QR Code">
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No announcements found.</p>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <?php for($i=1; $i<=$totalPages; $i++): ?>
            <a href="?page=<?=$i?>" class="<?= $i==$page ? 'active' : '' ?>"><?=$i?></a>
        <?php endfor; ?>
    </div>

    <div class="footer">&copy; 2025 Barangay Information System</div>
</div>

</body>
</html>
