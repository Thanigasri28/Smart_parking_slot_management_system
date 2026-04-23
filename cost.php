<?php
include 'db.php';

/* GET BOOKING ID */
$booking_id = $_GET['id'];

/* FETCH BOOKING */
$res = $conn->query("SELECT * FROM bookings WHERE id=$booking_id");
$row = $res->fetch_assoc();

/* CHECK DATA */
if(!$row){
    echo "No booking found";
    exit();
}

/* FETCH VALUES */
$start_time = strtotime($row['start_time']);
$duration = $row['duration']; // in HOURS
$price_per_hour = $row['price_per_hour'];

/* CALCULATE END TIME */
$end_time = $start_time + ($duration * 3600);

/* CURRENT TIME */
$current_time = time();

/* BASE COST */
$base_cost = $duration * $price_per_hour;

/* EXTRA COST */
$extra_cost = 0;

if ($current_time > $end_time) {

    $extra_minutes = ($current_time - $end_time) / 60;
    $extra_hours = ceil($extra_minutes / 60);

    $fine_per_hour = $row['fine_per_hour'];

    $extra_cost = $extra_hours * $fine_per_hour;
}

/* TOTAL COST */
$total_cost = $base_cost + $extra_cost;
?>

<h4>Base Cost: ₹<?php echo $base_cost; ?></h4>
<h4>Extra Cost: ₹<?php echo $extra_cost; ?></h4>
<h3>Total Cost: ₹<?php echo $total_cost; ?></h3>