<?php 
	$dbhost = "localhost";
	$dbuser = "root";
	$dbpass = "";
	$dbname = "elizadeuni_pgdb";
	$db = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
	if($db->connect_error){
		die("connection failed: " . $db->connect_error);
	}
?>