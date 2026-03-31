<?php
session_start();
require 'connection.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ===== CHANGE PASSWORD ===== */
if(isset($_POST['change_password'])){

    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if(!$data){
        $message = "User not found.";
    }
    elseif(!password_verify($current, $data['password'])){
        $message = "Current password is incorrect.";
    }
    elseif($new !== $confirm){
        $message = "New passwords do not match.";
    }
    else{
        $newHashed = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $newHashed, $user_id);
        $stmt->execute();

        $message = "Password changed successfully.";
    }
}

/* ===== UPDATE PROFILE ===== */
if(isset($_POST['update_profile'])){

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $theme    = strtolower(trim($_POST['theme']));

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, theme=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $email, $theme, $user_id);
    $stmt->execute();

    $_SESSION['username'] = $username;

    header("Location: profile.php");
    exit();
}

/* ===== FETCH USER ===== */
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile - Timetabler</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">

<style>
*{ box-sizing:border-box; }

body{
    margin:0;
    font-family:"Segoe UI", Arial, sans-serif;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:40px;
    width:calc(100% - 240px);
}

/* GRID */
.container{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}

/* CARD */
.card{
    padding:40px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.08);
}

/* PROFILE */
.profile-info{
    text-align:center;
}

.profile-avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:linear-gradient(135deg,#c6a477,#a67c52);
    color:white;
    font-size:48px;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0 auto 30px;
    font-weight:bold;
}

/* FORM */
label{
    display:block;
    margin-top:20px;
    font-weight:600;
}

input, select{
    width:100%;
    padding:14px;
    margin-top:8px;
    border-radius:12px;
    border:1px solid #d8cfc4;
}

button{
    margin-top:25px;
    padding:14px;
    width:220px;
    background:linear-gradient(135deg,#c6a477,#a67c52);
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
}

.message{
    margin-top:20px;
    padding:12px;
    border-radius:10px;
    background:#e8dccb;
}

/* HAMBURGER */
.menu-toggle{
    position:fixed;
    top:10px;
    left:10px;
    z-index:9999;

    font-size:30px;
    background:none;
    color:black;
    border:none;
    padding:0;
    margin:0;

    width:auto;
    height:auto;

    cursor:pointer;

    display:none;   /* hide by default */
}



/* OVERLAY */
.overlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:999;
}

.overlay.active{
    display:block;
}

/* SIDEBAR FIX */
.sidebar{
    transition:0.3s ease;
}

/* MOBILE */
@media (max-width:1024px){

    .menu-toggle{
        display:block;
    }

    .main{
        margin-left:0;
        width:100%;
        padding:20px;
    }

    .container{
        grid-template-columns:1fr;
    }

    .menu-toggle{
        display:block;
    }

    button{
        width:100%;
    }

    /* IMPORTANT PART */
    .sidebar{
        position:fixed;
        top:0;
        left:-240px;
        width:240px;
        height:100%;
        z-index:1000;
    }

    .sidebar.active{
        left:0;
    }
}

@media (max-width:480px){
    .card{ padding:20px; }

    .profile-avatar{
        width:100px;
        height:100px;
        font-size:36px;
    }

    input, select{
        padding:12px;
    }

    button{
        padding:12px;
        font-size:14px;
    }
}
</style>
</head>

<body class="<?php echo ($user['theme'] == 'dark') ? 'dark-mode' : 'light-mode'; ?>">

<?php include 'sidebar.php'; ?>

<button class="menu-toggle" onclick="toggleSidebar()">☰</button>
<div class="overlay" onclick="toggleSidebar()"></div>

<div class="main">
<div class="container">

    <div class="card profile-info">
        <div class="profile-avatar">
            <?php echo strtoupper(substr($user['username'],0,1)); ?>
        </div>

        <h3><?php echo htmlspecialchars($user['username']); ?></h3>
        <p><?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Joined:</strong> <?php echo $user['created_at']; ?></p>
    </div>

    <div class="card">

        <h2>Edit Profile</h2>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username"
                   value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>Theme</label>
            <select name="theme">
                <option value="light" <?php if($user['theme']=='light') echo 'selected'; ?>>Light</option>
                <option value="dark" <?php if($user['theme']=='dark') echo 'selected'; ?>>Dark</option>
            </select>

            <button type="submit" name="update_profile">Save Changes</button>
        </form>

        <hr style="margin:40px 0; opacity:0.2;">

        <h2>Change Password</h2>

        <form method="POST">
            <label>Current Password</label>
            <input type="password" name="current_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="change_password">
                Change Password
            </button>
        </form>

        <?php if($message != ""): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

    </div>

</div>
</div>

<?php include 'footer.php'; ?>

<script>
function toggleSidebar(){
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');
    const menuBtn = document.querySelector('.menu-toggle');

    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');

    if(sidebar.classList.contains('active')){
        menuBtn.style.display = "none";
    } else {
        menuBtn.style.display = "block";
    }
}

document.querySelectorAll('.menu a').forEach(link => {
    link.addEventListener('click', () => {
        document.querySelector('.sidebar').classList.remove('active');
        document.querySelector('.overlay').classList.remove('active');

        document.querySelector('.menu-toggle').style.display = "block";
    });
});
</script>

</body>
</html>