<?php
session_start();
require_once __DIR__ . '/db.php'; // kung nasa /System/db.php
// kung nasa /System/model/db.php, gawin: require_once __DIR__ . '/model/db.php';

if (!isset($_SESSION['resident_id'])) {
  header("Location: login.php");
  exit;
}

$resident_id = (int)$_SESSION['resident_id'];

$stmt = $conn->prepare("SELECT * FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  // kung may session pero wala sa DB
  session_destroy();
  header("Location: login.php");
  exit;
}

$user = $res->fetch_assoc();
$stmt->close();

// helper safe output
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en" class="wf-lato-n3-active wf-lato-n4-active wf-lato-n7-active wf-lato-n9-active wf-flaticon-n4-active wf-fontawesome5solid-n4-active wf-fontawesome5regular-n4-active wf-fontawesome5brands-n4-active wf-simplelineicons-n4-active wf-active"><head><style type="text/css">.swal-icon--error{border-color:#f27474;-webkit-animation:animateErrorIcon .5s;animation:animateErrorIcon .5s}.swal-icon--error__x-mark{position:relative;display:block;-webkit-animation:animateXMark .5s;animation:animateXMark .5s}.swal-icon--error__line{position:absolute;height:5px;width:47px;background-color:#f27474;display:block;top:37px;border-radius:2px}.swal-icon--error__line--left{-webkit-transform:rotate(45deg);transform:rotate(45deg);left:17px}.swal-icon--error__line--right{-webkit-transform:rotate(-45deg);transform:rotate(-45deg);right:16px}@-webkit-keyframes animateErrorIcon{0%{-webkit-transform:rotateX(100deg);transform:rotateX(100deg);opacity:0}to{-webkit-transform:rotateX(0deg);transform:rotateX(0deg);opacity:1}}@keyframes animateErrorIcon{0%{-webkit-transform:rotateX(100deg);transform:rotateX(100deg);opacity:0}to{-webkit-transform:rotateX(0deg);transform:rotateX(0deg);opacity:1}}@-webkit-keyframes animateXMark{0%{-webkit-transform:scale(.4);transform:scale(.4);margin-top:26px;opacity:0}50%{-webkit-transform:scale(.4);transform:scale(.4);margin-top:26px;opacity:0}80%{-webkit-transform:scale(1.15);transform:scale(1.15);margin-top:-6px}to{-webkit-transform:scale(1);transform:scale(1);margin-top:0;opacity:1}}@keyframes animateXMark{0%{-webkit-transform:scale(.4);transform:scale(.4);margin-top:26px;opacity:0}50%{-webkit-transform:scale(.4);transform:scale(.4);margin-top:26px;opacity:0}80%{-webkit-transform:scale(1.15);transform:scale(1.15);margin-top:-6px}to{-webkit-transform:scale(1);transform:scale(1);margin-top:0;opacity:1}}.swal-icon--warning{border-color:#f8bb86;-webkit-animation:pulseWarning .75s infinite alternate;animation:pulseWarning .75s infinite alternate}.swal-icon--warning__body{width:5px;height:47px;top:10px;border-radius:2px;margin-left:-2px}.swal-icon--warning__body,.swal-icon--warning__dot{position:absolute;left:50%;background-color:#f8bb86}.swal-icon--warning__dot{width:7px;height:7px;border-radius:50%;margin-left:-4px;bottom:-11px}@-webkit-keyframes pulseWarning{0%{border-color:#f8d486}to{border-color:#f8bb86}}@keyframes pulseWarning{0%{border-color:#f8d486}to{border-color:#f8bb86}}.swal-icon--success{border-color:#a5dc86}.swal-icon--success:after,.swal-icon--success:before{content:"";border-radius:50%;position:absolute;width:60px;height:120px;background:#fff;-webkit-transform:rotate(45deg);transform:rotate(45deg)}.swal-icon--success:before{border-radius:120px 0 0 120px;top:-7px;left:-33px;-webkit-transform:rotate(-45deg);transform:rotate(-45deg);-webkit-transform-origin:60px 60px;transform-origin:60px 60px}.swal-icon--success:after{border-radius:0 120px 120px 0;top:-11px;left:30px;-webkit-transform:rotate(-45deg);transform:rotate(-45deg);-webkit-transform-origin:0 60px;transform-origin:0 60px;-webkit-animation:rotatePlaceholder 4.25s ease-in;animation:rotatePlaceholder 4.25s ease-in}.swal-icon--success__ring{width:80px;height:80px;border:4px solid hsla(98,55%,69%,.2);border-radius:50%;box-sizing:content-box;position:absolute;left:-4px;top:-4px;z-index:2}.swal-icon--success__hide-corners{width:5px;height:90px;background-color:#fff;padding:1px;position:absolute;left:28px;top:8px;z-index:1;-webkit-transform:rotate(-45deg);transform:rotate(-45deg)}.swal-icon--success__line{height:5px;background-color:#a5dc86;display:block;border-radius:2px;position:absolute;z-index:2}.swal-icon--success__line--tip{width:25px;left:14px;top:46px;-webkit-transform:rotate(45deg);transform:rotate(45deg);-webkit-animation:animateSuccessTip .75s;animation:animateSuccessTip .75s}.swal-icon--success__line--long{width:47px;right:8px;top:38px;-webkit-transform:rotate(-45deg);transform:rotate(-45deg);-webkit-animation:animateSuccessLong .75s;animation:animateSuccessLong .75s}@-webkit-keyframes rotatePlaceholder{0%{-webkit-transform:rotate(-45deg);transform:rotate(-45deg)}5%{-webkit-transform:rotate(-45deg);transform:rotate(-45deg)}12%{-webkit-transform:rotate(-405deg);transform:rotate(-405deg)}to{-webkit-transform:rotate(-405deg);transform:rotate(-405deg)}}@keyframes rotatePlaceholder{0%{-webkit-transform:rotate(-45deg);transform:rotate(-45deg)}5%{-webkit-transform:rotate(-45deg);transform:rotate(-45deg)}12%{-webkit-transform:rotate(-405deg);transform:rotate(-405deg)}to{-webkit-transform:rotate(-405deg);transform:rotate(-405deg)}}@-webkit-keyframes animateSuccessTip{0%{width:0;left:1px;top:19px}54%{width:0;left:1px;top:19px}70%{width:50px;left:-8px;top:37px}84%{width:17px;left:21px;top:48px}to{width:25px;left:14px;top:45px}}@keyframes animateSuccessTip{0%{width:0;left:1px;top:19px}54%{width:0;left:1px;top:19px}70%{width:50px;left:-8px;top:37px}84%{width:17px;left:21px;top:48px}to{width:25px;left:14px;top:45px}}@-webkit-keyframes animateSuccessLong{0%{width:0;right:46px;top:54px}65%{width:0;right:46px;top:54px}84%{width:55px;right:0;top:35px}to{width:47px;right:8px;top:38px}}@keyframes animateSuccessLong{0%{width:0;right:46px;top:54px}65%{width:0;right:46px;top:54px}84%{width:55px;right:0;top:35px}to{width:47px;right:8px;top:38px}}.swal-icon--info{border-color:#c9dae1}.swal-icon--info:before{width:5px;height:29px;bottom:17px;border-radius:2px;margin-left:-2px}.swal-icon--info:after,.swal-icon--info:before{content:"";position:absolute;left:50%;background-color:#c9dae1}.swal-icon--info:after{width:7px;height:7px;border-radius:50%;margin-left:-3px;top:19px}.swal-icon{width:80px;height:80px;border-width:4px;border-style:solid;border-radius:50%;padding:0;position:relative;box-sizing:content-box;margin:20px auto}.swal-icon:first-child{margin-top:32px}.swal-icon--custom{width:auto;height:auto;max-width:100%;border:none;border-radius:0}.swal-icon img{max-width:100%;max-height:100%}.swal-title{color:rgba(0,0,0,.65);font-weight:600;text-transform:none;position:relative;display:block;padding:13px 16px;font-size:27px;line-height:normal;text-align:center;margin-bottom:0}.swal-title:first-child{margin-top:26px}.swal-title:not(:first-child){padding-bottom:0}.swal-title:not(:last-child){margin-bottom:13px}.swal-text{font-size:16px;position:relative;float:none;line-height:normal;vertical-align:top;text-align:left;display:inline-block;margin:0;padding:0 10px;font-weight:400;color:rgba(0,0,0,.64);max-width:calc(100% - 20px);overflow-wrap:break-word;box-sizing:border-box}.swal-text:first-child{margin-top:45px}.swal-text:last-child{margin-bottom:45px}.swal-footer{text-align:right;padding-top:13px;margin-top:13px;padding:13px 16px;border-radius:inherit;border-top-left-radius:0;border-top-right-radius:0}.swal-button-container{margin:5px;display:inline-block;position:relative}.swal-button{background-color:#7cd1f9;color:#fff;border:none;box-shadow:none;border-radius:5px;font-weight:600;font-size:14px;padding:10px 24px;margin:0;cursor:pointer}.swal-button[not:disabled]:hover{background-color:#78cbf2}.swal-button:active{background-color:#70bce0}.swal-button:focus{outline:none;box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(43,114,165,.29)}.swal-button[disabled]{opacity:.5;cursor:default}.swal-button::-moz-focus-inner{border:0}.swal-button--cancel{color:#555;background-color:#efefef}.swal-button--cancel[not:disabled]:hover{background-color:#e8e8e8}.swal-button--cancel:active{background-color:#d7d7d7}.swal-button--cancel:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(116,136,150,.29)}.swal-button--danger{background-color:#e64942}.swal-button--danger[not:disabled]:hover{background-color:#df4740}.swal-button--danger:active{background-color:#cf423b}.swal-button--danger:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(165,43,43,.29)}.swal-content{padding:0 20px;margin-top:20px;font-size:medium}.swal-content:last-child{margin-bottom:20px}.swal-content__input,.swal-content__textarea{-webkit-appearance:none;background-color:#fff;border:none;font-size:14px;display:block;box-sizing:border-box;width:100%;border:1px solid rgba(0,0,0,.14);padding:10px 13px;border-radius:2px;transition:border-color .2s}.swal-content__input:focus,.swal-content__textarea:focus{outline:none;border-color:#6db8ff}.swal-content__textarea{resize:vertical}.swal-button--loading{color:transparent}.swal-button--loading~.swal-button__loader{opacity:1}.swal-button__loader{position:absolute;height:auto;width:43px;z-index:2;left:50%;top:50%;-webkit-transform:translateX(-50%) translateY(-50%);transform:translateX(-50%) translateY(-50%);text-align:center;pointer-events:none;opacity:0}.swal-button__loader div{display:inline-block;float:none;vertical-align:baseline;width:9px;height:9px;padding:0;border:none;margin:2px;opacity:.4;border-radius:7px;background-color:hsla(0,0%,100%,.9);transition:background .2s;-webkit-animation:swal-loading-anim 1s infinite;animation:swal-loading-anim 1s infinite}.swal-button__loader div:nth-child(3n+2){-webkit-animation-delay:.15s;animation-delay:.15s}.swal-button__loader div:nth-child(3n+3){-webkit-animation-delay:.3s;animation-delay:.3s}@-webkit-keyframes swal-loading-anim{0%{opacity:.4}20%{opacity:.4}50%{opacity:1}to{opacity:.4}}@keyframes swal-loading-anim{0%{opacity:.4}20%{opacity:.4}50%{opacity:1}to{opacity:.4}}.swal-overlay{position:fixed;top:0;bottom:0;left:0;right:0;text-align:center;font-size:0;overflow-y:auto;background-color:rgba(0,0,0,.4);z-index:10000;pointer-events:none;opacity:0;transition:opacity .3s}.swal-overlay:before{content:" ";display:inline-block;vertical-align:middle;height:100%}.swal-overlay--show-modal{opacity:1;pointer-events:auto}.swal-overlay--show-modal .swal-modal{opacity:1;pointer-events:auto;box-sizing:border-box;-webkit-animation:showSweetAlert .3s;animation:showSweetAlert .3s;will-change:transform}.swal-modal{width:478px;opacity:0;pointer-events:none;background-color:#fff;text-align:center;border-radius:5px;position:static;margin:20px auto;display:inline-block;vertical-align:middle;-webkit-transform:scale(1);transform:scale(1);-webkit-transform-origin:50% 50%;transform-origin:50% 50%;z-index:10001;transition:opacity .2s,-webkit-transform .3s;transition:transform .3s,opacity .2s;transition:transform .3s,opacity .2s,-webkit-transform .3s}@media (max-width:500px){.swal-modal{width:calc(100% - 20px)}}@-webkit-keyframes showSweetAlert{0%{-webkit-transform:scale(1);transform:scale(1)}1%{-webkit-transform:scale(.5);transform:scale(.5)}45%{-webkit-transform:scale(1.05);transform:scale(1.05)}80%{-webkit-transform:scale(.95);transform:scale(.95)}to{-webkit-transform:scale(1);transform:scale(1)}}@keyframes showSweetAlert{0%{-webkit-transform:scale(1);transform:scale(1)}1%{-webkit-transform:scale(.5);transform:scale(.5)}45%{-webkit-transform:scale(1.05);transform:scale(1.05)}80%{-webkit-transform:scale(.95);transform:scale(.95)}to{-webkit-transform:scale(1);transform:scale(1)}}</style>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport">
<link rel="icon" href="assets/img/icon.ico" type="image/x-icon">

<!-- Fonts and icons -->
<script src="assets/js/plugin/webfont/webfont.min.js"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" media="all"><link rel="stylesheet" href="assets/css/fonts.min.css" media="all"><script>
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
    <title>Dashboard - E-Certificate Management System</title>
    <style>
      .hidden{display:none!important}
      label.btn.active{color:white!important;background-color:#337BB6}
      .form-check>.btn-group{width:100%}
      .badge.badge-resolved{background-color:#22c55e}
      .badge.badge-pending{background-color:#525252}
      .badge.badge-rejected{background-color:#ef4444}
      .list-group .list-group-item{border-width:1px}
      .request-list>.request-list__item{justify-content:space-between;align-items:center}
      .request-list>.request-list__item>div>p{margin-bottom:0}
      .request-list>.request-list__item>div>.subtitle{font-size:10px;opacity:.5}
      .card-certificate-requests>.card-header>.card-title{display:flex;justify-content:space-between;align-items:center}
      .card-certificate-requests__summary{font-size:10px}
    </style>
  <style type="text/css">/* Chart.js */
@-webkit-keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}@keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}.chartjs-render-monitor{-webkit-animation:chartjs-render-animation 0.001s;animation:chartjs-render-animation 0.001s;}</style><style type="text/css">.jqstooltip { position: absolute;left: 0px;top: 0px;visibility: hidden;background: rgb(0, 0, 0) transparent;background-color: rgba(0,0,0,0.6);filter:progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000);-ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000)";color: white;font: 10px arial, san serif;text-align: left;white-space: nowrap;padding: 5px;border: 1px solid white;z-index: 10000;}.jqsfield { color: white;font: 10px arial, san serif;text-align: left;}</style></head>
  <body>
    <div id="loading-container" class="preloader" style="display: none;">
    <div id="loading-screen">
        <div class="loader loader-lg"></div>
    </div>
</div>    <div class="wrapper">
      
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
        <button class="topbar-toggler more toggled">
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
</div>      <div class="sidebar sidebar-style-2">
  <div class="scroll-wrapper sidebar-wrapper scrollbar scrollbar-inner" style="position: relative;"><div class="sidebar-wrapper scrollbar scrollbar-inner scroll-content" style="height: 644px; margin-bottom: 0px; margin-right: 0px; max-height: none;">
    <div class="sidebar-content">
      <div class="user">
        <div class="avatar-sm float-left mr-2">
                    <img src="assets/img/person.png" alt="..." class="avatar-img rounded-circle">
          
        </div>
        <div class="info">
          <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
            <span>
              <?= htmlspecialchars(($user['fname'] ?? 'User'), ENT_QUOTES, 'UTF-8') ?>
               <span class="user-level">
                   User
                </span>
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
            active          ">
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
          <a href="model/certificate-requests.php">
            <i class="fas fa-user-tie"></i>
            <p>Certificate Requests</p>
          </a>
        </li>

        
        
        
        
        
        
        
        <li class="
            nav-item
                      ">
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
  </div><div class="scroll-element scroll-x"><div class="scroll-element_outer"><div class="scroll-element_size"></div><div class="scroll-element_track"></div><div class="scroll-bar ui-draggable ui-draggable-handle" style="width: 100px;"></div></div></div><div class="scroll-element scroll-y"><div class="scroll-element_outer"><div class="scroll-element_size"></div><div class="scroll-element_track"></div><div class="scroll-bar ui-draggable ui-draggable-handle" style="height: 100px;"></div></div></div></div>
</div>

<!-- Modal -->
<div class="modal fade" id="edit_profile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Create System User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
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
      <div class="main-panel">
        <div class="content">
          <div class="panel-header bg-primary-gradient">
            <div class="page-inner">
              <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div><h2 class="text-white fw-bold">Dashboard</h2></div>
              </div>
            </div>
          </div>
          <div class="page-inner mt--2">

            
                        <div class="row">
              <div class="col-md-12">
                
<div class="fadeIn card">
  <div class="login-form card-body">

    
    <form method="POST" action="model/residents.php" autocomplete="off" enctype="multipart/form-data">
      <div class="row g-5">
        <div class="col-md-4">
          <div style="height: 250;" class="text-center" id="my_camera">
            <img src="assets/img/person.png" alt="..." class="img " width="250" height="250" style="max-height: 250; object-fit: cover;">
          </div>

          <div class="form-group d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-danger btn-sm mr-2" id="open_cam">
              Open Camera
            </button>
            <button type="button" class="btn btn-secondary btn-sm ml-2" onclick="save_photo()">
              Capture
            </button>
          </div>

          <div id="profileImage">
            <input type="hidden" name="profileimg">
          </div>

          <div class="form-group">
            <input type="file" class="form-control" name="img" accept="image/*">
          </div>

          <div class="form-group">
            <label>National ID No.</label>
             <input type="text" class="form-control" name="national_id"
                  value="<?= htmlspecialchars($user['national_id'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
          </div>

          <div class="form-group">
            <label>Citizenship</label>
            <input type="text" class="form-control" name="citizenship"
                  value="<?= htmlspecialchars($user['citizenship'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
          </div>

          <div class="form-group">
            <label>Address</label>
            <textarea class="form-control" name="address" required="" placeholder="Enter Address"><?= htmlspecialchars($user['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>            Baguio City          </textarea>
          </div>
        </div>

        <div class="col-md-8">
          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>First name</label>
                <input class="form-control" name="fname" value="<?= htmlspecialchars($user['fname'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Middle name</label>
                <input class="form-control" name="mname" value="<?= htmlspecialchars($user['mname'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Last name</label>
                <input class="form-control" name="lname" value="<?= htmlspecialchars($user['lname'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
            </div>
          </div>

          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Alias</label>
                <input class="form-control" name="alias"
                  value="<?= htmlspecialchars($user['alias'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Place of Birth</label>
                <input class="form-control" name="birthplace"
                    value="<?= htmlspecialchars($user['birthplace'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Birthdate</label>
                <input type="date" class="form-control" name="birthdate"
                        value="<?= htmlspecialchars($user['birthdate'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required="">
              </div>
            </div>
          </div>

          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Age</label>
                <input type="number" class="form-control" name="age"
                    value="<?= (int)($user['age'] ?? 0) ?>" required="">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Civil Status</label>

                 <select class="form-control" name="civil_status" required>
                    <option disabled <?= empty($user['civil_status']) ? 'selected' : '' ?>>Select Civil Status</option>
                    <option value="Single"  <?= (($user['civil_status'] ?? '') === 'Single') ? 'selected' : '' ?>>Single</option>
                    <option value="Married" <?= (($user['civil_status'] ?? '') === 'Married') ? 'selected' : '' ?>>Married</option>
                    <option value="Widow"   <?= (($user['civil_status'] ?? '') === 'Widow') ? 'selected' : '' ?>>Widow</option>
                  </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Gender</label>
                <select class="form-control" name="gender" required>
                    <option disabled <?= empty($user['gender']) ? 'selected' : '' ?>>Select Gender</option>
                    <option value="Male"   <?= (($user['gender'] ?? '') === 'Male') ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= (($user['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
                </select>             
              </div>
            </div>
          </div>

          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Purok</label>
                <select class="form-control" name="purok_id" required>
                  <option disabled <?= empty($user['purok_id']) ? 'selected' : '' ?>>Select Purok Name</option>
                  <?php for ($i=1; $i<=8; $i++): ?>
                  <option value="<?= $i ?>" <?= ((int)($user['purok_id'] ?? 0) === $i) ? 'selected' : '' ?>>
                    Purok <?= $i ?>
                  </option>
                    <?php endfor; ?>
                </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Voters Status</label>
                 <select class="form-control vstatus" name="voter_status" required>
                    <option disabled <?= empty($user['voter_status']) ? 'selected' : '' ?>>Select Voters Status</option>
                    <option value="Yes" <?= (($user['voter_status'] ?? '') === 'Yes') ? 'selected' : '' ?>>Yes</option>
                    <option value="No"  <?= (($user['voter_status'] ?? '') === 'No') ? 'selected' : '' ?>>No</option>
                  </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Identified As</label>
                <select class="form-control indetity" name="identified_as" value="Negative">
                  <option value="Positive">Positive</option>
                  <option value="Negative">Negative</option>
                  <option value="Unidentified" selected="">Unidentified</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Email Address</label>
                <input type="email" class="form-control" name="email"
                    value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Contact Number</label>
                <input class="form-control" name="number"
                    value="<?= htmlspecialchars($user['number'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                <label>Occupation</label>
                  <input class="form-control" name="occupation"
                    value="<?= htmlspecialchars($user['occupation'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
            </div>
          </div>

          <div class="row g-0">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Are you a 4Ps Beneficiary?</label>

                <div class="form-check">
                  <div class="btn-group btn-group-justified" data-toggle="buttons">
                    <label class="btn <?= (($user['is_4ps'] ?? 0) == 1) ? 'active' : '' ?>">
                      <input type="radio" name="is_4ps" class="hidden" value="1" <?= (($user['is_4ps'] ?? 0) == 1) ? 'checked' : '' ?>> Yes
                    </label>

                    <label class="btn <?= (($user['is_4ps'] ?? 0) == 0) ? 'active' : '' ?>">
                      <input type="radio" name="is_4ps" class="hidden" value="0" <?= (($user['is_4ps'] ?? 0) == 0) ? 'checked' : '' ?>> No
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Are you a PWD?</label>

                <div class="form-check">
                  <div class="btn-group" data-toggle="buttons">
                    <label class="btn <?= (($user['is_pwd'] ?? 0) == 1) ? 'active' : '' ?>">
                      <input type="radio" name="is_pwd" class="hidden" value="1" <?= (($user['is_pwd'] ?? 0) == 1) ? 'checked' : '' ?>> Yes
                    </label>

                    <label class="btn <?= (($user['is_pwd'] ?? 0) == 0) ? 'active' : '' ?>">
                      <input type="radio" name="is_pwd" class="hidden" value="0" <?= (($user['is_pwd'] ?? 0) == 0) ? 'checked' : '' ?>> No
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group">
                <label>Is senior?</label>

                <div class="form-check">
                  <input class="form-control" readonly="" placeholder="Is senior" name="is_senior" value="No">
                </div>
              </div>
            </div>
          </div>

          <div class="row g-0">
            <div class="col-12">
              <div class="form-group">
                <label>Username</label>
                  <input class="form-control" name="username" value="<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
            </div>

            <div class="col-6">
              <div class="form-group">
                <label>Password</label>

                <input id="password" name="password" type="password" class="form-control" placeholder="Password">
                <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password">
                </span>
              </div>
            </div>

            <div class="col-6">
              <div class="form-group">
                <label>Password Confirmation</label>

                <input id="password_confirm" name="password_confirm" type="password" class="form-control" placeholder="Password Confirmation">
                <span toggle="#password_confirm" class="fa fa-fw fa-eye field-icon toggle-password">
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="form-action mb-3 d-flex justify-content-end gap-3">
          <input type="hidden" name="update-resident" value="1">

            <input type="hidden" name="resident_id" value="<?= (int)$resident_id ?>">

        
            <button type="submit" class="btn btn-success btn-block text-white fw-bold">
                Update
            </button>
      </div>
    </form>
  </div>
</div>              

             <div class="col-md-6">
  <div class="card card-certificate-requests">
    <div class="card-header">
      <div class="card-title">
        Requests
        <div class="card-certificate-requests__summary">
          THIS MONTH: <br>
          <b>0</b>
        </div>
      </div>
    </div>

    <div class="card-body" style="max-height: 500px; overflow-y: auto">
      <ul class="list-group request-list">
      </ul>
    </div>
  </div>
</div>

<div class="col-md-6">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Announcements</div>
    </div>

    <div class="card-body" style="max-height: 500px; overflow-y: auto">
      <ul class="list-group request-list">

        <li class="list-group-item request-list__item">
          <div class="text-truncate">
            <p>Free Dog Vaccination</p>
            <small class="subtitle">district 1</small>
          </div>
        </li>

        <li class="list-group-item request-list__item">
          <div class="text-truncate">
            <p>123</p>
            <small class="subtitle">123</small>
          </div>
        </li>

        <li class="list-group-item request-list__item">
          <div class="text-truncate">
            <p>What is an e-Certificate System?</p>
            <small class="subtitle">
              An e-Certificate System is an online platform that allows residents to request, track, and download official certificates...
            </small>
          </div>
        </li>

        <li class="list-group-item request-list__item">
          <div class="text-truncate">
            <p>About the Certificates</p>
            <small class="subtitle">
              Residents are informed that certificate requests submitted from [date] to [date] may experience delays...
            </small>
          </div>
        </li>

      </ul>
    </div>
  </div>
</div>
            
            
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-head-row">
                      <div class="card-title fw-bold">Palma-Urbano Mission Statement</div>
                    </div>
                  </div>
                  <div class="card-body">
                    <p>
                      .                    </p>
                    <div class="text-center">
                      <img class="img-fluid" src="assets/uploads/logo.png">
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <footer class="footer">
  <div class="container-fluid">
    <div class="copyright ml-auto">
      2026 © E-Certificate Management System "Palma-Urbano, Baguio City, Benguet" 2026-2027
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
        <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/edit_brgy_info.php" enctype="multipart/form-data">
          <input type="hidden" name="size" value="1000000">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Province Name</label>
                <input type="text" class="form-control" placeholder="Enter Province Name" name="province" required="" value="Provin of Isabela">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Town Name</label>
                <input type="text" class="form-control" placeholder="Enter Town Name" name="town" required="" value="Municipality of Echague">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Barangay Name</label>
                <input type="text" class="form-control" placeholder="Enter Barangay Name" name="brgy" required="" value="BARANGAY AROMIN">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Contact Number</label>
                <input type="text" class="form-control" placeholder="Enter Contact Number" name="number" required="" value="111-111-111">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Dashboard Text</label>
            <textarea class="form-control" name="db_msg" required="">.</textarea>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Municipality/City Logo</label><br>
                <img src="assets/uploads/28092025111916echague.png" class="img-fluid" width="120">
                <input type="file" class="form-control" name="city_logo" accept="image/*">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Barangay Logo</label><br>
                <img src="assets/uploads/05102025093533dada-removebg-preview.png" class="img-fluid" width="120">
                <input type="file" class="form-control" name="brgy_logo" accept="image/*">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Dashboard Image</label><br>
            <img src="assets/uploads/28092025111926echague.png" class="img-fluid">
            <input type="file" class="form-control" name="db_img" accept="image/*">
          </div>
          <small class="form-text text-muted">Note: pls upload only image and not more than 20MB.</small>
      </form></div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Update</button>
      </div>
      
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
        <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body" style="background-image:url('assets/img/db.jpg'); background-size:cover;">
        <form method="POST" action="model/save_support.php">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Enter Name" name="name" required="">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <input type="email" class="form-control" placeholder="Enter Email Address" name="email" required="">
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Contact Number(optional)" name="number">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Subject" name="subject" required="">
          </div>
          <div class="form-group">
            <textarea type="text" class="form-control" placeholder="Enter Message" name="message" required=""></textarea>
          </div>
      </form></div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Send</button>
      </div>
      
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
        <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body" style="background-image:url('assets/img/db.jpg'); background-size:cover;">
        <form method="POST" action="model/save_requestdoc.php">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Enter Name" name="name" required="">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <input type="email" class="form-control" placeholder="Enter Email Address" name="email" required="">
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Contact Number(optional)" name="number">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Requested Document" name="subject" required="">
          </div>
          <div class="form-group">
            <textarea type="text" class="form-control" placeholder="Enter Purpose" name="message" required=""></textarea>
          </div>
      </form></div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-primary">Request</button>
      </div>
      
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
        <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/change_password.php">
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" placeholder="Enter Name" readonly="" name="username" value="Jonav" required="">
          </div>
          <div class="form-group form-floating-label">
            <label>Current Password</label>
            <input type="password" id="cur_pass" class="form-control" placeholder="Enter Current Password" name="cur_pass" required="">
            <span toggle="#cur_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
          <div class="form-group form-floating-label">
            <label>New Password</label>
            <input type="password" id="new_pass" class="form-control" placeholder="Enter New Password" name="new_pass" required="">
            <span toggle="#new_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
          <div class="form-group form-floating-label">
            <label>Confirm Password</label>
            <input type="password" id="con_pass" class="form-control" placeholder="Confirm Password" name="con_pass" required="">
            <span toggle="#con_pass" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          </div>
      </form></div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Change</button>
      </div>
      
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
        <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="model/restore.php" enctype="multipart/form-data">
          <input type="hidden" name="size" value="1000000">
          <div class="form-group form-floating-label">
            <label>Upload Sql file</label>
            <input type="file" class="form-control" accept=".sql" name="backup_file" required="">
          </div>
      </form></div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Restore</button>
      </div>
      
    </div>
  </div>
</div>      </div>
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
</script>  

<div style="left: -1000px; overflow: scroll; position: absolute; top: -1000px; border: none; box-sizing: content-box; height: 200px; margin: 0px; padding: 0px; width: 200px;"><div style="border: none; box-sizing: content-box; height: 200px; margin: 0px; padding: 0px; width: 200px;"></div></div></body></html>
