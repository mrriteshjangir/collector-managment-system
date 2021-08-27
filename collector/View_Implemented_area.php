<?php
    require_once('../config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>View Implement Area</title>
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
            <h3 class="page-header"><i class="fa fa-eye" aria-hidden="true"></i>View Implement Area</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="dashboard.php">Home</a></li>
              <li><i class="fa fa-eye" aria-hidden="true"></i>View Implement Area</li>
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
                    
                
                    
                             
                    //end img
                <tr>
                     <th><i class='icon_profile'></i> Yojna Name</th>
                    <th><i class='fa fa-picture-o' aria-hidden='true'></i> Yojna logo</th>
                   
                   
                    <th><i class='fa fa-info' aria-hidden='true'></i> Description of yojna</th>
                    <th><i class='icon_pin_alt'></i> City</th>
                   <th><i class='fa-square' aria-hidden='true'></i>
                                                                    Area</th>
                     <th><i class='fas fa-dollar-sign'  aria-hidden='true'></i>DeliveredFund</th> 
                                                                                                                  
                    <th><i class='fa fa-calendar' aria-hidden='true'></i> Starting Date</th>
                    <th><i class='fa fa-calendar' aria-hidden='true'></i> Ending Date</th>
                  </tr>
               <?php
            $sql = "SELECT * FROM area DSCE";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) 
            {
                // output data of each row
                while($row = $result->fetch_assoc())
                {
                    //image
                    $img=$row["y_logo"]; 
                    if(!@getimagesize($img))
                    {
                        $img="image/yojna/default.png";         
                    }
        
                    
                  echo"<tr>
                    <td>".$row['y_name']."</td>
                    <td><img class='card-img-top' src='../user/".$img."' style='width:100%'/></td>
                   <td>".$row['description']." </td> 
                    <td>".$row['city']."</td>
                    <td>".$row['area1']."</td>
                    <td>".$row['d_fund']."</td>
                    <td>".$row['s_date']."</td>
                    <td>".$row['e_date']."</td>
          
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
