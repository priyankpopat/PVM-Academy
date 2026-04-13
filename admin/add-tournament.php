<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $start = $_POST['start'];
    $end = $_POST['end'];

    $conn->query("INSERT INTO tournaments 
    (tournament_name,start_date,end_date) 
    VALUES ('$name','$start','$end')");
}
?>

<h2>🏆 Add Tournament</h2>

<form method="POST">
<input type="text" name="name" placeholder="Tournament Name" required>
<input type="date" name="start" required>
<input type="date" name="end" required>
<button name="save">Save</button>
</form>