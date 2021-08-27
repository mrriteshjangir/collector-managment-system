<?php
    require_once('../config.php');
    
    $flag = 0;
    
    if (isset($_POST['submit'])) 
    {
        $error = array();
        $errors = validate_admin_login();
        if (!count($errors)) 
        {
            $sql = "select * from admin where email='" . $_POST['email'] . "' and password='" .md5( $_POST['password'] ). "'";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            if (isset($row['id']))
            {
                unset($row['password']);
                $_SESSION['auth'] = $row;
                echo ("<SCRIPT LANGUAGE='JavaScript'>
                window.location.href='dashboard';
                </SCRIPT>");
            } 
            else 
            {
                $flag = 1;
            }
        }
    }
    

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Font Awesome CSS -->
  <link rel="stylesheet" href="css/all.min.css">

  <style>
    .custom-margin {
         margin-top: 8vh;
      }
      body{
          background-color:#f7f7f7;
      }
      .error {
      color: red;
   </style>
  <title>Admin_Login</title>
</head>

<body>
  <div class="mb-3 text-center mt-5" style="font-size: 30px;">
    <i class="fas fa-stethoscope"></i>
    <span>Collector Monthly Review System</span>
  </div>
  <p class="text-center" style="font-size: 20px;"> <i class="fas fa-user-secret text-danger"></i> <span>Admin_Login</span>
  </p>
  <div class="container-fluid mb-5">
    <div class="row justify-content-center custom-margin">
      <div class="col-sm-6 col-md-4">
           <?php
   if ($flag == 1) {
      echo '<div class="alert alert-danger">
          <strong>Error!</strong> Credential are not correct !
      </div>';
    }
    ?>
        <form class="shadow-lg p-4" action="" method="POST">
          <div class="form-group">
            <i class="fas fa-user"></i><label for="email" class="pl-2 font-weight-bold">Email</label><input type="email"
              class="form-control" placeholder="Email" name="email">
            <!--Add text-white below if want text color white-->
            <small class="form-text"></small>
          </div>
             <?php if (isset($errors['em'])) { ?>
          <div class="error">
            <?php echo $errors['em']; ?>
          </div>
        <?php } ?>
          <div class="form-group">
            <i class="fas fa-key"></i><label for="pass" class="pl-2 font-weight-bold">Password</label><input type="password"
              class="form-control" placeholder="Password" name="password">
          </div>
           <?php if (isset($errors['pass'])) { ?>
          <div class="error">
            <?php echo $errors['pass']; ?>
          </div>
        <?php } ?>
          <button type="submit" class="btn btn-outline-danger mt-3 btn-block shadow-sm font-weight-bold" name="submit" type="submit">Login</button>
         
        </form>
        <div class="text-center"><a class="btn btn-info mt-3 shadow-sm font-weight-bold" href="../index">Back
            to Home</a></div>
      </div>
    </div>
  </div>

  <!-- Boostrap JavaScript -->
  <script src="js/jquery.min1.js"></script>
  <script src="js/popper.min1.js"></script>
  <script src="js/bootstrap.min1.js"></script>
  <script src="js/all.min1.js"></script>
   <script type="text/javascript">
    $(document).ready(function() {
      $('.alert').delay(3000).fadeOut();
    });
  </script>

</body>

</html>