<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "doctor") {
    header("Location: index.html");
    exit;
}

include 'db_connection.php';
$doctor_id = $_SESSION["user_id"];

// Fetch doctor's details
$doctorQuery = $conn->prepare("SELECT firstName, lastName, Speciality.speciality, emailAddress, uniqueFileName FROM Doctor JOIN Speciality ON Doctor.SpecialityID = Speciality.id WHERE Doctor.id = ?");
$doctorQuery->bind_param("i", $doctor_id);
$doctorQuery->execute();
$doctorResult = $doctorQuery->get_result();
$doctorDetails = $doctorResult->fetch_assoc();

// Fetch upcoming appointments
$appointmentsQuery = $conn->prepare("
    SELECT Appointment.id, Appointment.date, Appointment.time, 
           CONCAT(Patient.firstName, ' ', Patient.lastName) AS patientName,
           TIMESTAMPDIFF(YEAR, Patient.DoB, CURDATE()) AS age,
           CASE WHEN Patient.gender = 'Male' THEN 'ذكر' ELSE 'أنثى' END AS gender,
           Appointment.reason, Appointment.status 
    FROM Appointment 
    JOIN Patient ON Appointment.PatientID = Patient.id 
    WHERE Appointment.DoctorID = ? 
    AND Appointment.status IN ('Pending', 'Confirmed') 
    ORDER BY Appointment.date ASC, Appointment.time ASC
");
$appointmentsQuery->bind_param("i", $doctor_id);
$appointmentsQuery->execute();
$appointmentsResult = $appointmentsQuery->get_result();

// Fetch patients and medications
$patientsQuery = $conn->prepare("SELECT DISTINCT CONCAT(Patient.firstName, ' ', Patient.lastName) AS patientName, TIMESTAMPDIFF(YEAR, Patient.DoB, CURDATE()) AS age, Patient.gender, GROUP_CONCAT(Medication.MedicationName ORDER BY Medication.MedicationName ASC) AS medications FROM Appointment JOIN Patient ON Appointment.PatientID = Patient.id JOIN Prescription ON Prescription.AppointmentID = Appointment.id JOIN Medication ON Prescription.MedicationID = Medication.id WHERE Appointment.DoctorID = ? AND Appointment.status = 'Done' GROUP BY Patient.id ORDER BY patientName ASC");
$patientsQuery->bind_param("i", $doctor_id);
$patientsQuery->execute();
$patientsResult = $patientsQuery->get_result();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة الطبيب</title>
    <link rel="stylesheet" href="HeaderandFooter.css">
    <link rel="stylesheet" href="Doctor.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  <!-- Include jQuery -->
</head>
<body>
    <header>
        <div class="header-container">
            <nav>
                <ul class="nav-links">
                    <li><a href="doctor_homepage.php">الرئيسية</a></li>
                    <li><a href="index.html">تسجيل الخروج</a></li>
                </ul>
            </nav>
            <div class="logo">
                <a href="#">
                    <img src="logoclinic_no_background.png" alt="شعار خزامى كلينك">
                </a>
            </div>
        </div>
    </header>
    <main>
        <section class="section-info"> 
            <div class="doctor-details">
            <img src="uploads/<?php echo htmlspecialchars($doctorDetails['uniqueFileName']); ?>" alt="صورة الطبيب">
            <p>مرحبا</p>
            <p>الاسم:  <?php echo htmlspecialchars($doctorDetails['firstName'] . ' ' . $doctorDetails['lastName']); ?></p>
                <p>التخصص: <?php echo htmlspecialchars($doctorDetails['speciality']); ?></p>
                <p>البريد الإلكتروني: <?php echo htmlspecialchars($doctorDetails['emailAddress']); ?></p>
            </div>
        </section>

        <section class="appointments">
            <h2>المواعيد القادمة</h2>
            <table>
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>الوقت</th>
                        <th>اسم المريض</th>
                        <th>العمر</th>
                        <th>الجنس</th>
                        <th>سبب الزيارة</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($appointment = $appointmentsResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['patientName']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['age']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['gender']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                        <td id="status-<?php echo $appointment['id']; ?>">
                            <?php
                            if ($appointment['status'] == 'Pending') {
                                echo 'معلق';
                            } elseif ($appointment['status'] == 'Confirmed') {
                                echo 'مؤكد';
                            }
                            ?>
                            <?php if ($appointment['status'] == 'Pending'): ?>
                                <button class="confirm-button" data-appointment-id="<?php echo $appointment['id']; ?>">تأكيد</button>
                            <?php else: ?>
                                <!-- After confirmation, show the prescription link -->
                                <a href="Prescribe_Medication.php?appointment_id=<?php echo $appointment['id']; ?>" class="prescribe-link">الوصفه</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <section class="patients">
            <h2>قائمة المرضى</h2>
            <table>
                <thead>
                    <tr>
                        <th>اسم المريض</th>
                        <th>العمر</th>
                        <th>الجنس</th>
                        <th>الأدوية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($patient = $patientsResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($patient['patientName']); ?></td>
                        <td><?php echo htmlspecialchars($patient['age']); ?></td>
                        <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                        <td><?php echo htmlspecialchars($patient['medications']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <div class="row">
            <div class="col">
                <img src="logoclinic_no_background.png" alt="شعار خزامى كلينك" class="logoFooter">
                <h3>عيادة خزامى</h3>
                <p>عيادة خزامى، وجهتك المثالية للعناية بصحة الشعر والبشرة وتقديم أحدث تقنيات الحقن التجميلية لتحقيق مظهر مشرق وجميل بثقة</p>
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
                    <li><a href="Doctor.html">الرئيسية</a></li>
                    <li><a href="#">عن العيادة</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="col">
                <h3>تابعنا</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-snapchat"></i></a>
                </div>
            </div>
            <p class="footer-bottom">© 2025 جميع الحقوق محفوظة - عيادة خزامى</p>
        </div>
    </footer>

    <script>
    $(document).ready(function() {
        $(".confirm-button").click(function() {
            var appointmentId = $(this).data("appointment-id");

            $.ajax({
                type: "POST",
                url: "confirm_appointment.php",
                data: { appointment_id: appointmentId },
                success: function(response) {
                    if (response == "true") {
                        // If successful, update the status in the same row
                        $("#status-" + appointmentId).text("مؤكد");
                        $("button[data-appointment-id='" + appointmentId + "']").hide();  // Hide the button after confirmation
                        
                        // Show the prescription link for the confirmed appointment
                        $("#status-" + appointmentId).append('<a href="Prescribe_Medication.php?appointment_id=' + appointmentId + '" class="prescribe-link">الوصفه</a>');
                    } else {
                        alert("حدث خطأ في تأكيد الموعد.");
                    }
                }
            });
        });
    });
    </script>
</body>
</html>
