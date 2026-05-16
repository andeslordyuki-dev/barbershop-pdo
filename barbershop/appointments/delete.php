<?php
// appointments/delete.php — Delete an appointment
require_once '../config/database.php';

$id        = isset($_GET['id'])        ? (int)$_GET['id']        : 0;
$barber_id = isset($_GET['barber_id']) ? (int)$_GET['barber_id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?barber_id={$barber_id}&msg=Appointment deleted successfully!");
exit;
