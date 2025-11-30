<?php
	include "database.php";
	session_start();
	
	unset ($_SESSION['User_ID']);
	unset ($_SESSION['Admin_ID']);
	
	session_destroy();
	echo "<script>window.open('index.php','_self');</script>";
?>