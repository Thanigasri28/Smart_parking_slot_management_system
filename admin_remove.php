<?php
include 'db.php';

$slot = $_GET['slot'];

/* COMPLETE BOOKING */
$conn->query("UPDATE bookings 
SET status='completed' 
WHERE slot_id='$slot' AND status='booked'");

/* FREE SLOT */
$conn->query("UPDATE slots 
SET status='available' 
WHERE slot_id='$slot'");

header("Location: admin_dashboard.php");
?>