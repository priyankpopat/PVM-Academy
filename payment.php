<?php
session_start();
include 'config.php';

if(!isset($_SESSION['player_id'])){
    header("Location: player-login.php");
    exit();
}

date_default_timezone_set('Asia/Kolkata');

$player_id = $_SESSION['player_id'];
$current_month = date("F");
$current_year  = date("Y");

$message = "";

/* CHECK IF ALREADY REQUESTED */
$check = $conn->query("
SELECT id FROM monthly_fees
WHERE player_id='$player_id'
AND month='$current_month'
AND year='$current_year'
");

if($check->num_rows > 0){
    $message = "already";
}

/* ONLINE PAYMENT */
if(isset($_POST['online_payment']) && $message==""){

    $conn->query("
    INSERT INTO monthly_fees (player_id, month, year, status)
    VALUES ('$player_id','$current_month','$current_year','Pending')
    ");

    $message = "success";
}

/* OFFLINE PAYMENT */
if(isset($_POST['offline_payment']) && $message==""){

    $conn->query("
    INSERT INTO monthly_fees (player_id, month, year, status)
    VALUES ('$player_id','$current_month','$current_year','Pending')
    ");

    $message = "success";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fees</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;text-align:center;padding:40px;}
.container{background:#1e293b;padding:30px;border-radius:10px;max-width:450px;margin:auto;}
h2{color:gold;}
button{
padding:12px 25px;
border:none;
cursor:pointer;
font-weight:bold;
border-radius:6px;
margin-top:10px;
}
.online{background:gold;color:black;}
.offline{background:#444;color:white;}
.success{background:green;padding:15px;border-radius:8px;margin-top:20px;}
.warning{background:orange;padding:15px;border-radius:8px;margin-top:20px;}
</style>
</head>
<body>

<div class="container">
<h2>💳 Monthly Fees</h2>
<p><?php echo $current_month." ".$current_year; ?></p>

<?php if($message=="success"){ ?>

<div class="success">
✅ Thank You! Your Payment Request Sent.<br>
Admin will verify shortly.
</div>

<?php } elseif($message=="already"){ ?>

<div class="warning">
⚠ Payment Already Requested For This Month.
</div>

<?php } else { ?>

<!-- ONLINE -->
<h3>📱 Online Payment</h3>
<img src="upi-qr.jpeg" width="200"><br>

<form method="POST">
<button type="submit" name="online_payment" class="online">
Submit Online Payment
</button>
</form>

<hr style="margin:30px 0;border:1px solid #444;">

<!-- OFFLINE -->
<h3>💵 Cash / Direct Payment</h3>

<form method="POST">
<button type="submit" name="offline_payment" class="offline">
I Have Paid Offline
</button>
</form>

<?php } ?>

<br><br>
<a href="player-dashboard.php" style="color:gold;">⬅ Back to Dashboard</a>

</div>

</body>
</html>