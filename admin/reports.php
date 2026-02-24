<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reports</title>

  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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
          <input type="text" placeholder="Search Reports..." />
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

      <h1>Barangay Reports and Summaries</h1>

      <section class="grid-4">
        <div class="stat">
          <div class="left">
            <div class="icon blue"><i class="fa-solid fa-house"></i></div>
            <div>
              <div class="label">Total Households</div>
              <div class="value">3</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon green"><i class="fa-regular fa-calendar-check"></i></div>
            <div>
              <div class="label">Requests Issued</div>
              <div class="value">1</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon yellow"><i class="fa-solid fa-people-group"></i></div>
            <div>
              <div class="label">Population Count</div>
              <div class="value">6</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon teal"><i class="fa-solid fa-file-signature"></i></div>
            <div>
              <div class="label">Certificates</div>
              <div class="value">1</div>
            </div>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>Certificate Types Distribution</h2>
        <div class="body chartWrap">
          <canvas id="typesChart"></canvas>
        </div>
      </section>

      <section class="panel">
        <h2>Detailed Certificate Issuance Log</h2>
        <div class="body">
          <table class="table">
            <thead>
              <tr>
                <th>Date Issued</th>
                <th>Certificate Type</th>
                <th>Resident</th>
                <th>Purpose</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Feb 17, 2026</td>
                <td>Barangay Clearance</td>
                <td>Jasper M. Rodriguez</td>
                <td>DSWD</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

    </main>
  </div>

  <script src="assets/js/app.js"></script>
  <script>
    renderDonutChart("typesChart", ["Barangay Clearance"], [1]);
  </script>
</body>
</html>