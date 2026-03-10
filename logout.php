<?php
	session_start();
	$_SESSION['user_id'] = '';
	$_SESSION['report1'] = "You have logged out successfully";
	unset($_SESSION['user_id']);
	header("location: login.php");
 ?>