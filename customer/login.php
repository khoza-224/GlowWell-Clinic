<?php require_once __DIR__ . '/../includes/header.php'; ?>

<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();

    if ($customer && password_verify($password, $customer['password_hash'])) {
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['customer_name'] = $customer['name'];
        header('Location: book.php');
        exit;
    } else {
        $errors[] = "Invalid email or password.";
    }
}
?>

<section class="form-section">
    <h2>Customer Login</h2>
    <?php if (isset($_GET['registered'])): ?>
        <p class="success">Registration successful! Please log in.</p>
    <?php endif; ?>
    <?php foreach ($errors as $e): ?>
        <p class="error"><?php echo $e; ?></p>
    <?php endforeach; ?>
    <form method="POST" action="">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn">Login</button>
    </form>
    <p>No account? <a href="register.php">Register here</a></p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>