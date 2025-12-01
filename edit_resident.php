<?php
session_start();
include 'db_connect.php';

// CHECK IF ID IS SET
if (!isset($_GET['id'])) {
    die("No Resident ID provided.");
}

$id = $_GET['id'];

// FETCH RESIDENT DATA
$result = mysqli_query($conn, "SELECT * FROM residents WHERE id='$id'");
$resident = mysqli_fetch_assoc($result);

if (!$resident) {
    die("Resident not found.");
}

// UPDATE WHEN FORM SUBMITTED
if (isset($_POST['update'])) {

    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $barangay = $_POST['barangay'];
    $address = $_POST['address'];
    $civil_status = $_POST['civil_status'];
    $voter_status = $_POST['voter_status'];

    $update = mysqli_query($conn,
        "UPDATE residents SET
            fullname='$fullname',
            gender='$gender',
            age='$age',
            barangay='$barangay',
            address='$address',
            civil_status='$civil_status',
            voter_status='$voter_status'
        WHERE id='$id'"
    );

    if ($update) {
        echo "<script>
            alert('Resident updated successfully!');
            window.location='resident_records.php';
        </script>";
        exit;
    } else {
        echo "Error updating: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Resident</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 30px;
        }
        .container {
            background: white;
            width: 500px;
            padding: 25px;
            border-radius: 10px;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #34495e;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 1em;
        }
        button {
            padding: 12px;
            background: #1abc9c;
            color: #fff;
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 1em;
            border-radius: 5px;
            transition: 0.3s;
        }
        button:hover {
            background: #16a085;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background: #bdc3c7;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #95a5a6;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Resident</h2>

    <a href="resident_records.php" class="back-btn">&larr; Back</a>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($resident['fullname']) ?>" required>

        <label>Gender</label>
        <select name="gender">
            <option <?= $resident['gender']=='Male'?'selected':'' ?>>Male</option>
            <option <?= $resident['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>

        <label>Age</label>
        <input type="number" name="age" value="<?= htmlspecialchars($resident['age']) ?>" required>

        <label>Barangay</label>
        <input type="text" name="barangay" value="<?= htmlspecialchars($resident['barangay']) ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($resident['address']) ?>" required>

        <label>Civil Status</label>
        <select name="civil_status">
            <option <?= $resident['civil_status']=='Single'?'selected':'' ?>>Single</option>
            <option <?= $resident['civil_status']=='Married'?'selected':'' ?>>Married</option>
            <option <?= $resident['civil_status']=='Widowed'?'selected':'' ?>>Widowed</option>
        </select>

        <label>Voter Status</label>
        <select name="voter_status">
            <option <?= $resident['voter_status']=='Registered'?'selected':'' ?>>Registered</option>
            <option <?= $resident['voter_status']=='Not Registered'?'selected':'' ?>>Not Registered</option>
        </select>

        <button type="submit" name="update">Update Resident</button>
    </form>
</div>

</body>
</html>
