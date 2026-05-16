<?php
// appointments/create.php — Add a new appointment
require_once '../config/database.php';

$barber_id = isset($_GET['barber_id']) ? (int)$_GET['barber_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM barbers WHERE id = ?");
$stmt->execute([$barber_id]);
$barber = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barber) {
    header("Location: ../barbers/index.php");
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
            "INSERT INTO appointments (barber_id, client_name, service, appointment_date, status)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$barber_id, $client_name, $service, $appt_date, $status]);
        header("Location: index.php?barber_id={$barber_id}&msg=Appointment added successfully!");
        exit;
    }
}

require_once '../includes/header.php';
?>

<p><a href="index.php?barber_id=<?= $barber_id ?>" style="color:#1a1a2e;">&larr; Back to Appointments</a></p>
<h2>Add Appointment — <?= htmlspecialchars($barber['name']) ?></h2>
<div class="card" style="max-width:480px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Client Name</label>
        <input type="text" name="client_name" placeholder="e.g. Pedro Santos" required>

        <label>Service</label>
        <input type="text" name="service" placeholder="e.g. Fade, Trim, Shave" required>

        <label>Appointment Date</label>
        <input type="date" name="appointment_date" required>

        <label>Status</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="Done">Done</option>
            <option value="Cancelled">Cancelled</option>
        </select>

        <button type="submit" class="btn btn-success">Save Appointment</button>
        <a href="index.php?barber_id=<?= $barber_id ?>" class="btn btn-primary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
