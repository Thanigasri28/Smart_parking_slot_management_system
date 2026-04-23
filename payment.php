<?php
session_start();
include 'db.php';

/* GET BOOKING ID */
if(!isset($_SESSION['booking_id'])){
    header("Location: grid.php");
    exit();
}

$booking_id = $_SESSION['booking_id'];

/* FETCH DATA */
$res = $conn->query("SELECT * FROM bookings WHERE id=$booking_id");
$data = $res->fetch_assoc();

if(!$data){
    echo "Invalid booking!";
    exit();
}

/* DATA */
$slot = $data['slot_id'];
$duration = $data['duration'];
$amount = $duration * $data['price_per_hour'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
display:flex;
justify-content:center;
align-items:center;
}

.card{
width:380px;
border-radius:20px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
color:white;
}

h3{
text-align:center;
font-weight:600;
}

.btn-success{
background:#00c6ff;
border:none;
border-radius:10px;
}

.btn-success:hover{
background:#0072ff;
}

.btn-secondary{
border-radius:10px;
}

.btn-primary{
background:#0072ff;
border:none;
border-radius:10px;
}

.btn-warning{
border-radius:10px;
}

.section{
display:none;
margin-top:15px;
text-align:center;
}
</style>

<script>
function showUPI(){
document.getElementById("upi").style.display="block";
document.getElementById("cash").style.display="none";
}

function showCash(){
document.getElementById("cash").style.display="block";
document.getElementById("upi").style.display="none";
}
</script>

</head>

<body>

<div class="card p-4">

<h3>Payment</h3>

<p><b>Slot:</b> <?php echo $slot; ?></p>
<p><b>Duration:</b> <?php echo $duration; ?> Hours</p>
<p><b>Total Amount:</b> ₹<?php echo $amount; ?></p>

<button class="btn btn-success w-100 mb-2" onclick="showUPI()">UPI Payment</button>

<button class="btn btn-secondary w-100" onclick="showCash()">Cash Payment</button>

<!-- UPI SECTION -->
<div id="upi" class="section">

<p><b>UPI ID:</b> parking@upi</p>

<img src="assets/images/qr.png" width="150">

<br><br>

<a href="success.php?id=<?php echo $booking_id; ?>" class="btn btn-primary w-100">
I Paid
</a>

</div>

<!-- CASH SECTION -->
<div id="cash" class="section">

<p>Pay at parking entry</p>

<a href="success.php?id=<?php echo $booking_id; ?>" class="btn btn-warning w-100">
Confirm Cash
</a>

</div>

</div>

</body>
</html>