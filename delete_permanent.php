<?php
include 'db_connect.php';

if (!isset($_GET['id'])) die("No ID provided.");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM residents WHERE id='$id'");

echo "<script>
    alert('Resident permanently deleted!');
    window.location='archive_residents.php';
</script>";
?>
