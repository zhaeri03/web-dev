<?php
session_start();
include('db-connection.php');

// Initialize $otpErr to avoid the undefined variable warning
$otpErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];
    $userId = $_SESSION['otp_user_id'];

    if (empty($otp)) {
        $otpErr = "OTP is required.";
    } else {
        $sql = "SELECT id, otp_expiry, is_used FROM otp_verifications WHERE user_id = ? AND otp = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $userId, $otp);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ($row['is_used']) {
                $otpErr = "This OTP has already been used.";
            } elseif (strtotime($row['otp_expiry']) < time()) {
                $otpErr = "This OTP has expired.";
            } else {
                $updateSql = "UPDATE otp_verifications SET is_used = TRUE WHERE id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("i", $row['id']);
                $updateStmt->execute();

                $_SESSION['user_id'] = $userId;
                header("Location: dashboard.php");
                exit();
            }
        } else {
            $otpErr = "Invalid OTP.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-container">
    <h2>Verify OTP</h2>
    <form method="POST" action="">
        <div class="input-group">
            <input type="text" name="otp" placeholder="Enter OTP" required>
        </div>
        <div class="error"><?php echo $otpErr; ?></div>
        <button type="submit" class="login-button">Verify OTP</button>
    </form>
</div>
</body>
</html>
