<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $specialty = clean($_POST['specialty']);

    if (empty($name) || empty($email)) {
        $errors[] = "Name and email are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO staff (name, email, phone, specialty) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $specialty]);
        header('Location: staff.php');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM staff WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: staff.php');
    exit;
}

$staffList = $pdo->query("SELECT * FROM staff ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff - GlowWell Admin</title>
<link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/_admin_nav.php'; ?>

<main class="container">
    <h2>Manage Staff</h2>

    <?php foreach ($errors as $e): ?><p class="error"><?php echo $e; ?></p><?php endforeach; ?>

    <form method="POST" class="inline-form">
        <input type="hidden" name="add_staff" value="1">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="specialty" placeholder="Specialty">
        <button type="submit" class="btn">Add Staff</button>
    </form>

    <table class="data-table">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Specialty</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($staffList as $s): ?>
            <tr>
                <td><?php echo clean($s['name']); ?></td>
                <td><?php echo clean($s['email']); ?></td>
                <td><?php echo clean($s['phone']); ?></td>
                <td><?php echo clean($s['specialty']); ?></td>
                <td><a href="staff.php?delete=<?php echo $s['id']; ?>" onclick="return confirm('Delete this staff member?');">Delete</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>