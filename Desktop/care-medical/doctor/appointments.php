<?php
include '../includes/db.php';
include '../includes/auth.php';
checkLogin('doctor');

$doctor_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM appointments WHERE doctor_id = $doctor_id");

while($row = $result->fetch_assoc()) {
    echo $row['date'] . " - " . $row['time'] . " - " . $row['status'] . "<br>";
}