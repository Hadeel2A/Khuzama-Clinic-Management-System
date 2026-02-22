
<?php
session_start();
header('Content-Type: application/json'); // نحدد نوع البيانات اللي راح نرجعها

if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "patient") {
    echo json_encode(false);
    exit;
}

include 'db_connection.php';

if (isset($_POST['id'])) {
    $appointmentId = $_POST['id'];
    $sql = "DELETE FROM Appointment WHERE id = ? AND PatientID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $appointmentId, $_SESSION["user_id"]);

    if ($stmt->execute()) {
        echo json_encode(true); // نجاح
    } else {
        echo json_encode(false); // فشل
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(false);
}
?>
