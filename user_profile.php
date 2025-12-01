<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: loginForm.php");
    exit;
}

$userId = $_SESSION['user_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $profilePicPath = null;
    if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['profilePic']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            if (!is_dir('uploads')) mkdir('uploads',0777,true);
            $profilePicPath = 'uploads/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['profilePic']['tmp_name'], $profilePicPath);
        } else { $error="Invalid image format"; }
    }

    if (!$error) {
        $sql="UPDATE users SET fullname=?, username=?, email=?";
        if ($profilePicPath) $sql.=", profile_pic=?";
        $sql.=" WHERE id=?";
        $stmt=$pdo->prepare($sql);
        $params=[$fullName,$username,$email];
        if ($profilePicPath) $params[]=$profilePicPath;
        $params[]=$userId;
        $stmt->execute($params);
        $success="Profile updated successfully!";
    }
}

// Fetch user
$stmt=$pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$userId]);
$user=$stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — Barangay System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
/* Reset */
body, html { margin:0; padding:0; height:100%; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

/* Sidebar */
.sidebar {
    width: 250px;
    background: linear-gradient(135deg, #0B3954 0%, #1a4a5a 100%);
    color:white;
    display:flex; flex-direction:column;
    position: fixed;
    left: -250px;
    top: 0; height: 100%;
    z-index: 1000;
    transition: left 0.3s ease;
    box-shadow: 2px 0 10px rgba(0,0,0,0.3);
}
.sidebar.show { left: 0; }
.sidebar .logo-section {
    text-align:center;
    padding:20px 10px;
    border-bottom:1px solid #144060;
    position: relative;
}
.sidebar .logo-section img { max-width:70px; margin-bottom:6px; border-radius: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
.sidebar .logo-section h2 { margin:0; font-size:18px; font-weight: bold; }
.sidebar .logo-section p { margin:0; font-size:12px; color:#A5B2C3; font-style:italic; }
.sidebar .close-btn {
    position: absolute; top: 10px; right: 10px;
    background: none; border:none; color:white; font-size: 24px;
    cursor:pointer; transition: color 0.3s;
}
.sidebar .close-btn:hover { color:#1abc9c; }
.sidebar a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:6px; transition: all 0.3s ease; }
.sidebar a.active { background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
.sidebar a:hover { background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%); transform: translateX(5px); }
.sidebar a i { margin-right:10px; }

/* Header */
.header {
    display:flex; align-items:center;
    padding: 15px 20px;
    background: rgba(0,0,0,0.3);
    position: fixed;
    width: 100%;
    top:0; left:0;
    z-index: 999;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
}
.header .hamburger { display:flex; align-items:center; justify-content:center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none; color:white; cursor:pointer; margin-right:15px; width:40px; height:40px;
    font-size:20px; border-radius:50%; box-shadow:0 4px 8px rgba(0,0,0,0.2); transition: all 0.3s ease; }
.header .hamburger:hover { transform: scale(1.1); box-shadow: 0 6px 12px rgba(0,0,0,0.3);}
.header .hamburger.open { transform: rotate(90deg);}
.header .logo { width:60px; border-radius:50%; box-shadow:0 4px 8px rgba(0,0,0,0.2); margin-right:15px; }
.header h1 { margin:0; font-size:24px; color:#fff; font-weight:bold; text-shadow:0 2px 4px rgba(0,0,0,0.3); }

/* Main Content */
.main-content {
    display: flex; justify-content:center; align-items:center;
    height: 100vh; width:100%;
    padding-top:80px; /* space for header */
    box-sizing: border-box;
}

/* Profile Card */
.profile-card {
    background: rgba(255,255,255,0.95);
    width: 400px; max-width:90%;
    padding:25px; border-radius:20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,0.2);
    text-align:center;
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }

.profile-card img {
    width:120px; height:120px; object-fit:cover;
    border-radius:50%; margin-bottom:15px;
    border: 4px solid #1abc9c;
    box-shadow:0 4px 8px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.profile-card img:hover { transform: scale(1.1); }

.profile-card form { display:grid; grid-template-columns:1fr 1fr; gap:15px; }
.profile-card .full-width { grid-column: span 2; }
.profile-card .form-group { display:flex; flex-direction:column; }
.profile-card label { font-weight:bold; color:#333; margin-bottom:5px; }
.profile-card input[type="text"], .profile-card input[type="email"], .profile-card input[type="file"] {
    padding:10px; border-radius:8px; border:1px solid #ddd; width:100%;
    transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}
.profile-card input:focus { border-color:#1abc9c; box-shadow:0 0 8px rgba(26,188,156,0.3); outline:none; }
.save-btn {
    padding:12px; border:none;
    background: linear-gradient(135deg,#1abc9c 0%,#16a085 100%);
    color:white; font-weight:bold; border-radius:10px; cursor:pointer; transition: all 0.3s ease;
    box-shadow:0 4px 8px rgba(0,0,0,0.2); grid-column: span 2;
}
.save-btn:hover { transform:translateY(-2px); box-shadow:0 6px 12px rgba(0,0,0,0.3);}
.success { color:#27ae60; text-align:center; font-weight:bold; grid-column: span 2;}
.error { color:#e74c3c; text-align:center; font-weight:bold; grid-column: span 2;}

@media(max-width:500px){ .profile-card{ width:90%; padding:20px; } .header h1{ font-size:20px; } }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo-section">
        <button class="close-btn" onclick="toggleSidebar()">&times;</button>
        <img src="data:image/webp;base64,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" alt="Seal"/>
        <h2>Barangay System</h2>
        <p>Barangay Balansay</p>
    </div>
    <a href="user_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="user_profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="user_req_doc.php" class="active"><i class="fas fa-file-alt"></i> Request Documents</a>
        <a href="user_helpcenter.php"><i class="fas fa-question-circle"></i> Help Center</a>
        <a href="user_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Header -->
<div class="header">
    <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <img class="logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRl2kxppy4OcGXfm__zRrwRL4UF8Xy5DcRQZ5JYP3u_p45IN7iQjo0tCWUO1iF2QMqruHw&usqp=CAU" alt="Seal" />
    <h1>BARANGAY MANAGEMENT SYSTEM</h1>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="profile-card">
        <img src="<?= htmlspecialchars($user['profile_pic'] ?? 'https://www.creativefabrica.com/wp-content/uploads/2021/09/09/User-avatar-profile-icon-Graphics-17068385-1.jpg') ?>" id="profilePic" alt="Profile Picture">
        <h2><?= htmlspecialchars($user['fullname']) ?></h2>

        <?php if($success) echo "<p class='success'>$success</p>"; ?>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="fullName" value="<?= htmlspecialchars($user['fullname']) ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="form-group full-width">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">
            </div>
            <div class="form-group full-width">
                <label><i class="fas fa-camera"></i> Profile Picture</label>
                <input type="file" name="profilePic" accept="image/*">
            </div>
            <button type="submit" class="save-btn"><i class="fas fa-save"></i> Save Changes</button>
        </form>
    </div>
</div>

<script>
function toggleSidebar(){
    const sidebar = document.querySelector('.sidebar');
    const hamburger = document.querySelector('.hamburger');
    sidebar.classList.toggle('show');
    hamburger.classList.toggle('open');
}

document.querySelector('input[name="profilePic"]').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(evt){ document.getElementById('profilePic').src = evt.target.result; };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>
