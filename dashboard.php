<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

require 'C:\xampp\htdocs\assignment\connection.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$today = date("Y-m-d");
$todayDay = date("l");

/* GET THEME */
$themeQuery = $conn->query("SELECT theme FROM users WHERE id='$user_id'");
$themeData = $themeQuery->fetch_assoc();
$theme = $themeData['theme'] ?? 'light';

/* TOGGLE THEME */
if(isset($_POST['toggle_theme'])){
    $newTheme = ($theme == 'dark') ? 'light' : 'dark';
    $conn->query("UPDATE users SET theme='$newTheme' WHERE id='$user_id'");
    header("Location: dashboard.php");
    exit();
}

/* DATA */
$classes = $conn->query("
SELECT subject,start_time,end_time
FROM timetable
WHERE user_id='$user_id'
AND LOWER(day)=LOWER('$todayDay')
ORDER BY start_time ASC
");

$assignments = $conn->query("
SELECT task FROM todo_list
WHERE user_id='$user_id'
AND DATE(deadline)='$today'
AND status='Pending'
AND type='Assignment'
AND deleted=0
");

$events = $conn->query("
SELECT task FROM todo_list
WHERE user_id='$user_id'
AND DATE(deadline)='$today'
AND type='Event'
AND deleted=0
");

$normalTasks = $conn->query("
SELECT task FROM todo_list
WHERE user_id='$user_id'
AND DATE(deadline)='$today'
AND status='Pending'
AND type='Task'
AND deleted=0
");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
.theme-btn{
    padding:8px 15px;
    cursor:pointer;
    margin-left:15px;
}
</style>
</head>

<body class="<?php echo ($theme=='dark')?'dark-mode':''; ?>">

<?php include 'sidebar.php'; ?>

<!-- OVERLAY -->
<div class="overlay" onclick="toggleSidebar()"></div>

<div class="main">

<!-- MOBILE BUTTON -->
<button class="menu-toggle" onclick="toggleSidebar()">☰</button>

<div class="header">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?></h1>

    <form method="POST">
        <button id="themeToggle" name="toggle_theme" class="theme-btn"></button>
    </form>
</div>

<div class="section-container">

<!-- CLASSES -->
<div class="card">
<h3>Today's Classes</h3>

<?php if($classes && $classes->num_rows>0): ?>
    <?php while($row=$classes->fetch_assoc()): ?>
        <p>
        <?php echo htmlspecialchars($row['subject']); ?>
        (<?php echo $row['start_time']; ?> - <?php echo $row['end_time']; ?>)
        </p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No classes today</p>
<?php endif; ?>

</div>

<!-- ASSIGNMENTS -->
<div class="card">
<h3>Assignments Due Today</h3>

<?php if($assignments && $assignments->num_rows>0): ?>
    <?php while($row=$assignments->fetch_assoc()): ?>
        <p><?php echo htmlspecialchars($row['task']); ?></p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No assignments today</p>
<?php endif; ?>

</div>

<!-- EVENTS -->
<div class="card">
<h3>Today's Events</h3>

<?php if($events && $events->num_rows>0): ?>
    <?php while($row=$events->fetch_assoc()): ?>
        <p><?php echo htmlspecialchars($row['task']); ?></p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No events today</p>
<?php endif; ?>

</div>

<!-- TASKS -->
<div class="card">
<h3>Today's Tasks</h3>

<?php if($normalTasks && $normalTasks->num_rows>0): ?>
    <?php while($row=$normalTasks->fetch_assoc()): ?>
        <p><?php echo htmlspecialchars($row['task']); ?></p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No extra tasks</p>
<?php endif; ?>

</div>

</div>

<!-- ✅ FOOTER FIXED (INSIDE MAIN) -->
<?php include 'footer.php'; ?>

</div>

<!-- SCRIPTS -->
<script>
// sidebar toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}

// close when clicking menu
document.querySelectorAll('.menu a').forEach(link => {
    link.addEventListener('click', () => {
        document.querySelector('.sidebar').classList.remove('active');
        document.querySelector('.overlay').classList.remove('active');
    });
});

// theme button text
const toggleBtn=document.getElementById("themeToggle");

function updateButtonText(){
    if(document.body.classList.contains("dark-mode")){
        toggleBtn.textContent="Light Mode";
    } else {
        toggleBtn.textContent="Dark Mode";
    }
}

updateButtonText();
</script>

</body>
</html>