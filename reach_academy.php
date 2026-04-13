<?php
session_start();
include 'config.php';

$player_id = $_SESSION['player_id'];

$reach_time = date("h:i A");
$date = date("Y-m-d");

mysqli_query($conn,"UPDATE player_travel 
SET reach_academy='$reach_time'
WHERE player_id='$player_id' AND travel_date='$date'");

header("Location: player-dashboard.php");
exit();
?>