<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

include 'config.php';

if(isset($_POST['submit'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$age = mysqli_real_escape_string($conn,$_POST['age']);
$category = mysqli_real_escape_string($conn,$_POST['category']);
$role = mysqli_real_escape_string($conn,$_POST['role']);
$parent_contact = mysqli_real_escape_string($conn,$_POST['parent_contact']);
$address = mysqli_real_escape_string($conn,$_POST['address']);
$username = mysqli_real_escape_string($conn,$_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

/* USERNAME DUPLICATE CHECK */

$check = mysqli_query($conn,"SELECT id FROM pending_registrations WHERE username='$username'");

if(mysqli_num_rows($check) > 0){

echo "<script>alert('Username already taken');</script>";
exit();

}

/* PHOTO UPLOAD */

$upload_path = "";

if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){

$new_photo = time()."_".basename($_FILES['photo']['name']);

$upload_path = "uploads/".$new_photo;

move_uploaded_file($_FILES['photo']['tmp_name'],$upload_path);

}

/* INSERT */

$sql = "INSERT INTO pending_registrations
(name,age,category,parent_contact,address,role,jersey_number,photo,status,payment_status,username,password)

VALUES
('$name','$age','$category','$parent_contact','$address','$role',NULL,'$upload_path','Pending','Unpaid','$username','$password')";

if(mysqli_query($conn,$sql)){

echo "<script>alert('Registration Successful. Wait for Admin Approval');</script>";

}else{

echo mysqli_error($conn);

}

}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PVM Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Oswald',sans-serif;}

body{
background:#0b0f19;
color:white;
overflow-x:hidden;
}

.wrapper{
display:flex;
min-height:100vh;
align-items:center;
justify-content:space-between;
padding:60px;
gap:50px;
}

.left{
flex:1;
}

.left h1{
font-size:64px;
font-weight:700;
line-height:1.1;
background:linear-gradient(90deg,#facc15,#ffffff);
-webkit-background-clip:text;
color:transparent;
}

.form-box{
flex:1;
background:rgba(17,24,39,0.7);
backdrop-filter:blur(15px);
padding:40px;
border-radius:15px;
box-shadow:0 0 40px rgba(255,215,0,0.15);
}

input,select{
width:100%;
padding:12px;
margin:10px 0;
background:#0f172a;
border:1px solid #334155;
color:white;
border-radius:5px;
}

button{
width:100%;
padding:14px;
margin-top:15px;
background:#facc15;
border:none;
font-weight:700;
cursor:pointer;
}

@media(max-width:900px){
.wrapper{
flex-direction:column;
padding:30px;
}
.left h1{
font-size:40px;
}
}
</style>
</head>

<body>

<div class="wrapper">

<div class="left">
<h1>TRAIN HARD.<br>RULE THE GAME.</h1>
<p>Join PVM Cricket Academy and build your professional cricket career.</p>
</div>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Full Name" required>

<input type="number" name="age" placeholder="Age" required>

<select name="category" required>
<option value="">Select Category</option>
<option>U-16</option>
<option>U-19</option>
<option>U-23</option>
<option>Girls</option>
</select>

<select name="role" required>
<option value="">Select Role</option>
<option>Batsman</option>
<option>Bowler</option>
<option>All-Rounder</option>
<option>Wicket-Keeper</option>
</select>

<input type="text" name="parent_contact" placeholder="Parent Contact" required>

<input type="text" name="address" placeholder="Address" required>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<input type="file" name="photo">

<button type="submit" name="submit">REGISTER NOW</button>

</form>

</div>

</div>

</body>
</html>