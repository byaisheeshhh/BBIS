<?php
session_start();
include 'db_connect.php';  // MySQLi connection

// --- Fetch all announcements ---
$announcements = [];
$result = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
} else {
    die("Database Query Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Announcements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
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
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 1.5em;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 10px;
        }
        .sidebar a {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #3498db;
            color: white;
        }
        .sidebar a i {
            margin-right: 10px;
        }

        /* Main Content Styles */
        .main {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }
        .main h1 {
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 2em;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        /* Announcements List */
        .announcements {
            display: grid;
            gap: 20px;
        }
        .announcement-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-left: 5px solid #3498db;
            display: flex;
            gap: 20px;
            align-items: flex-start;
            transition: transform 0.3s;
        }
        .announcement-item:hover {
            transform: translateY(-5px);
        }
        .announcement-content {
            flex: 1;
        }
        .announcement-title {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .announcement-text {
            color: #7f8c8d;
            margin-bottom: 10px;
            white-space: pre-wrap;
        }
        .announcement-date {
            font-size: 0.9em;
            color: #95a5a6;
        }
        .qr-code img {
            width: 120px;
            height: 120px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main {
                margin-left: 0;
            }
            .announcement-item {
                flex-direction: column;
                text-align: center;
            }
            .qr-code img {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>
    <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
    <a href="resident_records.php"><i class="fa fa-address-book"></i> Residents List</a>
    <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> Blotter Records</a>
    <a href="announcement.php"><i class="fa fa-bullhorn"></i> Add Announcement</a>
    <a class="active" href="view_announcement.php"><i class="fa fa-eye"></i> View Announcement</a>
    <a href="admin_attendance.php"><i class="fa fa-clipboard-check"></i> <span>Attendance List</span></a>
    <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> <span>Document Requests</span></a>
    <a href="archive_residents.php"><i class="fa fa-archive"></i> <span>Archive Residents</span></a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h1><i class="fa fa-eye"></i> View Announcements</h1>

    <div class="announcements">
        <?php if (!empty($announcements)): ?>
            <?php foreach ($announcements as $a):
                $qr_text = urlencode("Title: {$a['title']}\nDate: ".date('M d, Y h:i A', strtotime($a['date_posted']))."\nContent: {$a['content']}");
                $qr_url = "https://chart.googleapis.com/chart?cht=qr&chs=150x150&chl={$qr_text}&choe=UTF-8";
            ?>
                <div class="announcement-item">
                    <div class="announcement-content">
                        <div class="announcement-title"><?= htmlspecialchars($a['title']) ?></div>
                        <div class="announcement-text"><?= nl2br(htmlspecialchars($a['content'])) ?></div>
                        <div class="announcement-date">Posted on <?= date('M d, Y h:i A', strtotime($a['date_posted'])) ?></div>
                    </div>
                    <div class="qr-code">
                        <img src="<?= $qr_url ?>" alt="QR Code for Announcement">
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;color:#888;">No announcements yet.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
