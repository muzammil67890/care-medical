<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (role,email,password) VALUES ('patient','$email','$password')");
    $user_id = $conn->insert_id;

    $conn->query("INSERT INTO patients (user_id,name,address,phone)
                  VALUES ($user_id,'$name','$address','$phone')");

    echo "Registered Successfully!";
}
?>

<form method="POST">
    Name: <input name="name" required><br>
    Address: <input name="address" required><br>
    Phone: <input name="phone" required><br>
    Email: <input name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button>Register</button>
</form>