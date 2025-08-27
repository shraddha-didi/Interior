<?php
session_start();

$conn = new mysqli("localhost", "root", "", "interior_management", 3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT fullname, password FROM interior_register WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($fullname, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['fullname'] = $fullname;
            header("Location: welcome.php");
            exit();
        } else {
            // Incorrect password
            header("Location: login.php?error=incorrect_password");
            exit();
        }
    } else {
        // No such email
        header("Location: login.php?error=user_not_found");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
