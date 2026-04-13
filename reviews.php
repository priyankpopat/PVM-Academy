<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Player Reviews</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#0f172a,#1e293b);
min-height:100vh;
padding:70px 20px;
color:white;
}

/* Page Title */
.page-title{
text-align:center;
font-size:32px;
color:#facc15;
margin-bottom:60px;
text-shadow:0 0 20px rgba(250,204,21,0.7);
}

/* Container */
.review-container{
max-width:900px;
margin:auto;
display:flex;
flex-direction:column;
gap:30px;
}

/* 3D Glass Card */
.review-box{
background:rgba(255,255,255,0.05);
backdrop-filter:blur(20px);
padding:30px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,0.4);
border:1px solid rgba(255,255,255,0.08);
transition:0.4s;
}

.review-box:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 20px 60px rgba(250,204,21,0.3);
}

/* Player Name */
.review-box h3{
color:#facc15;
margin-bottom:10px;
font-size:20px;
}

/* Stars */
.stars{
color:#facc15;
font-size:18px;
margin-bottom:15px;
text-shadow:0 0 10px rgba(250,204,21,0.8);
}

/* Review Text */
.review-box p{
line-height:1.7;
color:#ddd;
font-size:15px;
}

/* Responsive */
@media(max-width:600px){
.page-title{
font-size:24px;
}
.review-box{
padding:20px;
}
}

</style>
</head>
<body>

<h2 class="page-title">⭐ Player Experiences</h2>

<div class="review-container">

<?php
$result = $conn->query("
SELECT * FROM academy_reviews 
WHERE status='Approved'
ORDER BY id DESC
");

while($row = $result->fetch_assoc()){
?>

<div class="review-box">
<h3><?php echo $row['player_name']; ?></h3>

<div class="stars">
<?php
for($i=1;$i<=5;$i++){
    if($i <= $row['rating']){
        echo "⭐";
    } else {
        echo "☆";
    }
}
?>
</div>

<p><?php echo $row['review']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>