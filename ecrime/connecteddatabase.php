<?php
$host = "localhost";
$user = "root";
$pass = "root";          // if your MySQL has password, put it here
$db   = "crime_db";

$connection = mysqli_connect($host, $user, $pass, $db);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
