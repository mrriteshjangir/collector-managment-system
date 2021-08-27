<?php
    require_once('../config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>View Yojna</title>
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
            <h3 class="page-header"><i class="fa fa-eye" aria-hidden="true"></i>View Yojna</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.php">Home</a></li>
              <li><i class="fa fa-eye" aria-hidden="true"></i>View Yojna</li>
            </ol>
          </div>
        </div>
        
     <div class="container">
        <div class="row justify-content-center">
            
        <?php
            $sql = "SELECT * FROM yojna DSCE";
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
                    
                    //end img
                    
                    echo"<div class='col-md-4'>
                <div class='card shadow' style='width: 30rem;'>
                    <div class='inner'>
                        <img class='card-img-top' src='../user/".$img."' style='width:100%'/>
                    </div>
                    <div class='card-body text-center'>
                      <h5 class='card-title'><h3><b>".$row['y_name']."</b><h3></h5>
                      <p class='card-text'>
                       <h4>".$row['description']."</p>
                      <a href='single?id=".$row['id']."' class='btn btn-success'>Learn More</a>
                    </div>
                  </div>
            </div>";
                }
            } 
        ?>
            
            
        </div>
    </div>
      
 
 
     
      
      
      
      
      
      </section>
      <?php include "include/footer.php";?>
    </section>
  </section>
  <?php include "include/script.php";?>
</body>

</html>

