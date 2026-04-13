<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['save'])){

    foreach($_POST['runs'] as $player_id => $runs){

        $runs    = intval($runs);
        $wickets = intval($_POST['wickets'][$player_id]);
        $catches = intval($_POST['catches'][$player_id]);

        if($runs > 0 || $wickets > 0 || $catches > 0){

            $conn->query("
                INSERT INTO match_performance
                (player_id, runs, wickets, catches)
                VALUES ('$player_id','$runs','$wickets','$catches')
            ");
        }
    }

    $message = "<span style='color:lightgreen;'>Performance Saved Successfully ✅</span>";
}

$players = $conn->query("SELECT id,name FROM registrations ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Performance</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:30px;}
h2{color:gold;}
input{width:80px;padding:5px;margin:3px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #444;padding:8px;text-align:center;}
button{padding:8px 18px;background:gold;border:none;font-weight:bold;}
</style>
</head>
<body>

<h2>🎯 Add Match Performance (All Players)</h2>
<?php echo $message; ?>

<form method="POST">

<table>
<tr>
<th>Player</th>
<th>Runs</th>
<th>Wickets</th>
<th>Catches</th>
</tr>

<?php while($p=$players->fetch_assoc()){ ?>
<tr>
<td><?php echo $p['name']; ?></td>
<td><input type="number" name="runs[<?php echo $p['id']; ?>]" value="0"></td>
<td><input type="number" name="wickets[<?php echo $p['id']; ?>]" value="0"></td>
<td><input type="number" name="catches[<?php echo $p['id']; ?>]" value="0"></td>
</tr>
<?php } ?>

</table>

<br>
<button type="submit" name="save">Save All Performance</button>
</form>

</body>
</html>