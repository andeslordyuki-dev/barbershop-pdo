<?php
// appointments/edit.php — Edit an existing appointment
require_once '../config/database.php';

$id        = isset($_GET['id'])        ? (int)$_GET['id']        : 0;
$barber_id = isset($_GET['barber_id']) ? (int)$_GET['barber_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->execute([$id]);
$appt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appt) {
    header("Location: index.php?barber_id={$barber_id}");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = trim($_POST['client_name']);
    $service     = trim($_POST['service']);
    $appt_date   = $_POST['appointment_date'];
    $status      = $_POST['status'];

    if ($client_name === '' || $service === '' || $appt_date === '') {
        $error = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare(
            "UPDATE appointments SET client_name=?, service=?, appointment_date=?, status=? WHERE id=?"
        );
        $stmt->execute([$client_name, $service, $appt_date, $status, $id]);
        header("Location: index.php?barber_id={$barber_id}&msg=Appointment updated successfully!");
        exit;
    }
}

require_once '../includes/header.php';
?>

<p><a href="index.php?barber_id=<?= $barber_id ?>" style="color:#1a1a2e;">&larr; Back to Appointments</a></p>
<h2>Edit Appointment</h2>
<div class="card" style="max-width:480px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Client Name</label>
        <input type="text" name="client_name" value="<?= htmlspecialchars($appt['client_name']) ?>" required>

        <label>Service</label>
        <input type="text" name="service" value="<?= htmlspecialchars($appt['service']) ?>" required>

        <label>Appointment Date</label>
        <input type="date" name="appointment_date" value="<?= $appt['appointment_date'] ?>" required>

        <label>Status</label>
        <select name="status">
            <option value="Pending"   <?= $appt['status']==='Pending'   ? 'selected' : '' ?>>Pending</option>
            <option value="Done"      <?= $appt['status']==='Done'      ? 'selected' : '' ?>>Done</option>
            <option value="Cancelled" <?= $appt['status']==='Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>

        <button type="submit" class="btn btn-warning">Update Appointment</button>
        <a href="index.php?barber_id=<?= $barber_id ?>" class="btn btn-primary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
