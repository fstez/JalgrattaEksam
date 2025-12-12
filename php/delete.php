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
        echo "<p>Eksamit ei leitud.</p>";
        include "components/footer.php";
        exit;
    }
    
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $result = $db->deleteExam($id);
        
        if ($result['status'] === 'deleted') {
            echo "<p class='success'>Eksam on kustutatud!</p>";
            echo '<a class="btn" href="index.php">Tagasi avalehele</a>';
            include "components/footer.php";
            exit;
        } else {
            echo "<p class='error'>Viga: " . ($result['message'] ?? 'Tundmatu viga') . "</p>";
        }
    }
} catch (Exception $e) {
    echo "<p class='error'>Viga: " . htmlspecialchars($e->getMessage()) . "</p>";
    include "components/footer.php";
    exit;
}
?>

<h2>Kustuta eksam</h2>

<p><b>Kas oled kindel, et soovid kustutada selle eksami?</b></p>

<p>
    <b>ID:</b> <?= $exam["id"] ?><br>
    <b>Kuupäev:</b> <?= $exam["date"] ?><br>
    <b>Asukoht:</b> <?= $exam["place"] ?><br>
    <b>Aeg:</b> <?= $exam["time"] ?><br>
    <b>Eksamineerija:</b> <?= $exam["examiner"] ?><br>
</p>

<form method="post">
    <input type="hidden" name="id" value="<?= $exam["id"] ?>">
    <button class="btn" style="background:red;">Kinnita kustutamine</button>
</form>

<a class="btn" href="index.php">Tühista</a>

<?php include "components/footer.php"; ?>
