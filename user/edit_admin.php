<?php 
   require_once('../config.php');
   
   $flag=0;
   
   $id = $_GET['edit'];
   
   
   
   if(isset($_POST['submit']))
   {
       $errors = array();
       $errors = validate_profile();
       if(!count($errors))
       {
           if($_POST)
           {
               $name=$_POST['username'];
               $old_password=$_POST['old_password'];
               
               $duplicate=mysqli_query($conn,"SELECT name FROM adm_registration WHERE name='$name'");
               if (mysqli_num_rows($duplicate)>0)
               {
                   $_SESSION['type'] = "danger";
                   $_SESSION['msg'] = "<strong>Error!</strong> User Already Exits.";
                   
               }
               elseif($pass!=md5($old_password))
               {
                    $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Error!</strong> Password is Wrong .";
               }
               else
               {
                   $sql = "UPDATE adm_registration SET name='" . $name . "', modified=NOW() WHERE id = '" . $id . "'";
                   // die(var_dump($sql));
                   if ($conn->query($sql) === TRUE) 
                   {
                       $_SESSION['type'] = "success";
                       $_SESSION['msg'] = "<strong>Success!</strong> Admin Updated Successfully .";
                   } 
                   else 
                   {
                       $_SESSION['type'] = "danger";
                       $_SESSION['msg'] = "<strong>Error!</strong> Something went wrong ."; 
                   }
               }
           }
       }
   }
   $thisPage="edit_admin";
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Admin| Add Admin</title>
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
                     <h3 class="page-header"><i class="fa fa-user"></i>Update Profile</h3>
                     <ol class="breadcrumb">
                        <li><i class="fa fa-home"></i><a href="dashbord">Dashbord</a></li>
                        <li><i class="fa fa-user"></i>Profile</li>
                     </ol>
                  </div>
               </div>
               <!--Start Coding Here-->
               <div class="row">
                  <div class="col-lg-12">
                     <section class="panel">
                        <header class="panel-heading">
                           Update Profile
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
                                <?php 
                                    $sql2 = "SELECT * FROM adm_registration WHERE id='$id'";
                                    
                                    $result = $conn->query($sql2);

                                    if ($result->num_rows > 0) 
                                    {
                                        while($row = $result->fetch_assoc())
                                        {
                                ?>
                                 <div class="form-group ">
                                    <label  class="control-label col-lg-2">Username <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                       <input class="form-control " value="<?php echo $row['name']; ?>"  name="username" type="text" />
                                    </div>
                                    <?php if (isset($errors['username'])) { ?>
                                 <div class="error">
                                    <?php echo $errors['username']; ?>
                                 </div>
                                 <?php } ?>
                                 </div>
                                <?php
                                        }
                                    }
                                ?>
                                 
                                 <div class="form-group ">
                                    <label for="password" class="control-label col-lg-2">Enter Password <span class="required">*</span></label>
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

