<?php
session_start();
include 'db.php';

/* GET BOOKING ID SAFELY */
if(isset($_GET['id'])){
    $booking_id = intval($_GET['id']);
    $_SESSION['booking_id'] = $booking_id;
}else{
    $booking_id = $_SESSION['booking_id'] ?? 0;
}

/* INVALID ACCESS */
if(!$booking_id){
    echo "Invalid booking!";
    exit();
}

/* FETCH BOOKING */
$res = $conn->query("SELECT * FROM bookings WHERE id=$booking_id");

if($res->num_rows == 0){
    echo "Booking not found!";
    exit();
}

$data = $res->fetch_assoc();
$status = $data['status'];

/* AUTO REDIRECT IF APPROVED */
if($status == "approved"){
    header("Location: payment.php?id=".$booking_id);
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Waiting for Approval</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
font-family:'Poppins', sans-serif;
text-align:center;
}

.card{
padding:30px;
border-radius:15px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
width:350px;
}

.loader{
margin:20px auto;
border:4px solid #fff;
border-top:4px solid #00c6ff;
border-radius:50%;
width:40px;
height:40px;
animation:spin 1s linear infinite;
}

@keyframes spin{
0%{transform:rotate(0deg);}
100%{transform:rotate(360deg);}
}

.status{
color:#00e676;
font-weight:bold;
}
</style>

</head>

<body>

<div class="card">

<h3>⏳ Waiting for Admin Approval</h3>

<div class="loader"></div>

<p>Your booking is under review.</p>

<p class="status">Current Status: <?php echo strtoupper($status); ?></p>

<p>Please wait... this page will update automatically.</p>

<br>

<a href="grid.php" class="btn btn-light">Go to Home</a>

</div>

<!-- AUTO REFRESH EVERY 5 SECONDS -->
<script>
setTimeout(function(){
    window.location.reload();
}, 5000);
</script>

</body>

</html>