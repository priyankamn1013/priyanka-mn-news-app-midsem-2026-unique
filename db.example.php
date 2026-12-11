
<?php

$conn = new mysqli(
    "localhost",
    "root",
    "YOUR_DATABASE_PASSWORD",
    "newswatch"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
