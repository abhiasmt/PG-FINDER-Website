<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    header("Location: login.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action'] === 'confirm' ? 'Confirmed' : 'Cancelled';
    // (OPTIONAL) Check if this booking belongs to one of the admin's PGs here!
    $stmt = $pdo->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->execute([$action, $booking_id]);
}
header("Location: dashboard.php");
exit;
?>
