<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {//تعديل ل مشكلة رسالة نجاح الموعد 
    unset($_SESSION['success_message']);
}

include 'db_connection.php'; // استخدام ملف الاتصال الموحد

if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "patient") {
    header("Location: index.html");
    exit;
}

//  التخصصات
$specialities_result = $conn->query("SELECT id, speciality FROM Speciality");

// $speciality_selected = isset($_POST["speciality_id"]);
// $doctors_result = null;

// if ($speciality_selected) {
//     $speciality_id = $_POST["speciality_id"];
//     $stmt = $conn->prepare("SELECT id, firstName, lastName FROM Doctor WHERE SpecialityID = ?");
//     $stmt->bind_param("i", $speciality_id);
//     $stmt->execute();
//     $doctors_result = $stmt->get_result();
// } else {
//     $doctors_result = $conn->query("SELECT id, firstName, lastName FROM Doctor");
// }
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد - عيادة خزامى </title>
    <link rel="stylesheet" href="AppointmentBage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
/* رسائل التنبيه العائمة */
.alert-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    max-width: 350px;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 9999;
    transform: translateX(150%);
    transition: transform 0.5s ease-in-out;
    display: flex;
    align-items: center;
}

.alert-toast.show {
    transform: translateX(0);
}

.alert-danger {
    background-color: #ffebee;
    color: #c62828;
    border-right: 5px solid #c62828;
}

.alert-success {
    background-color: #e8f5e9;
    color: #2e7d32;
    border-right: 5px solid #2e7d32;
}

.alert-content {
    flex: 1;
}

.close-alert {
    margin-left: 15px;
    cursor: pointer;
    font-weight: bold;
}
</style>


</head>
<body>
<?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert-toast alert-danger">
            <div class="alert-content">
                <?php echo $_SESSION['error_message']; ?>
            </div>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert-toast alert-success">
            <div class="alert-content">
                <?php echo $_SESSION['success_message']; ?>
            </div>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    
    <!-- الهيدر -->
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="#"><img src="images/logoclinic_no_background.png" alt="شعار خزامى كلينك"></a>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="patient_homepage.php">الرئيسية</a></li>
                    <li><a href="AppointmentBage.php">حجز موعد</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h1>حجز موعد</h1>

            <!-- نموذج اختيار التخصص -->
            <form method="POST" action="AppointmentBage.php">
                <label for="specialty">اختر التخصص:</label>
                <select id="specialty_select" name="speciality_id">
                    <option selected disabled hidden value="">اختر التخصص</option>
                    <?php while($row = $specialities_result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['speciality']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

           <!-- اخفاء الزر<button type="submit" class="btn">إرسال</button> -->
            </form>

            <!-- نموذج اختيار الدكتور والتفاصيل -->
            <form method="POST" action="submit_appointment.php">


<!-- مانحتاجه-->
                <!-- <?php if ($speciality_selected): ?>
                    <input type="hidden" name="speciality_id" value="<?php echo $speciality_id; ?>">
                <?php endif; ?> -->
<!-- مانحتاجه-->


 <!-- بداية تعديلي -->
                <label for="doctor_id">اختر الطبيب:</label>
                <select name="doctor_id" id="doctor_select" required>
                 <option selected disabled hidden value="">اختر الطبيب</option>
                        <!-- الجافا سكربت راح يضيف الأطباء هنا -->
               </select>
<!-- نهاية تعديلي -->

                <label for="date">التاريخ:</label>
                <input type="date" name="date" required>

                <label for="time">الوقت:</label>
                <input type="time" name="time" required>

                <label for="reason">سبب الزيارة:</label>
                <input type="text" name="reason" required>

                <button type="submit" class="btn">تأكيد الحجز</button>
            </form>
        </div>
    </main>

    <!-- الفوتر -->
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
        </div>
        <p class="footer-bottom">© 2025 جميع الحقوق محفوظة -  عيادة خزامى </p>
    </footer>
      <!-- كود السكربت-->
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    function loadDoctors(specialityId = '') {
      $('#doctor_select').empty().append('<option disabled selected>جاري التحميل...</option>');

      $.ajax({
        url: 'get_doctors.php',
        method: 'GET',
        data: { speciality_id: specialityId },
        dataType: 'json',
        success: function (doctors) {
          $('#doctor_select').empty().append('<option disabled selected>اختر الطبيب</option>');
          $.each(doctors, function (index, doctor) {
            $('#doctor_select').append(
              $('<option>', {
                value: doctor.id,
                text: doctor.name
              })
            );
          });

          if (doctors.length === 0) {
            $('#doctor_select').append('<option disabled>لا يوجد أطباء</option>');
          }
        },
        error: function () {
          $('#doctor_select').empty().append('<option disabled>حدث خطأ في جلب الأطباء</option>');
        }
      });
    }

    // أول ما تفتح الصفحة: حمّل كل الأطباء
    loadDoctors();

    // عند اختيار تخصص: حمّل الدكاترة حسب التخصص
    $('#specialty_select').on('change', function () {
      const specialityId = $(this).val();
      loadDoctors(specialityId);
    });
  });
</script>

 <!--  نهاية كود السكربت-->
</body>

<script>
// عرض الرسائل ثم إخفاؤها تلقائياً
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-toast');
    
    alerts.forEach(alert => {
        // إظهار الرسالة
        setTimeout(() => {
            alert.classList.add('show');
        }, 100);
        
        // إخفاء الرسالة بعد 5 ثواني
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
        
        // إغلاق الرسالة بالنقر على ×
        const closeBtn = document.createElement('span');
        closeBtn.className = 'close-alert';
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', () => {
            alert.classList.remove('show');
            setTimeout(() => {
                alert.remove();
            }, 500);
        });
        alert.querySelector('.alert-content').after(closeBtn);
    });
});
</script>
</html>
