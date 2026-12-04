<?php
session_start();
require_once __DIR__ . '/config/db.php';

// ---------- Auth helpers ----------
function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireCustomerLogin() {
    if (!isCustomerLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// ---------- Sanitization ----------
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// ---------- Availability logic ----------
// Returns array of available time slots for a staff member on a given date/service
function getAvailableSlots(PDO $pdo, $staffId, $date, $durationMinutes) {
    $dayOfWeek = date('w', strtotime($date));

    // Get staff working hours for that day
    $stmt = $pdo->prepare("SELECT start_time, end_time FROM staff_schedule WHERE staff_id = ? AND day_of_week = ?");
    $stmt->execute([$staffId, $dayOfWeek]);
    $schedule = $stmt->fetch();

    if (!$schedule) {
        return []; // staff doesn't work that day
    }

    // Get existing bookings for that staff on that date
    $stmt = $pdo->prepare("SELECT start_time, end_time FROM appointments 
                            WHERE staff_id = ? AND appointment_date = ? AND status != 'cancelled'");
    $stmt->execute([$staffId, $date]);
    $booked = $stmt->fetchAll();

    $slots = [];
    $slotStart = strtotime($date . ' ' . $schedule['start_time']);
    $dayEnd = strtotime($date . ' ' . $schedule['end_time']);
    $interval = 15 * 60; // check every 15 minutes

    while ($slotStart + ($durationMinutes * 60) <= $dayEnd) {
        $slotEnd = $slotStart + ($durationMinutes * 60);
        $conflict = false;

        foreach ($booked as $b) {
            $bStart = strtotime($date . ' ' . $b['start_time']);
            $bEnd = strtotime($date . ' ' . $b['end_time']);
            if ($slotStart < $bEnd && $slotEnd > $bStart) {
                $conflict = true;
                break;
            }
        }

        // Don't show past slots for today
        if (!$conflict && $slotStart > time()) {
            $slots[] = date('H:i', $slotStart);
        }

        $slotStart += $interval;
    }

    return $slots;
}