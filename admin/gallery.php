<?php
$folder = __DIR__ . "/uploads/gallery/";
$webPath = "uploads/gallery/";
$images = [];

if (is_dir($folder)) {
    $files = scandir($folder);
    foreach ($files as $file) {
        if ($file != "." && $file != "..") {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                $images[] = $webPath . $file;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>PVM Cricket Academy - Gallery</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#f4f6f9;
}

.header{
    background:#000;
    color:gold;
    padding:20px;
    text-align:center;
    font-size:24px;
}

.container{
    padding:40px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:scale(1.03);
}

.card img{
    width:100%;
    height:250px;
    object-fit:cover;
}

.caption{
    padding:10px;
    text-align:center;
    font-weight:600;
}

.back{
    display:inline-block;
    margin-bottom:20px;
    background:#000;
    color:gold;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}
.empty{
    font-size:18px;
    color:red;
}
</style>
</head>
<body>

<div class="header">🏏 PVM Cricket Academy - Gallery</div>

<div class="container">

<a href="index.php" class="back">← Back to Home</a>

<div class="grid">

<?php if(count($images) > 0): ?>
    <?php foreach($images as $img): ?>
        <div class="card">
            <img src="<?php echo $img; ?>">
            <div class="caption">
                <?php echo ucfirst(pathinfo($img, PATHINFO_FILENAME)); ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="empty">No photos found inside uploads/gallery folder.</p>
<?php endif; ?>

</div>

</div>

</body>
</html>
