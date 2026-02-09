<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>book</title>
	<link rel="icon" type="image/x-icon" href="logo.png">
</head>
<body>
	
<?php
// Connect to the database
include('db.php');
// Check if the slot is available
$email = $_GET['email'];
$slot = $_GET['slot'];
$date =$_GET['date'];
$sql = "SELECT * FROM `booking_project1` WHERE slots = '$slot' OR email='$email'";
$result = mysqli_query($conn, $sql);
 $row=mysqli_num_rows($result);
if ($row == 1) {
	echo "Sorry, that slot is already booked.";
} else {
	// Book the slot
	$sql = "INSERT INTO `booking_project1` (`slots`, `email`,`date`) VALUES ('$slot', '$email','$date')";
	if(mysqli_query($conn, $sql))
		{	echo " <script>alert('Hurray! Your slot has been booked!');</script>";
		echo "<script>window.location.href='project.php?email=$email'</script>";}
	else {
		echo " <script>alert('problem')</script>";
	}
}

// Close the database connection
mysqli_close($conn);
?>