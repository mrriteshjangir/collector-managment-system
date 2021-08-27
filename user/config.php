<?php

	$servername = "localhost";
	$username = "id13625691_usersrc";
	$password = "Password.143";
	$db= "id13625691_dbsrc";
	
	// Create connection
	$conn = mysqli_connect($servername, $username, $password,$db);
	
	// Check connection
	if (!$conn) 
	{
    		die("Connection failed: " . mysqli_connect_error());
	}
	
	session_start();
	require_once('validate.php');
	require_once('includes/visitor.php');
?>
