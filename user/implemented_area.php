<?php


require_once('../config.php');
if(!isset($_SESSION['auth']['id']))
    {
      echo '<script type="text/javascript">
        window.location = "index"
        </script>';
    exit;
    }
    
$thisPage="implemented_area";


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
       $description=$_POST['description'];
       
        $city=$_POST['city'];
         $area1=$_POST['area1'];
      
      $d_fund = $_POST['d_fund'];
       $s_date = $_POST['s_date'];
        $e_date = $_POST['e_date'];
     
      
      
     
      
       
      
    
      
      $duplicate=mysqli_query($conn,"SELECT y_name FROM area WHERE y_name='$y_name'");
      if (mysqli_num_rows($duplicate)>0)
      {
          $_SESSION['type'] = "danger";
          $_SESSION['msg'] = "<strong>Error!</strong> Yojna name already present";
           
      }
      else
      {
          $sql = "INSERT INTO area (y_name,y_logo,description,city,area1,d_fund,s_date,e_date,created)
          VALUES ('".$y_name."','".$target_file."','".$description."','".$city."','".$area1."',".$d_fund.",'".$s_date."','".$e_date."',now())";
          
             if ($conn->query($sql) === TRUE) 
          {
              $_SESSION['type'] = "success";
              $_SESSION['msg'] = "<strong>Success!</strong> Yojna implemented successfully .";
          } 
          else 
          {
               $_SESSION['type'] = "danger";
              $_SESSION['msg'] = "<strong>Error!</strong> Yojna Not implemented.";
          }
      }
          
  }
   
  $thisPage = "area";
    
   ?>
 

          
  
   



<!DOCTYPE html>
<html lang="en">

<head>
  <title>implmented Area</title>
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
            <h3 class="page-header"><i class="fa fa-user"></i>Implmented Area </h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="dashbord.php">Home</a></li>
              <li><i class="fa fa-user"></i>implmented area</li>
            </ol>
          </div>
        </div>
      <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                implmented Area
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
                
                  <form class="form-validate form-horizontal" id="feedback_form" method="POST" action="" novalidate="novalidate">
                      <div class="form-group ">
                          <label for="dfund" class="control-label col-lg-2">Yojna Name <span class="required">*</span></label>
                      <div class="col-lg-10">
                         
                     <select class="form-control m-bot15" name="y_name" type="text" required>
                         
                                              <option>Pradhan Mantri Suraksha Bima Yojna</option>
                                              <option>Gramin Digital Saksharta Yojna</option>
                                              <option>Pradhan Mantri Jan-Dhan Yojna</option>
                                             
                                              
                                          </select>
                                          </div>
                                          
                                           <?php if (isset($errors['y_name'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['y_name']; ?>
                                 </div>
                                 <?php } ?>
                                          
                                          </div>
                                          
                                          <div class="form-group ">
                      <label  class="control-label col-lg-2">Yojna Logo<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="file" name="fileToUpload" id="fileToUpload" required>
                      </div>
                      
                    </div>
                    
                     <div class="form-group ">
                      <label class="control-label col-lg-2">Description <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <textarea class="form-control" name="description"  rows="7" type="text" required></textarea>
                      </div>
                      
                       </div>
                       
                         <div class="form-group ">
                      <label for="city" class="control-label col-lg-2">City<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control"  name="city" type="text" required>
                      </div>
                                          
                         </div>   
                       
                       
                        <div class="form-group ">
                      <label for="area" class="control-label col-lg-2">Area<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control"  name="area1" type="text" required>
                      </div>
                                          
                         </div>                 
                    <div class="form-group ">
                      <label for="dfund" class="control-label col-lg-2">Delivered Fund <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input class="form-control" id="dfund" name="d_fund" minlength="5" type="number" required="">
                      </div>
                       <?php if (isset($errors['d_fund'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['d_fund']; ?>
                                 </div>
                                 <?php } ?>
                      </div>
                      
                     
            
                      
                       
                       <div class="form-group ">
                      <label for="sdate" class="control-label col-lg-2">Stating Date <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="date" id="Stating Date" name="s_date" minlength="8" 
                        type="date" required="">
                      </div>
                       <?php if (isset($errors['s_date'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['s_date']; ?>
                                 </div>
                                 <?php } ?>
                       </div>
                       
                       <div class="form-group ">
                      <label for="edate" class="control-label col-lg-2">Ending Date <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="date" id="Ending Date" name="e_date" minlength="8" 
                        type="date" required="">
                      </div>
                       <?php if (isset($errors['s_date'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['e_date']; ?>
                                 </div>
                                 <?php } ?>
                       </div>
                       
                   
                    
                    
                      
                    
                    <div class="form-group">
                      <div class="col-lg-offset-2 col-lg-10">
                        <button name="submit" class="btn btn-primary" type="submit">Save</button>
                        <button name="reset" class="btn btn-default" type="reset">reset</button>
                      </div>
                    </div>
                  </form>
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
