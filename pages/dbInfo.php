<?php
error_reporting(0);
date_default_timezone_set('Asia/Kolkata');

function connect_database() {
	$fetchType = "array";
	$dbHost = "localhost";
	$dbLogin = "chuimeip_pe";
	$dbPwd = "chuimeip_pe";
	$dbName = "chuimeip_pe";
	$con = mysqli_connect($dbHost, $dbLogin, $dbPwd, $dbName);
	if (!$con) {
		die("Database Connection failed: " . mysqli_connect_errno());
	}
	return ($con);
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'chuimeip_pe');
define('DB_PASSWORD', 'chuimeip_pe');
define('DB_NAME', 'chuimeip_pe');
?>