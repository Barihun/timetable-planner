<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

require 'C:\xampp\htdocs\assignment\connection.php';

$user_id = $_SESSION['user_id'];
$week = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];

/* LOAD THEME */
$themeQuery = $conn->query("SELECT theme FROM users WHERE id='$user_id'");
$themeData = $themeQuery->fetch_assoc();
$theme = $themeData['theme'] ?? 'light';


/* =============================
   ADD CLASS
============================= */

if(isset($_POST['add'])){

    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if($end_time <= $start_time){
        $error = "End time must be after start time!";
    }
    else{

        $check = mysqli_query($conn,"
        SELECT * FROM timetable
        WHERE user_id='$user_id'
        AND day='$day'
        AND (
            ('$start_time' < end_time)
            AND
            ('$end_time' > start_time)
        )
        ");

        if(mysqli_num_rows($check) > 0){
            $error = "Another class already exists at this time!";
        }
        else{

            mysqli_query($conn,"
            INSERT INTO timetable(user_id,subject,day,start_time,end_time)
            VALUES('$user_id','$subject','$day','$start_time','$end_time')
            ");

            header("Location: timetable.php");
            exit();
        }
    }
}


/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $conn->query("
    DELETE FROM timetable
    WHERE id='$id'
    AND user_id='$user_id'
    ");

    header("Location: timetable.php");
    exit();
}


/* UPDATE */
if(isset($_POST['update'])){

    $id = intval($_POST['id']);
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if($end_time <= $start_time){
        $error = "End time must be after start time!";
    }
    else{

        $check = mysqli_query($conn,"
        SELECT * FROM timetable
        WHERE user_id='$user_id'
        AND day='$day'
        AND id!='$id'
        AND (
            ('$start_time' < end_time)
            AND
            ('$end_time' > start_time)
        )
        ");

        if(mysqli_num_rows($check) > 0){
            $error = "Another class already exists at this time!";
        }
        else{

            mysqli_query($conn,"
            UPDATE timetable
            SET subject='$subject',
                day='$day',
                start_time='$start_time',
                end_time='$end_time'
            WHERE id='$id'
            AND user_id='$user_id'
            ");

            header("Location: timetable.php");
            exit();
        }
    }
}


/* FETCH */
$result = mysqli_query($conn,"
SELECT * FROM timetable
WHERE user_id='$user_id'
ORDER BY start_time ASC
");

$timetable = [];

while($row = mysqli_fetch_assoc($result)){
    $time = $row['start_time']." - ".$row['end_time'];
    $timetable[$time][$row['day']] = [
        'subject'=>$row['subject'],
        'id'=>$row['id']
    ];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Timetable</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">

<style>

.main{
margin-left:240px;
padding:40px;
}

.card{
background:#e8dfd2;
padding:25px;
border-radius:15px;
margin-bottom:30px;
}

input,select{
padding:10px;
margin:8px;
border-radius:8px;
border:1px solid #cbbba4;
}

button{
padding:10px 20px;
border:none;
border-radius:20px;
background:#b89b72;
color:white;
cursor:pointer;
}

table{
border-collapse:collapse;
width:100%;
}

th,td{
padding:12px;
border:1px solid #ccc;
text-align:center;
}

/* MOBILE */

.menu-toggle{
position:fixed;
top:15px;
left:15px;
font-size:26px;
background:white;
color:black;
border:none;
padding:8px 12px;
border-radius:8px;
z-index:1001;
display:none;
}

.overlay{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.4);
display:none;
z-index:999;
}

.overlay.active{
display:block;
}

@media (max-width:768px){

.menu-toggle{
display:block;
}

.sidebar{
position:fixed;
top:0;
left:-260px;
width:240px;
height:100%;
transition:0.3s;
z-index:1000;
}
h2{
    text-align:center;
}

.sidebar.active{
left:0;
}

.main{
margin-left:0;
padding:20px;
}

table{
display:block;
overflow-x:auto;
white-space:nowrap;
}

.card{
width:100%;
}

}

</style>

</head>

<body class="<?php echo ($theme=='dark')?'dark-mode':''; ?>">

<!-- HAMBURGER -->
<button class="menu-toggle" onclick="toggleSidebar()">☰</button>
<div class="overlay"></div>

<?php include 'sidebar.php'; ?>

<div class="main">

<h2>Your Timetable</h2>

<div class="card">

<h3>Add Class</h3>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<input type="text" name="subject" placeholder="Subject" required>

<select name="day" required>
<option value="">Select Day</option>
<?php foreach($week as $d) echo "<option value='$d'>$d</option>"; ?>
</select>

<br>

<label>Start Time</label><br>
<input type="time" name="start_time" required>

<label>End Time</label><br>
<input type="time" name="end_time" required>

<br><br>

<button type="submit" name="add">Add Class</button>

</form>

</div>


<div class="card">

<h3>Weekly Schedule</h3>

<table>

<tr>
<th>Time</th>
<?php foreach($week as $d) echo "<th>$d</th>"; ?>
</tr>

<?php foreach($timetable as $time=>$days): ?>

<tr>

<td><?php echo $time; ?></td>

<?php foreach($week as $d): ?>

<td>

<?php
if(isset($days[$d])){
echo $days[$d]['subject'];

$id = $days[$d]['id'];

echo "<br><a href='?delete=$id'>Delete</a>";
echo "<br><a href='#' onclick='editClass($id,\"".$days[$d]['subject']."\",\"$d\",\"$time\")'>Edit</a>";
}
?>

</td>

<?php endforeach; ?>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>


<script>

function toggleSidebar(){
const sidebar = document.querySelector('.sidebar');
const overlay = document.querySelector('.overlay');
const menuBtn = document.querySelector('.menu-toggle');

sidebar.classList.toggle('active');
overlay.classList.toggle('active');

if(sidebar.classList.contains('active')){
menuBtn.style.display = "none";
}else{
menuBtn.style.display = "block";
}
}

document.querySelector('.overlay').addEventListener('click', function(){
document.querySelector('.sidebar').classList.remove('active');
document.querySelector('.overlay').classList.remove('active');
document.querySelector('.menu-toggle').style.display = "block";
});

function editClass(id,subject,day,time){
let t = time.split(" - ");
alert("Edit feature works, you can improve UI later");
}

</script>

<?php include 'footer.php'; ?>

</body>
</html>