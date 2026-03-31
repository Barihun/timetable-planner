<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div>
        <img src="logo.png" class="logo" alt="Timetabler Logo" width="100">

        <h2>TIMETABLE PLANNER</h2>

        <div class="menu">
            <a href="dashboard.php" class="<?php if($currentPage=='dashboard.php') echo 'active'; ?>">Dashboard</a>

            <a href="profile.php" class="<?php if($currentPage=='profile.php') echo 'active'; ?>">Profile</a>

            <a href="timetable.php" class="<?php if($currentPage=='timetable.php') echo 'active'; ?>">Timetable</a>

            <a href="todo.php" class="<?php if($currentPage=='todo.php') echo 'active'; ?>">To-Do List</a>
        </div>
    </div>

    <button class="logout-btn" onclick="window.location.href='logout.php'">
        Logout
    </button>
</div>