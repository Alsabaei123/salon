<?php
	$conn = mysqli_connect("localhost","root","","FAB-SALON");
	if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
	}
	
	mysqli_set_charset($conn,"utf8");
?>

