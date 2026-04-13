<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Goodbye Champion</title>

<meta http-equiv="refresh" content="5;url=index.php">

<style>
body{
    margin:0;
    background:radial-gradient(circle at top,#111827,#0f172a);
    color:white;
    font-family:'Segoe UI';
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    flex-direction:column;
    overflow:hidden;
}

/* Rotating Ball */
.ball{
    width:140px;
    height:140px;
    background:url('https://upload.wikimedia.org/wikipedia/commons/4/4e/Cricket_ball.svg') no-repeat center/cover;
    animation:spin 1.5s linear infinite, glow 2s ease-in-out infinite alternate;
    margin-bottom:40px;
}

@keyframes spin{
    0%{ transform:rotate(0deg); }
    100%{ transform:rotate(360deg); }
}

@keyframes glow{
    from{ filter:drop-shadow(0 0 5px gold); }
    to{ filter:drop-shadow(0 0 25px orange); }
}

/* Message Animation */
.message{
    text-align:center;
    animation:fadeIn 2s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

h1{
    color:gold;
    text-shadow:0 0 20px gold;
    font-size:32px;
}

p{
    margin-top:12px;
    color:#ddd;
    font-size:18px;
}
</style>
</head>

<body>

<div class="ball"></div>

<div class="message">
    <h1>🏏 Thank You Champion!</h1>
    <p>You have successfully logged out.</p>
    <p>See you at the nets again! 💪</p>
    <p>Redirecting to Home Page...</p>
</div>

<!-- Bat Hit Sound -->
<audio autoplay>
  <source src="https://assets.mixkit.co/sfx/preview/mixkit-baseball-hit-2059.mp3" type="audio/mpeg">
</audio>

</body>
</html>