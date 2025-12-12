<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/database_handler.php";

requireAdmin();

$db = new DatabaseHandler();
$user = getCurrentUser();
$registrations = $db->getAllRegistrations();

include __DIR__ . "/components/header.php";
?>

<h2>Administraatori paneel</h2>
<p>Tere, <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?>!</p>

<h3>Kõik registreerimised</h3>

<?php if (empty($registrations)): ?>
    <p>Registreerimisi ei leitud.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Kasutaja</th>
                <th>E-post</th>
                <th>Eksam</th>
                <th>Kuupäev</th>
                <th>Aeg</th>
                <th>Asukoht</th>
                <th>Kategooria</th>
                <th>Registreeritud</th>
                <th>Staatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($registrations as $reg): ?>
                <tr>
                    <td><?= htmlspecialchars($reg['FullName'] ?: $reg['Username']) ?></td>
                    <td><?= htmlspecialchars($reg['Email']) ?></td>
                    <td>ID: <?= $reg['exam_id'] ?></td>
                    <td><?= htmlspecialchars($reg['date']) ?></td>
                    <td><?= htmlspecialchars($reg['time']) ?></td>
                    <td><?= htmlspecialchars($reg['Place']) ?></td>
                    <td><?= htmlspecialchars($reg['category']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($reg['RegisteredAt'])) ?></td>
                    <td><?= htmlspecialchars($reg['Status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . "/components/footer.php"; ?>

