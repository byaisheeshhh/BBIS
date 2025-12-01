<?php 
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help Center - User</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
    background:#f4f7fa;
}
/* ----------------- Sidebar ----------------- */
.sidebar {
    width: 250px;
    background: linear-gradient(135deg,#2c3e50,#34495e);
    color: white;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    transition: all 0.3s;
    padding-top: 10px;
}
.sidebar .logo-section {
    text-align:center;
    margin-bottom:20px;
    position: relative;
}
.sidebar .logo-section img {
    width:100px;
    border-radius:50%;
    margin-bottom:10px;
}
.sidebar .logo-section h2 {
    font-size:1.5em;
    margin-bottom:5px;
}
.sidebar .logo-section p {
    font-size:0.9em;
    color:#bdc3c7;
}
.sidebar .close-btn {
    position:absolute;
    top:0;
    right:5px;
    background:none;
    border:none;
    font-size:1.5em;
    color:white;
    cursor:pointer;
    display:none;
}
.sidebar a {
    display: block;
    color: #ecf0f1;
    text-decoration: none;
    padding: 12px 20px;
    margin-bottom: 5px;
    border-radius: 5px;
    transition: background 0.3s;
}
.sidebar a.active, .sidebar a:hover { background-color: #3498db; }
/* ----------------- Main Content ----------------- */
.main-content {
    margin-left: 250px;
    padding: 20px;
    transition: all 0.3s;
}
header {
    display:flex;
    align-items:center;
    margin-bottom:30px;
}
header .hamburger {
    font-size:22px;
    background:none;
    border:none;
    cursor:pointer;
    margin-right:15px;
}
header .logo {
    width:50px;
    margin-right:15px;
}
header h1 {
    font-size:1.5em;
    color:#2c3e50;
}
/* ----------------- Help Center ----------------- */
.container {
    max-width: 900px;
    margin:0 auto;
}
.search-bar {
    margin-bottom: 30px;
    text-align:center;
}
.search-bar input {
    width:80%;
    max-width:500px;
    padding:12px 15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:1em;
}
.faq {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap:20px;
}
.faq-item {
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    cursor:pointer;
    transition: transform 0.3s;
}
.faq-item:hover { transform: translateY(-5px); }
.faq-item h3 { margin:0 0 10px; color:#2c3e50; font-size:1.2em; }
.faq-item p { color:#7f8c8d; display:none; line-height:1.5em; }
.faq-item.active p { display:block; margin-top:10px; }
/* Responsive */
@media(max-width:768px) {
    .sidebar {margin-left:-260px; position:fixed; z-index:1000;}
    .sidebar .close-btn {display:block;}
    .main-content {margin-left:0;}
    .search-bar input {width:100%;}
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo-section">
        <button class="close-btn" onclick="toggleSidebar()">&times;</button>
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Seal"/>
        <h2>Barangay System</h2>
        <p>Barangay Balansay</p>
    </div>
    <a href="user_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="user_profile.php"><i class="fas fa-user"></i> My Profile</a>
    <a href="user_req_doc.php"><i class="fas fa-file-alt"></i> Request Documents</a>
    <a href="user_helpcenter.php"><i class="fas fa-question-circle"></i> Help Center</a>
    <a href="user_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<main class="main-content">
<header>
    <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <img class="logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRl2kxppy4OcGXfm__zRrwRL4UF8Xy5DcRQZ5JYP3u_p45IN7iQjo0tCWUO1iF2QMqruHw&usqp=CAU" alt="Seal">
    <h1>BARANGAY MANAGEMENT SYSTEM</h1>
</header>

<div class="container">
    <h1><i class="fa fa-question-circle"></i> Help Center</h1>
    <div class="search-bar">
        <input type="text" placeholder="Search for topics...">
    </div>
    <div class="faq">
        <div class="faq-item">
            <h3><i class="fa fa-info-circle"></i> How to login?</h3>
            <p>Enter your username and password on the login page. If you forgot your password, click "Forgot Password" to reset it.</p>
        </div>
        <div class="faq-item">
            <h3><i class="fa fa-user-plus"></i> How to mark attendance?</h3>
            <p>Go to the Attendance page, enter your full name, and submit. A confirmation message will appear once recorded.</p>
        </div>
        <div class="faq-item">
            <h3><i class="fa fa-bullhorn"></i> How to view announcements?</h3>
            <p>Navigate to the Announcements page to view all posted announcements from the Barangay office.</p>
        </div>
        <div class="faq-item">
            <h3><i class="fa fa-envelope"></i> How to contact admin?</h3>
            <p>Send your inquiry through the contact form or directly visit the Barangay office if urgent.</p>
        </div>
    </div>
</div>
</main>

<script>
// Toggle FAQ
const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach(item => {
    item.addEventListener('click', () => {
        item.classList.toggle('active');
    });
});

// Toggle Sidebar
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
</script>

</body>
</html>
