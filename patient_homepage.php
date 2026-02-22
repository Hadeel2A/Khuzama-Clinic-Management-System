<?php

session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "patient") {
    header("Location: index.html");
    exit;
}
//update1
// استخدم نفس اتصال قاعدة البيانات من db_connection.php
include 'db_connection.php';



//  معلومات المريض
$patient_id = $_SESSION["user_id"];
$sql_patient = "SELECT * FROM Patient WHERE id = ?";
$stmt = $conn->prepare($sql_patient);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result_patient = $stmt->get_result();
$patient = $result_patient->fetch_assoc();

//  المواعيد
$sql_appointments = "SELECT Appointment.*, 
                    Doctor.firstName AS docFirst, 
                    Doctor.lastName AS docLast, 
                    Doctor.uniqueFileName,
                    TIMESTAMPDIFF(YEAR, Patient.DoB, CURDATE()) AS patientAge
                    FROM Appointment
                    JOIN Doctor ON Appointment.DoctorID = Doctor.id
                    JOIN Patient ON Appointment.PatientID = Patient.id
                    WHERE Appointment.PatientID = ?
                    ORDER BY Appointment.date, Appointment.time";
$stmt2 = $conn->prepare($sql_appointments);
$stmt2->bind_param("i", $patient_id);
$stmt2->execute();
$result_appointments = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="utf-8"> 
  <link rel="stylesheet" href="PatientStyle.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"> 
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
  <title>الصفحه الرئيسيه للمريض</title>

</head>

<header> 
  <div class="header-container">      
    <nav>
      <ul class="nav-links">
        <li><a href="patient_homepage.php">الرئيسية</a></li>
        <li><a href="AppointmentBage.php">حجز موعد</a></li>
        <li><a href="index.html">تسجيل خروج</a></li>
      </ul>
    </nav>
    <div class="logo">
      <a href="#">
        <img src="images/logoclinic_no_background.png" alt="شعار خزامى كلينك">
      </a>
    </div>
  </div>
</header>

<body>
  <div class="container">
    <div class="welcome">
      <h2>أهلاً <?php echo $patient['firstName'] . ' ' . $patient['lastName']; ?></h2>
    </div>

    <section class="home" id="home">
      <img src="images/beauty2.png">
      <div class="content">
        <h3>معلومات المراجع</h3>
        <p><strong>الاسم:</strong> <?php echo $patient['firstName'] . ' ' . $patient['lastName']; ?></p>
        <p><strong>تاريخ الميلاد:</strong> <?php echo $patient['DoB']; ?></p>
        <p><strong>الجنس:</strong> <?php echo $patient['Gender']; ?></p>
        <p><strong>رقم الهوية:</strong> <?php echo $patient['id']; ?></p>
        <p><strong>البريد الإلكتروني:</strong> <?php echo $patient['emailAddress']; ?></p>
      </div>
    </section>

    <section class="appointments">
      <h3 style="margin-right:160px;">مواعيدي</h3>
      <a href="AppointmentBage.php" class="btn appointment-btn" >+ حجز موعد جديد</a>
      <table class="content-table">
        <thead>
          <tr>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>اسم الطبيب</th>
            <th>صورة الطبيب</th>
            <th>الحالة</th>
            <th>إجراء</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result_appointments->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row["date"]; ?></td>
              <td><?php echo $row["time"]; ?></td>
              <td><?php echo $row["docFirst"] . " " . $row["docLast"]; ?></td>
              <td><img src="uploads/<?php echo htmlspecialchars($row["uniqueFileName"]); ?>" alt="صورة الطبيب" width="80" height="80" style="border-radius: 50%; object-fit: cover;"></td>              <td><?php echo $row["status"]; ?></td>
              <td>
              <button class="cancel-btn" data-id="<?php echo $row['id']; ?>">إلغاء</button>
    </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>
  </div>
  <script>
$(document).ready(function(){
  $(".cancel-btn").click(function(){
    var button = $(this);
    var appointmentId = button.data("id");

    $.ajax({
      url: "cancel_appointment.php",
      type: "POST",
      data: { id: appointmentId },
      success: function(response) {
        if (response === true || response === "true") {
          // نحذف الصف مباشرة من الجدول
          button.closest("tr").remove();
        } else {
          alert("فشل في إلغاء الموعد، حاول مرة أخرى.");
        }
      },
      error: function() {
        alert("حدث خطأ في الاتصال بالخادم.");
      }
    });
  });
});
</script>

</body>
<footer>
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
<li><a href="#">حجز موعد</a></li>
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
</footer>

</html>
