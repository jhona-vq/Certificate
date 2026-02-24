
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
<link rel="icon" href="assets/img/icon.ico" type="image/x-icon" />

<!-- Fonts and icons -->
<script src="assets/js/plugin/webfont/webfont.min.js"></script>
<script>
WebFont.load({
  google: {
    "families": ["Lato:300,400,700,900"]
  },
  custom: {
    "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
      "simple-line-icons"
    ],
    urls: ['assets/css/fonts.min.css']
  },
  active: function() {
    sessionStorage.fonts = true;
  }
});
</script>

<!-- CSS Files -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/atlantis.css">
<link rel="stylesheet" href="assets/css/custom.css">

<style>
#loading-container {
  position: absolute;
  display: flex;
  height: 100%;
  width: 100%;
  background-color: white;
  z-index: 9999;
}

#loading-screen {
  position: absolute;
  left: 48%;
  top: 48%;
  z-index: 9999;
  text-align: center;
}

a {
  text-decoration: none;
}


/* body,
html,
.preloader {
  background-color: #18181b !important;
  color: #a1a1aa !important;
}

th,
td {
  color: #a1a1aa !important;
}

.card {
  background-color: #27272a;
}

.card-title {
  color: #d4d4d8;
}

.card-header {
  border-bottom: 1px solid #27272a !important;
}

.modal-content {
  background-color: #27272a;
}

input,
textarea,
select {
  background-color: #18181b !important;
  color: #d4d4d8 !important;
  border-color: #27272a !important;
}

.footer {
  background-color: #18181b;
  border-top: 1px solid #27272a;
}

    .form-check>.btn-group>label {
      border: 1px solid #3f3f46;
    }


.form-control:disabled, .form-control[readonly] {
  background: #171717!important;
  border: 1px solid #262626!important;
}

.sidebar-wrapper {
  background-color: #18181b !important;
  border-right: 1px solid #27272a;
} */

</style>
    <title>Announcements - E-Certificate Management System</title>

    <style>
    .announcement__img {
      max-height: 500px;
      display: block;
      margin-left: auto;
      margin-right: auto;
      margin-bottom: 20px;
    }

    .announcement__body {
      line-height: 2rem;
    }

    </style>
  </head>

  <body>
    <div id="loading-container" class="preloader">
    <div id="loading-screen">
        <div class="loader loader-lg"></div>
    </div>
</div>    <div class="wrapper">
      <!-- Main Header -->
      
<div class="main-header">
    <!-- Logo Header -->
    <div class="logo-header" data-background-color="blue">

        <a href="dashboard.php" class="logo">
            <span class="text-light ml-2 fw-bold" style="font-size:20px">PALMA-URBANO</span>
        </a>
        <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
                <i class="icon-menu">
                  ::before
                </i>
            </span>
        </button>
        <button class="topbar-toggler more">
          <i class="icon-options-vertical">
            ::before
          </i></button>
        <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
                <i class="icon-menu"></i>
            </button>
        </div>
    </div>
    <!-- End Logo Header -->

    <!-- Navbar Header -->
    <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
        <div class="container-fluid d-flex justify-content-end ">
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                <li class="nav-item dropdown hidden-caret">
                    <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon-settings"></i>
                    </a>
                    <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                        <li>
                                                            <a class="see-all" href="model/logout.php">Sign Out<i class="icon-logout"></i> </a>
                                                    </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <!-- End Navbar -->
</div>      <!-- End Main Header -->

      <!-- Sidebar -->
      <div class="sidebar sidebar-style-2">
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <div class="user">
        <div class="avatar-sm float-left mr-2">
                    <img src="assets/img/person.png" alt="..." class="avatar-img rounded-circle">
          
        </div>
        <div class="info">
          <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
            <span>
              Jonav
              <span class="user-level">
                User              </span>

                          </span>
          </a>
          <div class="clearfix"></div>
          <div class="collapse in" id="collapseExample">
            <ul class="nav">
              <li>
                <a href="#edit_profile" data-toggle="modal">
                  <span class="link-collapse">Edit Profile</span>
                </a>
                <a href="#changepass" data-toggle="modal">
                  <span class="link-collapse">Change Password</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <ul class="nav nav-primary">
        <li class="
            nav-item
                      ">
          <a href="dashboard.php">
            <i class="fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section">Menu</h4>
        </li>

        
        <li class="
              nav-item
                          ">
          <a href="certificate-requests.php">
            <i class="fas fa-user-tie"></i>
            <p>Certificate Requests</p>
          </a>
        </li>

        
        
        
        
        
        
        
        <li class="
            nav-item
            active          ">
          <a href="announcements.php">
            <i class="icon-pin"></i>
            <p>Announcements</p>
          </a>
        </li>

                <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section">System</h4>
        </li>
        <li class="nav-item">
          <a href="#support" data-toggle="modal">
            <i class="fas fa-flag"></i>
            <p>Support</p>
          </a>
        </li>
        
              </ul>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="edit_profile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Create System User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" action="model/edit_profile.php" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="size" value="1000000">
          <div class="text-center">
            <div id="my_camera" style="height: 250;" class="text-center">
                            <img src="assets/img/person.png" alt="..." class="img img-fluid" width="250">
                          </div>
            <div class="form-group d-flex justify-content-center">
              <button type="button" class="btn btn-danger btn-sm mr-2" id="open_cam">Open Camera</button>
              <button type="button" class="btn btn-secondary btn-sm ml-2" onclick="save_photo()">Capture</button>
            </div>
            <div id="profileImage">
              <input type="hidden" name="profileimg">
            </div>
            <div class="form-group">
              <input type="file" class="form-control" name="img" accept="image/*">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" value="119" name="id">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="content">
          <div class="panel-header bg-primary-gradient">
            <div class="page-inner">
              <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <h2 class="text-white fw-bold">Announcements</h2>
              </div>
            </div>
          </div>
          <div class="page-inner">

            
            <div class="row mt--2">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-head-row">
                      <div class="card-title">Ab sint accusamus id</div>
                    </div>
                  </div>
                  <div class="card-body">
                    <img class="announcement__img" src="assets/uploads/202205220221031653222063628a2aaf62d71.png" alt="">

                    <div class="announcement__body">
                      Residents are informed that certificate requests submitted from [date] to [date] may experience delays due to system maintenance, and all applicants are reminded to ensure their requirements are complete before submission to avoid processing issues. The e-Certificate system will undergo scheduled maintenance on [date & time] and will be temporarily unavailable, so please plan your requests accordingly. Residents are also encouraged to check the status of their pending requests regularly, and note that the Barangay Office will be closed on [holiday/date], with all requests during this period processed on the next working day.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Footer -->
        <footer class="footer">
  <div class="container-fluid">
    <div class="copyright ml-auto">
      2026 & Copy E-Certificate Management System "Palma-Urbano, Baguio City, Benguet" 
    </div>
  </div>
</footer>
<!-- Modal -->
<div class="modal fade" id="barangay" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Barangay Info</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/edit_brgy_info.php" enctype="multipart/form-data">
          <input type="hidden" name="size" value="1000000">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Province Name</label>
                <input type="text" class="form-control" placeholder="Enter Province Name" name="province" required value="Provin of Isabela">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Town Name</label>
                <input type="text" class="form-control" placeholder="Enter Town Name" name="town" required value="Municipality of Echague">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Barangay Name</label>
                <input type="text" class="form-control" placeholder="Enter Barangay Name" name="brgy" required value="BARANGAY AROMIN">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Contact Number</label>
                <input type="text" class="form-control" placeholder="Enter Contact Number" name="number" required value="111-111-111">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Dashboard Text</label>
            <textarea class="form-control" name="db_msg" required>.</textarea>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Municipality/City Logo</label><br>
                <img src="assets/uploads/28092025111916echague.png" class="img-fluid" width="120">
                <input type="file" class='form-control' name="city_logo" accept="image/*">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Barangay Logo</label><br>
                <img src="assets/uploads/05102025093533dada-removebg-preview.png" class="img-fluid" width="120">
                <input type="file" class='form-control' name="brgy_logo" accept="image/*">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Dashboard Image</label><br>
            <img src="assets/uploads/28092025111926echague.png" class="img-fluid">
            <input type="file" class='form-control' name="db_img" accept="image/*">
          </div>
          <small class="form-text text-muted">Note: pls upload only image and not more than 20MB.</small>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Update</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="support" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Contact Support</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="background-image:url('assets/img/db.jpg'); background-size:cover;">
        <form method="POST" action="model/save_support.php">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Enter Name" name="name" required >
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <input type="email" class="form-control" placeholder="Enter Email Address" name="email" required >
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Contact Number(optional)" name="number">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Subject" name="subject" required>
          </div>
          <div class="form-group">
            <textarea type="text" class="form-control" placeholder="Enter Message" name="message" required ></textarea>
          </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Send</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="requestdoc" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Request Certificate</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="background-image:url('assets/img/db.jpg'); background-size:cover;">
        <form method="POST" action="model/save_requestdoc.php">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Enter Name" name="name" required >
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <input type="email" class="form-control" placeholder="Enter Email Address" name="email" required >
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Contact Number(optional)" name="number">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Requested Document" name="subject" required>
          </div>
          <div class="form-group">
            <textarea type="text" class="form-control" placeholder="Enter Purpose" name="message" required ></textarea>
          </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Request</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="changepass" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/change_password.php">
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" placeholder="Enter Name" readonly name="username" value="Jonav" required >
          </div>
          <div class="form-group form-floating-label">
            <label>Current Password</label>
            <input type="password" id="cur_pass" class="form-control" placeholder="Enter Current Password" name="cur_pass" required >
            <span toggle="#cur_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
          <div class="form-group form-floating-label">
            <label>New Password</label>
            <input type="password" id="new_pass" class="form-control" placeholder="Enter New Password" name="new_pass" required >
            <span toggle="#new_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
          <div class="form-group form-floating-label">
            <label>Confirm Password</label>
            <input type="password" id="con_pass" class="form-control" placeholder="Confirm Password" name="con_pass" required >
            <span toggle="#con_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Change</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="restore" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Restore Database</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/restore.php" enctype="multipart/form-data">
          <input type="hidden" name="size" value="1000000">
          <div class="form-group form-floating-label">
            <label>Upload Sql file</label>
            <input type="file" class="form-control" accept=".sql" name="backup_file" required>
          </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Restore</button>
      </div>
      </form>
    </div>
  </div>
</div>        <!-- End Main Footer -->

      </div>

    </div>
    <!--   Core JS Files   -->
<script src="assets/js/core/jquery.3.2.1.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>

<!-- jQuery UI -->
<script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

<!-- jQuery Scrollbar -->
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


<!-- Chart JS -->
<script src="assets/js/plugin/chart.js/chart.min.js"></script>

<!-- jQuery Sparkline -->
<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<!-- <script src="assets/js/plugin/chart-circle/circles.min.js"></script> -->

<!-- Datatables -->
<script src="assets/js/plugin/datatables/datatables.min.js"></script>

<!-- Bootstrap Notify -->
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

<!-- jQuery Vector Maps -->
<script src="assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
<script src="assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

<!-- Sweet Alert -->
<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Atlantis JS -->
<script src="assets/js/atlantis.min.js"></script>

<script type="text/javascript" src="assets/webcamjs/webcam.min.js"></script>

<script src="assets/js/customFunction.js"></script>
<script src="assets/js/helpers.js"></script>

<script>
    var $window = $(window);
    $window.on("load", function() {
        // Preloader
        $(".preloader").fadeOut(500);
    });
</script>    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script>
    $(document).ready(function() {
      var oTable = $('#announcement-table').DataTable({
        "order": [
          [1, "asc"]
        ]
      });
    });
    </script>
  </body>

</html>
