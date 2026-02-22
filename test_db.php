<?php
include 'db_connection.php';

if (!$conn) {
    die("❌ الاتصال بقاعدة البيانات فشل: " . mysqli_connect_error());
}

echo "✅ الاتصال بالسيرفر ناجح!<br>";

// بيانات اختبار
$firstName = "أحمد";
$lastName = "المهيدب";
$gender = "Male";
$dob = "1999-01-01";
$email = "ahmad_test@example.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

// التحقق من تكرار البريد
$checkQuery = "SELECT * FROM Patient WHERE emailAddress = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "⚠️ البريد الإلكتروني مستخدم مسبقًا.<br>";
} else {
    // إدخال بيانات المراجع
    $query = "INSERT INTO Patient (firstName, lastName, Gender, DoB, emailAddress, password)
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $firstName, $lastName, $gender, $dob, $email, $password);

    if ($stmt->execute()) {
        echo "✅ تم إدخال المراجع بنجاح في قاعدة البيانات!";
    } else {
        echo "❌ فشل الإدخال: " . $stmt->error;
    }
}
?>
