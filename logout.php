<?php
session_start();

// destroy all session data
session_unset();
session_destroy();

// send headers to avoid caching login page after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

header('Location: admin_login.php');
exit;
