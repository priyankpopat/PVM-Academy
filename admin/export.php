<?php
include '../config.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=registrations.xls");

$result = $conn->query("SELECT * FROM registrations");

echo "Name\tAge\tCategory\tContact\tDate\n";

while($row = $result->fetch_assoc()){
    echo $row['name']."\t".
         $row['age']."\t".
         $row['category']."\t".
         $row['parent_contact']."\t".
         $row['created_at']."\n";
}
exit();
?>
