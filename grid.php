<?php
session_start();
include 'db.php';

$username = $_SESSION['user'] ?? '';
?>

<!DOCTYPE html>
<html>

<head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<title>Smart Parking Grid</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
margin:0;
min-height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
}

h2{
text-align:center;
color:white;
padding:20px;
}

.parking-grid{
display:grid;
grid-template-columns: repeat(6,1fr);
gap:20px;
padding:30px;
}

/* SLOT BASE */
.slot{
height:120px;
border-radius:15px;
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
color:white;
font-weight:600;
transition: all 0.3s ease;
cursor:pointer;
}

/* COLORS */
.available{ background:#00c853; }   
.booked{ background:#ff1744; }      
.waiting{ background:#ff9800; }     

.timer{
font-size:12px;
}

/* 🔥 HOVER EFFECT */
.slot:hover{
transform: scale(1.08);
box-shadow: 0 10px 25px rgba(0,0,0,0.6);
}

/* GLOW COLORS */
.available:hover{
box-shadow: 0 0 20px #00e676;
}

.booked:hover{
box-shadow: 0 0 20px #ff1744;
}

.waiting:hover{
box-shadow: 0 0 20px #ff9800;
}

/* 🔥 ICON ANIMATION */
.slot i{
transition: transform 0.3s;
}

.slot:hover i{
transform: scale(1.2) rotate(5deg);
}

</style>

</head>

<body>

<h2>Smart Parking System</h2>

<div class="container">
<div class="parking-grid">

<?php

$result = $conn->query("SELECT * FROM slots");

while($row = $result->fetch_assoc()){

$slot = $row['slot_id'];
$status = $row['status'];

$icon = (strpos($slot,'B')===0) ? "fa-motorcycle" : "fa-car";

/* ================= AVAILABLE ================= */
if($status=="available"){

echo "<a href='booking.php?slot=$slot' style='text-decoration:none'>
<div class='slot available'>
<i class='fa $icon fa-2x'></i>
$slot
</div>
</a>";
}

/* ================= BOOKED ================= */
elseif($status=="booked"){

$booking = $conn->query("SELECT * FROM bookings 
WHERE slot_id='$slot' AND status='booked' ORDER BY id DESC LIMIT 1");

if($booking->num_rows > 0){

$b = $booking->fetch_assoc();

$start = strtotime($b['start_time']);
$duration = $b['duration'] * 3600;
$expiry = $start + $duration;

/* AUTO EXPIRE */
if(time() > $expiry){
$conn->query("UPDATE slots SET status='waiting' WHERE slot_id='$slot'");
$status = "waiting";
}

/* DISPLAY BOOKED SLOT */
echo "<div class='slot booked'>
<i class='fa $icon fa-2x'></i>
$slot
<div class='timer' id='timer_$slot'>Loading...</div>";

/* USER CAN REMOVE ANYTIME */
if($b['customer_name'] == $username){
echo "<button onclick=\"confirmRemove('$slot')\" class='btn btn-dark btn-sm mt-1'>Remove</button>";
}

echo "</div>";

/* TIMER SCRIPT */
echo "<script>
(function(){
var expiry = $expiry * 1000;
var el = document.getElementById('timer_$slot');

var t = setInterval(function(){
var now = new Date().getTime();
var distance = expiry - now;

if(distance <= 0){
clearInterval(t);
el.innerHTML = 'Expired';
}else{
var h = Math.floor(distance/(1000*60*60));
var m = Math.floor((distance%(1000*60*60))/(1000*60));
var s = Math.floor((distance%(1000*60))/1000);

el.innerHTML = h+'h '+m+'m '+s+'s';
}
},1000);
})();
</script>";
}

}

/* ================= EXPIRED ================= */
elseif($status=="waiting"){

echo "<div class='slot waiting'>
<i class='fa $icon fa-2x'></i>
$slot
<br><small>Expired</small>";

$booking = $conn->query("SELECT * FROM bookings 
WHERE slot_id='$slot' ORDER BY id DESC LIMIT 1");

if($booking->num_rows > 0){
$b = $booking->fetch_assoc();

/* USER CAN REMOVE AFTER EXPIRY ALSO */
if($b['customer_name'] == $_SESSION['user']){
echo "<br><button onclick=\"confirmRemove('$slot')\" class='btn btn-dark btn-sm mt-1'>Remove</button>";
}
}

echo "</div>";
}

}

?>

</div>
</div>

<script>
function confirmRemove(slot){

Swal.fire({
title: 'Remove Vehicle?',
icon: 'warning',
background:'#203a43',
color:'#fff',
showCancelButton: true,
confirmButtonColor: '#ff1744',
cancelButtonText: 'Cancel',
confirmButtonText: 'Yes Remove'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "remove_vehicle_user.php?slot=" + slot;
}

});
}
</script>

</body>
</html>

