<?php
// barbers/create.php — Add a new barber
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $contact   = trim($_POST['contact']);

    if ($name === '' || $specialty === '' || $contact === '') {
        $error = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO barbers (name, specialty, contact) VALUES (?, ?, ?)");
        $stmt->execute([$name, $specialty, $contact]);
        header("Location: index.php?msg=Barber added successfully!");
        exit;
    }
}

require_once '../includes/header.php';
?>

<h2>Add New Barber</h2>
<div class="card" style="max-width:480px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" placeholder="e.g. Juan dela Cruz" required>

        <label>Specialty</label>
        <input type="text" name="specialty" placeholder="e.g. Fade, Classic Cut" required>

        <label>Contact Number</label>
        <input type="text" name="contact" placeholder="e.g. 09XX-XXX-XXXX" required>

        <button type="submit" class="btn btn-success">Save Barber</button>
        <a href="index.php" class="btn btn-primary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
