<?php
	include"database.php";
	session_start();
	
	$s="delete from Service where Service_Id={$_GET["id"]}";
	$conn->query($s);
	echo "<script>window.open('manage.php?mes=Data Deleted.','_self');</script>"
?>