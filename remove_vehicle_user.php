<?php
session_start();
include 'db.php';
include 'mailer.php';

if(!isset($_GET['slot'])){
    header("Location: grid.php");
    exit();
}

$slot = $_GET['slot'];
$username = $_SESSION['user'] ?? '';

/* GET USER BOOKING */
$res = $conn->query("SELECT * FROM bookings 
WHERE slot_id='$slot' 
AND customer_name='$username'
AND status='booked'
ORDER BY id DESC LIMIT 1");

if($res->num_rows == 0){
    header("Location: grid.php");
    exit();
}

$data = $res->fetch_assoc();

/* DATA */
$id = $data['id'];
$email = $data['email'];
$name = $data['customer_name'];
$vehicle = $data['vehicle_name'];
$duration = $data['duration'];
$price_per_hour = $data['price_per_hour'];
$fine_per_hour = $data['fine_per_hour'];

$start_time = strtotime($data['start_time']);
$end_time = $start_time + ($duration * 3600);
$current_time = time();

/* BASE COST */
$base_cost = $duration * $price_per_hour;

/* FINE ONLY IF EXPIRED */
$extra_cost = 0;

if($current_time > $end_time){
    $extra_seconds = $current_time - $end_time;
    $extra_hours = ceil($extra_seconds / 3600);
    $extra_cost = $extra_hours * $fine_per_hour;
}

/* TOTAL */
$total_cost = $base_cost + $extra_cost;

/* UPDATE BOOKING */
$conn->query("UPDATE bookings SET status='completed' WHERE id=$id");

/* ================= EMAIL FINAL BILL ================= */
$subject = "Parking Closed - Final Bill";

$message = "
<h2>Parking Session Closed</h2>

<b>Name:</b> $name <br>
<b>Vehicle:</b> $vehicle <br>
<b>Slot:</b> $slot <br>

<hr>

<b>Base Cost:</b> ₹$base_cost <br>
<b>Extra Charges:</b> ₹$extra_cost <br>
<b>Total Amount:</b> ₹$total_cost <br>

<br>Thank you for using Smart Parking System
";

sendMail($email, $subject, $message);

/* ================= WAITING LIST ================= */
$waiting = $conn->query("SELECT * FROM waiting_list 
WHERE vehicle_type='".$data['vehicle_type']."' 
ORDER BY id ASC LIMIT 1");

if($waiting->num_rows > 0){

    $next = $waiting->fetch_assoc();

    /* ASSIGN SLOT */
    $conn->query("UPDATE slots 
    SET status='booked' 
    WHERE slot_id='$slot'");

    $conn->query("INSERT INTO bookings
    (customer_name,vehicle_name,vehicle_type,slot_id,duration,start_time,status,email)
    VALUES
    ('".$next['customer_name']."','Waiting','".$next['vehicle_type']."','$slot','1',NOW(),'booked','".$next['email']."')");

    $conn->query("DELETE FROM waiting_list WHERE id=".$next['id']);

}else{

    /* FREE SLOT */
    $conn->query("UPDATE slots 
    SET status='available' 
    WHERE slot_id='$slot'");
}

/* REDIRECT */
header("Location: grid.php");
exit();
?>