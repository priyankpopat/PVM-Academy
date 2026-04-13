<?php
include 'config.php';

$admin_password = "priyank2407";

if(!isset($_GET['id'])){
    die("<h2 style='color:red;text-align:center;'>Invalid Access!</h2>");
}

$id = intval($_GET['id']);

if(isset($_POST['password'])){

    if($_POST['password'] === $admin_password){

        $conn->query("DELETE FROM pending_registrations WHERE id='$id'");

        echo "<h2 style='color:red;text-align:center;margin-top:100px;'>❌ Registration Cancelled</h2>";
        exit;

    } else {
        echo "<h3 style='color:red;text-align:center;'>❌ Wrong Password!</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Deny Registration</title>
<style>
body{background:#0f172a;color:white;text-align:center;padding:100px;font-family:Arial;}
input{padding:10px;width:250px;margin:10px;}
button{padding:10px 20px;background:red;color:white;border:none;}
</style>
</head>
<body>

<h2>Enter Password to Cancel Registration</h2>

<form method="POST">
<input type="password" name="password" placeholder="Enter Password" required><br>
<button type="submit">Confirm Cancel</button>
</form>

</body>
</html>