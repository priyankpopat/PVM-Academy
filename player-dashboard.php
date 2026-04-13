<?php
session_start();
include 'config.php';

if(!isset($_SESSION['player_id'])){
header("Location: player-login.php");
exit();
}

date_default_timezone_set('Asia/Kolkata');

$player_id = $_SESSION['player_id'];
$player_name = $_SESSION['player_name'];

/* PLAYER INFO */

$player = $conn->query("
SELECT name,photo,category,role
FROM registrations
WHERE id='$player_id'
")->fetch_assoc();

/* PAYMENT */

$current_month = date("F");
$current_year = date("Y");

$checkPayment = $conn->query("
SELECT id FROM monthly_fees
WHERE player_id='$player_id'
AND month='$current_month'
AND year='$current_year'
AND status='Paid'
");

$isPaid = ($checkPayment->num_rows > 0);

/* PERFORMANCE */

$performance = $conn->query("
SELECT 
COALESCE(SUM(runs),0) runs,
COALESCE(SUM(wickets),0) wickets,
COALESCE(SUM(catches),0) catches
FROM match_performance
WHERE player_id='$player_id'
")->fetch_assoc();

/* ATTENDANCE */

$month=date("m");
$year=date("Y");

$count=$conn->query("
SELECT status FROM attendance
WHERE player_id='$player_id'
AND MONTH(date)='$month'
AND YEAR(date)='$year'
");

$present=0;$absent=0;$total=0;

while($r=$count->fetch_assoc()){

$total++;

if($r['status']=="Present") $present++;
else $absent++;

}

$percentage = ($total>0)? round(($present/$total)*100):0;

/* NOTICES */

$notices=$conn->query("
SELECT title,message FROM notices
ORDER BY id DESC
LIMIT 3
");

/* COACH REMARKS */

$remarks=$conn->query("
SELECT remark,created_at FROM coach_remarks
WHERE player_id='$player_id'
ORDER BY id DESC
LIMIT 3
");

/* RECEIPTS */

$receipts=$conn->query("
SELECT receipt_no,month,year,amount,created_at
FROM fee_receipts
WHERE player_id='$player_id'
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Player Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{
background:linear-gradient(135deg,#020617,#0f172a);
color:white;
padding:20px;
}

/* ID CARD */

.id-card{

background:linear-gradient(135deg,#111827,#1e293b);

border-radius:15px;

padding:20px;

display:flex;

align-items:center;

gap:20px;

margin-bottom:25px;

box-shadow:0 10px 40px rgba(0,0,0,0.6);

}

.id-card img{

width:80px;

height:80px;

border-radius:50%;

object-fit:cover;

border:3px solid gold;

}

.id-info h2{

color:gold;

}

.update-btn{

margin-left:auto;

background:gold;

color:black;

padding:8px 14px;

border-radius:6px;

text-decoration:none;

font-weight:bold;

}

/* BUTTONS */

.buttons{

display:flex;

gap:10px;

margin-bottom:25px;

}

.btn{

flex:1;

padding:14px;

border:none;

border-radius:10px;

font-weight:bold;

cursor:pointer;

color:white;

}

.leave{background:#ff3d00;}

.academy{background:#0288d1;}

.home{background:#2e7d32;}

/* GRID */

.grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(260px,1fr));

gap:20px;

}

.card{

background:#111827;

padding:20px;

border-radius:12px;

box-shadow:0 8px 25px rgba(0,0,0,0.6);

}

.card h3{

color:gold;

margin-bottom:10px;

}

.highlight{

color:gold;

font-weight:bold;

}

/* TABLE */

table{

width:100%;

border-collapse:collapse;

}

th,td{

padding:8px;

border-bottom:1px solid #333;

font-size:13px;

text-align:center;

}

@media(max-width:700px){

.buttons{

flex-direction:column;

}

}

</style>
</head>

<body>

<!-- DIGITAL ID CARD -->

<div class="id-card">

<img src="<?php echo $player['photo']; ?>">

<div class="id-info">

<h2><?php echo $player['name']; ?></h2>

<p><?php echo $player['category']; ?> | <?php echo $player['role']; ?></p>

<p>PVM Cricket Academy</p>

</div>

<a href="update-photo.php" class="update-btn">Update Photo</a>

</div>

<!-- BUTTONS -->

<div class="buttons">

<button onclick="leaveHome()" class="btn leave">🚶 Leave Home</button>

<button onclick="reachAcademy()" class="btn academy">📍 Reached Academy</button>

<button onclick="reachHome()" class="btn home">🏠 Reached Home</button>

</div>

<!-- GRID -->

<div class="grid">

<div class="card">

<h3>💳 Fees</h3>

<?php if($isPaid){ ?>

<p style="color:lightgreen;">Paid</p>

<?php } else { ?>

<p style="color:red;">Pending</p>

<a href="payment.php">Pay Now</a>

<?php } ?>

</div>

<div class="card">

<h3>🏏 Performance</h3>

Runs: <span class="highlight"><?php echo $performance['runs']; ?></span><br>

Wickets: <span class="highlight"><?php echo $performance['wickets']; ?></span><br>

Catches: <span class="highlight"><?php echo $performance['catches']; ?></span>

</div>

<div class="card">

<h3>📊 Attendance</h3>

Present: <?php echo $present; ?><br>

Absent: <?php echo $absent; ?><br>

Percentage: <span class="highlight"><?php echo $percentage; ?>%</span>

</div>

<div class="card">

<h3>📢 Notices</h3>

<?php while($n=$notices->fetch_assoc()){ ?>

<b><?php echo $n['title']; ?></b><br>

<?php echo $n['message']; ?>

<hr>

<?php } ?>

</div>

<div class="card">

<h3>🎓 Coach Remarks</h3>

<?php while($r=$remarks->fetch_assoc()){ ?>

<?php echo $r['remark']; ?><br>

<small><?php echo $r['created_at']; ?></small>

<hr>

<?php } ?>

</div>

</div>

<!-- RECEIPTS -->

<div class="card">

<h3>🧾 Fee Receipts</h3>

<table>

<tr>

<th>No</th>
<th>Month</th>
<th>Amount</th>
<th>Date</th>
<th>View</th>

</tr>

<?php while($rec=$receipts->fetch_assoc()){ ?>

<tr>

<td><?php echo $rec['receipt_no']; ?></td>

<td><?php echo $rec['month']." ".$rec['year']; ?></td>

<td>₹ <?php echo $rec['amount']; ?></td>

<td><?php echo date("d M Y",strtotime($rec['created_at'])); ?></td>

<td>

<a href="admin/receipt.php?receipt_no=<?php echo $rec['receipt_no']; ?>" target="_blank">View</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<script>

function leaveHome(){

fetch("leave_home.php",{method:"POST"})
.then(()=>alert("Leave Home Saved"));

}

function reachAcademy(){

fetch("reach_academy.php",{method:"POST"})
.then(()=>alert("Reached Academy"));

}

function reachHome(){

fetch("reach_home.php",{method:"POST"})
.then(()=>alert("Reached Home"));

}

</script>

</body>
</html>