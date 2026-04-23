<?php
include 'db.php';

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$res=$conn->query("SELECT * FROM users WHERE username='$username' AND password='$password' AND role='admin'");

if($res->num_rows>0){

header("Location: admin_dashboard.php");
exit();

}else{

$error = "Invalid Admin Login";

}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

/* BACKGROUND */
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
width:340px;
border-radius:20px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
color:white;
}

/* TITLE */
h3{
text-align:center;
font-weight:600;
}

/* INPUT */
input{
border-radius:10px !important;
}

/* BUTTON */
.btn-danger{
background:#ff1744;
border:none;
border-radius:10px;
}

.btn-danger:hover{
background:#d50000;
}

/* ERROR */
.error{
background:rgba(255,0,0,0.5);
padding:8px;
border-radius:8px;
margin-bottom:10px;
text-align:center;
}

</style>

</head>

<body>

<div class="card p-4">

<h3 class="mb-3">
<i class="fa fa-user-shield"></i> Admin Login
</h3>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<div class="mb-3">
<label>Username</label>
<input class="form-control" name="username" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" class="form-control" name="password" required>
</div>

<button class="btn btn-danger w-100" name="login">
Admin Login
</button>

</form>

</div>

</body>

</html>