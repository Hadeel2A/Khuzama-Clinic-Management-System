<?php
include 'db_connection.php';

if (isset($_GET['speciality_id']) && $_GET['speciality_id'] !== '') {
    $speciality_id = $_GET['speciality_id'];
    $stmt = $conn->prepare("SELECT id, firstName, lastName FROM Doctor WHERE SpecialityID = ?");
    $stmt->bind_param("i", $speciality_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, firstName, lastName FROM Doctor");
}

$doctors = [];
while ($row = $result->fetch_assoc()) {
    $doctors[] = [
        'id' => $row['id'],
        'name' => $row['firstName'] . ' ' . $row['lastName']
    ];
}

echo json_encode($doctors);
?>
