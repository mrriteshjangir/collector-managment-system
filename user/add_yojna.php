<?php
require_once('../config.php');
if(!isset($_SESSION['auth']['id']))
    {
      echo '<script type="text/javascript">
        window.location = "index"
        </script>';
    exit;
    }
    
$thisPage="add_yojna";

?>
<?php

    require_once('../config.php');
   
    $target_dir="image/";
  
   
    if(isset($_POST['submit']))
    {
      $y_name=$_POST['y_name'];
      
      //Imgae code
      $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
      move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
      //close imag code
      
      $r_fund = $_POST['r_fund'];
      $r_date=$_POST['r_date'];
      $description=$_POST['description'];
      
    
      $duplicate=mysqli_query($conn,"SELECT y_name FROM yojna WHERE y_name='$y_name'");
      if (mysqli_num_rows($duplicate)>0)
      {
          $_SESSION['type'] = "danger";
          $_SESSION['msg'] = "<strong>Error!</strong> Yojna name already present";
           
      }
      else
      {
          $sql = "INSERT INTO yojna (y_name,y_logo,r_fund,r_date,description,created)
          VALUES ('".$y_name."','".$target_file."',".$r_fund.",'".$r_date."','".$description."',now())";
          
             if ($conn->query($sql) === TRUE) 
          {
              $_SESSION['type'] = "success";
              $_SESSION['msg'] = "<strong>Success!</strong> Yojna added successfully .";
          } 
          else 
          {
               $_SESSION['type'] = "danger";
              $_SESSION['msg'] = "<strong>Error!</strong> Yojna Not added.";
          }
      }
          
  }
   
  $thisPage = "yojna";
    
   ?>
 


<!DOCTYPE html>
<html lang="en">

<head>
  <title>Add Yojna</title>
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
            <h3 class="page-header"><i class="fa fa-user"></i>Add Yojna</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="dashbord.php">Home</a></li>
              <li><i class="fa fa-user"></i>add yojna</li>
            </ol>
          </div>
        </div>
      <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Enter Yojna Details
              </header>
              <div class="panel-body">
                <div class="form">
                     <?php if (isset($_SESSION['msg'])) { ?>
                        <div class="text-center alert alert-<?php echo $_SESSION['type']; ?>" role="alert"  and data-dismiss="alert" >
                            <?php echo $_SESSION['msg'];
                                unset($_SESSION['msg']);
                            ?>
                        </div>
                    <?php } ?>
                  <form class="form-validate form-horizontal" method="POST" action="">
                    <div class="form-group ">
                      <label for="yname" class="control-label col-lg-2">Yojna Name <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control"  name="y_name" type="text" required>
                      </div>
                       
                    </div>
                    
                     <div class="form-group ">
                      <label  class="control-label col-lg-2">Yojna Logo<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="file" name="fileToUpload" id="fileToUpload" required>
                      </div>
                      
                    </div>
                   
                    
                     <div class="form-group ">
                      <label for="rfund" class="control-label col-lg-2">Recieved Fund<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control" name="r_fund" type="number" required>
                      </div>
                      
                    </div>
                   
                   <div class="form-group ">
                      <label for="rdate" class="control-label col-lg-2">Recieved Date <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control" type="date" name="r_date" required>
                      </div>
                      
                       </div>
                      
                       
                     <div class="form-group ">
                      <label class="control-label col-lg-2">Description <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <textarea class="form-control" name="description"  rows="7" type="text" required></textarea>
                      </div>
                      
                       </div>
                    
                  
                     <div class="form-group">
                      <div class="col-lg-offset-2 col-lg-10">
                        <button class="btn btn-primary" type="submit" name="submit">Save</button>
                        <button class="btn btn-default" type="reset" name="reset">Reset</button>
                      </div>
                    </div>
                   
                  </form>
                </div>

              </div>
            </section>
          </div>
        </div>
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
