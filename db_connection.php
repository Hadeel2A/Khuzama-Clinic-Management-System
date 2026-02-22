<?php
$servername = "localhost";
$username = "root";  // اسم المستخدم الافتراضي لـ XAMPP
$password = "root";  // لا يوجد كلمة مرور افتراضية
$database = "clinic_db";  // اسم قاعدة البيانات

$conn = new mysqli($servername, $username, $password, $database,8889);

// التحقق من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
