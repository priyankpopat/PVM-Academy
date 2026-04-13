<?php
include 'config.php';

if(!isset($_GET['id'])){
    die("Invalid Access");
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM pending_registrations WHERE id='$id'");
$row = $result->fetch_assoc();

if(!$row){
    die("No Pending Record Found!");
}

$username = trim($row['username']);

/* CHECK DUPLICATE */
$check = $conn->query("SELECT id FROM registrations WHERE TRIM(username)='$username'");

if($check->num_rows > 0){
    echo "<h2 style='color:red;text-align:center;margin-top:100px;'>
    ❌ Username Already Exists In Registrations Table!
    </h2>";
    exit;
}

/* INSERT */
$conn->query("INSERT INTO registrations 
(name, age, category, parent_contact, address, role, jersey_number, photo, status, payment_status, username, password)
VALUES
('{$row['name']}','{$row['age']}','{$row['category']}',
'{$row['parent_contact']}','{$row['address']}','{$row['role']}',
'{$row['jersey_number']}','{$row['photo']}','Approved',
'{$row['payment_status']}','$username','{$row['password']}')");

/* DELETE PENDING */
$conn->query("DELETE FROM pending_registrations WHERE id='$id'");

echo "<h2 style='color:green;text-align:center;margin-top:100px;'>
✅ Player Approved Successfully!
</h2>";
?>