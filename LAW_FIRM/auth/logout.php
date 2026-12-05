<?php
session_start();
// Terminate the authenticated session appropriately
session_unset();
session_destroy();

// Return the user to a public page or login page
header("Location: login.php");
exit;
?>