<?php
// barbers/delete.php — Delete a barber (cascades to appointments)
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM barbers WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?msg=Barber deleted successfully!");
exit;
