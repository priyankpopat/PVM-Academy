<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    die("Access Denied");
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Players_List.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "No.\tPlayer Name\tRole\n";

$result = mysqli_query($conn, "SELECT name, role FROM registrations ORDER BY name ASC");

$count = 1;

while($row = mysqli_fetch_assoc($result)){
    echo $count++ . "\t" .
         $row['name'] . "\t" .
         $row['role'] . "\n";
}

exit;
?>