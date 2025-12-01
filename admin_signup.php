<?php
session_start();
include 'db_connect.php'; // Make sure this file contains your PDO $conn

$message = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $position = trim($_POST['position']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Check password confirmation
    if ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username=?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $message = "Username already taken.";
            } else {
                // Insert new admin
                $stmt = $conn->prepare("INSERT INTO admins (fullname, username, position, email, password) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$fullname, $username, $position, $email, $hashedPassword]);
                header("Location: admin_login.php?signup=success");
                exit();
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Sign Up</title>
<style>
/* Reset and base styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('https://example.com/path-to-your-background-photo.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Main wrapper */
.wrap {
    display: flex;
    width: 100%;
    max-width: 900px;
    background: rgba(255, 255, 255, 0.9); /* Semi-transparent white background for readability */
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

/* Panel (form section) */
.panel {
    flex: 1;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.panel h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    color: #333;
}

.panel .lead {
    margin-bottom: 20px;
    color: #666;
}

.panel .lead .link {
    color: #667eea;
    text-decoration: none;
}

.panel .lead .link:hover {
    text-decoration: underline;
}

/* Error message */
.error {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

/* Form styles */
form {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 5px;
    font-weight: 600;
    color: #555;
}

input {
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
}

.btn {
    background: #667eea;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s;
    margin-bottom: 20px;
}

.btn:hover {
    background: #5a67d8;
}

/* Footer text */
.panel > div:last-child {
    text-align: center;
    color: #999;
    font-size: 0.9rem;
}

.panel > div:last-child .link {
    color: #667eea;
    text-decoration: none;
}

.panel > div:last-child .link:hover {
    text-decoration: underline;
}

/* Illustration section */
.illustration {
    flex: 1;
    background: rgba(248, 249, 250, 0.9); /* Semi-transparent for consistency */
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.illus-inner img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
}

/* Responsive design */
@media (max-width: 768px) {
    .wrap {
        flex-direction: column;
        max-width: 100%;
    }
    
    .illustration {
        display: none; /* Hide illustration on small screens */
    }
    
    .panel {
        padding: 20px;
    }
}
</style>
</head>
<body>
<main class="wrap" role="main">
  <section class="panel">
    <div>
      <h1>Admin Sign Up</h1>
      <p class="lead">Already have an account? <a href="admin_login.php" class="link">Login</a></p>
    </div>

    <?php if($message): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="fullname">Full Name</label>
      <input name="fullname" type="text" placeholder="Enter your full name" required />

      <label for="username">Username</label>
      <input name="username" type="text" placeholder="Choose a username" required />

      <label for="position">Position</label>
      <input name="position" type="text" placeholder="Enter your position" required />

      <label for="email">Email Address (optional)</label>
      <input name="email" type="email" placeholder="Enter email address" />

      <label for="password">Password</label>
      <input name="password" type="password" placeholder="Enter password" minlength="6" required />

      <label for="confirm">Confirm Password</label>
      <input name="confirm" type="password" placeholder="Repeat password" minlength="6" required />

      <button class="btn" type="submit" name="submit">Create Account</button>
    </form>

    <div style="margin-top:auto;color:var(--muted);font-size:13px">
      By creating an account, you agree to our 
      <a href="terms.html" class="link">Terms</a> and 
      <a href="privacy.html" class="link">Privacy Policy</a>.
    </div>
  </section>

  <aside class="illustration" aria-hidden="true">
    <div class="illus-inner">
      <img src="https://tse4.mm.bing.net/th/id/OIP.TJGmNXAUxL0EYn2naHNWXwAAAA?cb=ucfimg2ucfimg=1&w=250&h=262&rs=1&pid=ImgDetMain&o=7&rm=3" alt="illustration" />
    </div>
  </aside>
</main>
</body>
</html>
