<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

date_default_timezone_set('Asia/Kolkata');

/* TOTAL PLAYERS */
$total_players = $conn->query("SELECT COUNT(*) as total FROM registrations")
                      ->fetch_assoc()['total'];

/* TODAY ATTENDANCE */
$today = date("Y-m-d");
$today_attendance = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE date='$today'")
                         ->fetch_assoc()['total'];

/* CURRENT MONTH PAID */
$current_month = date("F");
$current_year  = date("Y");

$total_paid = $conn->query("
SELECT COUNT(*) as total 
FROM monthly_fees 
WHERE month='$current_month' 
AND year='$current_year' 
AND status='Paid'
")->fetch_assoc()['total'];

/* ================= RECEIPT SECTION ================= */

/* TOTAL RECEIPTS */
$total_receipts = $conn->query("SELECT COUNT(*) as total FROM fee_receipts")
                       ->fetch_assoc()['total'];

/* TOTAL RECEIPT COLLECTION */
$total_receipt_amount = $conn->query("SELECT SUM(amount) as total FROM fee_receipts")
                             ->fetch_assoc()['total'];

/* RECENT 5 RECEIPTS */
$recent_receipts = $conn->query("
SELECT r.*, p.name 
FROM fee_receipts r
JOIN registrations p ON r.player_id = p.id
ORDER BY r.id DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#0f172a;
    color:white;
}

.nav{
    background:#111;
    padding:15px;
    text-align:center;
}
.nav a{
    color:white;
    margin:0 20px;
    text-decoration:none;
    font-weight:bold;
}
.nav a:hover{
    color:gold;
}

.container{
    padding:40px;
}

h1{
    color:gold;
}

.cards{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
    margin-top:30px;
}

.card{
    background:#111;
    padding:30px;
    border-radius:10px;
    width:250px;
    text-align:center;
    box-shadow:0 0 15px rgba(255,215,0,0.2);
}

.card h2{
    color:gold;
    margin:10px 0;
}

.card p{
    font-size:22px;
    font-weight:bold;
}

.low-table{
    margin-top:50px;
    width:100%;
    border-collapse:collapse;
}
.low-table th, .low-table td{
    border:1px solid #444;
    padding:10px;
    text-align:center;
}
.low-table th{
    background:#111;
}
.red{
    color:red;
    font-weight:bold;
}
.green{
    color:lightgreen;
}
</style>
</head>
<body>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="attendance.php">Attendance</a>
    <a href="fees.php">Fees</a>
    <a href="generate-receipt.php">Generate Receipt</a>
    <a href="players.php">Players</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<h1>🏏 Admin Dashboard</h1>

<div class="cards">

<div class="card">
<h2>Total Players</h2>
<p><?php echo $total_players; ?></p>
</div>

<div class="card">
<h2>Today's Attendance</h2>
<p><?php echo $today_attendance; ?></p>
</div>

<div class="card">
<h2>This Month Paid</h2>
<p><?php echo $total_paid; ?></p>
</div>

<div class="card">
<h2>Total Receipts</h2>
<p><?php echo $total_receipts; ?></p>
</div>

<div class="card">
<h2>Receipt Collection</h2>
<p>₹ <?php echo $total_receipt_amount ? $total_receipt_amount : 0; ?></p>
</div>

</div>

<!-- ================= LOW ATTENDANCE ================= -->

<h2 style="margin-top:60px;color:gold;">
⚠ Low Attendance Players (Below 70%)
</h2>

<table class="low-table">
<tr>
<th>Player</th>
<th>Attendance %</th>
</tr>

<?php
$month = date("m");
$year  = date("Y");

$players = $conn->query("SELECT id, name FROM registrations ORDER BY name ASC");
$found = false;

while($p = $players->fetch_assoc()){

    $pid = $p['id'];

    $result = $conn->query("
        SELECT status FROM attendance
        WHERE player_id='$pid'
        AND MONTH(date)='$month'
        AND YEAR(date)='$year'
    ");

    $present = 0;
    $total = 0;

    while($row = $result->fetch_assoc()){
        $total++;
        if($row['status']=="Present"){
            $present++;
        }
    }

    if($total > 0){
        $percentage = round(($present/$total)*100);

        if($percentage < 70){
            $found = true;
            echo "<tr>
                    <td>{$p['name']}</td>
                    <td class='red'>{$percentage}%</td>
                  </tr>";
        }
    }
}

if(!$found){
    echo "<tr>
            <td colspan='2' class='green'>
            ✅ All players above 70% attendance
            </td>
          </tr>";
}
?>
</table>

<!-- ================= RECENT RECEIPTS ================= -->

<h2 style="margin-top:60px;color:gold;">
🧾 Recent Receipts
</h2>

<table class="low-table">
<tr>
<th>Receipt No</th>
<th>Player</th>
<th>Month</th>
<th>Amount</th>
<th>Date</th>
<th>View</th>
</tr>

<?php while($r = $recent_receipts->fetch_assoc()){ ?>
<tr>
<td><?php echo $r['receipt_no']; ?></td>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['month']." ".$r['year']; ?></td>
<td class="green">₹ <?php echo $r['amount']; ?></td>
<td><?php echo date("d-m-Y", strtotime($r['created_at'])); ?></td>
<td>
<a href="receipt.php?receipt_no=<?php echo $r['receipt_no']; ?>" 
   target="_blank" style="color:gold;">
View
</a>
</td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>






<?php
session_start();
include 'config.php';

if(!isset($_SESSION['player_id'])){
    header("Location: player-login.php");
    exit();
}

$player_id = $_SESSION['player_id'];

$attendance = $conn->query("
SELECT date, time, status 
FROM attendance 
WHERE player_id='$player_id'
ORDER BY date DESC
");
?>

<h2>My Attendance</h2>

<table border="1" width="100%">
<tr>
<th>Date</th>
<th>Status</th>
<th>Time</th>
</tr>

<?php while($row = $attendance->fetch_assoc()){ ?>
<tr>
<td><?php echo date("d M Y", strtotime($row['date'])); ?></td>
<td style="color:<?php echo ($row['status']=="Present") ? "lightgreen" : "red"; ?>">
<?php echo $row['status']; ?>
</td>
<td><?php echo date("h:i A", strtotime($row['time'])); ?></td>
</tr>
<?php } ?>

</table>