<!DOCTYPE html> 
    <html>  
<head>  
<title>PVM Cricket Academy</title>  
<meta name="viewport" content="width=device-width, initial-scale=1.0">  
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">  <style>  
  
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}  
body{background:#0f172a;color:white;overflow-x:hidden;}  
  
/* ================= NAVBAR ================= */  
  
nav{  
position:fixed;  
top:0;  
width:100%;  
padding:15px 25px;  
display:flex;  
justify-content:space-between;  
align-items:center;  
background:rgba(0,0,0,0.6);  
backdrop-filter:blur(12px);  
z-index:1000;  
}  
  
/* 3D LOGO */  
  
.logo-box{perspective:800px;}  
.logo-inner{  
font-size:26px;  
font-weight:800;  
color:#facc15;  
letter-spacing:3px;  
animation:rotateLogo 8s linear infinite;  
text-shadow:0 0 25px rgba(250,204,21,0.9);  
}  
@keyframes rotateLogo{  
0%{transform:rotateY(0deg);}  
100%{transform:rotateY(360deg);}  
}  
  
nav ul{display:flex;gap:20px;list-style:none;}  
nav ul li a{  
color:white;text-decoration:none;font-size:14px;transition:0.3s;  
}  
nav ul li a:hover{color:#facc15;}  
  
.menu-toggle{display:none;font-size:26px;color:#facc15;cursor:pointer;}  
  
/* ================= HERO ================= */  
  
.hero{  
height:100vh;  
display:flex;  
justify-content:center;  
align-items:center;  
text-align:center;  
position:relative;  
overflow:hidden;  
padding:0 20px;  
}  
  
/* Cinematic Zoom Background */  
  
.hero::before{  
content:'';  
position:absolute;  
width:100%;  
height:100%;  
background:url('uploads/ground.jpeg') no-repeat center center;  
background-size:cover;  
animation:zoomBg 25s ease-in-out infinite alternate;  
z-index:-3;  
}  
  
@keyframes zoomBg{  
0%{transform:scale(1);}  
100%{transform:scale(1.15);}  
}  
  
/* Stadium Light Glow */  
  
.hero::after{  
content:'';  
position:absolute;  
width:100%;  
height:100%;  
background:  
radial-gradient(circle at 80% 30%, rgba(255,255,255,0.2), transparent 40%),  
linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.4));  
z-index:-2;  
}  
  
/* Floating Particles */  
  
.particles span{  
position:absolute;  
width:6px;  
height:6px;  
background:#facc15;  
border-radius:50%;  
opacity:0.7;  
animation:float 10s linear infinite;  
}  
@keyframes float{  
0%{transform:translateY(0);}  
100%{transform:translateY(-100vh);}  
}  
  
/* HERO CONTENT */  
  
.hero-content{  
max-width:750px;  
animation:fadeUp 1.5s ease forwards;  
opacity:0;  
transform:translateY(40px);  
}  
  
@keyframes fadeUp{  
to{opacity:1;transform:translateY(0);}  
}  
  
.hero h1{  
font-size:60px;  
font-weight:800;  
line-height:1.2;  
}  
  
.hero h1 span{  
background:linear-gradient(90deg,#facc15,#fff,#facc15);  
background-size:200%;  
-webkit-background-clip:text;  
-webkit-text-fill-color:transparent;  
animation:shine 3s linear infinite;  
}  
  
@keyframes shine{  
0%{background-position:0%;}  
100%{background-position:200%;}  
}  
  
.hero p{margin-top:20px;font-size:18px;color:#ddd;}  
  
.btn{  
margin-top:30px;  
display:inline-block;  
padding:14px 35px;  
background:#facc15;  
color:black;  
font-weight:bold;  
border-radius:30px;  
text-decoration:none;  
animation:pulse 2s infinite;  
}  
  
@keyframes pulse{  
0%{box-shadow:0 0 10px rgba(250,204,21,0.5);}  
50%{box-shadow:0 0 35px rgba(250,204,21,1);}  
100%{box-shadow:0 0 10px rgba(250,204,21,0.5);}  
}  
  
/* ================= STATS ================= */  
  
.stats{  
padding:100px 20px;  
display:flex;  
justify-content:center;  
gap:30px;  
background:#111827;  
flex-wrap:wrap;  
}  
  
.card{  
background:#1e293b;  
padding:40px;  
border-radius:15px;  
text-align:center;  
width:260px;  
border:1px solid #333;  
transition:0.4s;  
opacity:0;  
transform:translateY(50px);  
}  
  
.card.visible{  
opacity:1;  
transform:translateY(0);  
}  
  
.card:hover{  
border:1px solid #facc15;  
transform:translateY(-10px);  
}  
  
.card h2{color:#facc15;font-size:34px;}  
  
footer{  
text-align:center;  
padding:20px;  
background:#0b1120;  
color:#aaa;  
}  
  
/* ================= MOBILE ================= */  
  
@media(max-width:768px){  
  
.menu-toggle{display:block;}  
  
nav ul{  
position:absolute;  
top:65px;  
right:0;  
background:#111827;  
width:100%;  
flex-direction:column;  
align-items:center;  
display:none;  
padding:15px 0;  
}  
  
nav ul.active{display:flex;}  
  
.hero{height:85vh;}  
  
.hero h1{font-size:30px;}  
  
.hero p{font-size:15px;}  
  
.stats{flex-direction:column;align-items:center;}  
  
.card{width:90%;}  
  
}  
         
  
</style>  </head>  <body>  <nav>  
<div class="logo-box"><div class="logo-inner">PVM Academy  </div></div>  
<div class="menu-toggle" onclick="toggleMenu()">☰</div>  
<ul id="menu">  
<li><a href="index.php">Home</a></li>  
<li><a href="about.php">About</a></li>  
<li><a href="achievements.php">Achievements</a></li> 
  <li><a href="reviews.php">Review</a></li>     
<li><a href="ranking.php">Ranking</a></li>  
<li><a href="gallery.php">gallery</a></li>      
<li><a href="tournaments.php">Tournaments</a></li>  
<li><a href="register.php">Register</a></li>  
<li><a href="player-login.php">Player Login</a></li>  
</ul>  
</nav>  <section class="hero">  <div class="particles">  
<span style="left:10%;animation-duration:12s;"></span>  
<span style="left:30%;animation-duration:15s;"></span>  
<span style="left:50%;animation-duration:10s;"></span>  
<span style="left:70%;animation-duration:14s;"></span>  
<span style="left:90%;animation-duration:9s;"></span>  
</div>  <div class="hero-content">  
<h1>  
TRAIN HARD.<br>  
<span>RULE THE GAME.</span>  
</h1>  
<p>Professional Cricket Coaching in Keshod</p>  
<a href="register.php" class="btn">JOIN THE ACADEMY</a>  
</div>  </section>  <section class="stats">  
<div class="card"><h2 data-target="120">0</h2><p>Active Players</p></div>  
<div class="card"><h2 data-target="25">0</h2><p>Tournaments Played</p></div>  
<div class="card"><h2 data-target="6">0</h2><p>Years Experience</p></div>  
</section>  <footer>  
PVM Cricket Academy | Developed by Priyank Popat  
</footer>  <script>  
  
/* Mobile Menu */  
function toggleMenu(){  
document.getElementById("menu").classList.toggle("active");  
}  
  
/* Scroll Reveal */  
const cards=document.querySelectorAll('.card');  
window.addEventListener('scroll',()=>{  
cards.forEach(card=>{  
const top=card.getBoundingClientRect().top;  
if(top<window.innerHeight-100){  
card.classList.add('visible');  
}  
});  
});  
  
/* Counter Animation */  
const counters=document.querySelectorAll('[data-target]');  
counters.forEach(counter=>{  
const update=()=>{  
const target=+counter.getAttribute('data-target');  
const current=+counter.innerText;  
const increment=target/100;  
if(current<target){  
counter.innerText=Math.ceil(current+increment);  
setTimeout(update,20);  
}else{  
counter.innerText=target+"+";  
}  
};  
update();  
});  
  
</script>  </body>  
</html> 