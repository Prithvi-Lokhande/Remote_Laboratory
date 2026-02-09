<!DOCTYPE html>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
	<link rel="icon" type="image/x-icon" href="logo.png">
<html>
<head>
	<title>Slot Booking</title>
	<style>
		table {
			border-collapse: collapse;
		}
		td {
			padding: 10px;
			border: 1px solid #ccc;
		}
		.booked {
			background-color: #f2f2f2;
		}
		.hide{
			display: none;
		}
		.status:hover +.hide{
			display: block;
		}
		.tab{
		margin-left: auto;
  		margin-right: auto;
		}
		h1{
		text-align:center;
		}
	</style>
</head>
<body>
	<div class="m-4">
    <nav class="navbar navbar-light" style="background-color: #ddeeff;">
        <div class="container-fluid">
            <a href="#" class="navbar-brand">
                <img src="logo.png" height="34" alt="RemoteLab">
            </a>
            <h3 class="nav-item brand">Remote Lab</h3>
            <a href="main.html" class="nav-item nav-link">Home</a>
            <a href="list1.php" class="nav-item nav-link">List Of Projects</a>
            <a href="contact.php" class="nav-item nav-link">Contact Us</a>
            <a href="#" class="nav-item nav-link" >About us</a>
            <?php
            $email=$_GET['email'];
            echo"<div class='navbar-nav ms-auto'>
                <a id='ac' href='index.php' class='nav-item nav-link btn btn-outline-secondary'ata-toggle=' tooltip' data-placement='top' title='$email'>
                Login or Sign Up
                </a>
            </div> "
            ?>
        </div>
    </nav>
    <?php
      $email=$_GET['email'];
    ?>
    <script>
        document.getElementById('ac').innerHTML = "Logout";
    </script>
    </div>
	<h1>Slot Booking</h1>
	<table class="tab">
		<tr>
			<th>Time Slot</th>
			<th>Book</th>
		</tr>
		<?php
		// Array of available time slots
		function getTimeSlot($interval, $start_time, $end_time)
		{
			$start = new DateTime($start_time);
			$end = new DateTime($end_time);
			$startTime = $start->format('H:i');
			$endTime = $end->format('H:i');
			$i=0;
			$time = [];
			while(strtotime($startTime) <= strtotime($endTime)){
				$start = $startTime;
				$end = date('H:i',strtotime('+'.$interval.' minutes',strtotime($startTime)));
				$startTime = date('H:i',strtotime('+'.$interval.' minutes',strtotime($startTime)));
				$i++;
				if(strtotime($startTime) <= strtotime($endTime)){
					$time[$i]['slot_start_time'] = $start;
					$time[$i]['slot_end_time'] = $end;
				}
			}
			return $time;
		}
		include('db.php');
		$email=$_GET['email'];
		 $slots = getTimeSlot(60, '09:00', '17:00');
		// echo '<pre>';
		
		// Loop through the time slots and display them in a table row
		foreach ($slots as $slot) {
			$flag=1;
			$data=$slot['slot_start_time'].'-'.$slot['slot_end_time'];
			date_default_timezone_set('Asia/kolkata');
			$date = date("Y-m-d");
			$sql = "SELECT * FROM `booking_project2` WHERE slots = '$data' OR email='$email'";
            $result = mysqli_query($conn, $sql);
            $row=mysqli_num_rows($result);
            if ($row==0) {
				echo "<tr>";
				echo "<td>$data</td>";
				echo "<td><a href='book.php?slot=$data&email=$email&date=$date'>Book</a></td>";
				echo "</tr>";
				$flag=0;
			}
		}
		if($flag==1)
		{
			echo"No slots are available or you already pick one";
		}
		?>
	</table>
</body>
</html>