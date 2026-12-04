<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$totalBookings = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$todayBookings = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()");
$todayBookings->execute();
$todayCount = $todayBookings->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(s.price),0) FROM appointments a JOIN services s ON a.service_id=s.id WHERE a.status='completed'")->fetchColumn();

$upcoming = $pdo->query("SELECT a.*, c.name AS customer_name, s.name AS service_name, st.name AS staff_name
                          FROM appointments a
                          JOIN customers c ON a.customer_id = c.id
                          JOIN services s ON a.service_id = s.id
                          JOIN staff st ON a.staff_id = st.id
                          WHERE a.appointment_date >= CURDATE() AND a.status != 'cancelled'
                          ORDER BY a.appointment_date, a.start_time LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - GlowWell</title>
<link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/_admin_nav.php'; ?>

<main class="container">
    <h2>Dashboard</h2>
    <div class="stats-grid">
        <div class="stat-card"><h3><?php echo $totalBookings; ?></h3><p>Total Bookings</p></div>
        <div class="stat-card"><h3><?php echo $todayCount; ?></h3><p>Today's Bookings</p></div>
        <div class="stat-card"><h3><?php echo $pendingCount; ?></h3><p>Pending Approval</p></div>
        <div class="stat-card"><h3>R<?php echo number_format($totalRevenue,2); ?></h3><p>Revenue (Completed)</p></div>
    </div>

    <h3>Upcoming Appointments</h3>
    <table class="data-table">
        <thead><tr><th>Customer</th><th>Service</th><th>Staff</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($upcoming as $u): ?>
            <tr>
                <td><?php echo clean($u['customer_name']); ?></td>
                <td><?php echo clean($u['service_name']); ?></td>
                <td><?php echo clean($u['staff_name']); ?></td>
                <td><?php echo $u['appointment_date']; ?></td>
                <td><?php echo substr($u['start_time'],0,5); ?></td>
                <td><span class="status status-<?php echo $u['status']; ?>"><?php echo ucfirst($u['status']); ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>