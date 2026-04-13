<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "sql212.infinityfree.com";
$user = "if0_41237630";
$pass = "PvmCricket24";
$db   = "if0_41237630_pvmacademy"; // make sure this database exists

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>