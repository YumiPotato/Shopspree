<?php
	
	require_once('Functions.php');

	if (!isset($_SESSION['user'])) {
	    alert('warning', 'Please log in first!');
	    header('Location: SignInUpPage.php');
	    die();
	}

	$ProductID = (int)$_POST['ProductID'];
	$Quantity = (int)$_POST['Quantity'];
	$userID = $_SESSION['user']['UserID'];

	$product = get_product($ProductID);
	if (!$product) die("Product not found!");

	$sql = "SELECT * FROM cart WHERE UserID = $userID AND ProductID = $ProductID";
	$result = $dbConnect->query($sql);

	if ($result->num_rows > 0) {
	    $row = $result->fetch_assoc();
	    $newQty = $row['Quantity'] + $Quantity;
	    $dbConnect->query("UPDATE cart SET Quantity = $newQty WHERE CartID = {$row['CartID']}");
	} else {
	    // Product does not exist, insert new
	    db_insert('cart', [
	        'UserID' => $userID,
	        'ProductID' => $ProductID,
	        'Quantity' => $Quantity,
	        'Price' => $product['Product']['Selling_Price']
	    ]);
	}

	alert('success', 'The product has been added to your cart successfully.');
	header('Location: ProductPage.php');

?>