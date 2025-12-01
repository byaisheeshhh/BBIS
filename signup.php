<?php
session_start();
require 'db_connect.php'; // Ensure $pdo is a valid PDO connection

$msg = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $contact = trim($_POST['contact']);
    $gender = trim($_POST['gender']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Basic validation
    if ($password !== $confirm) {
        $msg = "Passwords do not match.";
    } else {
        try {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $msg = "Username already taken.";
            }
            // Check email only if provided
            elseif (!empty($email)) {
                $stmt_email = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
                $stmt_email->execute([$email]);
                if ($stmt_email->fetchColumn() > 0) {
                    $msg = "Email is already registered.";
                }
            }

            if (empty($msg)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                // Use transaction to insert into both tables
                $pdo->beginTransaction();

                // Insert into users table
                $stmt_insert_user = $pdo->prepare("INSERT INTO users (fullname, contact, gender, username, email, password, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
                $stmt_insert_user->execute([$fullname, $contact, $gender, $username, $email ?: null, $hashed]);

                // Insert into residents table (without user_id)
                $stmt_insert_resident = $pdo->prepare("INSERT INTO residents (fullname, contact, gender, email, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt_insert_resident->execute([$fullname, $contact, $gender, $email ?: null]);

                $pdo->commit();

                $_SESSION['success'] = "Account created successfully! Please login.";
                header("Location: loginForm.php");
                exit;
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $msg = "Registration failed: " . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Sign Up — Barangay System</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); margin:0; display:flex; align-items:center; justify-content:center; min-height:100vh; color:#333; }
.wrap { display:flex; width:90%; max-width:1100px; background:white; border-radius:10px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.3); }
.panel { flex:1; padding:40px; display:flex; flex-direction:column; justify-content:center; }
.panel h1 { text-align:center; color:#2c3e50; margin-bottom:10px; }
.panel .lead { text-align:center; margin-bottom:20px; color:#7f8c8d; }
form { display:flex; flex-direction:column; gap:15px; }
input { padding:12px; border:1px solid #ddd; border-radius:5px; font-size:1em; }
input:focus { border-color:#3498db; box-shadow:0 0 5px rgba(52,152,219,0.5); outline:none; }
.btn { padding:12px; border:none; border-radius:5px; background:#3498db; color:white; font-weight:bold; cursor:pointer; transition:0.3s; }
.btn:hover { background:#21618c; }
.error { background:#fdf2f2; color:#e74c3c; padding:10px; border-radius:5px; border:1px solid #f5c6cb; text-align:center; }
.illustration { flex:1; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); display:flex; justify-content:center; align-items:center; padding:40px; }
.illustration img { max-width:100%; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.3); }
@media(max-width:768px){ .wrap { flex-direction:column; } .illustration { padding:20px; } }
</style>
</head>
<body>
<main class="wrap">
<section class="panel">
  <h1>User Sign Up</h1>
  <p class="lead">Already have an account? <a href="loginForm.php" style="color:#3498db;text-decoration:none;">Login</a></p>

  <?php if($msg): ?>
    <div class="error"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="contact" placeholder="Contact Number" required>
    <input type="text" name="gender" placeholder="Gender" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email (optional)">
    <input type="password" name="password" placeholder="Password" minlength="6" required>
    <input type="password" name="confirm" placeholder="Confirm Password" minlength="6" required>
    <button type="submit" class="btn">Create Account</button>
  </form>
</section>

<aside class="illustration">
  <img src="https://tse4.mm.bing.net/th/id/OIP.TJGmNXAUxL0EYn2naHNWXwAAAA?cb=ucfimg2ucfimg=1&w=250&h=262&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Illustration">
</aside>
</main>
</body>
</html>
