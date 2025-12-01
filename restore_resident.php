<?php
include 'db_connect.php';

if (!isset($_GET['id'])) die("No ID provided.");

$id = $_GET['id'];

mysqli_query($conn, "UPDATE residents SET status='active' WHERE id='$id'");

echo "<script>
    alert('Resident restored successfully!');
    window.location='archive_residents.php';
</script>";
?>
