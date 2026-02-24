<?php
session_start();
require_once __DIR__ . '/../db.php';

function back($msg) {
  $_SESSION['flash_error'] = $msg;
  header("Location: /System/resident-register.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register-resident'])) {
  back("Invalid request.");
}

// (Paste here your exact validation + insert code)
// ... same code mo, without HTML below.

$_SESSION['flash_success'] = "Registered successfully!";
header("Location: /System/admin/residents.php");
exit;