<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GlowWell Beauty Clinic</title>
<link rel="stylesheet" href="/glowwell/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="logo">GlowWell <span>Beauty Clinic</span></div>
    <nav>
        <a href="/glowwell/index.php">Home</a>
        <?php if (isCustomerLoggedIn()): ?>
            <a href="/glowwell/customer/book.php">Book Appointment</a>
            <a href="/glowwell/customer/my_bookings.php">My Bookings</a>
            <a href="/glowwell/customer/logout.php">Logout</a>
        <?php else: ?>
            <a href="/glowwell/customer/login.php">Login</a>
            <a href="/glowwell/customer/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">