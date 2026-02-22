<?php
include 'db_connection.php';

// جلب التخصصات من قاعدة البيانات
$sql = "SELECT id, speciality FROM speciality";
$result = $conn->query($sql);

$specialties = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $specialties[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التسجيل - عيادة الخزامى</title>
    <link rel="stylesheet" href="HeaderandFooter.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="register-page">
    <!-- الهيدر -->
    <header>
        <div class="header-container">
            <nav>
                <ul class="nav-links">
                    <li><a href="index.html">الرئيسية</a></li>
                  
                </ul>
            </nav>
            <div class="logo">
                <a href="#">
                    <img src="images/logoclinic_no_background.png" alt="شعار خزامى كلينك">
                </a>
            </div>
        </div>
    </header>
    

    <?php if (isset($_GET['error']) && $_GET['error'] === 'email_exists'): ?>
    <div style="
        background-color: #ffe5e5;
        color: #cc0000;
        border: 1px solid #cc0000;
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
        font-family: 'Tahoma', sans-serif;
    ">
        ❌ البريد الإلكتروني مستخدم مسبقًا، الرجاء استخدام بريد آخر.
    </div>
<?php endif; ?>


    
    <!-- نموذج التسجيل -->
    <div class="container">
        <h1>التسجيل</h1>
        <div class="role-selection">
            <input type="radio" id="patient" name="role" value="patient" onclick="switchForm('patient')" checked>
            <label for="patient">مراجع</label>
            <input type="radio" id="doctor" name="role" value="doctor" onclick="switchForm('doctor')">
            <label for="doctor">طبيب</label>
        </div>

        <!-- نموذج تسجيل المريض -->
        <form id="patient-form" action="signup.php" method="post">
            <input type="hidden" name="role" value="patient">
        
            <div class="form-group">
                <label for="first-name">الاسم الأول:</label>
                <input type="text" id="first-name" name="firstName" required>
            </div>
            <div class="form-group">
                <label for="last-name">اسم العائلة:</label>
                <input type="text" id="last-name" name="lastName" required>
            </div>
            <div class="form-group">
                <label for="id">رقم الهوية:</label>
                <input type="text" id="id" name="id" required> <!-- هذا مو ضروري لأن الجدول عندك auto_increment -->
            </div>
            <div class="form-group">
                <label for="gender">الجنس:</label>
                <select id="gender" name="gender" required>
                    <option value="Male">ذكر</option>
                    <option value="Female">أنثى</option>
                </select>
            </div>
            <div class="form-group">
                <label for="dob">تاريخ الميلاد:</label>
                <input type="date" id="dob" name="dob" required>
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="submit-btn">التسجيل كمراجع</button>
        </form>
        

        <!-- نموذج تسجيل الطبيب -->
        <form id="doctor-form" action="signup.php" method="post" enctype="multipart/form-data" style="display: none;">
            <input type="hidden" name="role" value="doctor">
        
            <div class="form-group">
                <label>الاسم الأول:</label>
                <input type="text" name="firstName" required>
            </div>
        
            <div class="form-group">
                <label>اسم العائلة:</label>
                <input type="text" name="lastName" required>
            </div>
        
            <div class="form-group">
                <label>الصورة الشخصية:</label>
                <input type="file" name="photo" accept="uploads/*" required>
            </div>
        
            <div class="form-group">
            <label for="specialityID">التخصص:</label>
<select name="specialityID" required>
    <option value="">اختر التخصص</option>
    <?php foreach ($specialties as $specialty): ?>
        <option value="<?= $specialty['id'] ?>"><?= $specialty['speciality'] ?></option>
    <?php endforeach; ?>
</select>


            </div>
        
            <div class="form-group">
                <label>البريد الإلكتروني:</label>
                <input type="email" name="email" required>
            </div>
        
            <div class="form-group">
                <label>كلمة المرور:</label>
                <input type="password" name="password" required>
            </div>
        
            <button type="submit">التسجيل كطبيب</button>
        </form>
        
        
    </div>

     <!-- الفوتر-->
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

    <script>
        function switchForm(role) {
            document.getElementById('patient-form').style.display = 'none';
            document.getElementById('doctor-form').style.display = 'none';

            if (role === 'patient') {
                document.getElementById('patient-form').style.display = 'block';
            } else {
                document.getElementById('doctor-form').style.display = 'block';
            }
        }

        window.onload = function () {
            switchForm('patient');
        };
    </script>
</body>
</html>
