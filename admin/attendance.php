<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

date_default_timezone_set('Asia/Kolkata');

$selected_batch = isset($_GET['batch']) ? $_GET['batch'] : 'Morning';
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$selected_date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

/* SAVE ATTENDANCE */
if(isset($_POST['save_daily'])){

    $date = $_POST['date'];
    $current_time = date("H:i:s");

    foreach($_POST['attendance'] as $player_id => $status){

        $player_id = intval($player_id);

        $check = $conn->query("
            SELECT id FROM attendance 
            WHERE player_id='$player_id' 
            AND date='$date'
            AND batch='$selected_batch'
        ");

        if($check->num_rows > 0){
            $conn->query("
                UPDATE attendance 
                SET status='$status', time='$current_time'
                WHERE player_id='$player_id' 
                AND date='$date'
                AND batch='$selected_batch'
            ");
        } else {
            $conn->query("
                INSERT INTO attendance (player_id,date,time,status,batch)
                VALUES ('$player_id','$date','$current_time','$status','$selected_batch')
            ");
        }
    }

    header("Location: attendance.php?batch=$selected_batch&category=$selected_category&search=$search&date=$date");
    exit();
}

/* LOAD EXISTING ATTENDANCE FOR SELECTED DATE */
$existing_attendance = [];

$att_query = $conn->query("
SELECT player_id, status 
FROM attendance
WHERE date='$selected_date'
AND batch='$selected_batch'
");

while($a = $att_query->fetch_assoc()){
    $existing_attendance[$a['player_id']] = $a['status'];
}

/* PLAYER FILTER */
$where = "WHERE batch='$selected_batch'";

if($selected_category != ''){
    $where .= " AND category='$selected_category'";
}

if($search != ''){
    $search_safe = mysqli_real_escape_string($conn,$search);
    $where .= " AND name LIKE '%$search_safe%'";
}

$players = $conn->query("
SELECT * FROM registrations 
$where
ORDER BY name ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Professional Attendance</title>
<style>
body{background:#0f172a;color:white;font-family:Segoe UI;padding:30px;}
h2{color:gold;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #444;padding:10px;text-align:center;}
button{padding:6px 15px;background:gold;border:none;cursor:pointer;margin:5px;}
select,input{padding:6px;}
.filter-box{background:#1e293b;padding:15px;border-radius:10px;margin-bottom:20px;}
.present-row{background:#064e3b;}
.absent-row{background:#7f1d1d;}
.counter{margin-top:15px;font-size:18px;}
</style>

<script>
function markAllPresent(){
    let selects = document.querySelectorAll("select.status");
    selects.forEach(sel => {
        sel.value = "Present";
        updateRowColor(sel);
    });
    updateCounter();
}

function updateRowColor(select){
    let row = select.closest("tr");
    if(select.value === "Present"){
        row.classList.add("present-row");
        row.classList.remove("absent-row");
    }else{
        row.classList.add("absent-row");
        row.classList.remove("present-row");
    }
}

function updateCounter(){
    let present = 0;
    let absent = 0;
    let selects = document.querySelectorAll("select.status");

    selects.forEach(sel=>{
        if(sel.value==="Present") present++;
        else absent++;
    });

    document.getElementById("presentCount").innerText = present;
    document.getElementById("absentCount").innerText = absent;
}

window.onload = function(){
    let selects = document.querySelectorAll("select.status");
    selects.forEach(sel=>{
        updateRowColor(sel);
        sel.addEventListener("change", function(){
            updateRowColor(this);
            updateCounter();
        });
    });
    updateCounter();
};
</script>

</head>
<body>

<h2>📅 Attendance - <?php echo $selected_batch; ?> Batch (<?php echo $selected_date; ?>)</h2>

<div class="filter-box">
<form method="GET">

<select name="batch">
<option value="Morning" <?php if($selected_batch=='Morning') echo 'selected'; ?>>Morning</option>
<option value="Afternoon" <?php if($selected_batch=='Afternoon') echo 'selected'; ?>>Afternoon</option>
</select>

<select name="category">
<option value="">All Category</option>
<option value="U-16" <?php if($selected_category=='U-16') echo 'selected'; ?>>U-16</option>
<option value="U-19" <?php if($selected_category=='U-19') echo 'selected'; ?>>U-19</option>
<option value="U-23" <?php if($selected_category=='U-23') echo 'selected'; ?>>U-23</option>
<option value="Girls" <?php if($selected_category=='Girls') echo 'selected'; ?>>Girls</option>
</select>

<input type="text" name="search" placeholder="Search Player"
value="<?php echo htmlspecialchars($search); ?>">

<input type="date" name="date" value="<?php echo $selected_date; ?>">

<button type="submit">Filter</button>

</form>
</div>

<form method="POST">
<input type="hidden" name="date" value="<?php echo $selected_date; ?>">

<button type="button" onclick="markAllPresent()">Mark All Present</button>

<table>
<tr>
<th>Player</th>
<th>Status</th>
</tr>

<?php while($row = $players->fetch_assoc()){ 

$current_status = isset($existing_attendance[$row['id']]) 
    ? $existing_attendance[$row['id']] 
    : 'Present';
?>
<tr>
<td><?php echo $row['name']; ?></td>
<td>
<select class="status" name="attendance[<?php echo $row['id']; ?>]">
<option value="Present" <?php if($current_status=='Present') echo 'selected'; ?>>Present</option>
<option value="Absent" <?php if($current_status=='Absent') echo 'selected'; ?>>Absent</option>
</select>
</td>
</tr>
<?php } ?>

</table>

<div class="counter">
Present: <span id="presentCount">0</span> |
Absent: <span id="absentCount">0</span>
</div>

<br>
<button type="submit" name="save_daily">Save Attendance</button>

</form>

</body>
</html>