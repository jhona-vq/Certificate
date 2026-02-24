<?php session_start(); 
require_once __DIR__ . '/../db.php';

function back($msg) {
  $_SESSION['flash_error'] = $msg;
  header("Location: /System/resident-register.php");
  exit;
}

if (!isset($_POST['register-resident'])) back("Invalid request.");

// profile fields (residents table)
$national_id   = trim($_POST['national_id'] ?? '');
$citizenship   = trim($_POST['citizenship'] ?? '');
$address       = trim($_POST['address'] ?? '');

$fname         = trim($_POST['fname'] ?? '');
$mname         = trim($_POST['mname'] ?? '');
$lname         = trim($_POST['lname'] ?? '');
$alias         = trim($_POST['alias'] ?? '');

$birthplace    = trim($_POST['birthplace'] ?? '');
$birthdate     = trim($_POST['birthdate'] ?? '');
$age           = (int)($_POST['age'] ?? 0);

$civil_status  = trim($_POST['civil_status'] ?? '');
$gender        = trim($_POST['gender'] ?? '');

$purok_id      = (int)($_POST['purok_id'] ?? 0);
$voter_status  = trim($_POST['voter_status'] ?? '');
$identified_as = trim($_POST['identified_as'] ?? '');

$email         = trim($_POST['email'] ?? '');

// login fields (users table)
$username      = trim($_POST['username'] ?? '');
$password      = $_POST['password'] ?? '';
$confirm       = $_POST['password_confirm'] ?? '';

if ($national_id==='' || $fname==='' || $lname==='' || $birthplace==='' || $birthdate==='' || $age<=0 || $civil_status==='' || $gender==='' || $purok_id<=0 || $voter_status==='' || $email==='' || $username==='' || $password==='') {
  back("Please fill out all required fields.");
}
if ($password !== $confirm) back("Password confirmation does not match.");

// check username unique in users
$chk = $conn->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
$chk->bind_param("s", $username);
$chk->execute();
if ($chk->get_result()->fetch_assoc()) {
  $chk->close();
  back("Username already taken.");
}
$chk->close();

// optional: check national_id duplicate in residents
$chk2 = $conn->prepare("SELECT id FROM residents WHERE national_id=? LIMIT 1");
$chk2->bind_param("s", $national_id);
$chk2->execute();
if ($chk2->get_result()->fetch_assoc()) {
  $chk2->close();
  back("National ID already exists.");
}
$chk2->close();

// TRANSACTION para sure both inserts succeed
$conn->begin_transaction();

try {
  // 1) insert into residents
  $stmt = $conn->prepare("
    INSERT INTO residents
    (national_id, citizenship, address, fname, mname, lname, alias, birthplace, birthdate, age, civil_status, gender, purok_id, voter_status, identified_as, email)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
  ");

  $stmt->bind_param(
    "ssssssssississss",
    $national_id,
    $citizenship,
    $address,
    $fname,
    $mname,
    $lname,
    $alias,
    $birthplace,
    $birthdate,
    $age,
    $civil_status,
    $gender,
    $purok_id,
    $voter_status,
    $identified_as,
    $email
  );

  if (!$stmt->execute()) throw new Exception("Resident save failed: " . $conn->error);
  $resident_id = $conn->insert_id;
  $stmt->close();

  // 2) insert into users
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $role = "resident";

  $u = $conn->prepare("INSERT INTO users (resident_id, username, password, role) VALUES (?,?,?,?)");
  $u->bind_param("isss", $resident_id, $username, $hash, $role);

  if (!$u->execute()) throw new Exception("User save failed: " . $conn->error);
  $u->close();

  $conn->commit();

  $_SESSION['flash_success'] = "Registered successfully! Please login.";
  header("Location: /System/login.php");
  exit;

} catch (Exception $e) {
  $conn->rollback();
  back($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Residents</title>

  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
  <div class="app">

    <aside class="sidebar">
      <div class="brand">
        <div class="logo"><img src="logo.png" alt="Logo"></div>
        <div><div class="name">Palma-Urbano</div></div>
      </div>

      <nav class="nav">
        <a href="dashboard.php"><i class="fa-solid fa-table-columns"></i> Dashboard</a>
        <a href="requests.php"><i class="fa-regular fa-clipboard"></i> Requests</a>
        <a href="residents.php"><i class="fa-solid fa-users"></i> Residents</a>
        <a href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../login.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </nav>

      <div class="footer">© 2026 All Rights Reserved.</div>
    </aside>

    <main class="main">
      <div class="topbar">
        <div class="search">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search residents..." />
        </div>

        <div class="user">
          <div class="badge">
            <div class="avatar">A</div>
            <div>
              <div class="who"> Admin (Official)</div>
              <div class="muted">Administrator</div>
            </div>
          </div>
        </div>
      </div>

      <section class="panel">
        <h1 style="margin:0 0 10px;font-size:18px;">Registered Residents</h1>

        <table class="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Age</th>
              <th>Address</th>
              <th>Contact</th>
              <th>Status</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
<?php if ($result && $result->num_rows > 0): ?>
  <?php while($r = $result->fetch_assoc()): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['national_id']) ?></td>
      <td><?= htmlspecialchars($r['fname'] . ' ' . $r['mname'] . ' ' . $r['lname']) ?></td>
      <td><?= htmlspecialchars($r['gender']) ?></td>
      <td><?= htmlspecialchars($r['civil_status']) ?></td>
      <td><?= htmlspecialchars($r['address']) ?></td>
      <td><?= htmlspecialchars($r['email']) ?></td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr>
    <td colspan="7" style="text-align:center;">No residents yet.</td>
  </tr>
<?php endif; ?>
</tbody>
        </table>

        <div class="smallNote">Showing 6 of 6 Results</div>
      </section>
    </main>

  </div>

  <!-- MODAL -->
<div class="modal" id="appModal" aria-hidden="true">
  <div class="modalBackdrop" data-close="1"></div>

  <div class="modalBox" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modalHeader">
      <div>
        <div class="modalTitle" id="modalTitle">Request Details</div>
        <div class="modalSub" id="modalSub">—</div>
      </div>

      <button class="modalClose" type="button" data-close="1" title="Close">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="modalBody" id="modalBody">
      <!-- dynamic -->
    </div>

    <div class="modalFooter" id="modalFooter">
      <!-- dynamic buttons -->
    </div>
  </div>
</div>

  <script src="assets/js/app.js"></script>
</body>
</html>