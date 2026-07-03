<?php

	require_once('Functions.php');

	$Email = trim($_POST['Email']);
	$Password = trim($_POST['Password']);

	if (login_user($Email, $Password)) {
		alert('success', 'Login Successful!');
		header('Location: HomePage.php');
		die();
	}
	else {
		alert('danger', 'Login Failed!');
		header('Location: SignInUpPage.php');
	}
	
?>