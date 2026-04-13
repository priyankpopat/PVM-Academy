<?php
session_start();
include 'config.php';

if(!isset($_SESSION['player_id'])){
    header("Location: player-login.php");
    exit();
}

$player_id = $_SESSION['player_id'];

$player = $conn->query("SELECT * FROM registrations WHERE id='$player_id'")
               ->fetch_assoc();

/* PHOTO PATH FIX */
$photo = $player['photo'];

// If only filename stored → add uploads/
if(!empty($photo) && !str_contains($photo, "uploads/")){
    $photo = "uploads/" . $photo;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Player ID Card</title>
<style>
body{
    margin:0;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Segoe UI;
}

.id-card{
    width:600px;
    height:320px;
    background:linear-gradient(135deg,#111,#1e293b);
    border-radius:20px;
    display:flex;
    overflow:hidden;
    box-shadow:0 0 25px rgba(255,215,0,0.5);
}

/* LEFT SIDE */
.left{
    width:40%;
    background:#000;
    display:flex;
    justify-content:center;
    align-items:center;
}

.left img{
    width:160px;
    height:160px;
    border-radius:15px;
    object-fit:cover;
    border:3px solid gold;
}

/* RIGHT SIDE */
.right{
    width:60%;
    padding:25px;
    color:white;
}

.right h2{
    color:gold;
    margin-bottom:10px;
}

.info p{
    margin:6px 0;
    font-size:15px;
}

.footer{
    margin-top:15px;
    font-size:12px;
    color:#aaa;
}

.print-btn{
    text-align:center;
    margin-top:20px;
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

<div>
<div class="id-card">

<div class="left">
<?php
if(!empty($photo) && file_exists($photo)){
    echo '<img src="'.$photo.'">';
}else{
    echo '<img src="assets/default.png">';
}
?>
</div>

<div class="right">
<h2>🏏 PVM Cricket Academy</h2>

<div class="info">
<p><b>Name:</b> <?php echo $player['name']; ?></p>
<p><b>Player ID:</b> PVM-<?php echo $player['id']; ?></p>
<p><b>Role:</b> <?php echo $player['role']; ?></p>
<p><b>Category:</b> <?php echo $player['category']; ?></p>
<p><b>Contact:</b> <?php echo $player['parent_contact']; ?></p>
</div>

<div class="footer">
Valid Till: <?php echo date("Y"); ?>
</div>

</div>
</div>

<div class="print-btn">
<button onclick="window.print()">Print ID Card</button>
</div>

</div>

</body>
</html>