<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'db_connection.php';

echo "✅ بداية السكربت<br>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "✅ استقبلنا POST<br>";

    if (!isset($_POST["role"])) {
        echo "❌ ما وصلنا نوع المستخدم (role)";
        exit;
    }


    $role = $_POST["role"];
    echo "✅ النوع: $role<br>";

    if ($role == "patient") {
        // التقاط البيانات من الفورم
        $firstName = $_POST["firstName"] ?? '';
        $lastName = $_POST["lastName"] ?? '';
        $gender = $_POST["gender"] ?? '';
        $dob = $_POST["dob"] ?? '';
        $email = $_POST["email"] ?? '';
        $password = $_POST["password"] ?? '';

        echo "✅ استلمنا القيم:<br>";
        echo "- firstName: $firstName<br>";
        echo "- lastName: $lastName<br>";
        echo "- gender: $gender<br>";
        echo "- dob: $dob<br>";
        echo "- email: $email<br>";

        // تحقق من الحقول
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            echo "❌ في حقول ناقصة.";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // التحقق من التكرار
        $checkQuery = "SELECT * FROM Patient WHERE emailAddress = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            header("Location: signup0.php?error=email_exists");
            exit;
        }
        

        // إدخال البيانات
        $insertQuery = "INSERT INTO Patient (firstName, lastName, Gender, DoB, emailAddress, password)
                        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssssss", $firstName, $lastName, $gender, $dob, $email, $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION["user_id"] = $conn->insert_id;
            $_SESSION["user_type"] = "patient";
            echo "✅ تمت إضافة المستخدم بنجاح<br>";
            header("Location: patient_homepage.php");
            exit;
        } else {
            echo "❌ فشل الإدخال: " . $stmt->error;
        }
    } elseif ($role == "doctor") {
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $specialityID = $_POST["specialityID"];
        $email = $_POST["email"];
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    
        // ✅ حفظ الصورة
        $targetDir = "uploads/";
        $extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid("doctor_", true) . "." . $extension;
        $targetFilePath = $targetDir . $uniqueFileName;
    
        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath)) {
            echo "❌ فشل رفع الصورة!";
            exit;
        }
    
        // ✅ التحقق من تكرار البريد
        $checkQuery = "SELECT * FROM doctor WHERE emailAddress = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            header("Location: signup0.php?error=email_exists");
            exit;
        }
        
    
        // ✅ إدخال البيانات
        $query = "INSERT INTO doctor (firstName, lastName, uniqueFileName, SpecialityID, emailAddress, password)
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssiss", $firstName, $lastName, $uniqueFileName, $specialityID, $email, $password);
    
        if ($stmt->execute()) {
            $_SESSION["user_id"] = $conn->insert_id;
            $_SESSION["user_type"] = "doctor";
            header("Location: doctor_homepage.php");
            exit;
        } else {
            echo "❌ خطأ في إدخال البيانات: " . $stmt->error;
        }
    }
    
} else {
    echo "❌ الطلب ليس من نوع POST.";
}
?>

