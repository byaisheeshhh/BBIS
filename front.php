<?php
// Start session if needed
session_start();

// Optional: you could redirect users automatically if already logged in
// Example:
// if(isset($_SESSION['user_type'])) {
//     if($_SESSION['user_type'] === 'admin') header("Location: admin_dashboard.php");
//     else header("Location: homepage_user.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay System - Front Page</title>
    <style>
        body {
            background-image: url('https://mamburao.gov.ph/wp-content/uploads/2023/12/Barangay-Balansay.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .barangay-logo {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
        }

        h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        select,
        button {
            padding: 10px 15px;
            font-size: 16px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            background: #1abc9c;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #16a085;
        }
    </style>
</head>

<body>
    <div class="container">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640"
            alt="Barangay Logo" class="barangay-logo">

        <h1>Welcome to Balansay One System</h1>

        <form method="POST">
            <label for="userType">Select User Type:</label>
            <br>
            <select name="userType" id="userType" required>
                <option value="">Select...</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
            <br>
            <button type="submit" name="proceed">Proceed</button>
        </form>
    </div>

    <?php
    if (isset($_POST['proceed'])) {
        $userType = $_POST['userType'];
        if ($userType === 'admin') {
            header("Location: admin_login.php");
            exit;
        } elseif ($userType === 'user') {
            header("Location: loginForm.php");
            exit;
        }
    }
    ?>
</body>

</html>
