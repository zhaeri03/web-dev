<?php
session_start();
include 'db-connection.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];
$field = $_POST['field'] ?? null;
$value = trim($_POST['value'] ?? '');

// Validate input
if (!$field || !$value) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

// Validate allowed fields
$allowedFields = ['name', 'email', 'password'];
if (!in_array($field, $allowedFields)) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit();
}

try {
    // Hash password if field is password
    if ($field === 'password') {
        $value = password_hash($value, PASSWORD_DEFAULT);
    }

    // Update the specific field
    $stmt = $conn->prepare("UPDATE users SET $field = ? WHERE id = ?");
    $stmt->bind_param("si", $value, $userId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No changes made']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>
