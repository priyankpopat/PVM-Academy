<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$players = $conn->query("SELECT id,name FROM registrations ORDER BY name ASC");

if(isset($_POST['generate'])){

    $player_id = $_POST['player_id'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $amount = $_POST['amount'];
    $mode = $_POST['mode'];

    /* ===== SERIAL RECEIPT NUMBER START FROM 1 ===== */

    $last = $conn->query("SELECT id FROM fee_receipts ORDER BY id DESC LIMIT 1");

    if($last->num_rows > 0){
        $last_id = $last->fetch_assoc()['id'] + 1;
    }else{
        $last_id = 1;
    }

    $receipt_no = "PVM-" . $last_id;

    $conn->query("INSERT INTO fee_receipts 
    (player_id,month,year,amount,payment_mode,receipt_no)
    VALUES 
    ('$player_id','$month','$year','$amount','$mode','$receipt_no')");

    header("Location: receipt.php?receipt_no=".$receipt_no);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Generate Receipt</title>
<style>
body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
    padding:30px;
}
h2{color:gold;}
input,select{
    padding:8px;
    margin:8px;
    width:250px;
}
button{
    padding:8px 20px;
    background:gold;
    border:none;
    cursor:pointer;
    font-weight:bold;
}
</style>
</head>
<body>

<h2>Generate Fees Receipt</h2>

<form method="POST">

<select name="player_id" required>
<option value="">Select Player</option>
<?php while($p=$players->fetch_assoc()){ ?>
<option value="<?php echo $p['id']; ?>">
<?php echo $p['name']; ?>
</option>
<?php } ?>
</select><br>

<select name="month" required>
<option>January</option>
<option>February</option>
<option>March</option>
<option>April</option>
<option>May</option>
<option>June</option>
<option>July</option>
<option>August</option>
<option>September</option>
<option>October</option>
<option>November</option>
<option>December</option>
</select><br>

<input type="number" name="year" value="<?php echo date('Y'); ?>" required><br>

<input type="number" name="amount" value="900" required><br>

<select name="mode">
<option>Cash</option>
<option>Online</option>
</select><br>

<button type="submit" name="generate">Generate Receipt</button>

</form>

</body>
</html>