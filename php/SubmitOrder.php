<?php

	require_once('Functions.php');

	if (!isset($_SESSION['user'])) {
	    alert('warning', 'Please log in first!');
	    header('Location: SignInUpPage.php');
	    exit;
	}

	$user = $_SESSION['user'];
	$total = 0;
	$cart_items = [];
	$userID = $user['UserID'];

	$sql = "SELECT c.CartID, c.Quantity, p.ProductID, p.Name, p.Selling_Price, p.Photos
	        FROM cart c
	        JOIN product p ON c.ProductID = p.ProductID
	        WHERE c.UserID = $userID";

	$result = $dbConnect->query($sql);
	if ($result) {
	    while ($row = $result->fetch_assoc()) {
	        $row['Photos'] = json_decode($row['Photos'], true);
	        $cart_items[] = $row;
	        $total += $row['Selling_Price'] * $row['Quantity'];
	    }
	}

	$cart_data = $dbConnect->real_escape_string(json_encode($cart_items));

	$payment = $dbConnect->real_escape_string(json_encode($_SESSION['Shipping']['Payment']));
	$shipping_address = $dbConnect->real_escape_string(json_encode($_SESSION['Shipping']['Address']));
	$order_date = time();
	$statuses = ['Pending', 'Processing', 'Shipping', 'Complete', 'Cancelled'];
	$status = $statuses[array_rand($statuses)];


	$sql = "INSERT INTO orders (Payment, TotalAmount, Status, Shipping_Address, Cart, OrderDate, UserID)
	        VALUES ('$payment', $total, '$status', '$shipping_address', '$cart_data', $order_date, $userID)";

	if ($dbConnect->query($sql)) {
	    $dbConnect->query("DELETE FROM cart WHERE UserID = $userID");

	    header('Location: CheckoutComplete.php');
	    exit;
	} else {
	    alert('danger', 'Failed to place the order. Please try again.');
	    header('Location: CartPage.php');
	    exit;
	}


?>