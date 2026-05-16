<?php
// barbers/index.php — List all barbers
require_once '../config/database.php';
require_once '../includes/header.php';

$barbers = $pdo->query("SELECT b.*, COUNT(a.id) AS appt_count
                         FROM barbers b
                         LEFT JOIN appointments a ON a.barber_id = b.id
                         GROUP BY b.id
                         ORDER BY b.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="top-bar">
    <h2>Barbers</h2>
    <a href="create.php" class="btn btn-success">+ Add Barber</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Specialty</th>
            <th>Contact</th>
            <th>Appointments</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($barbers)): ?>
        <tr><td colspan="6" style="text-align:center; color:#999;">No barbers yet.</td></tr>
    <?php else: ?>
        <?php foreach ($barbers as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['name']) ?></td>
            <td><?= htmlspecialchars($b['specialty']) ?></td>
            <td><?= htmlspecialchars($b['contact']) ?></td>
            <td>
                <a href="../appointments/index.php?barber_id=<?= $b['id'] ?>" class="btn btn-primary" style="font-size:0.8rem;">
                    View (<?= $b['appt_count'] ?>)
                </a>
            </td>
            <td>
                <a href="edit.php?id=<?= $b['id'] ?>" class="btn btn-warning">Edit</a>
                <a href="delete.php?id=<?= $b['id'] ?>" class="btn btn-danger"
                   onclick="return confirm('Delete this barber and all their appointments?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
