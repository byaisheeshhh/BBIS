<?php
session_start();
include 'db_connect.php';

$message = "";
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, fullname, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            // Store session variables (match these with dashboard.php)
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'];
            $_SESSION['admin_username'] = $admin['username'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid username or password.";
        }
    } else {
        $message = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Login — Smart UI</title>
<style>
:root{
  --bg:#f3f6ff;
  --card:#ffffff;
  --primary:#509b09;
  --muted:#9aa4c4;
  --glass: rgba(255,255,255,0.85);
  --radius:14px;
  font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
}
*{box-sizing:border-box}
html,body{height:100%;margin:0;background:linear-gradient(135deg,#e9dbff33 0%, #dfe8ff55 50%, #f7ecff 100%);display:flex;align-items:center;justify-content:center}

.wrap{
  width:92%;max-width:1100px;background:var(--card);border-radius:18px;box-shadow:0 10px 30px rgba(29,21,57,0.12);overflow:hidden;display:grid;grid-template-columns:420px 1fr;min-height:520px;
}

.panel{
  padding:40px 36px;display:flex;flex-direction:column;gap:18px;background:linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.95));
}
h1{margin:0;font-size:28px;color:#111827}
p.lead{margin:0;color:var(--muted);font-size:13px}

form{margin-top:8px;display:flex;flex-direction:column;gap:12px}
label{font-size:12px;color:#334155}
input[type="text"], input[type="password"]{
  width:100%;padding:12px 14px;border-radius:10px;border:1px solid #e6e9f2;background:#fbfdff;font-size:14px;outline:none;transition:box-shadow .12s, border-color .12s
}
input:focus{box-shadow:0 6px 18px rgba(123,60,255,0.12);border-color:var(--primary)}

.row{display:flex;align-items:center;justify-content:space-between;font-size:13px}
.remember{display:flex;gap:8px;align-items:center}
.btn{
  display:inline-block;padding:12px 14px;border-radius:10px;background:linear-gradient(90deg,var(--primary),#5d2bff);color:white;border:0;font-weight:600;cursor:pointer;width:100%;font-size:14px;box-shadow:0 8px 18px rgba(123,60,255,0.12)
}

.or{
  display:flex;align-items:center;gap:12px;color:var(--muted);font-size:13px;margin:4px 0
}
.or::before,.or::after{content:"";flex:1;height:1px;background:#eef2ff;border-radius:2px}

.socials{display:flex;gap:10px}
.socials button{flex:1;padding:10px;border-radius:10px;border:1px solid #e8eefc;background:#fff;display:flex;align-items:center;gap:8px;justify-content:center;font-weight:600;cursor:pointer}

.illustration{
  background:linear-gradient(180deg,#f8f6ff, #ffffff);display:flex;align-items:center;justify-content:center;padding:28px;position:relative
}
.illus-inner{max-width:520px;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.illus-inner img{max-width:100%;height:auto;border-radius:12px;box-shadow:0 10px 30px rgba(16,24,40,0.06)}

@media (max-width:900px){
  .wrap{grid-template-columns:1fr;min-height:720px}
  .panel{order:2}
  .illustration{order:1;padding:18px}
}

.forgot{font-size:13px;color:var(--primary);text-decoration:none}
.signup{font-size:13px;color:var(--muted)}
.error{color:#b91c1c;font-size:13px;margin-bottom:12px}
</style>
</head>
<body>
<main class="wrap" role="main">
<section class="panel" aria-labelledby="login-title">
  <div>
    <h1 id="login-title">Admin Login</h1>
    <p class="lead">Don't have an account yet? <a href="admin_signup.php" class="forgot">Sign Up</a></p>
  </div>

  <?php if($message): ?>
    <div class="error"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label for="username">Username</label>
    <input id="username" name="username" type="text" placeholder="Enter your username" required />

    <label for="password">Password</label>
    <input id="password" name="password" type="password" placeholder="Enter 6 character or more" minlength="6" required />

    <div class="row">
      <label class="remember"><input id="remember" type="checkbox" /> <span>Remember me</span></label>
      <a href="forgot.html" class="forgot">Forgot Password?</a>
    </div>

    <button class="btn" type="submit" name="login">LOGIN</button>

    <div class="or">or login with</div>

    <div class="socials">
      <button type="button" onclick="alert('Demo Google login')">
        <img src="https://tse1.mm.bing.net/th/id/OIP.EhTMbGiYfYzQnWLgjZaoJAHaHa?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Google" style="width:18px;height:18px;">
        Google
      </button>
      <button type="button" onclick="alert('Demo Facebook login')">
        <img src="https://1.bp.blogspot.com/-S8HTBQqmfcs/XN0ACIRD9PI/AAAAAAAAAlo/FLhccuLdMfIFLhocRjWqsr9cVGdTN_8sgCPcBGAYYCw/s1600/f_logo_RGB-Blue_1024.png" alt="Facebook" style="width:18px;height:18px;">
        Facebook
      </button>
    </div>
  </form>

  <div style="margin-top:auto;color:var(--muted);font-size:13px">By continuing you agree to our <a href="terms.html" class="forgot">Terms</a> and <a href="privacy.html" class="forgot">Privacy</a>.</div>
</section>

<aside class="illustration" aria-hidden="true">
  <div class="illus-inner">
    <img src="https://tse4.mm.bing.net/th/id/OIP.TJGmNXAUxL0EYn2naHNWXwAAAA?cb=ucfimg2ucfimg=1&w=250&h=262&rs=1&pid=ImgDetMain&o=7&rm=3" alt="illustration" />
  </div>
</aside>
</main>
</body>
</html>
