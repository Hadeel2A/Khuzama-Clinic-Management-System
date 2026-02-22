<?php
session_start();
include 'db_connection.php';

// التحقق من أن المستخدم هو الطبيب
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "doctor") {
    header("Location: index.html");
    exit;
}



// التحقق من وجود البيانات المطلوبة
$appointment_id = $_POST['appointment_id'] ?? null;
$medication_id = $_POST['medication_id'] ?? null;

if (!$appointment_id || !$medication_id) {
    die("جميع الحقول مطلوبة!");
}

// 1. إدخال الوصفة في جدول Prescription
$insertPrescription = $conn->prepare("INSERT INTO Prescription (AppointmentID, MedicationID) VALUES (?, ?)");
$insertPrescription->bind_param("ii", $appointment_id, $medication_id);

if (!$insertPrescription->execute()) {
    die("حدث خطأ أثناء إدخال الوصفة: " . $conn->error);
}

// 2. تحديث حالة الموعد إلى 'Done'
$updateAppointment = $conn->prepare("UPDATE Appointment SET status = 'Done' WHERE id = ?");
$updateAppointment->bind_param("i", $appointment_id);

if (!$updateAppointment->execute()) {
    die("حدث خطأ أثناء تحديث الموعد: " . $conn->error);
}

// 3. إعادة التوجيه لصفحة الطبيب
header("Location: doctor_homepage.php");
exit;
?>

