<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
  <div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="brand">
        <div class="logo">
          <!-- optional: palitan mo ng logo -->
          <img src="logo.png" alt="Logo">
        </div>
        <div>
          <div class="name">Palma-Urbano</div>
        </div>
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

    <!-- MAIN -->
    <main class="main">
      <div class="topbar">
        <div class="search">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search..." />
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

      <h1>Dashboard Overview</h1>

      <!-- STAT CARDS -->
      <section class="grid-4">
        <div class="stat">
          <div class="left">
            <div class="icon yellow"><i class="fa-regular fa-clock"></i></div>
            <div>
              <div class="label">Pending Requests</div>
              <div class="value" id="pendingCount">0</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon green"><i class="fa-regular fa-circle-check"></i></div>
            <div>
              <div class="label">Issued Today</div>
              <div class="value" id="issuedToday">0</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon blue"><i class="fa-solid fa-user-group"></i></div>
            <div>
              <div class="label">Total Residents</div>
              <div class="value" id="totalResidents">6</div>
            </div>
          </div>
        </div>

        <div class="stat">
          <div class="left">
            <div class="icon teal"><i class="fa-regular fa-id-badge"></i></div>
            <div>
              <div class="label">Total Certificates</div>
              <div class="value" id="totalCerts">1</div>
            </div>
          </div>
        </div>
      </section>

      <!-- CHARTS -->
<section class="panel">
  <h2>Analytics</h2>

  <div class="chartsGrid">
    <div class="chartCard">
      <div class="chartTitle">Certificate Distribution</div>
      <div class="chartWrapSm"><canvas id="distChart"></canvas></div>
    </div>

    <div class="chartCard">
      <div class="chartTitle">Requests per Day (Bar)</div>
      <div class="chartWrapSm"><canvas id="barChart"></canvas></div>
    </div>

    <div class="chartCard full">
      <div class="chartTitle">Issued Trend (Line)</div>
      <div class="chartWrapLg"><canvas id="lineChart"></canvas></div>
    </div>
  </div>
</section>

      <!-- RECENT REQUESTS -->
      <section class="panel">
        <h2>Recent Requests</h2>
        <div class="body">
          <div class="list">
            <div class="item">
              <div class="left">
                <div class="docIcon"><i class="fa-regular fa-file-lines"></i></div>
                <div>
                  <div class="title">Barangay Clearance</div>
                  <div class="sub">Jasper M. Rodriguez</div>
                </div>
              </div>
              <div class="right">
                <div class="date">Feb 17, 2026</div>
                <span class="badge-pill badge-green">Approved</span>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <script src="assets/js/app.js"></script>
<script>
  // initial chart render (empty / default)
  initDonut("distChart", ["Barangay Clearance"], [1]);
  initBar("barChart", ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"], [0,0,0,0,0,0,0]);
  initLine("lineChart", ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"], [0,0,0,0,0,0,0]);


  startRealtimeMock(2000);
  </script>
  
</body>
</html>