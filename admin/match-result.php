<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* SAVE RESULT */
if(isset($_POST['save_result'])){

    $match_id = $_POST['match_id'];
    $team1_score = $_POST['team1_score'];
    $team2_score = $_POST['team2_score'];
    $player_of_match = $_POST['player_of_match'];

    // AUTO WINNER LOGIC
    $match = $conn->query("SELECT team1_name, team2_name FROM matches WHERE id='$match_id'")->fetch_assoc();

    if($team1_score > $team2_score){
        $winner = $match['team1_name'];
    } elseif($team2_score > $team1_score){
        $winner = $match['team2_name'];
    } else {
        $winner = "Match Draw";
    }

    $conn->query("UPDATE matches SET
        team1_score='$team1_score',
        team2_score='$team2_score',
        winner='$winner',
        player_of_match='$player_of_match',
        status='Completed'
        WHERE id='$match_id'
    ");
}

/* FETCH MATCHES */
$matches = $conn->query("SELECT * FROM matches ORDER BY match_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Match Result</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
background:#0f172a;
color:white;
font-family:Segoe UI;
padding:40px;
}

h2{color:gold;margin-bottom:30px;}

form{
background:#1e293b;
padding:25px;
border-radius:12px;
max-width:500px;
}

select,input{
width:100%;
padding:10px;
margin-top:10px;
border:none;
border-radius:6px;
background:#111827;
color:white;
}

button{
margin-top:15px;
padding:10px;
background:gold;
border:none;
font-weight:bold;
cursor:pointer;
}

button:hover{background:#facc15;}
</style>
</head>
<body>

<h2>🏏 Add Match Result</h2>

<form method="POST">

<select name="match_id" required>
<option value="">Select Match</option>
<?php while($m = $matches->fetch_assoc()){ ?>
<option value="<?php echo $m['id']; ?>">
<?php echo $m['match_name']; ?> (<?php echo $m['match_date']; ?>)
</option>
<?php } ?>
</select>

<input type="number" name="team1_score" placeholder="Team 1 Score" required>
<input type="number" name="team2_score" placeholder="Team 2 Score" required>

<input type="text" name="player_of_match" placeholder="Player of the Match" required>

<button type="submit" name="save_result">Save Result</button>

</form>

</body>
</html>