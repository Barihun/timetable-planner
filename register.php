<?php
$passError = "";
$confirmError = "";
$userError = "";
$emailError = "";
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Clean input
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $cpassword = $_POST["confirm_password"];
    $email = trim($_POST["email"]);

    $errors = false;

    // Username validation
    if (empty($username) || !preg_match("/^[A-Za-z0-9]{4,15}$/", $username)) {
        $userError = "Username must be 4-15 letters or numbers.";
        $errors = true;
    }

    // Email validation
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $errors = true;
    }

    // Password validation
    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $passError = "Password must be at least 8 characters and contain a letter and number.";
        $errors = true;
    }

    // Confirm password validation
    if ($password !== $cpassword) {
        $confirmError = "Passwords do not match.";
        $errors = true;
    }

    if (!$errors) {
        // Connect to database
        $conn = new mysqli("localhost", "root", "", "timetable_planner");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prevent duplicate username or email
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $userError = "Username or email already exists.";
        } else {
            $stmt->close();

            // Insert user safely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $email);

            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>
<link rel="stylesheet" href="style.css">

<style>

body{
    margin:0;
    width:100%;
    min-height:100vh;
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

/* form side */
.right{
    padding:40px;
    width:100%;
}





.input-box{
    margin-top:15px;
}

.input-box input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}



.error-input{
    border:1px solid red !important;
}

.error-text{
    color:red;
    font-size:13px;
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

/* ===== MOBILE FIX (REGISTER PAGE) ===== */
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
    flex-direction:column;
    border-radius:0;
}

/* Top section */
.left{
    width:100%;
    padding:25px;
    text-align:center;
}

/* Form section */
.right{
    width:100%;
    padding:25px;
}

/* Inputs bigger for mobile */
.input-box input{
    padding:14px;
    font-size:16px;
}

/* Buttons */
.submit{
    width:100%;
    padding:14px;
    font-size:16px;
    border-radius:8px;
}

/* Footer at bottom */
.footer{
    position:relative;
    width:100%;
}

}

</style>
</head>

<body>

<div class="container">

    <div class="left">
        <img src="logo.png" class="logo" alt="Timetabler Logo">
        <h2>TIMETABLE PLANNER</h2>
        <p>Create your schedule easily</p>
    </div>

    <div class="right">
        <h2>Register</h2>

        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="POST">

            <!-- Username -->
            <div class="input-box">
                <input type="text"
                       name="username"
                       placeholder="Username"
                       value="<?php echo htmlspecialchars($username); ?>"
                       class="<?php echo !empty($userError) ? 'error-input' : ''; ?>"
                       required>

                <?php if(!empty($userError)) { ?>
                <div class="error-text"><?php echo $userError; ?></div>
                <?php } ?>
            </div>

            <!-- Email -->
            <div class="input-box">
                <input type="email"
                       name="email"
                       placeholder="Email"
                       value="<?php echo htmlspecialchars($email); ?>"
                       class="<?php echo !empty($emailError) ? 'error-input' : ''; ?>"
                       required>

                <?php if(!empty($emailError)) { ?>
                <div class="error-text"><?php echo $emailError; ?></div>
                <?php } ?>
            </div>

            <!-- Password -->
            <div class="input-box">
                <input type="password"
                       name="password"
                       placeholder="Password"
                       class="<?php echo !empty($passError) ? 'error-input' : ''; ?>"
                       required>

                <?php if(!empty($passError)) { ?>
                <div class="error-text"><?php echo $passError; ?></div>
                <?php } ?>
            </div>

            <!-- Confirm Password -->
            <div class="input-box">
                <input type="password"
                       name="confirm_password"
                       placeholder="Confirm Password"
                       class="<?php echo !empty($confirmError) ? 'error-input' : ''; ?>"
                       required>

                <?php if(!empty($confirmError)) { ?>
                <div class="error-text"><?php echo $confirmError; ?></div>
                <?php } ?>
            </div>

            <button type="submit" class="submit">REGISTER</button>

        </form>

        <p style="margin-top:15px;">Already have an account?</p>
        <button class="submit" onclick="window.location.href='index.php'">LOGIN</button>

    </div>

</div>

<footer class="footer">
    <p>© Copyright @ADBU </p>
</footer>

</body>
</html>