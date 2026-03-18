<?php
     //Start Session
     session_start();

     //Create Constants to Store Non Repeating Values
define('SITEURL', 'http://localhost/food-order2/');
     define('LOCALHOST', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', '');
define('DB_NAME', 'food-order2');

// Contact form / email settings
define('CONTACT_TO_EMAIL', 'grabschool3@gmail.com');
define('CONTACT_TO_NAME', 'Grab School');

// SMTP is strongly recommended on XAMPP.
// For Gmail: create an App Password, then set MAIL_USERNAME and MAIL_PASSWORD below.
define('MAIL_TRANSPORT', 'smtp'); // 'smtp' or 'mail'
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_ENCRYPTION', 'tls'); // 'tls' or 'ssl' or ''
define('MAIL_USERNAME', 'grabschool3@gmail.com');
define('MAIL_PASSWORD', 'qbfn warc dtah thxc'); // paste your NEW Gmail App Password here
define('MAIL_FROM_EMAIL', 'grabschool3@gmail.com');
define('MAIL_FROM_NAME', 'Grab School Contact');

    $conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD);
    if (!$conn) {
        die(mysqli_connect_error());
    }

    $db_select = mysqli_select_db($conn, DB_NAME);
    if (!$db_select) {
        die(mysqli_error($conn));
    }
?>