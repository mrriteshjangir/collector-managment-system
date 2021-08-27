<?php
require_once('../config.php');
if(!isset($_SESSION['auth']['id']))
    {
      echo '<script type="text/javascript">
        window.location = "index"
        </script>';
    exit;
    }
    
$thisPage="viewcollector";

?>
<?php
    require_once('../config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>User| View Collector</title>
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
            <h3 class="page-header"><i class="fa fa-laptop"></i> View Collector</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="dashboard.php">Home</a></li>
              <li><i class="fa fa-laptop"></i>View Collector</li>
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
                    <th><i class="icon_profile"></i> Full Name</th>
                    <th><i class="icon_calendar"></i> Date and Time</th>
                    <th><i class="icon_mail_alt"></i> Email</th>
                   
                    <th><i class="icon_mobile"></i> Mobile</th>
                    <th><i class="icon_cogs"></i> Action</th>
                  </tr>
                   <?php
            $sql = "SELECT * FROM collector DSCE";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) 
            {
                // output data of each row
                while($row = $result->fetch_assoc())
                {
                   
                    
                  echo"<tr>
                    <td>".$row['name']."</td>
                    <td>".$row['created']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['mobile']."</td>
                    
                    <td>
                      <div class='btn-group'>
                        <a class='btn btn-primary' href='#'><i class='icon_plus_alt2'></i></a>
                        <a class='btn btn-success' href='#'><i class='icon_check_alt2'></i></a>
                        <a class='btn btn-danger' href='#'><i class='icon_close_alt2'></i></a>
                      </div>
                    </td>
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
