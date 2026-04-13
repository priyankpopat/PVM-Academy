<?php
session_start();
include '../config.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admins WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        if($password == $row['password']){

            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong Password!";
        }

    } else {
        $error = "Admin Not Found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
background:#0f172a;
color:white;
font-family:Segoe UI;
text-align:center;
padding-top:120px;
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
</style>
</head>
<body>

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit" name="login">Login</button>
</form>

</body>
</html>