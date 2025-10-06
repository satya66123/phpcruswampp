<?php
// update.php
require 'db.php';

$id    = (int)($_POST['id'] ?? 0);
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($id <= 0 || $name === '' || $email === '') {
    header('Location: index.php?error=' . urlencode('Invalid input'));
    exit;
}

$name_esc = mysqli_real_escape_string($conn, $name);
$email_esc = mysqli_real_escape_string($conn, $email);

// check duplicate excluding current id
$chk = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email_esc' AND id != $id LIMIT 1");
if ($chk && mysqli_num_rows($chk) > 0) {
    header("Location: index.php?error=" . urlencode('Email already exists!'));
    exit;
}

$sql = "UPDATE users SET name = '$name_esc', email = '$email_esc' WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header('Location: index.php?msg=' . urlencode('Updated successfully'));
} else {
    header('Location: index.php?error=' . urlencode('DB Error: ' . mysqli_error($conn)));
}
exit;
