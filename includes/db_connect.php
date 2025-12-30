<?php
$servername = "localhost";
$username = "bargain1_bar";
$password = "ritesh1907";
$dbname = "bargain1_bar";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>