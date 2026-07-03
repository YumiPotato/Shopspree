<?php

	require_once('Functions.php');

	if (!isset($_SESSION['user'])) {
	    alert('warning', 'Please log in first!');
	    header('Location: SignInUpPage.php');
	    die();
	}

	$ProductID = (int)$_GET['ProductID'];
	$userID = $_SESSION['user']['UserID'];

	// Use direct SQL query to delete
	$sql = "DELETE FROM cart WHERE UserID = $userID AND ProductID = $ProductID";
	if ($dbConnect->query($sql)) {
	    alert('success', 'The product has been removed from your cart successfully.');
	} else {
	    alert('danger', 'Failed to remove product from cart.');
	}

	header('Location: CartPage.php');
	exit;


?>