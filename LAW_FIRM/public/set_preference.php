<?php
// Determine the requested theme (default to light)
$theme = (isset($_GET['theme']) && $_GET['theme'] === 'dark') ? 'dark' : 'light';

// Set a cookie named 'site_theme' with the chosen value
// Expiration behavior: time() + (86400 * 30) sets it to expire in exactly 30 days
setcookie('site_theme', $theme, time() + (86400 * 30), "/");

// Redirect the user back to the previous page
$previous_page = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'services.php';
header("Location: " . $previous_page);
exit;
?>