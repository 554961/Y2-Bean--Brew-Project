<?php

session_start();

// LOGIN TO MYSQL MARIADB DATABASE:
$host = "127.0.0.1";
$username = "root";
$pass = "";
$connection = mysqli_connect($host, $username, $pass, "userinfo");
if (!$connection){
    // console.log("could not connect to mysql database");
    echo "could not connect to database";
}
else{
    echo "DEBUGGING: \n";
    echo "connected successfully to MySQL";
}



// form validation 
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
    }

    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Please confirm your password";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password !== $confirm_password) {
            $confirmErr = "Passwords do not match";
        }
    }

    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmErr)) {
        $successMsg = "🎉 Sign-up successful! Welcome, $name.";
        // now save user to database here
        $insertSql = "INSERT INTO `tbluser` 
        (`firstName`, `email`, `passwd`, `passwdConfirm`) 
        VALUES ('$name', '$email', '$password', '$confirm_password');";
        
        mysqli_query($connection, $insertSql);
        
        $_SESSION['firstName'] = $firstName;


        //testing getting data from db
        $retrieveSql = "SELECT firstName, email, passwd FROM tbluser"; 

        $result = mysqli_query($connection, $retrieveSql);
        // iterate rows
        while ($row = $result->fetch_assoc()) {
            // print password debug only
             echo "Name: " . htmlspecialchars($row['firstName']) 
             . " — Email: " . htmlspecialchars($row['email'])
              . " — Passwd: " . htmlspecialchars($row['passwd']) . "<br>";
         }


    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/styles.css">
    <style>@import url('https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap');</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Sign Up</title>
</head>
<body class="exo-2-body">
    <header>
        <hr>
        <div class="topnav" id="myTopnav">
            <img src="../images/logo.png" alt="logo">
            <a href="../index.html">Home</a>
            <a href="contact-us.php">Contact Us</a>
            <a href="menu.html">Menu</a>
            <a href="sign-up.php" class="active">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="openHamburgerMenu()">
                <i class="fa fa-bars"></i>
            </a>
        </div>
        <hr>
    </header>

    <div id="signup-form" style="max-width:500px; margin:auto; padding:20px;">
        <h1 style="text-align:center;">Create an Account</h1>

        <?php if ($successMsg): ?>
            <p style="color:green; text-align:center;"><?php echo $successMsg; ?></p>
        <?php endif; ?>

        <form method="POST" action="sign-up.php" style="display:flex; flex-direction:column; gap:15px;">
            <label for="name">First Name:</label>
            <input type="text" name="name" value="<?php echo $name; ?>" required>
            <span style="color:red;"><?php echo $nameErr; ?></span>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo $email; ?>" required>
            <span style="color:red;"><?php echo $emailErr; ?></span>

            <label for="password">Password:</label>
            <input type="password" name="password" required>
            <span style="color:red;"><?php echo $passwordErr; ?></span>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" required>
            <span style="color:red;"><?php echo $confirmErr; ?></span>

            <button type="submit" style="padding:10px; background:#c2400d; color:white; border:none; border-radius:8px;">Sign Up</button>
        </form>
    </div>

    <br><hr>
    <footer>
        <h3 style="margin:auto; display: block; text-align: center;">Quick Links:</h3>
        <a href="contact-us.php">Contact Us</a> <br>
        <a href="tos.html">Terms of Service</a> <br>
        <a href="">Facebook</a> <br>
        <a href="">Instagram</a> <br> <br>
        Copyright ©️ 2025 Beanz & Brew
    </footer>
    <script src="../scripts/script.js"></script>
</body>
</html>
