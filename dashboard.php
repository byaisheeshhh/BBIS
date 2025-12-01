<?php
session_start();
include 'db_connect.php'; // Must contain $conn = new mysqli(...)

// --- Resident Summary ---
$totalResidents = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc()['total'];
$totalMale = $conn->query("SELECT COUNT(*) AS total FROM residents WHERE gender='Male'")->fetch_assoc()['total'];
$totalFemale = $conn->query("SELECT COUNT(*) AS total FROM residents WHERE gender='Female'")->fetch_assoc()['total'];
$totalVoters = $conn->query("SELECT COUNT(*) AS total FROM residents WHERE voter_status='Yes'")->fetch_assoc()['total'];

// --- Blotter Summary ---
$settled = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Settled'")->fetch_assoc()['total'];
$unscheduled = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Unscheduled'")->fetch_assoc()['total'];
$unsettled = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Unsettled'")->fetch_assoc()['total'];
$scheduled = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Scheduled'")->fetch_assoc()['total'];

// --- Recent Announcements ---
$recentAnnouncements = [];
$ann = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 3");
while ($row = $ann->fetch_assoc()) $recentAnnouncements[] = $row;

// --- Notifications ---
$newUsers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE created_at >= NOW() - INTERVAL 1 DAY")->fetch_assoc()['total'];
$newDocs = $conn->query("SELECT COUNT(*) AS total FROM request_docs WHERE status='Pending'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* --- Variables for a Modern Palette --- */
:root {
    --primary-color: #007bff; /* Vibrant Blue */
    --secondary-color: #6c757d; /* Medium Grey */
    --accent-color: #28a745; /* Green for Success */
    --danger-color: #dc3545; /* Red for Unsettled/Danger */
    --warning-color: #ffc107; /* Yellow for Unscheduled/Warning */
    --background-light: #f8f9fa; /* Very Light Grey Background */
    --background-dark: #343a40; /* Darker header/sidebar */
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* --- Reset & Layout --- */
body, html {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background-color: var(--background-light);
    min-height: 100vh;
}

/* --- Header Styling --- */
header {
    width: 100%;
    background-color: var(--background-dark);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    position: fixed;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}
header h1 {
    font-size: 1.6em;
    margin: 0;
    font-weight: 600;
}
header h1 i {
    color: var(--primary-color);
    margin-right: 10px;
}
header .top-menu {
    display: flex;
    align-items: center;
    gap: 20px;
}
header .top-menu a {
    color: white;
    text-decoration: none;
    position: relative;
    font-size: 1.2em;
    transition: all 0.3s;
    padding: 8px;
    border-radius: 50%;
}
header .top-menu a:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
}
header .top-menu a .badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--danger-color);
    color: white;
    border-radius: 50%;
    padding: 3px 7px;
    font-size: 0.75em;
    font-weight: bold;
    min-width: 15px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* Hamburger (now applies to all views but hidden on larger screens by default in the flex flow) */
#hamburger {
    font-size: 1.4em;
    cursor: pointer;
    margin-right: 15px;
    display: none; /* Hide in the header on desktop, handled by the button below */
    color: white;
}

/* --- Sidebar Styling --- */
.sidebar {
    width: 250px;
    background-color: var(--background-dark);
    color: white;
    padding-top: 75px;
    position: fixed;
    top: 0;
    bottom: 0;
    overflow-y: auto;
    box-shadow: 4px 0 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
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

.sidebar a {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    padding: 15px 25px;
    margin: 8px 15px;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-size: 15px;
    font-weight: 500;
}
.sidebar a:hover, .sidebar a.active {
    background-color: var(--primary-color);
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    color: white;
}
.sidebar a i {
    margin-right: 15px;
    min-width: 20px;
    font-size: 1.1em;
}

/* --- Main Content Layout --- */
.main {
    margin-left: 250px;
    padding: 100px 40px 40px 40px;
    transition: margin-left 0.3s ease;
}

/* Collapsed sidebar */
.sidebar.collapsed { width: 80px; }
.sidebar.collapsed a span { display: none; }
.sidebar.collapsed a { justify-content: center; }
.sidebar.collapsed a i { margin-right: 0; }
.main.collapsed { margin-left: 80px; }

/* --- Menu Toggle Button in Main Area --- */
#menu-toggle-btn {
    position: absolute;
    top: 85px; /* Adjust based on header height */
    left: 270px; /* Right of the sidebar */
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1em;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    z-index: 999;
}
#menu-toggle-btn:hover {
    background: #0056b3;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
}
.main.collapsed #menu-toggle-btn {
    left: 100px; /* Move button when main content shifts */
}

/* --- Section Titles --- */
h2 {
    margin-top: 40px;
    margin-bottom: 25px;
    color: var(--background-dark);
    font-size: 2em;
    font-weight: 700;
    border-bottom: none;
    padding-bottom: 0;
}
h2 i {
    margin-right: 10px;
    color: var(--primary-color);
}

/* --- Dashboard Widgets/Cards (Rest of the styling remains the same) --- */
.widgets, .blotter-container {
    display: grid;
    gap: 30px;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    margin-bottom: 40px;
}
.card, .blotter-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
    text-align: left;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border-top: 5px solid transparent;
}
.card:hover, .blotter-card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}
.card h3, .blotter-card span:first-child {
    color: var(--secondary-color);
    font-weight: 500;
    margin-bottom: 5px;
    font-size: 1em;
    letter-spacing: 0.5px;
}
.card .number, .blotter-card .number {
    font-size: 3em;
    color: var(--primary-color);
    margin-top: 0;
    font-weight: 700;
    line-height: 1.1;
}

/* Specific Card Styling */
.widgets .card:nth-child(1) { border-top-color: var(--primary-color); }
.widgets .card:nth-child(2) { border-top-color: #17a2b8; }
.widgets .card:nth-child(3) { border-top-color: #fd7e14; }
.widgets .card:nth-child(4) { border-top-color: var(--accent-color); }

/* Blotter Card Colors */
.blotter-card { text-align: center; }
.blotter-card.settled { border-left: 5px solid var(--accent-color); }
.blotter-card.unscheduled { border-left: 5px solid var(--warning-color); }
.blotter-card.unsettled { border-left: 5px solid var(--danger-color); }
.blotter-card.scheduled { border-left: 5px solid var(--primary-color); }
.blotter-card.settled .number { color: var(--accent-color); }
.blotter-card.unscheduled .number { color: var(--warning-color); }
.blotter-card.unsettled .number { color: var(--danger-color); }
.blotter-card.scheduled .number { color: var(--primary-color); }

/* --- Chart Containers --- */
.chart-container {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
    margin-bottom: 40px;
    height: 480px;
    transition: box-shadow 0.3s;
}
.chart-container:hover { box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }

/* --- Announcements --- */
.announcements { display: grid; gap: 20px; }
.announcement-item {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
    border-left: 5px solid var(--primary-color);
    transition: all 0.3s ease;
}
.announcement-item:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); }
.announcement-title {
    font-size: 1.2em;
    font-weight: 600;
    color: var(--background-dark);
    margin-bottom: 10px;
}
.announcement-title i { color: var(--primary-color); margin-right: 8px; }
.announcement-content {
    color: var(--secondary-color);
    margin-bottom: 10px;
    line-height: 1.5;
    font-size: 0.95em;
}
.announcement-date {
    font-size: 0.85em;
    color: #95a5a6;
    font-style: italic;
    border-top: 1px dashed #eee;
    padding-top: 10px;
    margin-top: 10px;
}

/* Responsive Overrides */
@media (min-width: 769px) {
    /* Hide the hamburger in the header on larger screens, we use the dedicated button */
    header #hamburger {
        display: none;
    }
}
@media (max-width: 768px) {
    /* Show the hamburger in the header on mobile/tablet */
    header #hamburger {
        display: block;
    }
    /* Hide the dedicated toggle button on small screens since the hamburger is in the header */
    #menu-toggle-btn {
        display: none !important;
    }
    /* Mobile sidebar remains small by default, but we can toggle it to be wide if needed */
    .sidebar {
        width: 80px;
    }
    .sidebar.collapsed {
        width: 250px; /* Toggle fully open on mobile when 'collapsed' class is present */
    }
    .sidebar.collapsed a span {
        display: inline;
    }
    .main {
        margin-left: 80px;
        padding: 100px 20px 20px 20px;
    }
    .main.collapsed {
        margin-left: 250px;
    }
}
</style>
</head>
<body>

<header>
    <div id="hamburger"><i class="fa fa-bars"></i></div>
    <h1><i class="fa fa-tachometer-alt"></i> Barangay Dashboard</h1>
    <div class="top-menu">
        <a href="resident_records.php" title="New Users">
            <i class="fa fa-user-plus"></i>
            <?php if($newUsers>0): ?><span class="badge"><?= $newUsers ?></span><?php endif; ?>
        </a>
        <a href="admin_request_manager.php" title="New Document Requests">
            <i class="fa fa-file-invoice"></i>
            <?php if($newDocs>0): ?><span class="badge"><?= $newDocs ?></span><?php endif; ?>
        </a>
        <a href="profile.php" title="Profile"><i class="fa fa-user-circle"></i></a>
        <a href="logout.php" title="Logout"><i class="fa fa-sign-out-alt"></i></a>
    </div>
</header>

<div class="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>

    <a href="dashboard.php" class="active"><i class="fa fa-house"></i> <span>Dashboard</span></a>
    <a href="resident_records.php"><i class="fa fa-address-book"></i> <span>Residents List</span></a>
    <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> <span>Blotter Records</span></a>
    <a href="announcement.php"><i class="fa fa-bullhorn"></i> <span>Add Announcement</span></a>
    <a href="view_announcement.php"><i class="fa fa-eye"></i> <span>View Announcement</span></a>
    <a href="admin_attendance.php"><i class="fa fa-clipboard-check"></i> <span>Attendance List</span></a>
    <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> <span>Document Requests</span></a>
    <a href="archive_residents.php"><i class="fa fa-archive"></i> <span>Archive Residents</span></a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> <span>Logout</span></a>
</div>


<div class="main">
    <button id="menu-toggle-btn">
        <i class="fa fa-bars"></i> Collapse Menu
    </button>
    <h2><i class="fa fa-users"></i> Residents Summary</h2>
    <div class="widgets">
        <div class="card"><h3>Total Residents</h3><div class="number"><?= $totalResidents ?></div></div>
        <div class="card"><h3>Male Residents</h3><div class="number"><?= $totalMale ?></div></div>
        <div class="card"><h3>Female Residents</h3><div class="number"><?= $totalFemale ?></div></div>
        <div class="card"><h3>Registered Voters</h3><div class="number"><?= $totalVoters ?></div></div>
    </div>
    <div class="chart-container"><canvas id="residentChart"></canvas></div>

    <h2><i class="fa fa-gavel"></i> Blotter Summary</h2>
    <div class="blotter-container">
        <div class="blotter-card settled"><span>Settled Cases</span><br><span class="number"><?= $settled ?></span></div>
        <div class="blotter-card unscheduled"><span>Unscheduled</span><br><span class="number"><?= $unscheduled ?></span></div>
        <div class="blotter-card unsettled"><span>Unsettled</span><br><span class="number"><?= $unsettled ?></span></div>
        <div class="blotter-card scheduled"><span>Scheduled</span><br><span class="number"><?= $scheduled ?></span></div>
    </div>
    <div class="chart-container"><canvas id="blotterChart"></canvas></div>

    <h2><i class="fa fa-bullhorn"></i> Recent Announcements</h2>
    <div class="announcements">
        <?php if(count($recentAnnouncements) > 0): ?>
            <?php foreach($recentAnnouncements as $ann): ?>
                <div class="announcement-item">
                    <div class="announcement-title"><i class="fa fa-newspaper"></i> <?= htmlspecialchars($ann['title']) ?></div>
                    <div class="announcement-content"><?= nl2br(htmlspecialchars(substr($ann['content'],0,150))) ?><?php if(strlen($ann['content']) > 150): ?>...<?php endif; ?></div>
                    <div class="announcement-date"><i class="fa fa-calendar-alt"></i> Posted on <?= date('M d, Y', strtotime($ann['date_posted'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;color:var(--secondary-color);font-size:1.1em;padding:20px;background:white;border-radius:15px;box-shadow:var(--card-shadow);"><i class="fa fa-info-circle"></i> No recent announcements.</p>
        <?php endif; ?>
    </div>
</div>

<script>
const residentCtx = document.getElementById('residentChart').getContext('2d');
new Chart(residentCtx, {
    type: 'doughnut',
    data: {
        labels: ['Male','Female','Voters'],
        datasets: [{
            data: [<?= $totalMale ?>, <?= $totalFemale ?>, <?= $totalVoters ?>],
            backgroundColor: ['#007bff','#dc3545','#28a745'],
            hoverOffset: 20
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 14, family: 'Poppins' } } },
            title: {
                display: true,
                text: 'Resident Demographic Breakdown',
                font: { size: 18, family: 'Poppins', weight: '600' }
            }
        }
    }
});

const blotterCtx = document.getElementById('blotterChart').getContext('2d');
new Chart(blotterCtx, {
    type: 'bar',
    data: {
        labels: ['Settled','Unscheduled','Unsettled','Scheduled'],
        datasets: [{
            label: 'Number of Cases',
            data: [<?= $settled ?>,<?= $unscheduled ?>,<?= $unsettled ?>,<?= $scheduled ?>],
            backgroundColor: ['#28a745','#ffc107','#dc3545','#007bff'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        },
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Blotter Case Status Overview',
                font: { size: 18, family: 'Poppins', weight: '600' }
            }
        }
    }
});

// Sidebar Toggle Functionality
const sidebar = document.querySelector('.sidebar');
const mainContent = document.querySelector('.main');
const hamburger = document.getElementById('hamburger');
const toggleBtn = document.getElementById('menu-toggle-btn');

function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('collapsed');
    updateToggleBtnText();
}

function updateToggleBtnText() {
    if (toggleBtn) {
        if (sidebar.classList.contains('collapsed')) {
            toggleBtn.innerHTML = '<i class="fa fa-bars"></i> Expand Menu';
        } else {
            toggleBtn.innerHTML = '<i class="fa fa-times"></i> Collapse Menu';
        }
    }
}

// Attach event listeners to both the hamburger (mobile) and the dedicated button (desktop)
if (hamburger) {
    hamburger.addEventListener('click', toggleSidebar);
}
if (toggleBtn) {
    toggleBtn.addEventListener('click', toggleSidebar);
    // Initialize button text on load (after sidebar has potentially loaded collapsed)
    updateToggleBtnText();
}

// Initial collapse state setup for responsiveness (optional but good practice)
window.addEventListener('load', () => {
    if (window.innerWidth >= 769) {
        // Default desktop behavior: start with the sidebar expanded (i.e., not collapsed)
        // If you prefer to start collapsed, add sidebar.classList.add('collapsed'); here
    } else {
        // Default mobile behavior: start with the sidebar icon view (i.e., collapsed in the traditional sense)
        sidebar.classList.add('collapsed');
    }
    updateToggleBtnText();
});
</script>

</body>
</html>