<?php
include 'config.php';

$message = "";

if(isset($_POST['reset'])){

    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    $check = $conn->query("SELECT id FROM registrations WHERE username='$username'");

    if($check->num_rows > 0){

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        $conn->query("UPDATE registrations SET password='$hashed' WHERE username='$username'");

        $message = "✅ Password Updated Successfully. Now Login.";
    } else {
        $message = "❌ Username Not Found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
    text-align:center;
    padding:100px;
}
input{
    padding:10px;
    margin:10px;
    width:250px;
}
button{
    padding:10px 20px;
    background:gold;
    border:none;
    cursor:pointer;
}
.msg{
    margin-top:20px;
    font-weight:bold;
}
</style>
</head>
<body>

<h2>Forgot Password</h2>

<form method="POST">
<input type="text" name="username" placeholder="Enter Username" required><br>
<input type="password" name="new_password" placeholder="Enter New Password" required><br>
<button type="submit" name="reset">Reset Password</button>
</form>

<div class="msg"><?php echo $message; ?></div>

<br>
<a href="player-login.php" style="color:gold;">Back to Login</a>

</body>
</html>