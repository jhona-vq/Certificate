<?php session_start(); 
require_once __DIR__ . '/../db.php';

// OPTIONAL: kung may admin session/role ka, pwede mo i-check dito
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//   header("Location: ../login.php"); exit;
// }

// Approve / Reject actions
if (isset($_GET['action'], $_GET['id'])) {
  $id = (int)$_GET['id'];
  $action = $_GET['action'];

  if ($action === 'approve') $newStatus = 'Approved';
  elseif ($action === 'reject') $newStatus = 'Rejected';
  else $newStatus = null;

  if ($newStatus && $id > 0) {
    $stmt = $conn->prepare("UPDATE certificate_requests SET status=? WHERE id=?");
    $stmt->bind_param("si", $newStatus, $id);
    $stmt->execute();
    $stmt->close();
  }

  header("Location: requests.php");
  exit;
}

// Fetch all requests (join sa residents para sa name)
$sql = "
  SELECT
    cr.id,
    cr.resident_id,
    cr.certificate_type,
    cr.purpose,
    cr.status,
    cr.date_requested,
    r.fname,
    r.lname,
    r.username
  FROM certificate_requests cr
  LEFT JOIN residents r ON r.id = cr.resident_id
  ORDER BY cr.date_requested DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Certificate Requests</title>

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
          <input type="text" placeholder="Search requests..." />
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
        <h1 style="margin:0 0 10px;font-size:18px;">Certificate Requests</h1>

        <table class="table">
          <thead>
            <tr>
              <th>Request ID</th>
              <th>Resident</th>
              <th>Certificate Type</th>
              <th>Date</th>
              <th>Status</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
<?php if ($result && $result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()):
    $residentName = trim(($row['fname'] ?? '') . ' ' . ($row['lname'] ?? ''));
    if ($residentName === '') $residentName = $row['username'] ?? ('Resident #' . $row['resident_id']);

    $date = $row['date_requested'] ? date('M d, Y', strtotime($row['date_requested'])) : '-';
    $status = $row['status'] ?? 'Pending';

    // badge class depende sa CSS mo
    $badgeClass = 'badge-gray';
    if ($status === 'Approved') $badgeClass = 'badge-green';
    if ($status === 'Rejected') $badgeClass = 'badge-red';
    if ($status === 'Pending')  $badgeClass = 'badge-yellow';

    $payload = htmlspecialchars(json_encode([
      "request_id"  => 'REQ-' . str_pad((int)$row['id'], 5, '0', STR_PAD_LEFT),
      "resident"    => $residentName,
      "certificate" => $row['certificate_type'],
      "purpose"     => $row['purpose'],
      "date"        => $date,
      "status"      => $status
    ]), ENT_QUOTES, 'UTF-8');
  ?>
    <tr>
      <td><?= htmlspecialchars('REQ-' . str_pad((int)$row['id'], 5, '0', STR_PAD_LEFT)) ?></td>
      <td><?= htmlspecialchars($residentName) ?></td>
      <td><?= htmlspecialchars($row['certificate_type']) ?></td>
      <td><?= htmlspecialchars($date) ?></td>
      <td><span class="badge-pill <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span></td>

      <td style="text-align:right;">
        <div class="actions" style="justify-content:flex-end;">
          <button
            class="btnIcon"
            title="View"
            data-modal="request"
            data-payload='<?= $payload ?>'
          >
            <i class="fa-regular fa-eye"></i>
          </button>

          <a class="btnIcon" title="Approve" href="requests.php?action=approve&id=<?= (int)$row['id'] ?>">
            <i class="fa-solid fa-check"></i>
          </a>

          <a class="btnIcon" title="Reject" href="requests.php?action=reject&id=<?= (int)$row['id'] ?>">
            <i class="fa-solid fa-xmark"></i>
          </a>
        </div>
      </td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr>
    <td colspan="6" style="text-align:center; padding:18px;">
      No requests yet.
    </td>
  </tr>
<?php endif; ?>
</tbody>
        </table>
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