<?php
session_start();

// Handle logout if confirmed
if (isset($_POST['confirm_logout'])) {
    session_unset();
    session_destroy();
    header("Location: front.php"); // Redirect to front page
    exit();
}

// If cancel, redirect back to user dashboard
if (isset($_POST['cancel_logout'])) {
    header("Location: user_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout Confirmation</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
    background: #f4f7fa;
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
}
.logout-container {
    background:white;
    padding:30px 40px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    text-align:center;
    max-width:400px;
}
.logout-container i {
    font-size:50px;
    color:#e74c3c;
    margin-bottom:20px;
}
.logout-container h2 {
    color:#2c3e50;
    margin-bottom:20px;
}
.logout-container p {
    color:#7f8c8d;
    margin-bottom:30px;
}
.logout-container form {
    display:flex;
    justify-content: space-around;
}
.logout-container button {
    padding:10px 20px;
    font-size:1em;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition: all 0.3s;
}
.logout-container button.confirm {
     background: #1abc9c;
            color: #fff;
}
.logout-container button.confirm:hover {
   background: #16a085;
}
.logout-container button.cancel {
    background:#bdc3c7;
    color:#2c3e50;
}
.logout-container button.cancel:hover {
    background:#95a5a6;
}
</style>
</head>
<body>

<div class="logout-container">
    <i class="fas fa-sign-out-alt"></i>
    <h2>Are you sure you want to logout?</h2>
    <p>You will be redirected to the front page of the system.</p>
    <form method="POST">
        <button type="submit" name="confirm_logout" class="confirm">Yes, Logout</button>
        <button type="submit" name="cancel_logout" class="cancel">Cancel</button>
    </form>
</div>

</body>
</html>
