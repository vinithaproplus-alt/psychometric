<?php
error_reporting(0);
date_default_timezone_set("Australia/Melbourne");
include("includes/db.php");
session_start();
if($_SESSION['uid']=="") {
header('Location:index');
}
    $cms_sql="SELECT * FROM cms";
    $cms_query=mysqli_query($con,$cms_sql);
    $cms_rs=mysqli_fetch_array($cms_query);

    $total_user_sql="SELECT * FROM registration WHERE status='1' ";
    $total_user_query=mysqli_query($con,$total_user_sql);
    $total_user_rows=mysqli_num_rows($total_user_query);

$site_serverName = $_SERVER['SERVER_NAME'];
$site_serverPort = $_SERVER['SERVER_PORT'];
$site_url = dirname('https://' . $site_serverName . ':' . $site_serverPort . $_SERVER['REQUEST_URI']);


    function explode_fun($date)  
  {
    return explode('-',$date);
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />

  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>Prosper Theories - Steadfast Learning and Development Platform</title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <link rel="icon" href="https://prospertheories.com/wp-content/uploads/2021/11/cropped-site-icon-2.png" sizes="32x32" />
<link rel="icon" href="https://prospertheories.com/wp-content/uploads/2021/11/cropped-site-icon-2.png" sizes="192x192" />
<link rel="apple-touch-icon-precomposed" href="https://prospertheories.com/wp-content/uploads/2021/11/cropped-site-icon-2.png" />
<meta name="msapplication-TileImage" content="https://prospertheories.com/wp-content/uploads/2021/11/cropped-site-icon-2.png" />
  <link href="css/css.css" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/paper-dashboard.min.css?v=2.1.1" rel="stylesheet" />
  <link href="css/demo.css" rel="stylesheet" />

<style>.btn, .navbar .navbar-nav>a.btn
{ font-size:12px!important; } </style>
</head>

<body class="">
  

  <div class="wrapper ">
    <div class="sidebar" data-color="default" data-active-color="danger">
      <div class="logo">

        <a href="#" class="simple-text logo-normal">
         <img src="images/logo.png">
        </a>
      </div>
      <div class="sidebar-wrapper">
        
        <ul class="nav">
          <li <?php if($_SERVER['REQUEST_URI']=="/onlinetest/dashboard") { ?> class="active" <?php } ?> >
            <a href="dashboard">
             <i class="fa fa-dashboard"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li <?php if($_SERVER['REQUEST_URI']=="/onlinetest/available_test") { ?> class="active" <?php } ?> <?php if($_SERVER['REQUEST_URI']!="/onlinetest/available_test" && $_SERVER['REQUEST_URI']!="/onlinetest/dashboard") { ?> class="active" <?php } ?>>
            <a href="available_test">
              <i class="fa fa-dashboard"></i>
              <p>Available Test</p>
            </a>
          </li>
          
          
        </ul>
      </div>
    </div>
    
 <div class="main-panel">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <div class="navbar-minimize">
              <button id="minimizeSidebar" class="btn btn-icon btn-round">
               
                <i class="fa fa-angle-left" aria-hidden="true"></i>
              </button>
            </div>
            <div class="navbar-toggle">
              <button type="button" class="navbar-toggler">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </button>
            </div>
            <a class="navbar-brand" href="javascript:;">
                <?php if($_SERVER['REQUEST_URI']=="/onlinetest/dashboard") { echo "DASHBOARD"; } ?>
                <?php if($_SERVER['REQUEST_URI']=="/onlinetest/available_test") { echo "AVAILABLE TEST"; } ?>
                 <?php if($_SERVER['REQUEST_URI']!="/onlinetest/available_test" && $_SERVER['REQUEST_URI']!="/onlinetest/dashboard") { echo "PRICE SUMMARY"; } ?>
                </a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end" id="navigation">
            
            <ul class="navbar-nav">
              
              <li class="nav-item btn-rotate dropdown">
                <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 <?php echo $_SESSION['login']; ?>
                  
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                  <a class="dropdown-item" href="signup">Profile</a>
                  <a class="dropdown-item" href="logout">Logout</a>
                </div>
              </li>
              
            </ul>
          </div>
        </div>
      </nav>
      <!-- End Navbar -->
	
   