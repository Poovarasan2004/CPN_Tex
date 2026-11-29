<?php
// Run once in your browser, create your admin, then DELETE this file.
require_once __DIR__ . '/config.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($count > 0) exit('An admin already exists. Delete setup_admin.php now.');
$created = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($username) < 4 || strlen($password) < 10) $error = 'Username must be at least 4 characters and password at least 10 characters.';
    else {
        $stmt = $pdo->prepare('INSERT INTO admins (username,password_hash) VALUES (?,?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
        $created = true;
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-5"><div class="card p-4 mx-auto" style="max-width:450px"><h3>Create first admin</h3><?php if($created): ?><div class="alert alert-success">Admin created. DELETE setup_admin.php now, then login at admin/login.php.</div><?php else: ?><?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="post"><input class="form-control mb-3" name="username" placeholder="Admin username" required><input class="form-control mb-3" type="password" name="password" placeholder="Password (10+ characters)" required><button class="btn btn-success w-100">Create Admin</button></form><?php endif; ?></div></body></html>
