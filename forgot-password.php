<?php
// Start the session
session_start();

// Include database connection
include('db-connection.php');

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require 'vendor/autoload.php';

// Initialize error variables
$emailErr = $successMsg = $errorMsg = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Validate email
    if (empty($email)) {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
    }

    // If email is valid
    if (empty($emailErr)) {
        // Check if email exists in the database
        $sql = "SELECT id, name FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userId = $user['id'];
            $userName = $user['name'];

            // Generate a unique token and expiration
            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

            // Insert or update the token in the database
            $insertTokenSql = "INSERT INTO password_resets (user_id, token, expiry) VALUES (?, ?, ?)
                               ON DUPLICATE KEY UPDATE token = ?, expiry = ?";
            $tokenStmt = $conn->prepare($insertTokenSql);
            $tokenStmt->bind_param("issss", $userId, $token, $expiry, $token, $expiry);
            $tokenStmt->execute();

            // Send the reset email
            $mail = new PHPMailer(true);
            try {
                // SMTP Configuration
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'kombatkill@gmail.com'; // Your SMTP username
                $mail->Password = 'ogzk dwgu blda oqih';    // Your SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                // Email details
                $mail->setFrom('noreply@yourwebsite.com', 'Your Website');
                $mail->addAddress($email);
                $mail->Subject = 'Password Reset Request';
                $resetLink = "http://localhost/WEB_DEVELOPMENT_PROJECT/reset-password.php?token=$token";
                $mail->Body = "Dear $userName,\n\nYou requested a password reset. Click the link below to reset your password:\n\n$resetLink\n\nThis link will expire in 1 hour.\n\nIf you did not request this, please ignore this email.\n\nBest Regards,\nYour Website Team";

                $mail->send();
                $successMsg = "A password reset link has been sent to your email.";
            } catch (Exception $e) {
                $errorMsg = "Mailer Error: " . $mail->ErrorInfo;
            }
        } else {
            $emailErr = "No account found with that email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS (if needed for navbar) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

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
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Help</a></li>
            </ul>
        </div>
    </nav>

    <div class="login-container" style="padding-top: 40px;">
        <h2>Forgot Password</h2>
        <form method="POST" action="">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="error"><?php echo $emailErr; ?></div>
            <div class="success"><?php echo $successMsg; ?></div>
            <div class="error"><?php echo $errorMsg; ?></div>
            <button type="submit" class="login-button">Send Reset Link</button>
            <div class="go-back">
                <a href="login.php">Back to Login</a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (if needed for navbar toggle) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
