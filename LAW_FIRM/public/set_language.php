<?php
// Determine the requested language (default to English)
$lang = (isset($_GET['lang']) && $_GET['lang'] === 'vi') ? 'vi' : 'en';

// Set a cookie named 'site_lang' with the chosen value
// Expiration behavior: time() + (86400 * 30) sets it to expire in exactly 30 days
setcookie('site_lang', $lang, time() + (86400 * 30), "/");

// Redirect the user back to the previous page
$previous_page = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'services.php';
header("Location: " . $previous_page);
exit;
?>