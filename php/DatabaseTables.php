<?php

	include ("DatabaseConnection.php");

	//user table creation
	$UserTable = "Create Table User (UserID int Auto_Increment Primary Key, FName varchar(50), LName varchar(50), Username varchar(100), Email varchar(50), Password text, PhNum varchar(100), Address varchar(255));";

	$runUserTable = mysqli_query($dbConnect, $UserTable);

	if (isset($runUserTable)) {
		echo "User table is created!";
	}
	else echo "Table creation failed!";

	//category table creation
	$CategoryTable = "Create Table Category (CategoryID int Auto_Increment Primary Key, Name text, Photo text, ParentID int, Description text);";

	$runCategoryTable = mysqli_query($dbConnect, $CategoryTable);

	if (isset($runCategoryTable)) {
		echo "Category table is created!";
	}
	else echo "Table creation failed!";

	//product table creation
	$ProductTable = "Create Table Product (ProductID int Auto_Increment Primary Key, Name text, Buying_Price float, Selling_Price float, Photos text, Description text, CategoryID int, UserID int);";

	$runProductTable = mysqli_query($dbConnect, $ProductTable);

	if (isset($runProductTable)) {
		echo "Product table is created!";
	}
	else echo "Table creation failed!";

	//order table creation
	$OrderTable = "Create Table Orders (OrderID int Auto_Increment Primary Key, Payment text, TotalAmount float, Status text, Shipping_Address text, Cart text, OrderDate varchar(255), UserID int);";

	$runOrderTable = mysqli_query($dbConnect, $OrderTable);

	if (isset($runOrderTable)) {
		echo "Orders table is created!";
	}
	else echo "Table creation failed!";

	//cart table creation
	$CartTable = "Create Table Cart (CartID int Auto_Increment Primary Key, UserID int, ProductID int, Quantity int, Price float);";

	$runCartTable = mysqli_query($dbConnect, $CartTable);

	if (isset($runCartTable)) {
		echo "Cart table is created!";
	}
	else echo "Table creation failed!";

	//feedback table creation
	$FeedbackTable = "Create Table Feedback (FeedbackID int Auto_Increment Primary Key, UserID int, Subject varchar(255), Message text);";

	$runFeedbackTable = mysqli_query($dbConnect, $FeedbackTable);

	if (isset($runFeedbackTable)) {
		echo "Feedback table is created!";
	}
	else echo "Table creation failed!";

?>