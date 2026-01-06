<?php
// Start the session
session_start();

// Include the database connection file
include('db-connection.php');

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require 'vendor/autoload.php';

// Initialize error variables
$emailErr = $passwordErr = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate input (basic checks)
    if (empty($email)) {
        $emailErr = "Email is required.";
    }
    if (empty($password)) {
        $passwordErr = "Password is required.";
    }

    // If there are no errors, proceed to check the database
    if (empty($emailErr) && empty($passwordErr)) {
        // SQL query to fetch the user from the database by email
        $sql = "SELECT id, name, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);  // Prepare the query
        $stmt->bind_param("s", $email); // Bind the email parameter
        $stmt->execute();  // Execute the query

        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify the password using password_verify() function
            if (password_verify($password, $row['password'])) {
                // Generate OTP
                $otp = rand(100000, 999999);

                // Insert OTP into the otp_verifications table
                $otpExpiry = date("Y-m-d H:i:s", strtotime('+15 minutes'));
                $insertOtpSql = "INSERT INTO otp_verifications (user_id, otp, otp_expiry) VALUES (?, ?, ?)";
                $otpStmt = $conn->prepare($insertOtpSql);
                $otpStmt->bind_param("iss", $row['id'], $otp, $otpExpiry);

                if ($otpStmt->execute()) {
                    // Send OTP via email
                    $mail = new PHPMailer(true);
                    try {
                        // SMTP Configuration
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';  // e.g., smtp.gmail.com
                        $mail->SMTPAuth = true;
                        $mail->Username = 'kombatkill@gmail.com';    // Your SMTP username
                        $mail->Password = 'ogzk dwgu blda oqih';       // Your SMTP password
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Encryption type: 'ssl' or 'tls'
                        $mail->Port = 465;                             // SMTP port: 465 for SSL, 587 for TLS

                        // Email details
                        $mail->setFrom('testing@gmail.com', 'KTMB');
                        $mail->addAddress($email); // Recipient's email
                        $mail->Subject = 'Your OTP for Login';
                        $mail->Body = "Dear " . $row['name'] . ",\n\nYour OTP for login is: " . $otp . "\n\nThis OTP will expire in 15 minutes.\n\nBest Regards,\nYour Website Team";

                        // Send the email
                        $mail->send();

                        // Save user ID for OTP verification
                        $_SESSION['otp_user_id'] = $row['id'];

                        // Redirect to OTP verification page
                        header("Location: verify-otp.php");
                        exit();
                    } catch (Exception $e) {
                        $passwordErr = "Mailer Error: " . $mail->ErrorInfo;
                    }
                } else {
                    $passwordErr = "Failed to generate OTP. Please try again.";
                }
            } else {
                $passwordErr = "Invalid password.";
            }
        } else {
            $emailErr = "No user found with that email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<!-- animation text -->
<div class="gif-container">
    <img src="/WEB_DEVELOPMENT_PROJECT/image/welcome1.gif" alt="Computer man" width="900">
</div>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <a class="navbar-brand" href="#">
        <img src="/WEB_DEVELOPMENT_PROJECT/image/ktmlogo.png" alt="Brand Logo" class="navbar-logo">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">

        </ul>
    </div>
</nav>


<!-- Login Form -->
<div class="login-container">
    <h2>Login</h2>
    <form method="POST" action="">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="email" id="email" name="email" placeholder="Email" required>
        </div>
        <div class="error"><?php echo $emailErr; ?></div>

        <div class="input-group">
            <i class="fas fa-key"></i>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
        </div>
        <div class="error"><?php echo $passwordErr; ?></div>

        <button type="submit" class="login-button">Login</button>

        <div class="links">
            <a href="/WEB_DEVELOPMENT_PROJECT/Registeration.php">Sign up now</a>
            <span>|</span>
            <a href="forgot-password.php" class="forgot-password">Forgot password</a>
        </div>
    </form>
</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const eyeIcon = document.querySelector(".toggle-password");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        }
    }
</script>

</body>

</html>
