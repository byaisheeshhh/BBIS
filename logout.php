<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page with a query parameter
header("Location:front.php?logout=success");
exit();
?>
