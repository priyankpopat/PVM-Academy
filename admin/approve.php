<?php
include '../config.php';

$id = $_GET['id'];

$get = mysqli_query($conn,"SELECT * FROM pending_registrations WHERE id='$id'");
$row = mysqli_fetch_assoc($get);

$name = $row['name'];
$age = $row['age'];
$category = $row['category'];
$role = $row['role'];
$parent_contact = $row['parent_contact'];
$address = $row['address'];
$username = $row['username'];
$password = $row['password'];
$photo = $row['photo'];

/* insert into registrations */

mysqli_query($conn,"INSERT INTO registrations
(name,age,category,role,parent_contact,address,username,password,photo)
VALUES
('$name','$age','$category','$role','$parent_contact','$address','$username','$password','$photo')");

/* delete from pending */

mysqli_query($conn,"DELETE FROM pending_registrations WHERE id='$id'");

echo "Player Approved Successfully";
?>