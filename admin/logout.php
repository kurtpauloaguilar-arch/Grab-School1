<?php
    include('../config/constants.php');

    // Destroy all session variables
    session_destroy();

    // Redirect to login page
    header('location: ' . SITEURL . 'admin/login.php');
?>
