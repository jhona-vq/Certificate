<?php
session_start();

// destroy all session data
session_unset();
session_destroy();

// create a temporary message
session_start(); // kailangan muli dahil nade-destroy ang session
$_SESSION['logout_message'] = "You have been logged out!";

// redirect to login page
header("Location: ../login.php");
exit();