<?php
include 'config.php';
 
$success = "";
 
if(isset($_POST['submit'])){
 
$name = mysqli_real_escape_string($conn, $_POST['name']);
$rating = mysqli_real_escape_string($conn, $_POST['rating']);
$experience = mysqli_real_escape_string($conn, $_POST['experience']);
 
$sql = "INSERT INTO academy_reviews 
(player_name,rating,review,status) 
VALUES ('$name','$rating','$experience','Pending')";
 
if(mysqli_query($conn,$sql)){
    $success = "Review submitted successfully! Waiting for approval.";
}
}
?>
 
<!DOCTYPE html>
<html>
<head>
<title>Submit Review</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<style>
 
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}
 
body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e293b);
padding:20px;
}
 
/* 3D Card */
.form-box{
width:100%;
max-width:420px;
padding:45px 35px;
border-radius:20px;
background:#1e293b;
box-shadow:
15px 15px 40px #0b1120,
-10px -10px 30px #2a3b55;
transition:0.4s;
}
 
.form-box:hover{
transform:translateY(-8px);
}
 
h2{
text-align:center;
color:#facc15;
margin-bottom:30px;
font-size:24px;
}
 
/* Inputs */
input, select, textarea{
width:100%;
padding:14px;
margin-bottom:18px;
border-radius:12px;
border:none;
background:#0f172a;
color:white;
outline:none;
font-size:14px;
}
 
textarea{
height:120px;
resize:none;
}
 
input:focus, select:focus, textarea:focus{
box-shadow:0 0 15px rgba(250,204,21,0.6);
}
 
/* Button */
button{
width:100%;
padding:15px;
border:none;
border-radius:30px;
background:#facc15;
color:black;
font-weight:bold;
font-size:15px;
cursor:pointer;
transition:0.3s;
}
 
button:hover{
background:#ffd633;
transform:scale(1.05);
box-shadow:0 10px 25px rgba(250,204,21,0.6);
}
 
.success{
margin-top:15px;
text-align:center;
color:#7CFC00;
font-weight:600;
}
 
</style>
</head>
 
<body>
 
<div class="form-box">
 
<h2>⭐ Submit Your Experience</h2>
 
<form method="POST" action="">
 
<input type="text" name="name" placeholder="Your Name" required>
 
<select name="rating" required>
<option value="">Select Rating</option>
<option value="5">5 ⭐</option>
<option value="4">4 ⭐</option>
<option value="3">3 ⭐</option>
<option value="2">2 ⭐</option>
<option value="1">1 ⭐</option>
</select>
 
<textarea name="experience" placeholder="Write your experience..." required></textarea>
 
<button type="submit" name="submit">Submit Review</button>
 
</form>
 
<?php if($success != ""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>
 
</div>
 
</body>
</html>
 