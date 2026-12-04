<?php
require_once __DIR__ . '/../includes/functions.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $errors[] = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login - GlowWell</title>
    <link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<div class="form-section" style="max-width:400px;margin:80px auto;">
    <h2>Admin Login</h2>
    <?php foreach ($errors as $e): ?><p class="error"><?php echo $e; ?></p><?php endforeach; ?>
    <form method="POST" action="">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn">Login</button>
    </form>
    <p style="font-size:0.85em;color:#888;">Default: admin@glowwell.com / admin123</p>
</div>
</body>
</html>