<!DOCTYPE html>
<html lang="en">

<head>
  <title>View Report</title>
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
            <h3 class="page-header"><i class="fa fa-eye" aria-hidden="true"></i>View Report</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.php">Home</a></li>
              <li><i class="fa fa-eye" aria-hidden="true"></i>View Report</li>
            </ol>
          </div>
        </div>
         <header class="panel-heading">
                Advanced Table
              </header>
               
              <table class="table table-striped table-advance table-hover bold">
                <tbody>
                  <tr>
                      <th><i class="icon_profile"></i>Sr No.</th>
                     <th><i class="icon_profile"></i> Yojna Name</th>
                    <th><i class="fa fa-picture-o" aria-hidden="true"></i> Yojna logo</th>
                   
                   
                    
                   
                   <th><i class="fa-square" aria-hidden="true"></i>
                                                                    Area</th>
                    <th><i class="fa fa-calendar" aria-hidden="true"></i> Action</th>
                   
                  <tr>
                      <td>1</td>
                    <td>Angeline Mcclain</td>
                    <td>2004-07-06</td>
                    <td>dale@chief.info</td>
                    
                    <td class="btn">
                     <a class="btn btn-success btn-sm" href="">Done</a>
                     <a class="btn btn-warning btn-sm" href="">Pending</a>
                     </td>
                  </tr>
                </tbody>
              </table>
      
      </section>
      <?php include "include/footer.php";?>
    </section>
  </section>
  <?php include "include/script.php";?>
</body>

</html>

