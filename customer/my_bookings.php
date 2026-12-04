<?php
require_once __DIR__ . '/../includes/header.php';
requireCustomerLogin();

$stmt = $pdo->prepare("SELECT a.*, s.name AS service_name, st.name AS staff_name
                        FROM appointments a
                        JOIN services s ON a.service_id = s.id
                        JOIN staff st ON a.staff_id = st.id
                        WHERE a.customer_id = ?
                        ORDER BY a.appointment_date DESC, a.start_time DESC");
$stmt->execute([$_SESSION['customer_id']]);
$bookings = $stmt->fetchAll();

// Allow cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancelId = (int)$_POST['cancel_id'];
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND customer_id = ?");
    $stmt->execute([$cancelId, $_SESSION['customer_id']]);
    header('Location: my_bookings.php');
    exit;
}
?>

<section class="form-section">
    <h2>My Bookings</h2>
    <table class="data-table">
        <thead>
            <tr><th>Service</th><th>Staff</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?php echo clean($b['service_name']); ?></td>
                <td><?php echo clean($b['staff_name']); ?></td>
                <td><?php echo $b['appointment_date']; ?></td>
                <td><?php echo substr($b['start_time'],0,5); ?></td>
                <td><span class="status status-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
                <td>
                    <?php if (in_array($b['status'], ['pending','confirmed'])): ?>
                        <form method="POST" onsubmit="return confirm('Cancel this booking?');">
                            <input type="hidden" name="cancel_id" value="<?php echo $b['id']; ?>">
                            <button type="submit" class="btn-small">Cancel</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>