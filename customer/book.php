<?php
require_once __DIR__ . '/../includes/header.php';
requireCustomerLogin();

$categories = $pdo->query("SELECT * FROM service_categories")->fetchAll();
$services = $pdo->query("SELECT * FROM services")->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = (int)$_POST['service_id'];
    $staffId = (int)$_POST['staff_id'];
    $date = clean($_POST['appointment_date']);
    $time = clean($_POST['appointment_time']);

    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$serviceId]);
    $service = $stmt->fetch();

    if (!$service) {
        $errors[] = "Invalid service selected.";
    } else {
        $startTime = $time;
        $endTime = date('H:i:s', strtotime($time) + $service['duration_minutes'] * 60);

        // Re-check availability server-side to prevent double booking
        $available = getAvailableSlots($pdo, $staffId, $date, $service['duration_minutes']);
        if (!in_array(substr($time, 0, 5), $available)) {
            $errors[] = "That time slot is no longer available. Please choose another.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO appointments (customer_id, staff_id, service_id, appointment_date, start_time, end_time, status) 
                                    VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$_SESSION['customer_id'], $staffId, $serviceId, $date, $startTime, $endTime]);
            $success = true;
        }
    }
}
?>

<section class="form-section">
    <h2>Book an Appointment</h2>

    <?php if ($success): ?>
        <p class="success">Booking submitted! Check "My Bookings" for status.</p>
    <?php endif; ?>
    <?php foreach ($errors as $e): ?>
        <p class="error"><?php echo $e; ?></p>
    <?php endforeach; ?>

    <form method="POST" action="" id="bookingForm">
        <label>Service Category</label>
        <select id="categorySelect" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo clean($c['name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Service</label>
        <select name="service_id" id="serviceSelect" required>
            <option value="">-- Select Service --</option>
        </select>

        <label>Staff Member</label>
        <select name="staff_id" id="staffSelect" required>
            <option value="">-- Select Staff --</option>
        </select>

        <label>Date</label>
        <input type="date" name="appointment_date" id="dateInput" min="<?php echo date('Y-m-d'); ?>" required>

        <label>Available Time Slots</label>
        <select name="appointment_time" id="timeSelect" required>
            <option value="">-- Select date, staff & service first --</option>
        </select>

        <button type="submit" class="btn">Confirm Booking</button>
    </form>
</section>

<script>
const allServices = <?php echo json_encode($services); ?>;

const categorySelect = document.getElementById('categorySelect');
const serviceSelect = document.getElementById('serviceSelect');
const staffSelect = document.getElementById('staffSelect');
const dateInput = document.getElementById('dateInput');
const timeSelect = document.getElementById('timeSelect');

categorySelect.addEventListener('change', () => {
    const catId = categorySelect.value;
    serviceSelect.innerHTML = '<option value="">-- Select Service --</option>';
    staffSelect.innerHTML = '<option value="">-- Select Staff --</option>';
    timeSelect.innerHTML = '<option value="">-- Select date, staff & service first --</option>';

    allServices.filter(s => s.category_id == catId).forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = `${s.name} (R${s.price} / ${s.duration_minutes} min)`;
        serviceSelect.appendChild(opt);
    });
});

serviceSelect.addEventListener('change', () => {
    if (!serviceSelect.value) return;
    fetch(`get_availability.php?action=staff_for_service&service_id=${serviceSelect.value}`)
        .then(res => res.json())
        .then(staff => {
            staffSelect.innerHTML = '<option value="">-- Select Staff --</option>';
            staff.forEach(st => {
                const opt = document.createElement('option');
                opt.value = st.id;
                opt.textContent = st.name;
                staffSelect.appendChild(opt);
            });
        });
});

function loadAvailability() {
    if (!staffSelect.value || !dateInput.value || !serviceSelect.value) return;
    timeSelect.innerHTML = '<option value="">Loading...</option>';
    fetch(`get_availability.php?action=slots&staff_id=${staffSelect.value}&date=${dateInput.value}&service_id=${serviceSelect.value}`)
        .then(res => res.json())
        .then(slots => {
            timeSelect.innerHTML = '';
            if (slots.length === 0) {
                timeSelect.innerHTML = '<option value="">No slots available</option>';
                return;
            }
            slots.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t;
                opt.textContent = t;
                timeSelect.appendChild(opt);
            });
        });
}

staffSelect.addEventListener('change', loadAvailability);
dateInput.addEventListener('change', loadAvailability);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>