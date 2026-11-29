
<?php

session_start();

// Remove all session information.
$_SESSION = [];

// Destroy the employee session.
session_destroy();

// Return to the login page.
header("Location: login.php");
exit;

?>
