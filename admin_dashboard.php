<?php
include 'db.php';

/* COUNTS */
$total = $conn->query("SELECT COUNT(*) as t FROM slots")->fetch_assoc()['t'];
$booked = $conn->query("SELECT COUNT(*) as b FROM slots WHERE status='booked'")->fetch_assoc()['b'];
$available = $conn->query("SELECT COUNT(*) as a FROM slots WHERE status='available'")->fetch_assoc()['a'];
$expired = $conn->query("SELECT COUNT(*) as e FROM slots WHERE status='waiting'")->fetch_assoc()['e'];
?>
<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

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
margin:20px 0;
font-weight:600;
}

.card{
border-radius:20px;
padding:20px;
color:white;
text-align:center;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
transition:0.3s;
}

.card:hover{ transform:scale(1.05); }

.c1{ border-left:5px solid #00c6ff; }
.c2{ border-left:5px solid #ff1744; }
.c3{ border-left:5px solid #00c853; }
.c4{ border-left:5px solid #ff9800; }

.chart-box{
background:rgba(255,255,255,0.1);
border-radius:20px;
padding:20px;
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.table-box{
background:rgba(255,255,255,0.1);
border-radius:20px;
padding:20px;
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

table{ background:white; border-radius:10px; }

thead{ background:#0072ff; color:white; }

tbody tr:hover{ background:#e3f2fd; }

.badge-booked{ background:#ff1744; }
.badge-available{ background:#00c853; }
.badge-expired{ background:#ff9800; }

canvas{ height:250px !important; }
</style>

</head>

<body>

<div class="container">

<h2> Smart Parking Dashboard</h2>

<!-- CARDS -->
<div class="row text-center mb-4">

<div class="col-md-3">
<div class="card c1">
<h6>Total Slots</h6>
<h2><?php echo $total; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card c2">
<h6>Booked</h6>
<h2><?php echo $booked; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card c3">
<h6>Available</h6>
<h2><?php echo $available; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card c4">
<h6>Expired</h6>
<h2><?php echo $expired; ?></h2>
</div>
</div>

</div>

<!-- GRAPH -->
<div class="row mb-4">
<div class="col-md-8 offset-md-2">

<div class="chart-box">
<h5 class="text-center text-white mb-3">Slot Status Overview</h5>
<canvas id="barChart"></canvas>
</div>

</div>
</div>
<div style="text-align:right; margin-bottom:15px;">
<a href="clear_history.php" 
onclick="return confirm('Are you sure to clear all booking history?')" 
class="btn btn-danger">
🗑 Clear Booking History
</a>
</div>
<!-- TABLE -->
<h4 class="text-white mb-3">📋 Booking Details</h4>

<div class="table-box">

<table class="table table-bordered text-center">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Vehicle</th>
<th>Plate</th>
<th>Slot</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res=$conn->query("SELECT * FROM bookings ORDER BY id DESC");

while($row=$res->fetch_assoc()){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['vehicle_name']; ?></td>
<td><?php echo $row['number_plate']; ?></td>
<td><?php echo $row['slot_id']; ?></td>

<td>
<?php
if($row['status']=='booked'){
echo "<span class='badge badge-booked'>Booked</span>";
}
elseif($row['status']=='completed'){
echo "<span class='badge badge-available'>Completed</span>";
}
else{
echo "<span class='badge badge-expired'>Expired</span>";
}
?>
</td>

<td>
<?php if($row['status']=='booked'){ ?>
<a href="admin_remove.php?slot=<?php echo $row['slot_id']; ?>" 
class="btn btn-warning btn-sm">Vacate</a>
<?php } else { echo "-"; } ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<!-- FIXED CHART SCRIPT -->
<script>
const ctx = document.getElementById('barChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Booked','Available','Expired'],
        datasets: [{
            label: 'Slots',
            data: [<?php echo $booked; ?>, <?php echo $available; ?>, <?php echo $expired; ?>],
            backgroundColor: [
                '#ff1744',
                '#00c853',
                '#ff9800'
            ]
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{ display:false }
        },
        scales:{
            x:{
                ticks:{ color:'#fff' },
                grid:{ color:'rgba(255,255,255,0.1)' }
            },
            y:{
                beginAtZero:true,
                ticks:{ color:'#fff' },
                grid:{ color:'rgba(255,255,255,0.1)' }
            }
        }
    }
});
</script>

</body>
</html>