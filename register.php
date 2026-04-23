<?php
include 'db.php';

if(isset($_POST['register'])){

$username=$_POST['username'];
$password=$_POST['password'];

$conn->query("INSERT INTO users(username,password,role) VALUES('$username','$password','user')");

header("Location: login.php");
exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

/* BLUE MODERN BACKGROUND */
body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
display:flex;
justify-content:center;
align-items:center;
}

/* GLASS CARD */
.card{
width:350px;
border-radius:20px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
color:white;
}

/* TITLE */
h3{
font-weight:600;
}

/* INPUT */
input{
border-radius:10px !important;
}

/* BUTTON */
.btn-success{
background:#00c6ff;
border:none;
border-radius:10px;
}

.btn-success:hover{
background:#0072ff;
}

/* LINK */
a{
color:white;
text-decoration:underline;
}

</style>

</head>

<body>

<div class="card p-4">

<h3 class="text-center mb-4">
<i class="fa fa-user-plus"></i> Register
</h3>

<form method="post">

<div class="mb-3">
<label>Username</label>
<input class="form-control" name="username" placeholder="Enter Username" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" class="form-control" name="password" placeholder="Enter Password" required>
</div>

<button class="btn btn-success w-100" name="register">
<i class="fa fa-user-plus"></i> Register
</button>

</form>

<p class="text-center mt-3">
Already have account?
<a href="login.php">Login</a>
</p>

</div>

</body>

</html>