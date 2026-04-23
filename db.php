<?php
date_default_timezone_set('Asia/Kolkata');
$host = "localhost";
$user = "root";
$password = "";
$database = "smart_parking4";

$conn = new mysqli($host,$user,$password,$database);

if($conn->connect_error){
die("Connection Failed: " . $conn->connect_error);
}


/* -------------------------------
   CHECK PARKING TIME EXPIRY
-------------------------------- */

$result = $conn->query("SELECT * FROM bookings WHERE status='booked'");

while($row = $result->fetch_assoc()){

$slot = $row['slot_id'];

$start = strtotime($row['start_time']);

$duration = $row['duration'] * 3600;

$expiry = $start + $duration;

if(time() > $expiry){

$conn->query("UPDATE bookings SET status='expired' WHERE id=".$row['id']);

$conn->query("UPDATE slots SET status='expired' WHERE slot_id='$slot'");

include 'mailer.php';

$subject = "Parking Time Expired";

$message = "
Customer: ".$row['customer_name']."<br>
Vehicle: ".$row['vehicle_name']."<br>
Number Plate: ".$row['number_plate']."<br>
Slot: ".$row['slot_id']."<br><br>

Your parking time has expired.
Please remove your vehicle.
";

sendMail($row['email'],$subject,$message);

}

}

?>