<?php
// Start the session for CSRF token handling
session_start();

// Include the database connection file
include('db-connection.php');

// Generate CSRF token if not already generated
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize variables for error messages and form data
$username = $email = "";
$usernameErr = $emailErr = $passwordErr = $recaptchaErr = "";

// Define the OWASP password policy requirements
$passwordPolicy = [
    'minLength' => 8,
    'uppercase' => '/[A-Z]/',
    'lowercase' => '/[a-z]/',
    'number' => '/[0-9]/',
    'specialChar' => '/[!@#$%^&*(),.?":{}|<>]/',
    'commonPasswords' => ["password", "123456", "12345678", "qwerty", "abc123"]
];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    // Get the reCAPTCHA token from the POST data
    $recaptchaToken = $_POST['g-recaptcha-response'];
    $recaptchaSecret = "6LdkpfUpAAAAALPJAkqZpYMKJ05P3Aetv9DnJGem"; // Ensure this is set in your environment variables
    $recaptchaVerifyUrl = "https://www.google.com/recaptcha/api/siteverify";

    // Use cURL to send the request to Google's reCAPTCHA API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $recaptchaVerifyUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'secret' => $recaptchaSecret,
        'response' => $recaptchaToken
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $recaptchaResponse = curl_exec($ch);
    curl_close($ch);

    // Decode the API response
    $recaptchaResult = json_decode($recaptchaResponse, true);

    // Check if reCAPTCHA verification was successful
    if (empty($recaptchaResult) || !$recaptchaResult['success']) {
        $recaptchaErr = "Please verify that you are not a robot.";
    } else {
        // Get and sanitize form data
        $username = htmlspecialchars(trim($_POST['username']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        // Validate username
        if (empty($username)) {
            $usernameErr = "Username is required.";
        }

        // Validate email
        if (empty($email)) {
            $emailErr = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
        }

        // Validate password
        if (empty($password)) {
            $passwordErr = "Password is required.";
        } elseif (strlen($password) < $passwordPolicy['minLength']) {
            $passwordErr .= "Password must be at least " . $passwordPolicy['minLength'] . " characters long.<br>";
        } elseif (!preg_match($passwordPolicy['uppercase'], $password)) {
            $passwordErr .= "Password must contain at least one uppercase letter.<br>";
        } elseif (!preg_match($passwordPolicy['lowercase'], $password)) {
            $passwordErr .= "Password must contain at least one lowercase letter.<br>";
        } elseif (!preg_match($passwordPolicy['number'], $password)) {
            $passwordErr .= "Password must contain at least one number.<br>";
        } elseif (!preg_match($passwordPolicy['specialChar'], $password)) {
            $passwordErr .= "Password must contain at least one special character.<br>";
        } elseif (in_array(strtolower($password), $passwordPolicy['commonPasswords'])) {
            $passwordErr .= "Password is too common. Please choose a stronger password.<br>";
        } elseif ($password !== $confirmPassword) {
            $passwordErr .= "Passwords do not match.<br>";
        }

        

        // If no errors, proceed to insert into the database
        if (empty($usernameErr) && empty($emailErr) && empty($passwordErr) && empty($recaptchaErr)) {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Use a prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $username, $email, $hashedPassword);

                // Execute the query
                if ($stmt->execute()) {
                    echo "<script>alert('Registration Successful!'); window.location.href = 'login.php';</script>";
                    exit();
                } else {
                    echo "<script>alert('Error: Could not register user. Please try again later.');</script>";
                }
                $stmt->close();
            } else {
                die("Database error: " . $conn->error);
            }
        }
    }
}
?>

<script>
function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const toggleIcon = passwordField.nextElementSibling;

    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}
</script>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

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


<div class="container mt-5">
    <div class="registration-container">
        <h2>Register New User</h2>
        <form id="registrationForm" method="POST" action="">

            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- Username -->
            <div class="input-group mb-3">
                <i class="fas fa-user"></i>
                <input type="text" id="username" name="username" placeholder="Username" required value="<?php echo htmlspecialchars($username); ?>">
            </div>
            <p class="error-message"><?php echo $usernameErr; ?></p>

            <!-- Email -->
            <div class="input-group mb-3">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" placeholder="Email" required value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <p class="error-message"><?php echo $emailErr; ?></p>

            <!-- Password -->
            <div class="input-group mb-3">
                <i class="fas fa-key"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="fas fa-eye toggle-password" onclick="togglePassword('password')"></i>
            </div>

            <!-- Confirm Password -->
            <div class="input-group mb-3">
                <i class="fas fa-key"></i>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
                <i class="fas fa-eye toggle-password" onclick="togglePassword('confirmPassword')"></i>
            </div>

            <p class="error-message"><?php echo $passwordErr; ?></p>

            <!-- reCAPTCHA -->
            <div class="g-recaptcha" data-sitekey="6LdkpfUpAAAAANNbMPI5bFZvL4gjvsiZ-_-Bc9S-"></div>
            <p class="error-message"><?php echo $recaptchaErr; ?></p>

            <!-- Submit Button -->
            <button type="submit" class="register-button">Register</button>

            <!-- Go Back -->
            <div class="go-back">
                <a href="login.php">Go Back to Login</a>
            </div>
        </form>
    </div>
</div>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
