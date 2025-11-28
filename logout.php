<?php
require_once 'includes/functions.php';

// Destroy session and redirect
session_destroy();
setFlashMessage('You have been logged out successfully.', 'info');
redirect('index.php');
?>

