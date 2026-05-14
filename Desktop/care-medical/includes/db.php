<?php
$conn = new mysqli("localhost", "root", "", "care_medical");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>