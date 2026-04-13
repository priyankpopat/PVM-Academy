<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

date_default_timezone_set('Asia/Kolkata');

/* MONTH SELECT */
$selected_month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
$current_year = date('Y');
$month_name = date("F", mktime(0,0,0,$selected_month,10));

/* TOTAL PLAYERS */
$total_players = $conn->query("SELECT COUNT(*) as total FROM registrations")
                      ->fetch_assoc()['total'];

/* TODAY ATTENDANCE */
$today = date("Y-m-d");
$today_attendance = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE date='$today'")
                         ->fetch_assoc()['total'];

/* MONTH TOTAL DAYS */
$total_days = $conn->query("
SELECT COUNT(DISTINCT date) as total 
FROM attendance 
WHERE MONTH(date)='$selected_month' 
AND YEAR(date)='$current_year'
")->fetch_assoc()['total'];

if(!$total_days) $total_days = 0;

/* MONTH TOTAL PRESENT */
$total_present = $conn->query("
SELECT COUNT(*) as total 
FROM attendance 
WHERE status='Present'
AND MONTH(date)='$selected_month'
AND YEAR(date)='$current_year'
")->fetch_assoc()['total'];

if(!$total_present) $total_present = 0;

/* ATTENDANCE % */
$attendance_percentage = 0;
if($total_days > 0 && $total_players > 0){
    $attendance_percentage = round(($total_present / ($total_days * $total_players)) * 100);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background: linear-gradient(135deg,#0f172a,#1e293b,#0f172a);
    background-size:400% 400%;
    animation:gradientMove 15s ease infinite;
    color:white;
}

@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* NAV */
.nav{
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(10px);
    padding:18px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.nav a{
    color:white;
    margin:0 18px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.nav a:hover{
    color:#facc15;
}

/* DROPDOWN */
.dropdown{display:inline-block;position:relative;}
.dropdown-content{
    display:none;
    position:absolute;
    background:rgba(0,0,0,0.8);
    backdrop-filter:blur(12px);
    min-width:200px;
    top:30px;
    left:0;
    border-radius:12px;
    overflow:hidden;
}
.dropdown-content a{
    display:block;
    padding:12px;
    color:white;
}
.dropdown-content a:hover{
    background:gold;
    color:black;
}
.dropdown:hover .dropdown-content{display:block;}

.container{
    padding:50px;
}

h1{
    font-size:28px;
    background:linear-gradient(90deg,#facc15,#f97316);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* BUTTONS */
.export-btn{
    display:inline-block;
    padding:10px 20px;
    border-radius:30px;
    font-weight:bold;
    text-decoration:none;
    margin-right:10px;
    transition:0.3s;
}

.player-btn{
    background:linear-gradient(45deg,#facc15,#f97316);
    color:black;
}

.att-btn{
    background:linear-gradient(45deg,#38bdf8,#6366f1);
    color:white;
}

.export-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

/* CARDS */
.cards{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
    margin-top:30px;
}

.card{
    flex:1;
    min-width:240px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:20px;
    text-align:center;
    transition:0.4s;
    border:1px solid rgba(255,255,255,0.1);
}

.card:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 15px 40px rgba(0,0,0,0.6);
}

.card h2{
    font-size:16px;
    color:#facc15;
    margin-bottom:10px;
}

.card p{
    font-size:26px;
    font-weight:bold;
}

/* TABLE */
table{
    width:100%;
    margin-top:40px;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    border-radius:15px;
    overflow:hidden;
}

th{
    background:rgba(255,255,255,0.1);
    padding:12px;
    color:#facc15;
}

td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.present{color:#22c55e;font-weight:bold;}
.absent{color:#ef4444;font-weight:bold;}

select{
    padding:8px 15px;
    border-radius:20px;
    background:rgba(255,255,255,0.1);
    border:1px solid gold;
    color:white;
}
</style>
    </head>
<body>

<div class="nav">
<a href="dashboard.php">Dashboard</a>
<a href="attendance.php">Attendance</a>
<a href="fees.php">Fees</a>
<a href="admin-reviews.php">reviews<a>
<a href="travel-report.php">travel<a>
<div class="dropdown">
<a href="#">🏏 Performance ▼</a>
<div class="dropdown-content">
<a href="create-match.php">Create Match</a>
<a href="add-performance.php">Add Performance</a>
</div>
</div>

<div class="dropdown">
<a href="#">🏆 Tournament ▼</a>
<div class="dropdown-content">
<a href="add-tournament.php">Add Tournament</a>
<a href="add-team.php">Add Team</a>
<a href="add-match.php">Add Match</a>
<a href="match-result.php">Match Result</a>
<a href="../tournaments.php" target="_blank">View Tournament</a>
   
</div>
</div>
    <div class="dropdown">
<a href="#">🏏 main part▼</a>
<div class="dropdown-content">
<a href="pending-registrations.php">Pending</a>
    <a href="unpaid-list.php">view unpaid list</a>
<a href="generate-receipt.php">Receipts</a>
<a href="players.php">Players</a>
<a href="logout.php">Logout</a>
   

</div>
</div>

<div class="container">

<h1>🏏 Admin Dashboard</h1>

<form method="GET">
<select name="month" onchange="this.form.submit()">
<?php
for($m=1;$m<=12;$m++){
$sel = ($m==$selected_month) ? "selected" : "";
echo "<option value='$m' $sel>".date("F", mktime(0,0,0,$m,10))."</option>";
}
?>
</select>
</form>

<br>

<a href="players-export.php" class="export-btn player-btn">
⬇ Export Players
</a>

<a href="export-attendance.php?month=<?php echo $selected_month; ?>" class="export-btn att-btn">
📄 Export <?php echo $month_name; ?> Attendance
</a>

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
<h2><?php echo $month_name; ?> Total Days</h2>
<p><?php echo $total_days; ?></p>
</div>

<div class="card">
<h2><?php echo $month_name; ?> Total Present</h2>
<p><?php echo $total_present; ?></p>
</div>

<div class="card">
<h2><?php echo $month_name; ?> Attendance %</h2>
<p><?php echo $attendance_percentage; ?>%</p>
</div>

</div>

<!-- DAY WISE TABLE -->
<h2 style="color:gold;margin-top:40px;">
<?php echo $month_name; ?> Day Wise Attendance
</h2>

<table>
<tr>
<th>Date</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php
$day_query = "
SELECT 
date,
SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as absent_count
FROM attendance
WHERE MONTH(date)='$selected_month'
AND YEAR(date)='$current_year'
GROUP BY date
ORDER BY date ASC
";

$day_result = mysqli_query($conn, $day_query);

while($row = mysqli_fetch_assoc($day_result)){
?>
<tr>
<td><?php echo date("d M Y", strtotime($row['date'])); ?></td>
<td class="present"><?php echo $row['present_count']; ?></td>
<td class="absent"><?php echo $row['absent_count']; ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>