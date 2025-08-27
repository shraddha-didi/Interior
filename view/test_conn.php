<?php
$conn = new mysqli("localhost", "root", "Banno0@deviji");

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected successfully!";
}
?>
