<?php
include 'db.php';
include 'mailer.php';

$id = $_GET['id'];

/* GET BOOKING */
$res = $conn->query("SELECT * FROM bookings WHERE id=$id");
$data = $res->fetch_assoc();

/* APPROVE */
$conn->query("UPDATE bookings SET status='approved' WHERE id=$id");

/* UPDATE SLOT */
$conn->query("UPDATE slots SET status='pending' WHERE slot_id='".$data['slot_id']."'");

/* SEND EMAIL */
$message = "
<h2>Booking Approved</h2>
Slot: ".$data['slot_id']."<br>
Duration: ".$data['duration']." hrs
";

sendMail($data['email'], "Booking Approved", $message);

header("Location: admin_dashboard.php");
?>