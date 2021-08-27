<?php 
   require_once('../config.php');
   
   $flag=0;
   
   $id = $_SESSION['auth']['id'];
   
   $pass=$_SESSION['auth']['password'];
   
   if(isset($_POST['submit']))
   {
       $errors = array();
       $errors = validate_change_password();
       if(!count($errors))
       {
           if($_POST)
           {
               $password=$_POST['password'];
               $conf_password=$_POST['conf_password'];
               $old_password=$_POST['old_password'];
               
               if($pass=md5($old_password))
               {
                   $sql = "UPDATE adm_registration SET password='" . md5($new_pass). "', modified=NOW() WHERE id = '" . $id . "'";
                   // die(var_dump($sql));
                   if ($conn->query($sql) === TRUE) 
                   {
                       $_SESSION['type'] = "success";
                       $_SESSION['msg'] = "<strong>Success!</strong> Password Updated Successfully .";
                   } 
                   else 
                   {
                       $_SESSION['type'] = "danger";
                       $_SESSION['msg'] = "<strong>Error!</strong> Something went wrong ."; 
                   }
               }
               else
               {
                   $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Error!</strong> Old Password is Wrong .";
               }
           }
       }
   }
   $thisPage="changepass";
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Admin| Change Password</title>
      <?php include ("include/head.php");?>
   </head>
   <body>
      <section id="container" class="">
         <?php include "include/navbar.php";?>
         <?php include "include/sidebar.php";?>
         <section id="main-content">
            <section class="wrapper">
               <div class="row">
                  <div class="col-lg-12">
                     <h3 class="page-header"><i class="fa fa-key"></i>Change Password</h3>
                     <ol class="breadcrumb">
                        <li><i class="fa fa-home"></i><a href="dashbord">Dashbord</a></li>
                        <li><i class="fa fa-key"></i>Change Password</li>
                     </ol>
                  </div>
               </div>
               <!--Start Coding Here-->
               <div class="row">
                  <div class="col-lg-12">
                     <section class="panel">
                        <header class="panel-heading">
                           Change Password
                        </header>
                        <div class="panel-body">
                           <?php if (isset($_SESSION['msg'])) { ?>
                           <div class="flash alert alert-<?php echo $_SESSION['type']; ?>" role="alert">
                              <?php echo $_SESSION['msg'];
                                 unset($_SESSION['msg']);
                                 ?>
                           </div>
                           <?php } ?>
                           <div class="form">
                               
                              <form class="form-validate form-horizontal " method="post" action="">
                                 <div class="form-group ">
                                    <label  class="control-label col-lg-2" disabled>Username</label>
                                    <div class="col-lg-10">
                                       <input class="form-control " value="<?php echo $_SESSION['auth']['name']; ?>"  name="username" type="text" />
                                    </div>
                                 </div>
                                
                                 <div class="form-group ">
                                    <label for="password" class="control-label col-lg-2">Enter New Password <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control " id="password" name="new_password" type="password" />
                                    </div>
                                 </div>
                                 <?php if (isset($errors['new_password'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['new_password']; ?>
                                 </div>
                                 <?php } ?>
                                 
                                 <div class="form-group ">
                                    <label for="password" class="control-label col-lg-2">Enter Confirm Password <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control " id="password" name="conf_password" type="password" />
                                    </div>
                                 </div>
                                 <?php if (isset($errors['conf_password'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['conf_password']; ?>
                                 </div>
                                 <?php } ?>
                                 
                                 <div class="form-group ">
                                    <label for="password" class="control-label col-lg-2">Enter  Old Password <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control " id="password" name="old_password" type="password" />
                                    </div>
                                 </div>
                                 <?php if (isset($errors['old_password'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['old_password']; ?>
                                 </div>
                                 <?php } ?>
                                 
                                 <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                       <button class="btn btn-primary" name="submit" type="submit">Update</button>
                                       <button class="btn btn-default" name="reset" type="reset">Reset</button>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </section>
                  </div>
               </div>
               <!--End Here-->
            </section>
            <?php include "include/footer.php";?>
         </section>
      </section>
      <?php include "include/script.php";?>
      <script>
         $(document).ready(function() {
           $('.flash').delay(3000).fadeOut();
         });
      </script>
   </body>
</html>

