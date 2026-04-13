<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include 'config.php';

if(isset($_POST['login'])){

$login = mysqli_real_escape_string($conn,$_POST['username']);
$password = $_POST['password'];

$query="SELECT * FROM registrations
WHERE username='$login'
OR parent_contact='$login'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

$row=mysqli_fetch_assoc($result);

if(password_verify($password,$row['password'])){

$_SESSION['player_id']=$row['id'];
$_SESSION['player_name']=$row['name'];

header("Location: player-dashboard.php");
exit();

}else{

echo "Wrong Password";

}

}else{

echo "User Not Found";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Player Login</title>

<style>

body{
margin:0;
height:100vh;
background:#000;
display:flex;
justify-content:center;
align-items:center;
font-family:Segoe UI;
color:white;
}

form{
background:#111;
padding:40px;
border-radius:10px;
width:320px;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:5px;
background:#222;
color:white;
}

button{
width:100%;
padding:12px;
background:gold;
border:none;
font-weight:bold;
cursor:pointer;
}

a{
color:gold;
}

</style>

</head>

<body>

<form method="POST">

<h2>Player Login</h2>

<input type="text" name="username" placeholder="Username or Mobile Number" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

<br><br>

<a href="forgot-password.php">Forgot Password?</a>

</form>

</body>
</html>