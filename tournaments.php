<?php
include 'config.php';
$tournaments = $conn->query("SELECT * FROM tournaments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>PVM Elite Tournaments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
margin:0;
font-family:Segoe UI;
background:#0f172a;
color:white;
padding:30px;
overflow-x:hidden;
}

/* STADIUM LIGHT EFFECT */
body:before{
content:"";
position:fixed;
width:100%;
height:100%;
background:radial-gradient(circle at 50% -20%, rgba(255,215,0,0.15), transparent 60%);
z-index:-1;
}

/* PAGE TITLE */
h2{
text-align:center;
color:gold;
font-size:32px;
margin-bottom:50px;
text-shadow:0 0 15px gold;
}

/* TOURNAMENT CARD */
.tournament-card{
background:#1e293b;
padding:30px;
border-radius:20px;
margin-bottom:60px;
box-shadow:0 0 40px rgba(255,215,0,0.1);
animation:fadeUp 1s ease forwards;
}

@keyframes fadeUp{
from{transform:translateY(30px);opacity:0;}
to{transform:translateY(0);opacity:1;}
}

.tournament-title{
font-size:26px;
color:#facc15;
margin-bottom:10px;
}

.tournament-date{
color:#cbd5e1;
margin-bottom:25px;
}

/* MATCH CARD */
.match-card{
position:relative;
background:#111827;
padding:20px;
border-radius:15px;
margin-bottom:20px;
transition:0.4s;
overflow:hidden;
}

.match-card:hover{
transform:scale(1.03);
box-shadow:0 0 25px rgba(255,255,255,0.15);
}

/* UPCOMING NEON */
.upcoming{
border:2px solid #ff0000;
box-shadow:0 0 15px red;
animation:blink 1.2s infinite;
}

@keyframes blink{
0%{opacity:1;}
50%{opacity:0.6;}
100%{opacity:1;}
}

/* COMPLETED */
.completed-text{
color:#22c55e;
font-weight:bold;
text-shadow:0 0 10px #22c55e;
}

/* SCOREBOARD */
.scoreboard{
display:flex;
justify-content:space-between;
align-items:center;
margin-top:15px;
font-size:18px;
font-weight:bold;
}

.team{
flex:1;
text-align:center;
}

.vs{
color:#ff9800;
font-size:20px;
}

/* WINNER BADGE */
.winner{
display:inline-block;
margin-top:15px;
padding:6px 18px;
background:linear-gradient(45deg,gold,orange);
border-radius:25px;
color:black;
font-weight:bold;
box-shadow:0 0 20px gold;
animation:shine 2s infinite;
}

@keyframes shine{
0%{box-shadow:0 0 10px gold;}
50%{box-shadow:0 0 25px orange;}
100%{box-shadow:0 0 10px gold;}
}

/* CONFETTI EFFECT */
.confetti{
position:absolute;
top:0;
left:50%;
width:6px;
height:6px;
background:gold;
animation:fall 1s linear infinite;
}

@keyframes fall{
0%{transform:translateY(0) rotate(0);}
100%{transform:translateY(100px) rotate(360deg);}
}

/* PLAYER OF MATCH */
.pom{
margin-top:10px;
color:#facc15;
font-weight:bold;
}

/* MOBILE */
@media(max-width:600px){
.scoreboard{
flex-direction:column;
gap:10px;
}
}
</style>
</head>
<body>

<h2>🏆 PVM ELITE TOURNAMENTS</h2>

<?php while($t=$tournaments->fetch_assoc()){ ?>

<div class="tournament-card">

<div class="tournament-title">
<?php echo $t['tournament_name']; ?>
</div>

<div class="tournament-date">
📅 <?php echo date("d M Y", strtotime($t['start_date'])); ?>
 to
<?php echo date("d M Y", strtotime($t['end_date'])); ?>
</div>

<?php
$matches = $conn->query("
SELECT * FROM matches 
WHERE tournament_id='{$t['id']}'
ORDER BY match_date ASC
");

while($m=$matches->fetch_assoc()){

$cardClass = ($m['status']=='Completed') ? "" : "upcoming";
?>

<div class="match-card <?php echo $cardClass; ?>">

<strong>🏏 <?php echo $m['match_name']; ?></strong><br>
📅 <?php echo date("d M Y", strtotime($m['match_date'])); ?>

<?php if($m['status']=='Completed'){ ?>

<div class="completed-text">✔ Match Completed</div>

<div class="scoreboard">
<div class="team">
<?php echo $m['team1_score']; ?>
</div>

<div class="vs">VS</div>

<div class="team">
<?php echo $m['team2_score']; ?>
</div>
</div>

<div class="winner">
🏆 Winner: <?php echo $m['winner']; ?>
</div>

<div class="confetti"></div>

<?php if($m['player_of_match']){ ?>
<div class="pom">
⭐ Player of the Match: <?php echo $m['player_of_match']; ?>
</div>
<?php } ?>

<?php } else { ?>

<div style="margin-top:15px;color:red;font-weight:bold;">
🔥 UPCOMING MATCH – STAY TUNED 🔥
</div>

<?php } ?>

</div>

<?php } ?>

</div>

<?php } ?>

</body>
</html>