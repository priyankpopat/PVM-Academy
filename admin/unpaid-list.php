<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$selected_month = isset($_GET['month']) ? $_GET['month'] : date("F");
$selected_year  = isset($_GET['year']) ? $_GET['year'] : date("Y");

/* FETCH UNPAID PLAYERS */
$result = $conn->query("
SELECT r.id, r.name, r.role
FROM registrations r
LEFT JOIN monthly_fees mf 
ON r.id = mf.player_id 
AND mf.month='$selected_month'
AND mf.year='$selected_year'
WHERE mf.status IS NULL 
OR mf.status!='Paid'
ORDER BY r.name ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Unpaid Players</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:30px;}
h2{color:gold;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border:1px solid #444;text-align:center;}
th{background:#111;}
.unpaid{color:red;font-weight:bold;}
select{padding:6px;}
button{padding:6px 12px;background:gold;border:none;cursor:pointer;}
</style>
</head>
<body>

<h2>❌ Unpaid Players - <?php echo $selected_month." ".$selected_year; ?></h2>

<form method="GET">
<select name="month">
<?php
$months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
foreach($months as $m){
    $sel = ($m==$selected_month) ? "selected" : "";
    echo "<option value='$m' $sel>$m</option>";
}
?>
</select>

<select name="year">
<?php
$current_year = date("Y");
for($y=$current_year; $y>=2023; $y--){
    $sel = ($y==$selected_year) ? "selected" : "";
    echo "<option value='$y' $sel>$y</option>";
}
?>
</select>

<button type="submit">View</button>
</form>

<table>
<tr>
<th>Player Name</th>
<th>Role</th>
<th>Status</th>
</tr>

<?php
if($result->num_rows > 0){
while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['role']; ?></td>
<td class="unpaid">Unpaid</td>
</tr>
<?php }
} else {
echo "<tr><td colspan='3'>All Players Paid ✅</td></tr>";
}
?>

</table>

<br>
<a href="fees.php" style="color:gold;">Back to Fees</a>

</body>
</html>