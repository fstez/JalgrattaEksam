<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/database_handler.php";

requireLogin();

$db = new DatabaseHandler();
$user = getCurrentUser();
$message = "";
$messageType = "";

// Регистрация на экзамен
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register_exam"])) {
    try {
        $examId = (int)$_POST["exam_id"];
        $db->registerForExam($user['id'], $examId);
        $message = "Edukalt registreeritud!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = "error";
    }
}

// Отмена регистрации
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_registration"])) {
    try {
        $examId = (int)$_POST["exam_id"];
        $db->cancelRegistration($user['id'], $examId);
        $message = "Registreerimine tühistatud!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = "error";
    }
}

$exams = $db->getAllExams();
$userRegistrations = $db->getUserRegistrations($user['id']);
$registeredExamIds = array_column($userRegistrations, 'exam_id');

include __DIR__ . "/components/header.php";
?>

<h2>Tere, <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?>!</h2>

<?php if ($message): ?>
    <p class="<?= $messageType ?>"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<h3>Saadaolevad eksamid</h3>
<div class="exams-list">
    <?php if (empty($exams)): ?>
        <p>Eksameid ei leitud.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Kuupäev</th>
                    <th>Aeg</th>
                    <th>Asukoht</th>
                    <th>Kestus</th>
                    <th>Eksamineerija</th>
                    <th>Kategooria</th>
                    <th>Tegevused</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exams as $exam): 
                    $isRegistered = in_array($exam['id'], $registeredExamIds);
                ?>
                    <tr>
                        <td><?= htmlspecialchars($exam['date']) ?></td>
                        <td><?= htmlspecialchars($exam['time']) ?></td>
                        <td><?= htmlspecialchars($exam['place']) ?></td>
                        <td><?= htmlspecialchars($exam['duration']) ?> min</td>
                        <td><?= htmlspecialchars($exam['examiner']) ?></td>
                        <td><?= htmlspecialchars($exam['category']) ?></td>
                        <td>
                            <?php if ($isRegistered): ?>
                                <span class="success">Registreeritud</span>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
                                    <button type="submit" name="cancel_registration" class="btn" style="background: #dc3545;" onclick="return confirm('Kas olete kindel, et soovite registreerimise tühistada?')">Tühista</button>
                                </form>
                            <?php else: ?>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
                                    <button type="submit" name="register_exam" class="btn">Registreeri</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<h3>Minu registreerimised</h3>
<div class="registrations-list">
    <?php if (empty($userRegistrations)): ?>
        <p>Teil pole ühtegi registreerimist.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Kuupäev</th>
                    <th>Aeg</th>
                    <th>Asukoht</th>
                    <th>Kategooria</th>
                    <th>Registreeritud</th>
                    <th>Staatus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userRegistrations as $reg): ?>
                    <tr>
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
</div>

<?php include __DIR__ . "/components/footer.php"; ?>

