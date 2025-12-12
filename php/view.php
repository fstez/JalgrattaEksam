<?php
require_once __DIR__ . "/auth.php";
requireAdmin();
include "components/header.php";
require_once "database_handler.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

try {
    $db = new DatabaseHandler();
    $exam = $db->getExamById($id);
    
    if (!$exam) {
        echo "Экзамен не найден.";
        include "components/footer.php";
        exit;
    }
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
    include "components/footer.php";
    exit;
}
?>

<h2>Eksam — üksikasjad</h2>

<p><b>ID:</b> <?= $exam["id"] ?></p>
<p><b>Kuupäev:</b> <?= $exam["date"] ?></p>
<p><b>Asukoht:</b> <?= $exam["place"] ?></p>
<p><b>Aeg:</b> <?= $exam["time"] ?></p>
<p><b>Eksamineerija:</b> <?= $exam["examiner"] ?></p>
<p><b>Kategooria:</b> <?= $exam["category"] ?></p>
<p><b>Kestus:</b> <?= $exam["duration"] ?> minutit</p>

<a class="btn" href="edit.php?id=<?= $exam["id"] ?>">Muuda eksamit</a>

<?php include "components/footer.php"; ?>
