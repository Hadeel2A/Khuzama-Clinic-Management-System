<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "doctor") {
    echo "false";  // Return false if not a doctor
    exit;
}

include 'db_connection.php';

// Get the appointment ID from the POST request
$appointmentId = isset($_POST['appointment_id']) ? $_POST['appointment_id'] : null;

if (empty($appointmentId)) {
    echo "false";  // Return false if the appointment ID is empty
    exit;
}

// Prepare the query to update the appointment status
$updateQuery = $conn->prepare("UPDATE Appointment SET status = 'Confirmed' WHERE id = ?");
$updateQuery->bind_param("i", $appointmentId);
$updateQuery->execute();

// Check if the update was successful
if ($updateQuery->affected_rows > 0) {
    echo "true";  // Return true if the status was updated
} else {
    echo "false";  // Return false if the update failed
}

$updateQuery->close();
$conn->close();
?>
