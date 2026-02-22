<?php
session_start();
include 'db_connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "✅ بدء التحقق من تسجيل الدخول<br>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $role = $_POST["role"] ?? '';

    echo "🔍 البريد: $email<br>";
    echo "🔍 النوع: $role<br>";

    if (empty($email) || empty($password) || empty($role)) {
        echo "❌ جميع الحقول مطلوبة.";
        exit;
    }

    if ($role === "patient") {
        $query = "SELECT id, password FROM patient WHERE emailAddress = ?";
    } elseif ($role === "doctor") {
        $query = "SELECT id, password FROM doctor WHERE emailAddress = ?";
    } else {
        echo "❌ نوع مستخدم غير صالح.";
        exit;
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["user_type"] = $role;
    
            if ($role === "patient") {
                header("Location: patient_homepage.php");
            } else {
                header("Location: doctor_homepage.php");
            }
            exit;
        } else {
            header("Location: login0.php?error=wrong_password");
            exit;
        }
    } else {
        header("Location: login0.php?error=not_found");
        exit;
    }
    

} else {
    echo "❌ الطلب غير صالح.";
}
?>
