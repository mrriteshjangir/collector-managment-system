<header class="header dark-bg">
      <div class="toggle-nav">
        <div class="icon-reorder tooltips" data-original-title="Toggle Navigation" data-placement="bottom"><i class="icon_menu"></i></div>
      </div>

      <!--logo start-->
      <a href="index" class="logo">CMR-<span class="lite">System</span></a>
      <!--logo end-->

      

               <!-- user login dropdown start-->
          <li class="dropdown">
            <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="profile-ava">
                                <img alt="" src="<?php echo $_SESSION['auth']['image']; ?>" width="30px" height="30">
                            </span>
                            <span class="username"><?php echo $_SESSION['auth']['name']; ?></span>
                            <b class="caret"></b>
                        </a>
           <ul class="dropdown-menu extended logout">
              <div class="log-arrow-up"></div>
              <li class="eborder-top">
                <a href="dashboard.php"><i class="icon_profile"></i> My Profile</a>
              </li>
              <li>
               
                <a href="login.html"><i class="icon_key_alt"></i> Log Out</a>
              </li>
             
 </ul>
              
        <!-- notificatoin dropdown end-->
      </div>
    </header>