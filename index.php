<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="hero">
    <h1>Welcome to GlowWell Beauty Clinic</h1>
    <p>Book facials, massages, hair treatments and wellness services online.</p>
    <a href="customer/book.php" class="btn">Book an Appointment</a>
</section>

<?php
$stmt = $pdo->query("SELECT * FROM services ORDER BY category_id");
$services = $stmt->fetchAll();
$grouped = [];
foreach ($services as $s) {
    $grouped[$s['category_id']][] = $s;
}
$catStmt = $pdo->query("SELECT * FROM service_categories");
$categories = $catStmt->fetchAll();
?>

<section class="services">
    <h2>Our Services</h2>
    <?php foreach ($categories as $cat): ?>
        <h3><?php echo clean($cat['name']); ?></h3>
        <div class="service-grid">
            <?php foreach ($grouped[$cat['id']] ?? [] as $s): ?>
                <div class="service-card">
                    <h4><?php echo clean($s['name']); ?></h4>
                    <p><?php echo clean($s['description']); ?></p>
                    <p><strong>R<?php echo number_format($s['price'], 2); ?></strong> · <?php echo $s['duration_minutes']; ?> min</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>