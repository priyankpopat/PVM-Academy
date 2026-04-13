<?php
header("Cache-Control: no-cache, no-store, must-revalidate");

$categories = [
    "u-16" => "U-16",
    "u-19" => "U-19",
    "girls" => "Girls",
    "coach" => "Coach",
    "match" => "Match",
    "netpractice" => "Net Practice"
];
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PVM Digital Gallery</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
background:#0a0f1c;
font-family:'Segoe UI',sans-serif;
color:white;
overflow-x:hidden;
}

/* HEADER */
.hero{
text-align:center;
padding:70px 20px 30px;
}
.hero h1{
font-size:34px;
color:#facc15;
letter-spacing:2px;
}
.hero p{
opacity:0.6;
margin-top:8px;
}

/* CATEGORY FILTER */
.filters{
text-align:center;
margin:30px 0 60px;
}
.filters button{
margin:6px;
padding:8px 22px;
border-radius:25px;
border:1px solid #2d3748;
background:transparent;
color:white;
cursor:pointer;
transition:0.3s;
}
.filters button.active,
.filters button:hover{
background:#facc15;
color:black;
box-shadow:0 0 12px rgba(250,204,21,0.6);
}

/* 3D DEPTH GRID */
.gallery{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:40px;
padding:0 60px 100px;
perspective:1200px;
}

.card{
position:relative;
height:360px;
transform-style:preserve-3d;
transition:0.6s ease;
cursor:pointer;
}

.card-inner{
position:absolute;
inset:0;
border-radius:20px;
overflow:hidden;
background:#111827;
box-shadow:0 25px 50px rgba(0,0,0,0.6);
transition:0.4s ease;
}

.card img{
width:100%;
height:100%;
object-fit:cover;
transition:0.5s ease;
}

.card:hover{
transform:translateY(-12px) scale(1.02);
}

.card:hover .card-inner{
box-shadow:0 30px 60px rgba(0,0,0,0.8),
0 0 25px rgba(250,204,21,0.4);
}

.card:hover img{
transform:scale(1.08);
}

/* CATEGORY LABEL */
.overlay{
position:absolute;
bottom:0;
left:0;
width:100%;
padding:14px;
background:linear-gradient(to top,rgba(0,0,0,0.8),transparent);
color:#facc15;
font-weight:600;
letter-spacing:1px;
}

/* LIGHTBOX */
#lightbox{
display:none;
position:fixed;
inset:0;
background:rgba(0,0,0,0.95);
justify-content:center;
align-items:center;
z-index:9999;
}
#lightbox img{
max-width:90%;
max-height:90%;
border-radius:15px;
}
#lightbox span{
position:absolute;
top:30px;
right:40px;
font-size:40px;
color:#facc15;
cursor:pointer;
}

@media(max-width:768px){
.gallery{
padding:0 20px 80px;
gap:25px;
}
.card{
height:260px;
}
.hero h1{
font-size:24px;
}
}
</style>
</head>
<body>

<div class="hero">
<h1>PVM DIGITAL GALLERY</h1>
<p>Modern • Professional • Powerful</p>
</div>

<div class="filters">
<button class="active" onclick="filterSelection('all',this)">All</button>
<?php foreach($categories as $folder => $label): ?>
<button onclick="filterSelection('<?php echo $folder; ?>',this)">
<?php echo $label; ?>
</button>
<?php endforeach; ?>
</div>

<div class="gallery">

<?php
foreach($categories as $folder => $label){

    $path = "uploads/gallery/".$folder."/";

    if(is_dir($path)){
        $files = scandir($path);

        foreach($files as $file){

            if($file != "." && $file != ".."){

                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                if(in_array($ext, ['jpg','jpeg','png','gif','webp'])){

                    $imgPath = $path.$file;

                    echo "
                    <div class='card $folder' onclick=\"openLightbox('$imgPath')\">
                        <div class='card-inner'>
                            <img src='$imgPath'>
                            <div class='overlay'>$label</div>
                        </div>
                    </div>";
                }
            }
        }
    }
}
?>

</div>

<div id="lightbox">
<span onclick="closeLightbox()">×</span>
<img id="lightbox-img">
</div>

<script>
function filterSelection(category,btn){
let items = document.getElementsByClassName("card");
let buttons = document.querySelectorAll(".filters button");

buttons.forEach(b=>b.classList.remove("active"));
btn.classList.add("active");

for(let i=0;i<items.length;i++){
if(category==="all"){
items[i].style.display="block";
}else{
items[i].style.display=
items[i].classList.contains(category)?"block":"none";
}
}
}

function openLightbox(src){
document.getElementById("lightbox-img").src = src;
document.getElementById("lightbox").style.display = "flex";
}
function closeLightbox(){
document.getElementById("lightbox").style.display = "none";
}
</script>

</body>
</html>