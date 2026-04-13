<?php
include '../config.php';

$match_id = $_GET['match_id'];

$match = $conn->query("SELECT team1_name, team2_name FROM matches WHERE id='$match_id'")
               ->fetch_assoc();

if($match){
?>

<select name="winner" required>
<option value="">Select Winner</option>
<option value="<?php echo $match['team1_name']; ?>">
<?php echo $match['team1_name']; ?>
</option>
<option value="<?php echo $match['team2_name']; ?>">
<?php echo $match['team2_name']; ?>
</option>
</select>

<?php } ?>