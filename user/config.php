<?php

	$servername = getenv('DB_HOST');

	$username = getenv('DB_USER');

	$password = getenv('DB_PASSWORD');

	$db = getenv('DB_NAME');
	
// Refuse implicit connection defaults when deployment configuration is missing.
if ($servername === false || trim($servername) === '' || $username === false || trim($username) === '' || $db === false || trim($db) === '' || $password === false) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

try {
    $conn = mysqli_connect($servername, $username, $password, $db);
    if (!$conn || $conn->connect_error) {
        http_response_code(500);
        exit('Database connection failed.');
    }
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit('Database connection failed.');
}

	session_start();
	require_once('validate.php');
	require_once('includes/visitor.php');
?>
