<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "patient") {
    header("Location: index.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'db_connection.php';
    
    // تحقق من البيانات المطلوبة
    $required = ['doctor_id', 'date', 'time', 'reason'];
    $missing_fields = [];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $missing_fields[] = $field;
        }
    }
    
    if (!empty($missing_fields)) {
        $_SESSION['error_message'] = "الحقول التالية مطلوبة: " . implode(', ', $missing_fields);
        header("Location: AppointmentBage.php");
        exit;
    }

    // تحقق من صحة التاريخ والوقت
    $date = $_POST['date'];
    $time = $_POST['time'];
    $datetime = $date . ' ' . $time;
    
    if (strtotime($datetime) < time()) {
        $_SESSION['error_message'] = "لا يمكن حجز موعد في وقت ماضي";
        header("Location: AppointmentBage.php");
        exit;
    }

    // باقي كود الحجز...
    $patient_id = $_SESSION["user_id"];
    $doctor_id = $_POST["doctor_id"];
    $reason = $_POST["reason"];
    $status = "Pending";

    try {
        $stmt = $conn->prepare("INSERT INTO Appointment (PatientID, DoctorID, date, time, reason, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissss", $patient_id, $doctor_id, $date, $time, $reason, $status);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "تم حجز الموعد بنجاح!";
            header("Location: patient_homepage.php");
            exit;
        } else {
            throw new Exception("حدث خطأ أثناء الحجز: " . $stmt->error);
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: AppointmentBage.php");
        exit;
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
    }
} else {
    header("Location: AppointmentBage.php");
    exit;
}
?>
