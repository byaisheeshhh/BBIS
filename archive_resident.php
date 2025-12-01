<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("No Resident ID given.");
}

$id = $_GET['id'];

mysqli_query($conn, "UPDATE residents SET status='archived' WHERE id='$id'");

echo "<script>
    alert('Resident archived successfully!');
    window.location='resident_records.php';
</script>";
?>
