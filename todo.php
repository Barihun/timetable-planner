<?php
require 'C:\xampp\htdocs\assignment\connection.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* LOAD THEME */
$themeQuery = $conn->query("SELECT theme FROM users WHERE id='$user_id'");
$themeData = $themeQuery->fetch_assoc();
$theme = $themeData['theme'] ?? 'light';

/* =====================
   ADD TASK
===================== */
if(isset($_POST['add'])){

    $task = $conn->real_escape_string($_POST['task']);
    $deadline = $_POST['deadline'];
    $type = $_POST['type'];

    $conn->query("
        INSERT INTO todo_list 
        (user_id, task, deadline, type, status, deleted)
        VALUES
        ('$user_id','$task','$deadline','$type','Pending',0)
    ");
}

/* =====================
   MARK COMPLETE
===================== */
if(isset($_GET['complete'])){

    $id = intval($_GET['complete']);

    $conn->query("
        UPDATE todo_list 
        SET status='Completed' 
        WHERE id=$id AND user_id=$user_id
    ");
}

/* =====================
   SOFT DELETE
===================== */
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    $conn->query("
        UPDATE todo_list 
        SET deleted=1, deleted_at=CURRENT_TIMESTAMP
        WHERE id=$id AND user_id=$user_id
    ");
}

/* =====================
   FETCH TASKS
===================== */

$tasks = $conn->query("
    SELECT *
    FROM todo_list
    WHERE user_id=$user_id
    AND deleted=0
    ORDER BY deadline ASC
");

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>To-Do List</title>

<link rel="stylesheet" href="style.css">

<style>

.main{
margin-left:240px;
padding:50px;
width:calc(100% - 240px);
box-sizing:border-box;
}

h2{
margin-bottom:20px;
color:#5c4033;
}

.todo-form{
background:#e9e4dc;
padding:25px;
border-radius:15px;
margin-bottom:30px;
}

.card input[type="text"],
.card input[type="date"],
.card select{

width:100%;
padding:12px 14px;
margin-bottom:15px;
border:1px solid #d6cfc4;
border-radius:10px;
background:#f4efe8;
font-size:14px;
outline:none;

}

.form-row{
display:flex;
gap:10px;
align-items:center;
}

.form-row select{
flex:1;
margin-bottom:0;
}

.card button{
padding:12px 18px;
background:#b89b72;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
font-weight:600;
}

.pending{ color:red; font-weight:bold; }
.completed{ color:green; font-weight:bold; }

.assignment{ color:#BEDDF1; font-weight:bold; }
.task{ color:#6ECDDB; font-weight:bold; }
.event{ color:#E99FAA; font-weight:bold; }

@media (max-width:768px){

.sidebar{
position:static !important;
width:100% !important;
height:auto !important;
}

.main{
margin-left:0 !important;
width:100% !important;
padding:20px !important;
}

.form-row{
flex-direction:column;
}

table{
display:block;
overflow-x:auto;
white-space:nowrap;
}

}

</style>

</head>

<body class="<?php echo ($theme=='dark')?'dark-mode':''; ?>">

<?php include 'sidebar.php'; ?>

<div class="main">

<h2>My To-Do List</h2>

<div class="card">

<h3>Add To-Do List</h3>

<form method="POST">

<input type="text" name="task" placeholder="Enter Task/Assignment/Event" required>

<input type="date" name="deadline" required>

<div class="form-row">

<select name="type" required>

<option value="Assignment">Assignment</option>
<option value="Task">Task</option>
<option value="Event">Event</option>

</select>

<button type="submit" name="add">Add</button>

</div>

</form>

</div>


<table>

<tr>
<th>Task</th>
<th>Type</th>
<th>Deadline</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $tasks->fetch_assoc()) { 
$typeClass = strtolower($row['type']);
?>

<tr>

<td><?php echo htmlspecialchars($row['task']); ?></td>

<td class="<?php echo $typeClass; ?>">
<?php echo $row['type']; ?>
</td>

<td><?php echo $row['deadline']; ?></td>

<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>

<td>

<?php if($row['status'] == 'Pending'){ ?>

<a href="?complete=<?php echo $row['id']; ?>">Complete</a>

<?php } ?>

<br>

<a href="?delete=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include 'footer.php'; ?>

</body>

</html>