<?php
$conn = new mysqli("localhost", "root", "Banno0@deviji");
$result = $conn->query("SHOW DATABASES");

echo "<h3>Databases:</h3>";
while ($row = $result->fetch_assoc()) {
    echo $row['Database'] . "<br>";
}
$conn->close();
?>
