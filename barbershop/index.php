<?php
// index.php — Dashboard / home page
require_once 'config/database.php';
require_once 'includes/header.php';

$totalBarbers      = $pdo->query("SELECT COUNT(*) FROM barbers")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$pending           = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='Pending'")->fetchColumn();
?>

<h2>Dashboard</h2>
<div style="display:flex; gap:16px; flex-wrap:wrap; margin-bottom:28px;">
    <div class="card" style="flex:1; min-width:180px; text-align:center;">
        <div style="font-size:2rem; color:#1a1a2e;"><?= $totalBarbers ?></div>
        <div>Total Barbers</div>
    </div>
    <div class="card" style="flex:1; min-width:180px; text-align:center;">
        <div style="font-size:2rem; color:#1a1a2e;"><?= $totalAppointments ?></div>
        <div>Total Appointments</div>
    </div>
    <div class="card" style="flex:1; min-width:180px; text-align:center;">
        <div style="font-size:2rem; color:#e0c97f;"><?= $pending ?></div>
        <div>Pending</div>
    </div>
</div>
<a href="barbers/index.php" class="btn btn-primary">Manage Barbers &rarr;</a>

<?php require_once 'includes/footer.php'; ?>
