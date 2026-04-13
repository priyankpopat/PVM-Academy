<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$fees_amount = 900;

$selected_month = isset($_GET['month']) ? $_GET['month'] : date("F");
$selected_year  = isset($_GET['year']) ? $_GET['year'] : date("Y");

/* ===== MARK PAID SAFE VERSION ===== */
if(isset($_POST['mark_paid'])){

    $player_id = intval($_POST['player_id']);
    $month     = $_POST['month'];
    $year      = $_POST['year'];

    $check = $conn->query("
        SELECT id FROM monthly_fees
        WHERE player_id='$player_id'
        AND month='$month'
        AND year='$year'
    ");

    if($check->num_rows > 0){
        $conn->query("
            UPDATE monthly_fees
            SET status='Paid'
            WHERE player_id='$player_id'
            AND month='$month'
            AND year='$year'
        ");
    } else {
        $conn->query("
            INSERT INTO monthly_fees (player_id, month, year, status)
            VALUES ('$player_id','$month','$year','Paid')
        ");
    }

    header("Location: fees.php?month=$month&year=$year");
    exit();
}

/* ===== TOTAL PLAYERS ===== */
$total_players = $conn->query("
SELECT COUNT(*) as total FROM registrations
")->fetch_assoc()['total'];

/* ===== TOTAL PAID ===== */
$total_paid = $conn->query("
SELECT COUNT(DISTINCT player_id) as total_paid
FROM monthly_fees
WHERE month='$selected_month'
AND year='$selected_year'
AND status='Paid'
")->fetch_assoc()['total_paid'];

$total_unpaid = $total_players - $total_paid;
$total_collection = $total_paid * $fees_amount;

/* ===== PLAYER LIST ===== */
$result = $conn->query("
SELECT r.id, r.name, r.role,
(SELECT status FROM monthly_fees
 WHERE player_id=r.id
 AND month='$selected_month'
 AND year='$selected_year'
 LIMIT 1) AS fee_status
FROM registrations r
ORDER BY r.name ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Fees Management</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:30px;}
h2{color:gold;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border:1px solid #444;text-align:center;}
th{background:#111;}
button{padding:6px 12px;background:gold;border:none;cursor:pointer;}
select{padding:6px;}
.paid{color:lightgreen;font-weight:bold;}
.unpaid{color:red;font-weight:bold;}
.summary{background:#111;padding:15px;border-radius:10px;margin-top:20px;}
</style>
</head>
<body>

<h2>🏏 Fees Management - <?php echo $selected_month . " " . $selected_year; ?></h2>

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

<div class="summary">
<p>👥 Total Players: <b><?php echo $total_players; ?></b></p>
<p>✅ Paid Players: <b style="color:lightgreen;"><?php echo $total_paid; ?></b></p>
<p>❌ Unpaid Players: <b style="color:red;"><?php echo $total_unpaid; ?></b></p>
<p>💰 Total Collection: <b style="color:gold;">₹<?php echo $total_collection; ?></b></p>
</div>

<table>
<tr>
<th>Player</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){
$status = $row['fee_status'] ? $row['fee_status'] : "Unpaid";
?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['role']; ?></td>
<td class="<?php echo strtolower($status); ?>">
<?php echo $status; ?>
</td>
<td>
<?php if($status != "Paid"){ ?>
<form method="POST">
<input type="hidden" name="player_id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="month" value="<?php echo $selected_month; ?>">
<input type="hidden" name="year" value="<?php echo $selected_year; ?>">
<button name="mark_paid">Mark Paid</button>
</form>
<?php } else { echo "-"; } ?>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>