<?php
include '../config.php';

$query = mysqli_query($conn,"
SELECT r.name,t.travel_date,t.leave_home,t.reach_academy,t.reach_home
FROM player_travel t
JOIN registrations r ON r.id=t.player_id
ORDER BY t.id DESC
");
?>

<html>
<head>

<style>

body{
background:#0f172a;
color:white;
font-family:Segoe UI;
}

table{
width:95%;
margin:auto;
border-collapse:collapse;
margin-top:40px;
}

th{
background:#111827;
color:gold;
padding:14px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #333;
}

.travel{
color:#22c55e;
font-weight:bold;
}

</style>

</head>

<body>

<h2 style="color:gold;margin-left:30px;">🚗 Player Travel Report</h2>

<table>

<tr>
<th>Player Name</th>
<th>Date</th>
<th>Leave Home</th>
<th>Reach Academy</th>
<th>Travel Time</th>
<th>Reach Home</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($query)){

$travel="";

if($row['leave_home'] && $row['reach_academy']){

$start=strtotime($row['leave_home']);
$end=strtotime($row['reach_academy']);

$minutes=($end-$start)/60;

$travel=$minutes." min";

}

?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo date("d-m-Y",strtotime($row['travel_date'])); ?></td>

<td><?php echo $row['leave_home']; ?></td>

<td><?php echo $row['reach_academy']; ?></td>

<td class="travel"><?php echo $travel; ?></td>

<td><?php echo $row['reach_home']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>