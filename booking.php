<?php
session_start();
include 'db.php';
include 'mailer.php';

$slot = $_GET['slot'];

$type = (strpos($slot,'B') === 0) ? "2-wheeler" : "4-wheeler";
$price_per_hour = ($type == "2-wheeler") ? 30 : 40;
$fine_per_hour  = ($type == "2-wheeler") ? 15 : 20;

if(isset($_POST['book'])){

$name     = $_SESSION['user']; // ✅ FIX
$vehicle  = $_POST['vehicle_name'];
$duration = $_POST['duration'];
$email    = $_POST['email'];
$plate    = $_POST['number_plate'];

/* INSERT */
$conn->query("INSERT INTO bookings
(customer_name,vehicle_name,vehicle_type,slot_id,duration,start_time,status,email,number_plate,price_per_hour,fine_per_hour)
VALUES
('$name','$vehicle','$type','$slot','$duration',NOW(),'pending','$email','$plate','$price_per_hour','$fine_per_hour')");

$booking_id = $conn->insert_id;
$_SESSION['booking_id'] = $booking_id;

/* EMAIL 1: BOOKING CONFIRM */
$subject = "Parking Booking Created";

$message = "
<h2>Booking Created</h2>
<b>Slot:</b> $slot <br>
<b>Vehicle:</b> $vehicle <br>
<b>Duration:</b> $duration hrs <br>
<b>Cost/hr:</b> ₹$price_per_hour <br>
<br>Please complete payment to confirm booking.
";

sendMail($email, $subject, $message);

header("Location: payment.php");
exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Booking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
display:flex;
justify-content:center;
align-items:center;
color:white;
}

.card{
width:380px;
border-radius:20px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:20px;
}
</style>


</head>

<body>

<div class="card">

<h3 class="text-center">Book Slot <?php echo $slot; ?></h3>

<form method="post">

<input class="form-control mb-2" name="customer_name" placeholder="Customer Name" required>

<input class="form-control mb-2" name="vehicle_name" placeholder="Vehicle Name" required>

<input class="form-control mb-2" name="number_plate" placeholder="Number Plate" required>

<!-- AUTO VEHICLE TYPE -->
<input type="hidden" name="vehicle_type" value="<?php echo $type; ?>">

<!-- DURATION -->
<input class="form-control mb-2" name="duration" onkeyup="calculateCost()" placeholder="Duration (hours)" required>

<input class="form-control mb-2" name="email" placeholder="Email" required>

<!-- DISPLAY INFO -->
<p><b>Vehicle Type:</b> <?php echo $type; ?></p>
<p><b>Cost per Hour:</b> ₹<?php echo $price_per_hour; ?></p>

<!-- LIVE COST -->
<p id="cost" style="color:#00e676;"></p>

<button class="btn btn-success w-100" name="book">Book Now</button>
<script>
const pricePerHour = <?php echo $price_per_hour; ?>;
const finePerHour  = <?php echo $fine_per_hour; ?>;

document.querySelector("input[name='duration']").addEventListener("input", function(){

    let hours = this.value;

    if(hours && hours > 0){

        let total = hours * pricePerHour;

        document.getElementById("cost").innerHTML = 
        "Estimated Cost: ₹" + total + 
        "<br>Fine after expiry: ₹" + finePerHour + "/hr";

    }else{
        document.getElementById("cost").innerHTML = "";
    }

});
</script>
</form>

</div>

</body>
</html>