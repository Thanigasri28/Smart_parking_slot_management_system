<?php
session_start();
include 'db.php';
include 'mailer.php';

if(!isset($_GET['id'])){
    header("Location: grid.php");
    exit();
}

$booking_id = intval($_GET['id']);

/* GET BOOKING */
$res = $conn->query("SELECT * FROM bookings WHERE id=$booking_id");
$data = $res->fetch_assoc();

if(!$data){
    echo "Invalid booking!";
    exit();
}

$slot = $data['slot_id'];

/* UPDATE ONLY IF NOT BOOKED */
if($data['status'] !== 'booked'){

    /* UPDATE BOOKING */
    $conn->query("UPDATE bookings SET status='booked' WHERE id=$booking_id");

    /* UPDATE SLOT */
    $conn->query("UPDATE slots SET status='booked' WHERE slot_id='$slot'");

    /* EMAIL: PAYMENT SUCCESS */
    $subject = "Payment Successful - Parking Confirmed";

    $message = "
    <h2>Payment Successful</h2>

    <b>Name:</b> ".$data['customer_name']."<br>
    <b>Vehicle:</b> ".$data['vehicle_name']."<br>
    <b>Slot:</b> $slot <br>
    <b>Duration:</b> ".$data['duration']." hrs<br>

    <br>Your parking slot is successfully booked.
    ";

    sendMail($data['email'], $subject, $message);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Success</title>

<script>
setTimeout(function(){
    window.location.href = "grid.php";
},2000);
</script>

<style>
body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
display:flex;
justify-content:center;
align-items:center;
color:white;
font-family:Arial;
}
</style>

</head>

<body>

<div style="text-align:center;">
<h2 style="color:#00e676;">✅ Payment Successful</h2>
<p>Redirecting to Parking Grid...</p>
</div>

</body>
</html>