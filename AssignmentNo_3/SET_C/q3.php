<?php
	$email = $_POST['email'];
	$regex = '/^([a-zA-Z0-9\.]+@+[a-zA-Z]+(\.)+[a-zA-Z]{2,3})$/';
	if(preg_match($regex,$email))
	{
		echo "Valid email address";	
	}
	else
	{
		echo "Invalid email address";
	}
?>