<?php
session_start();
include 'db_connection.php';

// التحقق من أن المستخدم طبيب
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "doctor") {
    header("Location: index.html");
    exit;
}

// استقبال appointment_id من الرابط
$appointment_id = $_GET['appointment_id'] ?? $_GET['id'] ?? null;
if (!$appointment_id || !is_numeric($appointment_id)) {
    die("رقم الموعد غير صحيح!");  
}


// جلب بيانات المريض
$patientQuery = $conn->prepare("SELECT Patient.firstName, Patient.gender, TIMESTAMPDIFF(YEAR, Patient.DoB, CURDATE()) AS age FROM Appointment JOIN Patient ON Appointment.PatientID = Patient.id WHERE Appointment.id = ?");
$patientQuery->bind_param("i", $appointment_id);
$patientQuery->execute();
$patientResult = $patientQuery->get_result();
$patient = $patientResult->fetch_assoc();

// جلب الأدوية
$medications = $conn->query("SELECT id, MedicationName FROM Medication");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وصف الأدوية</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="HeaderandFooter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        .Prescribe_Medication {
            font-family: Arial, sans-serif;
            background: url('images/lavender_flowers.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .Prescribe_Medication .container {
            width: 40%;
            margin: auto;
            background: rgba(210, 206, 223, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            direction: rtl;
            text-align: right;
        }
        h2 {
            color: #654783;
            text-align: center;
        }
        label {
            color: #333;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            text-align: right;
        }
        .form-group {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: white;
            display: flex;
            flex-direction: column;
        }
        .form-group input, .form-group select {
            margin-top: 5px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: right;
            width: 100%;
        }
        .form-group .options {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .form-group input[type="radio"], .form-group input[type="checkbox"] {
            width: auto;
            margin-left: 5px;
        }
        .submit-btn {
            background-color: #654783;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            width: 100%;
            text-align: center;
        }
        .submit-btn:hover {
            background-color: #9370DB;
        }
    </style>
</head>
<body class="Prescribe_Medication">
    <header>
        <div class="header-container">
            <nav>
                <ul class="nav-links">
                    <li><a href="doctor_homepage.php">الرئيسية</a></li>
                </ul>
            </nav>
            <div class="logo">
                <a href="#"><img src="images/logoclinic_no_background.png" alt="شعار خزامى كلينك"></a>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>وصف الأدوية</h2>
        <form action="prescribe_action.php" method="post">
            <input type="hidden" name="appointment_id" value="<?= $appointment_id ?>">

            <div class="form-group">
                <label for="patientName">اسم المريض:</label>
                <input type="text" id="patientName" name="patientName" value="<?= htmlspecialchars($patient['firstName']) ?>" readonly>
            </div>
            <div class="form-group">
                <label for="age">العمر:</label>
                <input type="text" id="age" name="age" value="<?= htmlspecialchars($patient['age']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>الجنس:</label>
                <div class="options">
                    <label><input type="radio" name="gender" value="Male" <?= $patient['gender'] == 'Male' ? 'checked' : '' ?> disabled> ذكر</label>
                    <label><input type="radio" name="gender" value="Female" <?= $patient['gender'] == 'Female' ? 'checked' : '' ?> disabled> أنثى</label>
                </div>
            </div>
            <div class="form-group">
                <label for="medication_id">الأدوية:</label>
                <select name="medication_id" required>
                    <?php while ($row = $medications->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['MedicationName']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="submit-btn">إرسال</button>
        </form>
    </div>

    <!-- الفوتر-->
    <footer class="footer"> 
        <div class="row">
            <div class="col">
                <img src="images/logoclinic_no_background.png" alt="شعار خزامى كلينك" class="logoFooter">
                <h3>عيادة خزامى </h3>
                <p>
                    عيادة خزامى، وجهتك المثالية للعناية بصحة الشعر والبشرة وتقديم أحدث تقنيات الحقن التجميلية لتحقيق مظهر مشرق وجميل بثقة
                </p> 
            </div>

            <div class="col">
                <p class="space"></p>
                <h3>أقسام العيادة</h3>
                <p>حقن تجميلية</p>
                <p>عناية بالشعر</p>
                <p>عناية بالبشرة</p>
            </div>
            <div class="col">
                <p class="space"></p>  
                <h3>روابط مهمة</h3>
                <ul>
                    <li><a href="#">الرئيسية</a></li>
                    <li><a href="#">عن العيادة</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="col">  
                <p class="space"></p>  
                <h3> تابعنا </h3> 
                <div class="social-icons"> 
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-snapchat"></i></a>
                </div>
            </div>
            <p class="footer-bottom">© 2025 جميع الحقوق محفوظة -  عيادة خزامى </p>
        </div>
    </footer>
</body>
</html>