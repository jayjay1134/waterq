<?php
session_start();
require_once __DIR__ . '/../app/core/Database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = Database::connect();
    $stmt = $db->prepare("SELECT * FROM admin_settings WHERE username = ? AND password_plain = ? LIMIT 1");
    $stmt->execute([$_POST['username'] ?? '', $_POST['password'] ?? '']);
    if ($stmt->fetch()) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $_POST['username'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid admin credentials.';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Water Quality Monitoring</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="brand-circle">WQ</div>
        <h1>Water Quality Monitoring</h1>
        <p>Admin Control Panel</p>
        <?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" value="admin" required>
            <label>Password</label>
            <input type="password" name="password" value="admin123" required>
            <button type="submit">Enter Dashboard</button>
        </form>
        <small>Prototype login only. No secure authentication applied.</small>
    </div>
</body>
</html>
