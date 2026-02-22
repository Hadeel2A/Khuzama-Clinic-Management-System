<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - عيادة خزامى</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="HeaderandFooter.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .error-message {
            color: red;
            margin: 10px 0;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body class="login-page">
    <header>
        <div class="header-container">
            <nav>
                <ul class="nav-links">
                    <li><a href="index.html">الرئيسية</a></li>
                </ul>
            </nav>
            <div class="logo">
                <a href="#">
                    <img src="images/logoclinic_no_background.png" alt="شعار عيادة خزامى">
                </a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="welcome-text">
            <h1>مرحبا بك في عيادة الخزامى</h1>
            <p>يرجى تسجيل الدخول للمتابعة.</p>
        </div>

        <form action="login.php" method="post" id="loginForm">
            <div class="form-group">
                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="role-selection">
                <div>
                    <input type="radio" id="patient" name="role" value="patient" required>
                    <label for="patient">مراجع</label>
                </div>
                <div>
                    <input type="radio" id="doctor" name="role" value="doctor" required>
                    <label for="doctor">طبيب</label>
                </div>
            </div>

            <button type="submit" class="submit-btn">تسجيل الدخول</button>
        </form>

        <?php
        if (isset($_GET['error'])) {
            if ($_GET['error'] === "wrong_password") {
                echo "<p class='error-message'>❌ كلمة المرور غير صحيحة.</p>";
            } elseif ($_GET['error'] === "not_found") {
                echo "<p class='error-message'>❌ لم يتم العثور على الحساب.</p>";
            }
        }
        ?>
    </div>

    <footer class="footer"> 
        <div class="row">
            <div class="col">
                <img src="images/logoclinic_no_background.png" alt="شعار عيادة خزامى" class="logoFooter">
                <h3>عيادة خزامى</h3>
                <p>عيادة خزامى، وجهتك المثالية للعناية بصحة الشعر والبشرة وتقديم أحدث تقنيات الحقن التجميلية لتحقيق مظهر مشرق وجميل بثقة.</p>
            </div>
            <div class="col">
                <h3>أقسام العيادة</h3>
                <p>حقن تجميلية</p>
                <p>عناية بالشعر</p>
                <p>عناية بالبشرة</p>
            </div>
            <div class="col">
                <h3>روابط مهمة</h3>
                <ul>
                    <li><a href="#">الرئيسية</a></li>
                    <li><a href="#">عن العيادة</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="col">  
                <h3>تابعنا</h3> 
                <div class="social-icons"> 
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-snapchat"></i></a>
                </div>
            </div>
        </div>
        <p class="footer-bottom">© 2025 جميع الحقوق محفوظة - عيادة خزامى</p>
    </footer>
</body>
</html>
