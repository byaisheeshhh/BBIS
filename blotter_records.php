<?php
session_start();
include 'db_connect.php';  // MySQLi connection

// Fetch Blotter Records
$query = "SELECT * FROM blotter ORDER BY id DESC";
$result = $conn->query($query);

if (!$result) {
    die("Database Query Error: " . $conn->error);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blotter Records</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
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
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 1.5em;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 10px;
        }
        .sidebar a {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #3498db;
            color: white;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 1.5em;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 10px;
        }
        .sidebar a {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #3498db;
            color: white;
        }
        .sidebar a i {
            margin-right: 10px;
        }

        /* Main Content Styles */
        .main {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }
        .main h1 {
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 2em;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        td {
            color: #555;
        }

        /* Status Badges */
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status.settled { background-color: #27ae60; color: white; }
        .status.unscheduled { background-color: #f39c12; color: white; }
        .status.unsettled { background-color: #e74c3c; color: white; }
        .status.scheduled { background-color: #3498db; color: white; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main {
                margin-left: 0;
            }
            table {
                font-size: 0.9em;
            }
            th, td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    

<!-- Sidebar -->
    <div class="sidebar">
    <div class="sidebar-logo">
        <img src="https://mamburaobarangayaffairs.home.blog/wp-content/uploads/2019/08/mamburao-barangay-balansay.jpg?w=640" alt="Barangay Logo">
        <h2>Barangay System</h2>
    </div>
   <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
    <a href="new_resident.php"><i class="fa fa-user-plus"></i> New Resident</a>
    <a href="resident_records.php"><i class="fa fa-address-book"></i> Residents List</a>
    <a href="blotter_records.php" class="active"><i class="fa fa-clipboard-check"></i>  Blotter Records</a>
    <a href="announcement.php"><i class="fa fa-bullhorn"></i> Add Announcement</a>
    <a href="view_announcement.php"><i class="fa fa-eye"></i> View Announcement</a>
    <a href="admin_attendance.php"><i class="fa fa-eye"></i> Attendance List</a>
    <a href="admin_request_manager.php"><i class="fa fa-file-alt"></i> Document Requests</a>
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h1><i class="fa fa-folder"></i> Blotter Records</h1>

    <table>
        <thead>
            <tr>
                <th>Complainant</th>
                <th>Respondent</th>
                <th>Details</th>
                <th>Status</th>
                <th>Date Filed</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) : ?>
            <tr>
                <td><?= htmlspecialchars($row['complainant']) ?></td>
                <td><?= htmlspecialchars($row['respondent']) ?></td>
                <td><?= htmlspecialchars($row['details']) ?></td>
                <td><span class="status <?= strtolower(htmlspecialchars($row['status'])) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                <td><?= htmlspecialchars($row['date_filed']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
