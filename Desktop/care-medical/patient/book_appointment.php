<?php
include '../includes/db.php';
include '../includes/auth.php';
checkLogin('patient');

if ($_POST) {
    $patient_id = $_SESSION['user_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO appointments 
        (patient_id, doctor_id, date, time, status)
        VALUES (?, ?, ?, ?, 'Pending')");

    $stmt->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
    $stmt->execute();

    echo "Appointment booked!";
}
?>

<form method="POST">
    Doctor ID: <input name="doctor_id" required><br>
    Date: <input type="date" name="date" required><br>
    Time: <input type="time" name="time" required><br>
    <button>Book</button>
</form>