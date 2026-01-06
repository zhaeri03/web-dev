<?php
include 'db-connection.php';

if (isset($_GET['id'])) {
    $tripId = $_GET['id'];
    $sql = "SELECT boarding_code, departure_date, departure_location, arrival_location FROM trips WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $tripId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $trip = $result->fetch_assoc();
        echo json_encode(['success' => true, 'trip' => $trip]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>
