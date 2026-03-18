<?php
    // Check if admin is logged in
    if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != TRUE)
    {
        // Admin is not logged in, redirect to login page
        header('location: ' . SITEURL . 'admin/login.php');
    }
?>
