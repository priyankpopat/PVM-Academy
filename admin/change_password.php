<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['update'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    // Get current admin password
    $result = $conn->query("SELECT * FROM admins WHERE username='admin'");
    $admin = $result->fetch_assoc();

    if(password_verify($current, $admin['password'])){

        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE admins SET password='$new_hash' WHERE username='admin'");

        $success = "Password Updated Successfully!";
    } else {
        $error = "Current Password Incorrect!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
</head>
<body style="background:black;color:white;text-align:center;">

<h2 style="color:gold;">Change Admin Password</h2>

<?php 
if(isset($error)) echo "<p style='color:red;'>$error</p>";
if(isset($success)) echo "<p style='color:lightgreen;'>$success</p>";
?>

<form method="POST">
    <input type="password" name="current_password" placeholder="Current Password" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <button type="submit" name="update">Update Password</button>
</form>

<br>
<a href="dashboard.php" style="color:gold;">Back to Dashboard</a>

</body>
</html>
