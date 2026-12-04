<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

// Revenue and bookings per service
$byService = $pdo->query("SELECT s.name, COUNT(a.id) AS total_bookings, 
                           COALESCE(SUM(CASE WHEN a.status='completed' THEN s.price ELSE 0 END),0) AS revenue
                           FROM services s
                           LEFT JOIN appointments a ON a.service_id = s.id
                           GROUP BY s.id
                           ORDER BY total_bookings DESC")->fetchAll();

// Bookings per staff member
$byStaff = $pdo->query("SELECT st.name, COUNT(a.id) AS total_bookings,
                         COALESCE(SUM(CASE WHEN a.status='completed' THEN s.price ELSE 0 END),0) AS revenue
                         FROM staff st
                         LEFT JOIN appointments a ON a.staff_id = st.id
                         LEFT JOIN services s ON a.service_id = s.id
                         GROUP BY st.id
                         ORDER BY total_bookings DESC")->fetchAll();

// Monthly booking trend (last 6 months)
$monthly = $pdo->query("SELECT DATE_FORMAT(appointment_date, '%Y-%m') AS month, COUNT(*) AS total
                         FROM appointments
                         WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                         GROUP BY month ORDER BY month")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports - GlowWell Admin</title>
<link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/_admin_nav.php'; ?>

<main class="container">
    <h2>Reports</h2>

    <h3>Bookings & Revenue by Service</h3>
    <table class="data-table">
        <thead><tr><th>Service</th><th>Total Bookings</th><th>Revenue (Completed)</th></tr></thead>
        <tbody>
        <?php foreach ($byService as $r): ?>
            <tr><td><?php echo clean($r['name']); ?></td><td><?php echo $r['total_bookings']; ?></td><td>R<?php echo number_format($r['revenue'],2); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Bookings & Revenue by Staff</h3>
    <table class="data-table">
        <thead><tr><th>Staff</th><th>Total Bookings</th><th>Revenue (Completed)</th></tr></thead>
        <tbody>
        <?php foreach ($byStaff as $r): ?>
            <tr><td><?php echo clean($r['name']); ?></td><td><?php echo $r['total_bookings']; ?></td><td>R<?php echo number_format($r['revenue'],2); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Monthly Booking Trend</h3>
    <table class="data-table">
        <thead><tr><th>Month</th><th>Bookings</th></tr></thead>
        <tbody>
        <?php foreach ($monthly as $m): ?>
            <tr><td><?php echo $m['month']; ?></td><td><?php echo $m['total']; ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>