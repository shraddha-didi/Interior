<?php
$servername = "localhost";
$username = "root";
$password = ""; // Your DB password
$database = "interior_management";
//$port = 3306;
// Create connection
$conn = new mysqli("localhost", "root", "", "interior_management", 3306);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "<pre>";
// print_r($_POST);
// echo "</pre>";


// Get data from form
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';

// Simple validation
if (empty($fullname) || empty($email) || empty($phone) || empty($password)) {
    die("Please fill in all fields.");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert data into DB
$sql = "INSERT INTO interior_register (fullname, email, phone, password) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $fullname, $email, $phone, $hashedPassword);

if ($stmt->execute()) {
    // echo "User data stored successfully!";
    include "about.php";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
