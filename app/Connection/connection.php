<?php 
	ini_set('display_errors', 0);
	$con=mysqli_connect("localhost","root","","my_college");
	if(!$con)
	{
		echo "Connection is not Successfully";
	}
?>