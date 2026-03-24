<?php
// Өгөгдлийн сантай холболт
$host = "localhost";
$user = "root";
$password = "mysql";
$database = "lab9_db";


$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Холболт амжилтгүй боллоо: " . mysqli_connect_error());
}
?>