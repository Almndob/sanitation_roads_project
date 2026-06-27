<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Logout user
logoutUser();

// Redirect to home
redirect(SITE_URL . '/index.php');
?>
