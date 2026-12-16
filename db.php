
<?php

$conn = new mysqli("localhost", "root", "", "wedding_hall_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

?>
