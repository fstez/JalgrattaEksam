<?php
require_once __DIR__ . "/auth.php";
requireAdmin();
include __DIR__ . "/components/header.php";
require_once __DIR__ . "/database_handler.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $db = new DatabaseHandler();
        $result = $db->addExaminer($_POST["name"], $_POST["surname"]);
        
        if ($result['status'] === 'created') {
            $message = "Eksamineerija edukalt lisatud!";
            $messageType = "success";
        }
    } catch (Exception $e) {
        $message = "Viga: " . htmlspecialchars($e->getMessage());
        $messageType = "error";
    }
}
?>

<div class="form-card">
    <h2>Lisa uus eksamineerija</h2>
    
    <?php if ($message): ?>
        <p class="<?= $messageType ?>"><?= $message ?></p>
    <?php endif; ?>
    
    <form method="post">
        <div class="input-group">
            <label>Eesnimi</label>
            <input type="text" name="name" required placeholder="nt. Maarja">
        </div>
        
        <div class="input-group">
            <label>Perekonnanimi</label>
            <input type="text" name="surname" required placeholder="nt. Kask">
        </div>
        
        <button class="btn">Lisa eksamineerija</button>
    </form>
    
    <br>
    <a class="btn" href="index.php">Tagasi avalehele</a>
</div>

<?php include __DIR__ . "/components/footer.php"; ?>

