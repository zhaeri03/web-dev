<?php
// Start session
session_start();

// Include database connection
include('db-connection.php');

// Initialize error messages and success message
$error = $success = "";

// Check if the token is in the URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verify the token in the database
    $sql = "SELECT user_id, expiry FROM password_resets WHERE token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userId = $row['user_id'];
        $expiry = $row['expiry'];

        // Check if the token is expired
        if (strtotime($expiry) > time()) {
            // Handle password reset submission
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $newPassword = $_POST['password'];
                $confirmPassword = $_POST['confirm_password'];

                if (empty($newPassword) || empty($confirmPassword)) {
                    $error = "All fields are required.";
                } elseif ($newPassword !== $confirmPassword) {
                    $error = "Passwords do not match.";
                } else {
                    // Hash the new password and update the database
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                    $updateSql = "UPDATE users SET password = ? WHERE id = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("si", $hashedPassword, $userId);

                    if ($updateStmt->execute()) {
                        // Delete the token after successful password reset
                        $deleteTokenSql = "DELETE FROM password_resets WHERE token = ?";
                        $deleteTokenStmt = $conn->prepare($deleteTokenSql);
                        $deleteTokenStmt->bind_param("s", $token);
                        $deleteTokenStmt->execute();

                        $success = "Password reset successfully. You can now <a href='login.php'>log in</a>.";
                    } else {
                        $error = "Failed to reset the password. Please try again.";
                    }
                }
            }
        } else {
            $error = "This link has expired.";
        }
    } else {
        $error = "Invalid or expired token.";
    }
} else {
    $error = "No token provided.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            background-image: url('/WEB_DEVELOPMENT_PROJECT/Image/loginBackground.jpg');
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(8px);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        .reset-container h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #fff;
        }

        .error, .success {
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
            font-weight: 500;
        }

        .error {
            background: rgba(255, 0, 0, 0.1);
            color: #ff4d4d;
        }

        .success {
            background: rgba(0, 255, 0, 0.1);
            color: #4caf50;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #fff;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            outline: none;
            font-size: 1rem;
        }

        .input-group input::placeholder {
            color: #ccc;
        }

        .reset-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #2575fc;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .reset-button:hover {
            background: #1b5edc;
        }

        a {
            color: #ffd700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .reset-container {
                padding: 20px;
            }

            .reset-container h2 {
                font-size: 1.8rem;
            }

            .input-group input, .reset-button {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
<div class="reset-container">
    <h2>Reset Your Password</h2>
    <?php if ($error) : ?>
        <div class="error"><?php echo $error; ?></div>
    <?php elseif ($success) : ?>
        <div class="success"><?php echo $success; ?></div>
    <?php else : ?>
        <form method="POST" action="">
            <div class="input-group">
                <input type="password" name="password" placeholder="New Password" required>
            </div>
            <div class="input-group">
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            </div>
            <button type="submit" class="reset-button">Reset Password</button>
        </form>
    <?php endif; ?>
</div>
</body>

</html>
