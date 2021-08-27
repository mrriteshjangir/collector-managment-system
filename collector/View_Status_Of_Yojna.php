<?php
    require_once('../config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>View Status</title>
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
            <h3 class="page-header"><i class="fa fa-eye" aria-hidden="true"></i>View Status</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="dashboard.php">Home</a></li>
              <li><i class="fa fa-eye" aria-hidden="true"></i>View Status</li>
            </ol>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Advanced Table
              </header>
               
              <table class="table table-striped table-advance table-hover">
                <tbody>
                    <tr>
                      <th></i>Sr. No.</th>
                     <th><i class="icon_profile"></i> Yojna Name</th>
                    
                    <th><i class="fa fa-info" aria-hidden="true"></i>
                                                                    Area</th>
                    <th><i class="fa fa-calendar" aria-hidden="true"></i>Ending Date</th>
                  </tr>
                  
                     <?php
            $sql = "SELECT * FROM status DSCE";
            $result = $conn->query($sql);

                   if ($result->num_rows > 0) 
            {
                // output data of each row
                while($row = $result->fetch_assoc())
                {
                   
        
                  echo"<tr>
                       <td>".$row['id']."</td>
                    <td>".$row['y_name']."</td>
                   
                    <td>".$row['area']."</td>
                    <td>".$row['e_date']."</td>
                   
                  
                  </tr>
                  
                   </tr>";
                }
            } 
                    ?>

                </tbody>
              </table>
            </section>
          </div>
        </div>
      </section>
      <?php include "include/footer.php";?>
    </section>
  </section>
  <?php include "include/script.php";?>
</body>

</html>
