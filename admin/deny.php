<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

$conn->query("DELETE FROM pending_registrations WHERE id='$id'");

header("Location: pending-registrations.php");
exit();
?>