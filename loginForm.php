<?php
session_start();
require 'db_connect.php'; // Ensure $pdo is a valid PDO instance

$message = "";

// Handle login form submission
if (isset($_POST['login'])) {
    $login_input = trim($_POST['login_input']); // username or email
    $password = $_POST['password'];

    // Fetch user by username OR email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$login_input, $login_input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Login success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: user_dashboard.php");
        exit();
    } else {
        $message = "Invalid username/email or password.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Login — Barangay System</title>
<style>
:root{--bg:#f3f6ff;--card:#ffffff;--primary:#509b09;--muted:#9aa4c4;--radius:14px;font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial;}
*{box-sizing:border-box}
html,body{height:100%;margin:0;background:linear-gradient(135deg,#e9dbff33 0%, #dfe8ff55 50%, #f7ecff 100%);display:flex;align-items:center;justify-content:center}
.wrap{width:92%;max-width:1100px;background:var(--card);border-radius:18px;box-shadow:0 10px 30px rgba(29,21,57,0.12);overflow:hidden;display:grid;grid-template-columns:420px 1fr;min-height:520px;}
.panel{padding:40px 36px;display:flex;flex-direction:column;gap:18px;background:linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.95));}
h1{margin:0;font-size:28px;color:#111827}
p.lead{margin:0;color:var(--muted);font-size:13px}
form{margin-top:8px;display:flex;flex-direction:column;gap:12px}
label{font-size:12px;color:#334155}
input[type="text"], input[type="password"]{width:100%;padding:12px 14px;border-radius:10px;border:1px solid #e6e9f2;background:#fbfdff;font-size:14px;outline:none;transition:box-shadow .12s, border-color .12s}
input:focus{box-shadow:0 6px 18px rgba(123,60,255,0.12);border-color:var(--primary)}
.row{display:flex;align-items:center;justify-content:space-between;font-size:13px}
.remember{display:flex;gap:8px;align-items:center}
.btn{display:inline-block;padding:12px 14px;border-radius:10px;background:linear-gradient(90deg,var(--primary),#5d2bff);color:white;border:0;font-weight:600;cursor:pointer;width:100%;font-size:14px;box-shadow:0 8px 18px rgba(123,60,255,0.12)}
.error{color:#b91c1c;font-size:13px;margin-top:6px;}
.illustration{background:linear-gradient(180deg,#f8f6ff, #ffffff);display:flex;align-items:center;justify-content:center;padding:28px;position:relative}
.illus-inner{max-width:520px;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.illus-inner img{max-width:100%;height:auto;border-radius:12px;box-shadow:0 10px 30px rgba(16,24,40,0.06)}
@media(max-width:768px){.wrap{grid-template-columns:1fr}.illustration{padding:20px}}
</style>
</head>
<body>
<main class="wrap" role="main">
<section class="panel" aria-labelledby="login-title">
  <div>
    <h1 id="login-title">User Login</h1>
    <p class="lead">Don't have an account yet? <a href="signup.php" class="forgot">Sign Up</a></p>
  </div>

  <?php if($message): ?>
    <div class="error"><?=htmlspecialchars($message)?></div>
  <?php endif; ?>

  <form method="post">
    <div>
      <label for="login_input">Username or Email</label>
      <input id="login_input" name="login_input" type="text" placeholder="Enter username or email" required />
    </div>

    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="Enter password" minlength="6" required />
    </div>

    <div class="row">
      <label class="remember"><input id="remember" type="checkbox" /> <span>Remember me</span></label>
      <a href="forgot.php" class="forgot">Forgot Password?</a>
    </div>

    <div>
      <button class="btn" type="submit" name="login">LOGIN</button>
    </div>
  </form>
</section>

<aside class="illustration" aria-hidden="true">
  <div class="illus-inner">
    <img src="https://tse4.mm.bing.net/th/id/OIP.TJGmNXAUxL0EYn2naHNWXwAAAA?cb=ucfimg2ucfimg=1&w=250&h=262&rs=1&pid=ImgDetMain&o=7&rm=3" alt="illustration" />
  </div>
</aside>
</main>
</body>
</html>
