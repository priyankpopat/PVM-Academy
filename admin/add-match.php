<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$tournaments = $conn->query("SELECT * FROM tournaments");

if(isset($_POST['save'])){
    $tournament_id = $_POST['tournament_id'];
    $match_name = $_POST['match_name'];
    $match_date = $_POST['match_date'];

    $conn->query("INSERT INTO matches
    (tournament_id,match_name,match_date)
    VALUES ('$tournament_id','$match_name','$match_date')");
}
?>

<h2>🏏 Add Match</h2>

<form method="POST">

<select name="tournament_id" required>
<option value="">Select Tournament</option>
<?php while($t=$tournaments->fetch_assoc()){ ?>
<option value="<?php echo $t['id']; ?>">
<?php echo $t['tournament_name']; ?>
</option>
<?php } ?>
</select>

<input type="text" name="match_name" placeholder="Match Name" required>
<input type="date" name="match_date" required>

<button name="save">Save Match</button>
</form>