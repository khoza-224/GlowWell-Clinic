<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'staff_for_service') {
    $serviceId = (int)$_GET['service_id'];
    $stmt = $pdo->prepare("SELECT s.id, s.name FROM staff s
                            JOIN staff_services ss ON s.id = ss.staff_id
                            WHERE ss.service_id = ?");
    $stmt->execute([$serviceId]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($action === 'slots') {
    $staffId = (int)$_GET['staff_id'];
    $date = $_GET['date'];
    $serviceId = (int)$_GET['service_id'];

    $stmt = $pdo->prepare("SELECT duration_minutes FROM services WHERE id = ?");
    $stmt->execute([$serviceId]);
    $service = $stmt->fetch();

    if (!$service) {
        echo json_encode([]);
        exit;
    }

    $slots = getAvailableSlots($pdo, $staffId, $date, $service['duration_minutes']);
    echo json_encode($slots);
    exit;
}

echo json_encode([]);