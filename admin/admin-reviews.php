<?php
include '../config.php';

/* APPROVE */
if(isset($_GET['approve'])){
$id = intval($_GET['approve']);
$conn->query("UPDATE academy_reviews 
SET status='Approved' 
WHERE id=$id");
header("Location: admin-reviews.php");
exit();
}

/* DELETE */
if(isset($_GET['delete'])){
$id = intval($_GET['delete']);
$conn->query("DELETE FROM academy_reviews WHERE id=$id");
header("Location: admin-reviews.php");
exit();
}

/* FETCH ALL REVIEWS */
$result = $conn->query("SELECT * FROM academy_reviews ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Review Approval</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
background:#0f172a;
color:white;
font-family:Poppins;
padding:40px;
}

h2{
color:#facc15;
margin-bottom:30px;
}

table{
width:100%;
border-collapse:collapse;
}

th, td{
padding:12px;
border:1px solid #333;
text-align:left;
}

th{
background:#1e293b;
}

.approve{
background:green;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
}

.delete{
background:red;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
}

.pending{color:orange;}
.approved{color:lightgreen;}
</style>
</head>

<body>

<h2>Review Management</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Rating</th>
<th>Review</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['player_name']; ?></td>
<td><?php echo str_repeat("⭐",$row['rating']); ?></td>
<td><?php echo $row['review']; ?></td>
<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>
<td>
<?php if($row['status']=='Pending'){ ?>
<a class="approve" href="?approve=<?php echo $row['id']; ?>">Approve</a>
<?php } ?>
<a class="delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>