<?php
require_once('Functions.php');

$userID = $_SESSION['user']['UserID'];
$subject = mysqli_real_escape_string($dbConnect, $_POST['subject']);
$message = mysqli_real_escape_string($dbConnect, $_POST['message']);

$sql = "INSERT INTO Feedback (UserID, Subject, Message) 
        VALUES ('$userID', '$subject', '$message')";

if (mysqli_query($dbConnect, $sql)) {
    alert ('success', 'Thank you! Your feedback has been submitted.');
    header('Location: ContactPage.php');
} else {
    echo "Error: " . mysqli_error($dbConnect);
    header('Location: ContactPage.php');
}
