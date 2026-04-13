<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$players = $conn->query("SELECT id,name FROM registrations");

if(isset($_POST['save'])){
    $player_id = $_POST['player_id'];
    $remark = $_POST['remark'];
    $conn->query("INSERT INTO coach_remarks (player_id,remark) VALUES ('$player_id','$remark')");
}
?>

<h2>📝 Add Coach Remark</h2>

<form method="POST">
<select name="player_id">
<?php while($p=$players->fetch_assoc()){ ?>
<option value="<?php echo $p['id']; ?>">
<?php echo $p['name']; ?>
</option>
<?php } ?>
</select>

<textarea name="remark" required>