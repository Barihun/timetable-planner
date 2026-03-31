<?php
session_start();
require 'C:\xampp\htdocs\assignment\connection.php';

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $error = "Wrong password";
        }
    }
    else
    {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TIMETABLER — Login</title>
<link rel="stylesheet" href="style.css">
<style>
body{
    margin:0;
    width:100%;
    height:100vh;
    font-family: "Segoe UI", Arial, sans-serif;
    background: url("bg.jpeg") no-repeat center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:760px;
    background:#F7F4EF;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    display:flex;
}



.error{
    color:red;
    text-align:center;
    margin-top:10px;
}

.forgot{
    text-align:right;
    margin-top:0px;
    margin-bottom:15px;
}

.forgot a{
    font-size:14px;
    text-decoration:none;
    color:#8C7B6B;
}

.forgot a:hover{
    text-decoration:underline;
}

.footer{
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #c9ab84;
    color: white;
    text-align: center;
    padding: 3px;
    box-sizing: border-box;
}

.footer p{
    margin: 0;   
}

/* ===== MOBILE FIX ===== */
@media (max-width:768px){

body{
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    min-height:100vh;
    padding:0;
}

/* Card full width */
.container{
    width:100%;
    max-width:100%;
    border-radius:0;
    flex-direction:column;
}

/* Top panel */
.left{
    width:100%;
    padding:25px;
}

/* Login section */
.right{
    width:100%;
    padding:25px;
}

/* Footer always bottom */
.footer{
    position:relative;
    width:100%;
}

}
</style>
</head>

<body>

<div class="container">

    <!-- LEFT PANEL -->
    <div class="left">
        <img src="logo.png" class="logo" alt="Timetabler Logo">

        <h1>TIMETABLE PLANNER</h1>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right">

        <h2>Login</h2>

        <form method="POST">

            <div class="input-box">
                <input type="text" placeholder="Enter Username" name="username" required>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Enter Password" name="password" required>
            </div>

            <!-- Forgot Password -->
            <div class="forgot">
                <a href="forget_password.php">Forgot Password?</a>
            </div>

            <button class="submit">LOGIN</button>

            <?php
            if(isset($error)){
                echo "<p class='error'>$error</p>";
            }
            ?>

            <p style="text-align:center; margin-top:15px;">Don't have an account?</p>

            <button type="button" class="submit" onclick="goToRegister()">Register</button>

        </form>
    </div>

</div>

<script>
function goToRegister(){
    window.location.href = "register.php";
}
</script>
<footer class="footer">
    <p>© Copyright @ADBU </p>
</footer>
</body>

</html>