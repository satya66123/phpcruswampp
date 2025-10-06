<?php
// delete.php
require 'db.php';

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid ID'));
    exit;
}

$sql = "DELETE FROM users WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header('Location: index.php?msg=' . urlencode('Deleted successfully'));
} else {
    header('Location: index.php?error=' . urlencode('DB Error: ' . mysqli_error($conn)));
}
exit;
