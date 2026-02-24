<?php
session_start();
require_once __DIR__ . '/../db.php'; // siguraduhin na ito yung tamang db connection file

function back($msg, $type = "error") {
  $_SESSION["flash_$type"] = $msg;
  header("Location: /System/certificate-requests.php");
  exit;
}

// CREATE REQUEST
if (isset($_POST['request-certificate'])) {

  $resident_id = (int)($_POST['resident_id'] ?? 0);
  $certificate_id = (int)($_POST['certificate_id'] ?? 0);
  $purpose = trim($_POST['memo'] ?? ''); // memo sa form mo -> purpose sa DB

  if ($resident_id <= 0) back("Resident ID not found. Please login again.");
  if ($certificate_id <= 0) back("Please select a certificate.");
  if ($purpose === '') back("Memo/Purpose is required.");

  // mapping certificate_id -> certificate_type (string)
  $certMap = [
    1 => "Barangay Certificate",
    2 => "Certificate of Indigency",
    3 => "Certificate of Recidency",
    4 => "Certificate of Low Income",
    5 => "Oath of Undertaking",
    6 => "Business Permit"
  ];

  $certificate_type = $certMap[$certificate_id] ?? "Unknown";

  $stmt = $conn->prepare("
    INSERT INTO certificate_requests (resident_id, certificate_type, purpose, status, date_requested)
    VALUES (?, ?, ?, 'Pending', CURRENT_TIMESTAMP)
  ");

  if (!$stmt) back("Prepare failed: " . $conn->error);

  $stmt->bind_param("iss", $resident_id, $certificate_type, $purpose);

  if (!$stmt->execute()) {
    $stmt->close();
    back("Insert failed: " . $conn->error);
  }

  $stmt->close();
  back("Request submitted successfully!", "success");
}


// UPDATE REQUEST (yung edit modal mo)
if (isset($_POST['edit-request'])) {

  $id = (int)($_POST['id'] ?? 0);
  $certificate_id = (int)($_POST['certificate_id'] ?? 0);
  $purpose = trim($_POST['memo'] ?? '');

  // optional: resident_id check (para sarili lang ma-edit)
  $resident_id = (int)($_POST['resident_id'] ?? 0);

  if ($id <= 0) back("Invalid request ID.");
  if ($certificate_id <= 0) back("Please select a certificate.");
  if ($purpose === '') back("Memo/Purpose is required.");

  $certMap = [
    1 => "Barangay Clearance",
    2 => "Certificate of Indigency",
    3 => "Certificate of Residency",
    4 => "Certificate of Low Income",
    5 => "Oath of Undertaking",
    6 => "Business Permit"
  ];

  $certificate_type = $certMap[$certificate_id] ?? "Unknown";

  // If gusto mo strict sa owner:
  // UPDATE ... WHERE id=? AND resident_id=?
  if ($resident_id > 0) {
    $stmt = $conn->prepare("
      UPDATE certificate_requests
      SET certificate_type=?, purpose=?
      WHERE id=? AND resident_id=?
    ");
    if (!$stmt) back("Prepare failed: " . $conn->error);
    $stmt->bind_param("ssii", $certificate_type, $purpose, $id, $resident_id);
  } else {
    $stmt = $conn->prepare("
      UPDATE certificate_requests
      SET certificate_type=?, purpose=?
      WHERE id=?
    ");
    if (!$stmt) back("Prepare failed: " . $conn->error);
    $stmt->bind_param("ssi", $certificate_type, $purpose, $id);
  }

  if (!$stmt->execute()) {
    $stmt->close();
    back("Update failed: " . $conn->error);
  }

  $stmt->close();
  back("Request updated successfully!", "success");
}

back("Invalid action.");