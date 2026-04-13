<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM registrations ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Players</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
    padding:30px;
    margin:0;
}

h2{
    color:gold;
    margin-bottom:20px;
}

/* TABLE WRAPPER FOR MOBILE */
.table-container{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:#111;
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    border:1px solid #333;
    text-align:center;
}

th{
    background:#1f2937;
    color:gold;
    font-weight:bold;
}

tr:hover{
    background:#1e293b;
}

/* PHOTO STYLE */
img{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid gold;
}

.no-photo{
    color:red;
    font-size:14px;
    font-weight:bold;
}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    padding:8px 15px;
    background:gold;
    color:black;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
    margin-bottom:15px;
}

.back-btn:hover{
    background:#facc15;
}
</style>
</head>
<body>

<a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

<h2>🏏 Registered Players</h2>

<div class="table-container">
<table>
<tr>
<th>No.</th>
<th>Photo</th>
<th>Name</th>
<th>Role</th>
<th>Username</th>
</tr>

<?php
$count = 1;

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>
<tr>

<td><?php echo $count++; ?></td>

<td>
<?php if(!empty($row['photo']) && file_exists("../".$row['photo'])){ ?>
    <img src="../<?php echo htmlspecialchars($row['photo']); ?>">
<?php } else { ?>
    <span class="no-photo">No Photo</span>
<?php } ?>
</td>

<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['role']); ?></td>
<td><?php echo htmlspecialchars($row['username']); ?></td>

</tr>
<?php
    }
}else{
    echo "<tr><td colspan='5'>No Players Found</td></tr>";
}
?>

</table>
</div>

</body>
</html>