<?php

	$servername = getenv('DB_HOST');

	$username = getenv('DB_USER');

	$password = getenv('DB_PASSWORD');

	$db = getenv('DB_NAME');
	
	// Create connection
	$conn = mysqli_connect($servername, $username, $password,$db);
	
	// Check connection
	if (!$conn) 
	{
    		http_response_code(500);
		exit('Database connection failed.');
	}
	
	session_start();
	require_once('validate.php');
	require_once('includes/visitor.php');
?>
