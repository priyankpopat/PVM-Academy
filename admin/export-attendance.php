<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    die("Access Denied");
}

$month = date('n');
$year  = date('Y');
$monthName = date("F");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=".$monthName."_Attendance.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "No.\tPlayer Name\tTotal Present Days\n";

$query = "
SELECT r.name, COUNT(a.id) as total_days
FROM registrations r
LEFT JOIN attendance a 
ON r.id = a.player_id 
AND MONTH(a.date) = '$month'
AND YEAR(a.date) = '$year'
GROUP BY r.id
ORDER BY r.name ASC
";

$result = mysqli_query($conn, $query);

$count = 1;

while($row = mysqli_fetch_assoc($result)){
    echo $count++ . "\t" .
         $row['name'] . "\t" .
         $row['total_days'] . "\n";
}

exit;
?>