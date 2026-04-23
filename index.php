<!DOCTYPE html>
<html>

<head>

<title>Smart Parking System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>

body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
}

/* HEADER */
.header{
text-align:center;
color:white;
padding:20px;
}

.title{
font-size:34px;
font-weight:700;
}

.subtitle{
font-size:16px;
}

/* MAIN */
.main{
height:calc(100vh - 120px);
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
}

/* GRID */
.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
width:60%;
}

/* CARD */
.card-box{
height:150px;
border-radius:20px;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
color:white;
font-size:18px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 20px rgba(0,0,0,0.3);
transition:0.3s;
}

.card-box:hover{
transform:scale(1.05);
}

/* ICON */
.icon{
font-size:35px;
margin-bottom:10px;
}

/* COLORS */
.login{ border-left:5px solid #00c6ff; }
.admin{ border-left:5px solid #ff1744; }
.info{ border-left:5px solid #00bcd4; }

/* FOOTER */
.footer{
position:absolute;
bottom:20px;
width:100%;
text-align:center;
color:white;
}

a{
text-decoration:none;
}

</style>

</head>

<body>

<div class="header">
<div class="title">SMART PARKING SYSTEM</div>
<div class="subtitle">Efficient • Smart • Fast</div>
</div>

<div class="main">

<div class="grid">

<a href="login.php">
<div class="card-box login">
<i class="fa fa-user icon"></i>
User Login
</div>
</a>

<a href="admin_login.php">
<div class="card-box admin">
<i class="fa fa-user-shield icon"></i>
Admin Login
</div>
</a>

<a href="info.php">
<div class="card-box info">
<i class="fa fa-info-circle icon"></i>
Info / Help
</div>
</a>

</div>

</div>

<div class="footer">
© 2026 Smart Parking System | Developed by PST Team
</div>

</body>

</html>