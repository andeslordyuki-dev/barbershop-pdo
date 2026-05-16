<?php
// barbers/edit.php — Edit an existing barber
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM barbers WHERE id = ?");
$stmt->execute([$id]);
$barber = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barber) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $contact   = trim($_POST['contact']);

    if ($name === '' || $specialty === '' || $contact === '') {
        $error = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare("UPDATE barbers SET name=?, specialty=?, contact=? WHERE id=?");
        $stmt->execute([$name, $specialty, $contact, $id]);
        header("Location: index.php?msg=Barber updated successfully!");
        exit;
    }
}

require_once '../includes/header.php';
?>

<h2>Edit Barber</h2>
<div class="card" style="max-width:480px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($barber['name']) ?>" required>

        <label>Specialty</label>
        <input type="text" name="specialty" value="<?= htmlspecialchars($barber['specialty']) ?>" required>

        <label>Contact Number</label>
        <input type="text" name="contact" value="<?= htmlspecialchars($barber['contact']) ?>" required>

        <button type="submit" class="btn btn-warning">Update Barber</button>
        <a href="index.php" class="btn btn-primary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
