<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['create'])){

    $name = mysqli_real_escape_string($conn, $_POST['match_name']);
    $date = mysqli_real_escape_string($conn, $_POST['match_date']);

    if($conn->query("INSERT INTO matches (match_name, match_date) VALUES ('$name','$date')")){
        echo "<script>alert('Match Created Successfully');</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Match</title>
</head>
<body style="background:#0f172a;color:white;font-family:Segoe UI;padding:30px;">

<h2 style="color:gold;">Create Match</h2>

<form method="POST">
<input type="text" name="match_name" placeholder="Match Name" required>
<input type="date" name="match_date" required>
<button type="submit" name="create">Create Match</button>
</form>

</body>
</html>