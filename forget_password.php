<?php
require 'C:\xampp\htdocs\assignment\connection.php';

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if($new_password !== $confirm_password)
    {
        $error = "Passwords do not match!";
    }
    else
    {
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) == 1)
        {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update = "UPDATE users SET password='$hashed_password' WHERE username='$username'";
            mysqli_query($conn, $update);

            $success = "Password updated successfully! You can login now.";
        }
        else
        {
            $error = "Username not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - TIMETABLER</title>

<style>
body{
    margin:0;
    height:100vh;
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f5f0e6;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:400px;
    background:#fff;
    padding:40px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#8C7B6B;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#756555;
}

.message{
    text-align:center;
    margin-top:10px;
}

.error{
    color:red;
}

.success{
    color:green;
}

a{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<h2>Reset Password</h2>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="new_password" placeholder="New Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit">Reset Password</button>

</form>

<div class="message">
<?php
if($error != "") echo "<p class='error'>$error</p>";
if($success != "") echo "<p class='success'>$success</p>";
?>
</div>

<a href="index.php">Back to Login</a>
</div>
 <?php include 'footer.php'; ?>

</body>

</html>