<?php
require 'functions.php';
redirectIfNotLogged();

$stmt = $pdo->prepare("SELECT * FROM active_sessions WHERE user_id=?");
$stmt->execute([$_SESSION['user_id']]);
$sessions = $stmt->fetchAll();
?>

<h2>Sesiones Activas</h2>

<table border="1">
<tr>
    <th>Session ID</th>
    <th>IP</th>
    <th>Dispositivo</th>
    <th>Última Actividad</th>
</tr>

<?php foreach ($sessions as $s): ?>
<tr>
    <td><?= $s['session_id'] ?></td>
    <td><?= $s['ip_address'] ?></td>
    <td><?= $s['user_agent'] ?></td>
    <td><?= $s['last_activity'] ?></td>
</tr>
<?php endforeach; ?>
</table>