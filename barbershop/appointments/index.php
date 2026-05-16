<?php
// appointments/index.php — List appointments for a specific barber
require_once '../config/database.php';

$barber_id = isset($_GET['barber_id']) ? (int)$_GET['barber_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM barbers WHERE id = ?");
$stmt->execute([$barber_id]);
$barber = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barber) {
    header("Location: ../barbers/index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE barber_id = ? ORDER BY appointment_date DESC");
$stmt->execute([$barber_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<p style="margin-bottom:6px;">
    <a href="../barbers/index.php" style="color:#1a1a2e;">&larr; Back to Barbers</a>
</p>
<div class="top-bar">
    <h2>Appointments — <?= htmlspecialchars($barber['name']) ?></h2>
    <a href="create.php?barber_id=<?= $barber_id ?>" class="btn btn-success">+ Add Appointment</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Client Name</th>
            <th>Service</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($appointments)): ?>
        <tr><td colspan="6" style="text-align:center; color:#999;">No appointments yet.</td></tr>
    <?php else: ?>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['client_name']) ?></td>
            <td><?= htmlspecialchars($a['service']) ?></td>
            <td><?= $a['appointment_date'] ?></td>
            <td>
                <span class="badge badge-<?= strtolower($a['status']) ?>">
                    <?= $a['status'] ?>
                </span>
            </td>
            <td>
                <a href="edit.php?id=<?= $a['id'] ?>&barber_id=<?= $barber_id ?>" class="btn btn-warning">Edit</a>
                <a href="delete.php?id=<?= $a['id'] ?>&barber_id=<?= $barber_id ?>" class="btn btn-danger"
                   onclick="return confirm('Delete this appointment?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
