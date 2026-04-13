<?php
session_start();
include 'config.php';

if(!isset($_SESSION['player_id'])){
    header("Location: player-login.php");
    exit();
}

$player_id = $_SESSION['player_id'];

if(isset($_POST['update_photo'])){

    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){

        if(!is_dir("uploads")){
            mkdir("uploads",0755,true);
        }

        $safe_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/","",$_FILES['photo']['name']);
        $upload_path = "uploads/" . $safe_name;

        move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path);

        $conn->query("UPDATE registrations SET photo='$upload_path' WHERE id='$player_id'");

        echo "<script>alert('Photo Updated Successfully'); window.location='player-dashboard.php';</script>";
        exit();
    }
}

$data = $conn->query("SELECT photo FROM registrations WHERE id='$player_id'")->fetch_assoc();
$current_photo = $data['photo'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Photo</title>
<style>
body{background:#0f172a;color:white;text-align:center;padding:50px;font-family:Segoe UI;}
img{width:150px;height:150px;border-radius:50%;object-fit:cover;border:4px solid gold;}
button{padding:10px 20px;background:gold;border:none;border-radius:6px;margin-top:10px;}
</style>
</head>
<body>

<h2>Update Profile Photo</h2>

<?php if(!empty($current_photo)){ ?>
<img src="<?php echo $current_photo; ?>">
<?php } else { ?>
<p>No Photo Uploaded</p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">
<br>
<input type="file" name="photo" required>
<br>
<button name="update_photo">Save Photo</button>
</form>

<br><br>
<a href="player-dashboard.php" style="color:gold;">Back</a>

</body>
</html>