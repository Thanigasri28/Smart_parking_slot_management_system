<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if($result->num_rows > 0){
        $_SESSION['user'] = $username;
        header("Location: grid.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

/* BLUE BACKGROUND */
body{
margin:0;
height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364,#00c6ff,#0072ff);
font-family:'Poppins', sans-serif;
display:flex;
justify-content:center;
align-items:center;
}

/* FORM BOX */
.form-box{
width:340px;
padding:30px;
border-radius:20px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
color:white;
text-align:center;
}

/* TITLE */
.title{
font-size:26px;
font-weight:700;
margin-bottom:15px;
}

/* INPUT */
input{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:10px;
outline:none;
}

/* BUTTON */
button{
width:100%;
padding:10px;
border:none;
border-radius:10px;
background:#00c6ff;
color:white;
font-weight:bold;
transition:0.3s;
}

button:hover{
background:#0072ff;
}

/* ERROR */
.error{
background:rgba(255,0,0,0.5);
padding:8px;
border-radius:8px;
margin-bottom:10px;
}

/* LINK */
.link{
margin-top:10px;
font-size:14px;
}

.link a{
color:white;
text-decoration:underline;
}

</style>

</head>

<body>

<div class="form-box">

<div class="title">User Login</div>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

<div class="link">
Don't have an account? <a href="register.php">Register</a>
</div>

</div>

</body>

</html>