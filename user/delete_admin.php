

<?php
   require_once("../config.php");
   	
   $id = $_GET['id'];
   $sql = mysqli_query($conn, "delete from adm_registration where id =".$id."");
   if($sql)
    {
       echo("<SCRIPT LANGUAGE='JavaScript'>
       window.alert('User deleted successfully.')
       </SCRIPT>");
      
    echo("<SCRIPT LANGUAGE='JavaScript'>
     window.location.href='viewadmin';
        </SCRIPT>");
    }
   else
    {
       echo("<SCRIPT LANGUAGE='JavaScript'>
       window.alert('User not deleted. Something went wrong!')
       </SCRIPT>");
      
   
    echo("<SCRIPT LANGUAGE='JavaScript'>
     window.location.href='viewadmin';
        </SCRIPT>");
    }
   
   ?>

