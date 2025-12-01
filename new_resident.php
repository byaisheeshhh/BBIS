<?php
session_start();
// Use try-catch block for database connection (PDO recommended, assuming you modified db_connect.php or are using mysqli object-oriented approach correctly)
// Note: The original code used array access like fetch_assoc() but executed prepared statements like PDO, I will standardize this for safety. Assuming the original MySQLi connection is used.
include 'db_connect.php'; // Make sure $conn is a valid mysqli object

$message = "";
$message_type = ""; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $fullname      = trim($_POST['fullname']);
    $address       = trim($_POST['address']);
    $age           = $_POST['age'];
    $birthdate     = $_POST['birthdate'];
    $gender        = $_POST['gender'];
    $civil_status  = $_POST['civil_status'];
    $barangay      = trim($_POST['barangay']);
    $email         = trim($_POST['email']);
    $password_input= $_POST['password'];

    // Basic Validation
    if (empty($fullname) || empty($email) || empty($password_input)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        $password = password_hash($password_input, PASSWORD_DEFAULT);
        
        // Use prepared statements (mysqli version)
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM residents WHERE email=?");
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        $stmtCheck->bind_result($count);
        $stmtCheck->fetch();
        $stmtCheck->close();

        if ($count > 0) {
            $message = "This email is already registered!";
            $message_type = "error";
        } else {
            // Insert new resident
            $stmt = $conn->prepare("INSERT INTO residents 
                (fullname, address, age, birthdate, gender, civil_status, barangay, email, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            // Check if the statement prepared successfully before binding
            if ($stmt === false) {
                 $message = "Database Error: " . $conn->error;
                 $message_type = "error";
            } else {
                $stmt->bind_param("ssissssss", $fullname, $address, $age, $birthdate, $gender, $civil_status, $barangay, $email, $password);
                
                if ($stmt->execute()) {
                    $message = "New resident added successfully!";
                    $message_type = "success";
                } else {
                    $message = "Error: " . $stmt->error;
                    $message_type = "error";
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Resident</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
/* --- Variables for a Modern Palette (Consistent with Dashboard) --- */
:root {
    --primary-color: #007bff; /* Vibrant Blue */
    --secondary-color: #6c757d; /* Medium Grey */
    --accent-color: #28a745; /* Green for Success */
    --danger-color: #dc3545; /* Red for Error */
    --background-light: #f4f7f9; /* Lighter Background */
    --background-dark: #343a40; /* Dark sidebar */
    --input-border: #dee2e6;
    --input-focus: #80bdff;
    --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background-color: var(--background-light);
    color: #333;
    display: flex;
    min-height: 100vh;
}

/* Sidebar Styling (Revised to match dashboard) */
.sidebar {
    width: 260px;
    background-color: var(--background-dark);
    color: white;
    height: 100vh;
    display: flex;
    flex-direction: column;
    position: fixed;
    box-shadow: 4px 0 10px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
    z-index: 1000;
}

.sidebar .logo-section {
    text-align: center;
    padding: 20px 10px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar .logo-section img {
    max-width: 70px; /* Slightly larger logo */
    margin-bottom: 8px;
    border-radius: 50%;
    border: 3px solid var(--primary-color);
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.sidebar .logo-section h2 {
    margin: 0;
    font-size: 1.2em;
    font-weight: 600;
    color: white;
}

.sidebar .logo-section p {
    margin: 0;
    font-size: 0.8em;
    color: #A5B2C3;
}

.sidebar .menu {
    flex-grow: 1;
    padding: 10px 0;
}

.sidebar .menu a {
    display: flex;
    align-items: center;
    color: #B9C6D9;
    padding: 15px 25px;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.3s ease;
    border-radius: 10px;
    margin: 8px 15px;
    font-weight: 500;
}

.sidebar .menu a i {
    width: 25px;
    text-align: center;
    margin-right: 15px;
    font-size: 1.1em;
}

.sidebar .menu a:hover, .sidebar .menu a.active {
    background: var(--primary-color);
    color: white;
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    transform: none; /* Removed translateX for a cleaner look */
}

/* Hamburger & Overlay */
.hamburger {
    display: none;
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1001;
    background: var(--background-dark);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.1em;
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 999;
    backdrop-filter: blur(2px);
}

/* Main content */
.main {
    margin-left: 260px;
    padding: 30px;
    flex: 1;
    transition: margin-left 0.3s;
}

.main h1 {
    font-size: 2.2rem;
    margin-bottom: 30px;
    color: var(--background-dark);
    text-align: center;
    font-weight: 700;
}
.main h1 i { color: var(--primary-color); margin-right: 10px; }

.container {
    max-width: 800px; /* Wider container for two-column layout */
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    margin: 20px auto;
    border-top: 5px solid var(--primary-color);
}

form {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Two columns */
    gap: 25px 30px;
}

/* Make single items span two columns */
.full-width {
    grid-column: 1 / -1;
}

label {
    margin-bottom: 5px;
    font-weight: 600;
    color: #555;
    display: flex;
    align-items: center;
    font-size: 0.9em;
}

label i {
    margin-right: 10px;
    color: var(--primary-color);
    font-size: 1.1em;
}

input, select {
    width: 100%;
    padding: 14px;
    border: 2px solid var(--input-border);
    border-radius: 10px;
    font-size: 1rem;
    transition: border-color 0.3s, box-shadow 0.3s;
    box-sizing: border-box;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
}

/* Message styling */
.message {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
    text-align: center;
    font-weight: 600;
    animation: slideDown 0.5s ease-out;
}
.message.success {
    background-color: var(--accent-color);
    color: white;
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
}
.message.error {
    background-color: var(--danger-color);
    color: white;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
}


/* Button Styling (Full width in the two-column grid) */
button {
    grid-column: 1 / -1; /* Spans across both columns */
    padding: 15px;
    background: linear-gradient(45deg, var(--primary-color) 0%, #0056b3 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    margin-top: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

button i {
    margin-right: 10px;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 123, 255, 0.5);
}

/* Responsive */
@media (max-width: 900px) {
    .container {
        max-width: 95%;
        padding: 30px 20px;
    }
    form {
        grid-template-columns: 1fr; /* Single column on smaller screens */
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .hamburger {
        display: block;
    }
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.show {
        transform: translateX(0);
    }
    .overlay.show {
        display: block;
    }
    .main {
        margin-left: 0;
    }
}
</style>
</head>
<body>

<button class="hamburger" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>

<div class="overlay" onclick="toggleSidebar()" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <div class="logo-section">
        
        <h2>Barangay Bayan</h2>
        <p>Management System</p>
    </div>
    <div class="menu">
        <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
        <a href="new_resident.php" class="active"><i class="fa fa-user-plus"></i> New Resident</a>
        <a href="resident_records.php"><i class="fa fa-address-book"></i> Residents List</a>
        <a href="blotter_records.php"><i class="fa fa-calendar-check"></i> Blotter Records</a>
        <a href="announcement.php"><i class="fa fa-bullhorn"></i> Add Announcement</a>
        <a href="view_announcement.php"><i class="fa fa-eye"></i> View Announcement</a>
        <a href="admin_attendance.php"><i class="fa fa-user-check"></i> Attendance List</a>
        <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> Document Requests</a>
        <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main" id="main">
    <h1><i class="fa fa-user-plus"></i> Add New Resident Record</h1>

    <div class="container">
        <?php if ($message): ?>
            <div class="message <?= htmlspecialchars($message_type) ?>">
                <i class="fa <?= $message_type === 'success' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> 
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div>
                <label for="fullname"><i class="fa fa-user"></i> Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Juan Dela Cruz" required>
            </div>
            <div>
                <label for="email"><i class="fa fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" placeholder="juan.dela.cruz@example.com" required>
            </div>
            <div>
                <label for="birthdate"><i class="fa fa-calendar-alt"></i> Birthday</label>
                <input type="date" id="birthdate" name="birthdate" required>
            </div>
            <div>
                <label for="age"><i class="fa fa-calendar-day"></i> Age</label>
                <input type="number" id="age" name="age" placeholder="e.g., 30" required>
            </div>

            <div>
                <label for="gender"><i class="fa fa-venus-mars"></i> Gender</label>
                <select id="gender" name="gender" required>
                    <option value="" disabled selected>Select Gender...</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label for="civil_status"><i class="fa fa-ring"></i> Civil Status</label>
                <select id="civil_status" name="civil_status" required>
                    <option value="" disabled selected>Select Status...</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                </select>
            </div>
            <div>
                <label for="barangay"><i class="fa fa-building"></i> Barangay</label>
                <input type="text" id="barangay" name="barangay" placeholder="Barangay Name" required>
            </div>
            <div>
                <label for="password"><i class="fa fa-lock"></i> Password</label>
                <input type="password" id="password" name="password" placeholder="Set initial password" required>
            </div>
            
            <div class="full-width">
                <label for="address"><i class="fa fa-map-marker-alt"></i> Address</label>
                <input type="text" id="address" name="address" placeholder="Lot, Street, City/Municipality" required>
            </div>

            <button type="submit" name="submit"><i class="fa fa-user-plus"></i> Register Resident</button>
        </form>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    
    // Toggle the 'show' class on the sidebar
    sidebar.classList.toggle('show');
    
    // Toggle the 'show' class on the overlay
    if (sidebar.classList.contains('show')) {
        overlay.classList.add('show');
    } else {
        overlay.classList.remove('show');
    }
}
</script>

</body>
</html>