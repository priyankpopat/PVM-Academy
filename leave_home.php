<?php
session_start();
include 'config.php';

$player_id = $_SESSION['player_id'];

$leave_time = date("h:i A");
$date = date("Y-m-d");

mysqli_query($conn,"INSERT INTO player_travel(player_id,leave_home,travel_date)
VALUES('$player_id','$leave_time','$date')");

header("Location: player-dashboard.php");
exit();
?>