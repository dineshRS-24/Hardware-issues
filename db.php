<?php
$conn = new mysqli("localhost", "root", "", "hw");
if($conn->connect_error) die("DB Failed: " . $conn->connect_error);
?>
