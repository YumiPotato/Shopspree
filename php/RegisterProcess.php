<?php

	session_start();
	require_once('Functions.php');

	$FName = trim($_POST['FName']);
	$LName = trim($_POST['LName']);
	$Username = trim($_POST['Username']);
	$Email = trim($_POST['Email']);
	$Password = trim($_POST['Password']);
	$ConfirmPassword = trim($_POST['ConfirmPassword']);
	$PhNum = trim($_POST['PhNum']);
	$Address = trim($_POST['Address']);

	if ($Password != $ConfirmPassword) {
		$_SESSION['alert'] = ['type' => 'danger', 'message' => 'Your password does not match with your confirm password!'];
		header('Location: SignInUpPage.php');
		die();
	}

	$SQL = "SELECT * FROM user WHERE Email = '{$Email}'";
	$Resource = $dbConnect->query($SQL);

	if ($Resource->num_rows > 0) {
		alert('danger', 'This email is already existed!');
		header('Location: SignInUpPage.php');
		die();
	}

	$HashPassword = password_hash($Password, PASSWORD_DEFAULT);
	$SQL = "INSERT INTO user (
				FName, LName, Username, Email, Password, PhNum, Address) VALUES ('$FName', '$LName', '$Username', '$Email', '$HashPassword', '$PhNum', '$Address')";

	if ($dbConnect->query($SQL)) {
		login_user($Email, $Password);
		alert('success', 'Account created successfully!');
		header('Location: SignInUpPage.php');
		die();
	}
	else {
		alert('danger', 'Failed to create an account!');
		header('Location: SignInUpPage.php');
		die();
	}

?>