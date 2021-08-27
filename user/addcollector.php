<?php
require_once('../config.php');
if(!isset($_SESSION['auth']['id']))
    {
      echo '<script type="text/javascript">
        window.location = "index"
        </script>';
    exit;
    }
    
$thisPage="addcollector";

?>
<?php
   require_once('../config.php');
   
  
   $flag = 0;
   
   if(isset($_POST['submit']))
   {
       $errors = array();
       $errors = validate_admin();
       if(!count($errors))
       {
           if($_POST)
           {
               $name=$_POST['name'];
               $email=$_POST['email'];
               $mobile = $_POST['mobile'];
               $password=$_POST['password'];
               
               $duplicate=mysqli_query($conn,"SELECT email FROM collector WHERE email='$email'");
               if (mysqli_num_rows($duplicate)>0)
               {
                   $_SESSION['type'] = "danger";
                   $_SESSION['msg'] = "<strong>Error!</strong> Email already in use";
                   
               }
               else{
                  $sql = "INSERT INTO collector (name,email,mobile,password,created)
                   VALUES ('".$name."', '".$email."',".$mobile.",'".md5($password)."',NOW())";
                  
                     if ($conn->query($sql) === TRUE) 
                   {
                       $_SESSION['type'] = "success";
                       $_SESSION['msg'] = "<strong>Success!</strong> Member added successfully .";
                   } 
                   else 
                   {
                       $_SESSION['type'] = "danger";
                       $_SESSION['msg'] = "<strong>Error!</strong> Member not added."; 
                   }
               }
           }
       }
   }
   
   $thisPage = "collector";
  
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <title>User| Add Collector</title>
      <?php include ("include/head.php"); ?>
      <style>
         .field-icon {
         float: right;
         margin-left: -25px;
         margin-top: -25px;
         position: relative;
         z-index: 2;
         }
      </style>
      <script>
         $(".toggle-password").click(function() {
         
         $(this).toggleClass("fa-eye fa-eye-slash");
         var input = $($(this).attr("toggle"));
         if (input.attr("type") == "password") {
         input.attr("type", "text");
         } else {
         input.attr("type", "password");
         }
         });
      </script>
   </head>
   <body>
      <section id="container" class="">
         <?php include ("include/navbar.php"); ?>
         <?php include ("include/sidebar.php"); ?>
         <section id="main-content">
            <section class="wrapper">
               <div class="row">
                  <div class="col-lg-12">
                     <h3 class="page-header"><i class="fa fa-user"></i> Add Collector</h3>
                     <ol class="breadcrumb">
                        <li><i class="fa fa-home"></i><a href="dashboard.php">Home</a></li>
                        <li><i class="fa fa-user"></i>Add Collector</li>
                     </ol>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                     <section class="panel">
                        <header class="panel-heading">
                           Enter Collector Details
                        </header>
                        <div class="panel-body">
                           <div class="form">
                              <?php if (isset($_SESSION['msg'])) { ?>
                              <div class="flash alert alert-<?php echo $_SESSION['type']; ?>" role="alert">
                                 <?php echo $_SESSION['msg'];
                                    unset($_SESSION['msg']);
                                    ?>
                              </div>
                              <?php } ?>
                              <form class="form-validate form-horizontal" method="POST" action="" enctype="multipart/form-data" >
                                 <div class="form-group ">
                                    <label for="cname" class="control-label col-lg-2">Full Name <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control" name="name" minlength="5" type="text" required="">
                                    </div>
                                    <?php if (isset($errors['name'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['name']; ?>
                                 </div>
                                 <?php } ?>
                                 </div>
                                 
                                 <div class="form-group ">
                                    <label for="cemail" class="control-label col-lg-2">E-Mail <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control " type="email" name="email" required="">
                                    </div>
                                 </div>
                                 <?php if (isset($errors['email'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['email']; ?>
                                 </div>
                                 <?php } ?>
                                 <div class="form-group ">
                                    <label for="curl" class="control-label col-lg-2">Mobile</label>
                                    <div class="col-lg-10">
                                       <input class="form-control " id="curl" minlength="10" maxlength="10" type="number" name="mobile">
                                    </div>
                                 </div>
                                 <?php if (isset($errors['mobile'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['mobile']; ?>
                                 </div>
                                 <?php } ?>
                                 <div class="form-group ">
                                    <label for="cname" class="control-label col-lg-2">Password<span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input id="password-field" type="password" class="form-control" name="password" value="secret">
                                       <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                    </div>
                                 </div>
                                 <?php if (isset($errors['password'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['password']; ?>
                                 </div>
                                 <?php } ?>
                                 <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                       <button class="btn btn-primary" name="submit" type="submit">Save</button>
                                       <button class="btn btn-default" name="clear" type="clear">Clear</button>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </section>
                  </div>
               </div>
            </section>
            <?php include ("include/footer.php"); ?>
         </section>
      </section>
      <script>
         $(document).ready(function() {
           $('.flash').delay(3000).fadeOut();
         });
      </script>
      <?php include ("include/script.php"); ?>
   </body>
</html>

