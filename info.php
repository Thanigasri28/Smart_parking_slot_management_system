<!DOCTYPE html>
<html>

<head>

<title>Smart Parking Info</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

/* BACKGROUND */
body{
margin:0;
min-height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
color:white;
}

/* TITLE */
h1{
text-align:center;
margin-top:30px;
font-weight:700;
}

/* NAV BUTTONS */
.nav-buttons{
text-align:center;
margin-top:20px;
}

.nav-buttons a{
margin:10px;
padding:10px 20px;
border-radius:20px;
background:rgba(255,255,255,0.2);
color:white;
text-decoration:none;
font-weight:500;
transition:0.3s;
}

.nav-buttons a:hover{
background:#00c6ff;
}

/* SECTION */
.section{
background:rgba(255,255,255,0.1);
padding:30px;
border-radius:20px;
margin:40px auto;
width:80%;
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

/* SUB TITLE */
h2{
text-align:center;
margin-bottom:20px;
font-weight:600;
}

/* LIST */
ul{
line-height:1.8;
font-weight:300;
}

li{
margin-bottom:8px;
}

</style>

</head>

<body>

<h1> Smart Parking Information</h1>

<!-- NAVIGATION -->
<div class="nav-buttons">

<a href="#how">⚙️ How It Works</a>
<a href="#help">❓ Help</a>
<a href="index.php">🏠 Home</a>

</div>

<!-- HOW IT WORKS -->
<div id="how" class="section">

<h2>⚙️ How It Works</h2>

<ul>
<li>User registers and logs into the system</li>
<li>Selects an available parking slot (green)</li>
<li>Enters vehicle details and duration</li>
<li>Completes payment (UPI / Cash)</li>
<li>Slot becomes booked (red)</li>
<li>Timer starts running</li>
<li>After time ends → slot becomes expired (yellow)</li>
<li>Admin removes vehicle → slot becomes available</li>
</ul>

</div>

<!-- HELP SECTION -->
<div id="help" class="section">

<h2>❓ Help & FAQs</h2>

<ul>

<li><b>How to book a slot?</b> → Click any green slot</li>

<li><b>What do colors mean?</b></li>

<ul>
<li>🟢 Green → Available</li>
<li>🔴 Red → Booked</li>
<li>🟡 Yellow → Expired</li>
<li>🟠 Orange → Removed</li>
</ul>

<li><b>What happens after time expires?</b> → Slot becomes yellow</li>

<li><b>Who can remove vehicle?</b> → Only Admin</li>

<li><b>What are payment options?</b> → UPI or Cash</li>

</ul>

</div>

</body>

</html>