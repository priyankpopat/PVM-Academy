<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM pending_registrations ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending Registrations</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:30px;}
h2{color:gold;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #444;padding:10px;text-align:center;}
button{padding:6px 12px;border:none;border-radius:5px;cursor:pointer;}
.approve{background:green;color:white;}
.deny{background:red;color:white;}
</style>
</head>
<body>

<h2>🕒 Pending Registrations</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php
if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['category']; ?></td>
<td>
<a href="approve.php?id=<?php echo $row['id']; ?>">
<button class="approve">Approve</button>
</a>

<a href="deny.php?id=<?php echo $row['id']; ?>">
<button class="deny">Deny</button>
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='5'>No Pending Registrations</td></tr>";
}
?>

</table>

</body>
</html>