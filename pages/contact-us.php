<?php
// --- CONFIG ---
// Change this to your shop's email:
$toEmail = "554961@escg.ac.uk";

$name = $email = $subject = $message = "";
$nameErr = $emailErr = $subjectErr = $messageErr = "";
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Validate email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Validate subject
    if (empty($_POST["subject"])) {
        $subjectErr = "Subject is required";
    } else {
        $subject = htmlspecialchars($_POST["subject"]);
    }

    // Validate message
    if (empty($_POST["message"])) {
        $messageErr = "Message cannot be empty";
    } else {
        $message = htmlspecialchars($_POST["message"]);
    }

    // If no errors, send email
    if (empty($nameErr) && empty($emailErr) && empty($subjectErr) && empty($messageErr)) {
        $headers = "From: $name <$email>\r\n";
        $mailBody = "You have a new message from Beanz & Brew's Contact Form:\n\n";
        $mailBody .= "Name: $name\n";
        $mailBody .= "Email: $email\n";
        $mailBody .= "Subject: $subject\n\n";
        $mailBody .= "Message:\n$message\n";

        if (mail($toEmail, $subject, $mailBody, $headers)) {
            $successMsg = "✅ Your message has been sent. We'll get back to you soon!";
        } else {
            $errorMsg = "❌ Sorry, something went wrong. Please try again later.";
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
    <title>Contact Us</title>
</head>
<body class="exo-2-body">
    <header>
        <hr>
        <div class="topnav" id="myTopnav">
            <img src="../images/logo.png" alt="logo">
            <a href="../index.html">Home</a>
            <a href="contact-us.php" class="active">Contact Us</a>
            <a href="menu.html">Menu</a>
            <a href="sign-up.php">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="openHamburgerMenu()">
                <i class="fa fa-bars"></i>
            </a>
        </div>
        <hr>
    </header>

    <div id="contact-intro" style="max-width:700px; margin:auto; padding:20px;">
        <h1 style="text-align:center;">Get in Touch</h1>
        <p style="text-align:center; font-weight:500;">
            We'd love to hear from you! Fill out the form below and well get back to you shortly.
        </p>
    </div>

    <div id="contact-form" style="max-width:500px; margin:auto; padding:20px;">
        <?php if ($successMsg): ?>
            <p style="color:green; text-align:center;"><?php echo $successMsg; ?></p>
        <?php elseif ($errorMsg): ?>
            <p style="color:red; text-align:center;"><?php echo $errorMsg; ?></p>
        <?php endif; ?>

        <form method="POST" action="contact-us.php" style="display:flex; flex-direction:column; gap:15px;">
            <label for="name">Your Name:</label>
            <input type="text" name="name" value="<?php echo $name; ?>" required>
            <span style="color:red;"><?php echo $nameErr; ?></span>

            <label for="email">Your Email:</label>
            <input type="email" name="email" value="<?php echo $email; ?>" required>
            <span style="color:red;"><?php echo $emailErr; ?></span>

            <label for="subject">Subject:</label>
            <input type="text" name="subject" value="<?php echo $subject; ?>" required>
            <span style="color:red;"><?php echo $subjectErr; ?></span>

            <label for="message">Message:</label>
            <textarea name="message" rows="5" required><?php echo $message; ?></textarea>
            <span style="color:red;"><?php echo $messageErr; ?></span>

            <button type="submit" style="padding:10px; background:#c2400d; color:white; border:none; border-radius:8px;">
                Send Message
            </button>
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
