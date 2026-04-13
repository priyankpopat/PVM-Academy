<?php
if(isset($_POST['upload'])){
    $name=$_FILES['photo']['name'];
    $tmp=$_FILES['photo']['tmp_name'];
    move_uploaded_file($tmp,"../uploads/gallery/".$name);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Gallery Photo</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:40px;}
.card{background:white;padding:30px;border-radius:8px;width:400px;margin:auto;}
button{padding:10px 20px;background:black;color:gold;border:none;}
</style>
</head>
<body>

<div class="card">
<h3>Upload Gallery Photo</h3>
<form method="POST" enctype="multipart/form-data">
<input type="file" name="photo" required><br><br>
<button name="upload">Upload</button>
</form>
</div>

</body>
</html>
