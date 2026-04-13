<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Academy Rankings</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#0f172a;
    color:white;
    text-align:center;
}

h1{
    color:gold;
    margin-top:40px;
}

/* Animation */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.container{
    display:flex;
    justify-content:center;
    align-items:flex-end;
    gap:40px;
    margin-top:60px;
    flex-wrap:wrap;
}

.card{
    background:#111827;
    padding:25px;
    width:250px;
    border-radius:20px;
    box-shadow:0 0 20px rgba(255,215,0,0.2);
    position:relative;
    opacity:0;
    animation:fadeUp 0.8s ease forwards;
}

.card:hover{
    transform:translateY(-10px);
}

.card img{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid gold;
    margin-bottom:15px;
}

.rank-badge{
    position:absolute;
    top:-15px;
    right:-15px;
    background:gold;
    color:black;
    padding:10px 15px;
    border-radius:50%;
    font-weight:bold;
}

.first{
    transform:scale(1.1);
    box-shadow:0 0 40px gold;
}

.second{
    box-shadow:0 0 25px silver;
}

.third{
    box-shadow:0 0 25px #cd7f32;
}

.stats{
    margin-top:10px;
    font-size:15px;
}

.medal{
    font-size:28px;
    margin-bottom:10px;
}
</style>

</head>
<body>

<h1>🏆 Academy Top Performers</h1>

<div class="container">

<?php
$ranking = $conn->query("
SELECT r.name, r.photo,
COALESCE(SUM(p.runs),0) as total_runs,
COALESCE(SUM(p.wickets),0) as total_wickets
FROM registrations r
LEFT JOIN match_performance p ON r.id = p.player_id
GROUP BY r.id
ORDER BY total_runs DESC
LIMIT 3
");

$rank = 1;
$delay = 0;

while($row = $ranking->fetch_assoc()){

    $class="";
    $medal="";

    if($rank==1){ 
        $class="first"; 
        $medal="🥇";
    }
    elseif($rank==2){ 
        $class="second"; 
        $medal="🥈";
    }
    else{ 
        $class="third"; 
        $medal="🥉";
    }

    $photo = !empty($row['photo']) ? $row['photo'] : "uploads/default.png";

    echo "
    <div class='card $class' style='animation-delay:".$delay."s'>
        <div class='rank-badge'>#$rank</div>
        <div class='medal'>$medal</div>
        <img src='$photo'>
        <h3>".$row['name']."</h3>
        <div class='stats'>
            Runs: ".$row['total_runs']."<br>
            Wickets: ".$row['total_wickets']."
        </div>
    </div>
    ";

    $rank++;
    $delay += 0.2;
}
?>

</div>

</body>
</html>