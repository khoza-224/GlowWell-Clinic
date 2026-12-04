<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['booking_id'];
    $status = clean($_POST['status']);
    $allowed = ['pending','confirmed','completed','cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
    header('Location: bookings.php');
    exit;
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT a.*, c.name AS customer_name, c.phone, s.name AS service_name, st.name AS staff_name
        FROM appointments a
        JOIN customers c ON a.customer_id = c.id
        JOIN services s ON a.service_id = s.id
        JOIN staff st ON a.staff_id = st.id";
$params = [];
if ($filter) {
    $sql .= " WHERE a.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY a.appointment_date DESC, a.start_time DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bookings - GlowWell Admin</title>
<link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/_admin_nav.php'; ?>

<main class="container">
    <h2>All Bookings</h2>
    <div class="filter-bar">
        <a href="bookings.php">All</a> |
        <a href="bookings.php?status=pending">Pending</a> |
        <a href="bookings.php?status=confirmed">Confirmed</a> |
        <a href="bookings.php?status=completed">Completed</a> |
        <a href="bookings.php?status=cancelled">Cancelled</a>
    </div>

    <table class="data-table">
        <thead><tr><th>Customer</th><th>Phone</th><th>Service</th><th>Staff</th><th>Date</th><th>Time</th><th>Status</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?php echo clean($b['customer_name']); ?></td>
                <td><?php echo clean($b['phone']); ?></td>
                <td><?php echo clean($b['service_name']); ?></td>
                <td><?php echo clean($b['staff_name']); ?></td>
                <td><?php echo $b['appointment_date']; ?></td>
                <td><?php echo substr($b['start_time'],0,5); ?></td>
                <td><span class="status status-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
                <td>
                    <form method="POST" style="display:flex;gap:4px;">
                        <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                        <select name="status">
                            <?php foreach (['pending','confirmed','completed','cancelled'] as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo $st===$b['status']?'selected':''; ?>><?php echo ucfirst($st); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-small">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>