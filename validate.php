<?php 
//Validate login
    function validate_login() 
    {
        $errors = array();
    
        if (strlen($_POST['email'])<4 || strlen($_POST['email']) > 50)
        {
            $errors['email']= "Invalid Email. Email cannot be less than 4 and greater than 50 characters !";
        }
        else
        {
            if(!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,10})$/", $_POST['email'])) 
            {
                $errors['email'] = "Please enter valid email address !";
            }
        }
    
    
        if (strlen($_POST['password'])<4 || strlen($_POST['password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['password'])) {
            $errors['password'] = "Please enter valid Password !";
            }
        }
    
        return $errors;
    }
    

    
    // Validate admin login
    function validate_admin_login()
    {
    
        $errors = array();
    
        if (strlen($_POST['email'])<4 || strlen($_POST['email']) > 30)
        {
            $errors['name']= "Invalid username. Username cannot be less than 5 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['name'])) 
            {
                $errors['name'] = "Please enter valid Name";
            }  
        }
    
        if (strlen($_POST['password'])<4 || strlen($_POST['password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['password'])) {
            $errors['password'] = "Please enter valid Password !";
            }
        }
    
        return $errors;
    }
        
    // Validation for new admin
    
    function validate_admin() {
        $errors = array();
    
        if (strlen($_POST['name'])<4 || strlen($_POST['name']) > 30)
        {
            $errors['name']= "Invalid username. Username cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['name'])) 
            {
                $errors['name'] = "Please enter valid Name";
            }  
        }
        
         if (strlen($_POST['email'])<5 || strlen($_POST['email']) > 50)
        {
            $errors['email']= "Invalid Email. Email cannot be less than 5 and greater than 50 characters !";
        }
        else
        {
            if(!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,10})$/", $_POST['email'])) {
                $errors['email'] = "Please enter valid email address !";
            }
        }
     
        if (strlen($_POST['password'])<4 || strlen($_POST['password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['password'])) {
            $errors['password'] = "Please enter valid Password !";
            }
        }
        
        
        return $errors;
    }
    
    function validate_collector() {
        $errors = array();
    
        if (strlen($_POST['f_name'])<4 || strlen($_POST['f_name']) > 30)
        {
            $errors['f_name']= "Invalid username. Username cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['f_name'])) 
            {
                $errors['f_name'] = "Please enter valid Name";
            }  
        }
        
         if (strlen($_POST['email'])<5 || strlen($_POST['email']) > 50)
        {
            $errors['email']= "Invalid Email. Email cannot be less than 5 and greater than 50 characters !";
        }
        else
        {
            if(!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,10})$/", $_POST['email'])) {
                $errors['email'] = "Please enter valid email address !";
            }
        }
        
         if (strlen($_POST['password'])<4 || strlen($_POST['password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['password'])) {
            $errors['password'] = "Please enter valid Password !";
            }
        }
        
     
        if (strlen($_POST['city'])<4 || strlen($_POST['city']) >10)
        {
            $errors['city']= "Invalid Name. Name cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['city'])) {
            $errors['city'] = "Please enter valid name !";
            }
        }
        
        
        return $errors;
    }
    
    function validate_yojna() {
        $errors = array();
    
        if (strlen($_POST['y_name'])<4 || strlen($_POST['y_name']) > 30)
        {
            $errors['y_name']= "Invalid username. Username cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['y_name'])) 
            {
                $errors['y_name'] = "Please enter valid Name";
            }  
        }
        
         if (strlen($_POST['y_logo'])<5 || strlen($_POST['y_logo']) > 50)
        {
            $errors['y_logo']= "Invalid Email. Email cannot be less than 5 and greater than 50 characters !";
        }
        else
        {
            if(!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,10})$/", $_POST['y_logo'])) {
                $errors['y_logo'] = "Please enter valid email address !";
            }
        }
     
        if (strlen($_POST['r_fund'])<4 || strlen($_POST['r_fund']) >10)
        {
            $errors['r_fund']= "Invalid Name. Name cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['r_fund'])) {
            $errors['r_fund'] = "Please enter valid name !";
            }
        }
        
         if (strlen($_POST['r_date'])<4 || strlen($_POST['r_date']) >10)
        {
            $errors['r_date']= "Invalid received date. Name cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['r_date'])) {
            $errors['r_date'] = "Please enter valid received date !";
            }
        }
        
         if (strlen($_POST['area'])<4 || strlen($_POST['area']) >10)
        {
            $errors['area']= "Invalid area. Name cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['area'])) {
            $errors['area'] = "Please enter valid area !";
            }
        }
        
        
        
        return $errors;
    }
    
    function validate_area() {
        $errors = array();
    
        if (strlen($_POST['y_name'])<4 || strlen($_POST['y_name']) > 30)
        {
            $errors['y_name']= "Invalid Yojna Name. Yojna Name cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['y_name'])) 
            {
                $errors['y_name'] = "Please enter valid Yojna Name";
            }  
        }
        
         if (strlen($_POST['d_fund'])<5 || strlen($_POST['d_fund']) > 50)
        {
            $errors['d_fund']= "Invalid Email. Email cannot be less than 5 and greater than 50 characters !";
        }
        else
        {
            if(!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,10})$/", $_POST['d_fund'])) {
                $errors['d_fund'] = "Please enter valid email address !";
            }
        }
        
         if (strlen($_POST['s_date'])<4 || strlen($_POST['s_date']) >10)
        {
            $errors['s_date']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['s_date'])) {
            $errors['s_date'] = "Please enter valid Password !";
            }
        }
        
     
        if (strlen($_POST['area'])<4 || strlen($_POST['area']) >10)
        {
            $errors['area']= "Invalid area. Area cannot be less than 20 and greater than 100 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['area'])) {
            $errors['area'] = "Please enter valid Area !";
            }
        }
        
        
        return $errors;
    }
    
     function validate_status() {
        $errors = array();
    
        if (strlen($_POST['y_name'])<4 || strlen($_POST['y_name']) > 30)
        {
            $errors['y_name']= "Invalid Yojna Name. Yojna Name cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['y_name'])) 
            {
                $errors['y_name'] = "Please enter valid Yojna Name";
            }  
        }
        
         
        if (strlen($_POST['area'])<4 || strlen($_POST['area']) >10)
        {
            $errors['area']= "Invalid area. Area cannot be less than 20 and greater than 100 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['area'])) {
            $errors['area'] = "Please enter valid Area !";
            }
        }
        
         if (strlen($_POST['e_date'])<4 || strlen($_POST['e_date']) >10)
        {
            $errors['e_date']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['e_date'])) {
            $errors['e_date'] = "Please enter valid Password !";
            }
        }
        
    
        
        
        return $errors;
    }
    
    // Validation for profile
    
    function validate_profile() {
        $errors = array();
    
        if (strlen($_POST['username'])<4 || strlen($_POST['username']) > 30)
        {
            $errors['username']= "Invalid username. Username cannot be less than 4 and greater than 30 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z .,]*$#", $_POST['username'])) 
            {
                $errors['username'] = "Please enter valid Name";
            }  
        }
        

     
        if (strlen($_POST['old_password'])<4 || strlen($_POST['old_password']) >10)
        {
            $errors['old_password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['old_password'])) {
            $errors['old_password'] = "Please enter valid Password !";
            }
        }

        return $errors;
    }
    // Validation for new admin
    
    function validate_change_password() {
        $errors = array();
        
        if (strlen($_POST['password'])<4 || strlen($_POST['password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['password'])) {
            $errors['password'] = "Please enter valid Password !";
            }
        }
        
        if (strlen($_POST['old_password'])<4 || strlen($_POST['old_password']) >10)
        {
            $errors['password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['old_password'])) {
            $errors['old_password'] = "Please enter valid Password !";
            }
        }
        
        if (strlen($_POST['conf_password'])<4 || strlen($_POST['conf_password']) > 10)
        {
            $errors['conf_password']= "Invalid Password. Password cannot be less than 4 and greater than 10 characters !";
        }
        else
        {
            if (!preg_match("#^[-A-Za-z0-9']*$#", $_POST['conf_password'])) {
                $errors['conf_password'] = "Please enter valid Password !";
            }
        
            elseif($_POST['conf_password'] != $_POST['password']) {
                $errors['conf_password'] = "Password & Confirm Password should be same !";
            }
        }
        
        
        return $errors;
    }
    ?>
