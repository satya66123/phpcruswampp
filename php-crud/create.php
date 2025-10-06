<?php
// create.php
require 'db.php';

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($name === '' || $email === '') {
    header('Location: index.php?error=' . urlencode('Name and email required'));
    exit;
}

// escape input
$name_esc = mysqli_real_escape_string($conn, $name);
$email_esc = mysqli_real_escape_string($conn, $email);

// check duplicate
$chk = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email_esc' LIMIT 1");
if ($chk && mysqli_num_rows($chk) > 0) {
    header('Location: index.php?error=' . urlencode('Email already exists!'));
    exit;
}

// insert
$sql = "INSERT INTO users (name, email) VALUES ('$name_esc', '$email_esc')";
if (mysqli_query($conn, $sql)) {
    header('Location: index.php?msg=' . urlencode('Added successfully'));
} else {
    header('Location: index.php?error=' . urlencode('DB Error: ' . mysqli_error($conn)));
}
exit;
