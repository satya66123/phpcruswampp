<?php
// index.php
require 'db.php';

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    if ($res) $edit = mysqli_fetch_assoc($res);
}

// fetch all users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Simple PHP (mysqli) CRUD</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #f2f2f2; }
    form input { padding: 6px; margin-right: 8px; }
    .btn { padding: 6px 10px; border: none; cursor: pointer; border-radius: 4px; text-decoration:none; color:white; }
    .btn-edit { background: #4CAF50; }
    .btn-delete { background: #f44336; }
    .msg { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Simple PHP CRUD (mysqli)</h2>

  <?php if ($msg): ?>
    <p class="msg"><?= htmlspecialchars($msg) ?></p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <h3><?= $edit ? "Edit User" : "Add User" ?></h3>
  <form method="post" action="<?= $edit ? 'update.php' : 'create.php' ?>">
    <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : '' ?>">
    <input required name="name" placeholder="Name" value="<?= $edit ? htmlspecialchars($edit['name']) : '' ?>">
    <input required name="email" type="email" placeholder="Email" value="<?= $edit ? htmlspecialchars($edit['email']) : '' ?>">
    <button class="btn" style="background:#007bff" type="submit"><?= $edit ? 'Update' : 'Add' ?></button>
    <?php if ($edit): ?>
      <a href="index.php" style="margin-left:8px;">Cancel</a>
    <?php endif; ?>
  </form>

  <h3>Users</h3>
  <table>
    <thead>
      <tr><th>No</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (!$result || mysqli_num_rows($result) === 0): ?>
        <tr><td colspan="4" style="text-align:center;">No records found</td></tr>
      <?php else: $i = 1; ?>
        <?php while ($u = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <a class="btn btn-edit" href="?edit=<?= (int)$u['id'] ?>">Edit</a>
              <form style="display:inline" method="post" action="delete.php" onsubmit="return confirm('Delete this user?');">
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button class="btn btn-delete" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
