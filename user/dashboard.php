<?php

require_once('../config.php');
if(!isset($_SESSION['auth']['id']))
    {
      echo '<script type="text/javascript">
        window.location = "index"
        </script>';
    exit;
    }
    
$thisPage="dashboard";


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>User| Dashbord</title>
  <?php include "include/head.php";?>
</head>

<body>
  <section id="container" class="">
  <?php include "include/navbar.php";?>
  <?php include "include/sidebar.php";?>
  
    <section id="main-content">
      <section class="wrapper">
      <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="fa fa-laptop"></i> Dashboard</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="../index.html">Home</a></li>
              <li><i class="fa fa-laptop"></i>Dashboard</li>
            </ol>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="info-box blue-bg">
              <i class="fa fa-download"></i>
              <div class="count">6.674</div>
             <div class="title"><b>Yojnas</b></div>
            </div>
            <!--/.info-box-->
          </div>
          <!--/.col-->

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="info-box brown-bg">
             <i class="fa fa-download"></i>
              <div class="count">7.538</div>
              <div class="title"><b>Implement Yojnas</b></div>
            </div>
            <!--/.info-box-->
          </div>
          <!--/.col-->

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="info-box dark-bg">
              <i class="fa fa-download"></i>
              <div class="count">4.362</div>
              <div class="title"><b>Pending Yojnas</b></div>
            </div>
            <!--/.info-box-->
          </div>
          <!--/.col-->

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="info-box green-bg">
              <i class="fa fa-download"></i>
              <div class="count">1.426</div>
              <div class="title"><b>Stock</b></div>
            </div>
            <!--/.info-box-->
          </div>
          <!--/.col-->

        </div> 
      </section>
      <?php include "include/footer.php";?>
    </section>
  </section>
  <?php include "include/script.php";?>
</body>

</html>
