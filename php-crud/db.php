<?php
// db.php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // change if you set a password
$db   = 'mern_crud_php';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('DB Connection error: ' . mysqli_connect_error());
}
