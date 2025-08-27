<?php
$conn = new mysqli("localhost", "AnShra", "Shraddhanjali", "Anshra");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Connected with new user!";
?>