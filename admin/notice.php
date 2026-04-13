<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* SAVE NOTICE */
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $message = $_POST['message'];

    $conn->query("INSERT INTO coach_notices (title,message) 
                  VALUES ('$title','$message')");
}

$notices = $conn->query("SELECT * FROM coach_notices ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Notice Management</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:40px;}
h1{color:gold;}
input,textarea{width:100%;padding:10px;margin-top:10px;border:none;border-radius:6px;background:#1e293b;color:white;}
button{margin-top:15px;padding:10px 20px;background:gold;border:none;font-weight:bold;cursor:pointer;}
table{width:100%;margin-top:30px;border-collapse:collapse;}
th,td{border:1px solid #333;padding:10px;}
th{color:gold;}
</style>
</head>
<body>

<h1>📢 Notice Management</h1>

<form method="POST">
<input type="text" name="title" placeholder="Notice Title" required>
<textarea name="message" placeholder="Write Notice" required>