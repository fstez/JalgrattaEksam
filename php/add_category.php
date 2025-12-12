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
        $result = $db->addCategory($_POST["name"]);
        
        if ($result['status'] === 'created') {
            $message = "Kategooria edukalt lisatud!";
            $messageType = "success";
        }
    } catch (Exception $e) {
        $message = "Viga: " . htmlspecialchars($e->getMessage());
        $messageType = "error";
    }
}
?>

<div class="form-card">
    <h2>Lisa uus kategooria</h2>
    
    <?php if ($message): ?>
        <p class="<?= $messageType ?>"><?= $message ?></p>
    <?php endif; ?>
    
    <form method="post">
        <div class="input-group">
            <label>Kategooria nimi</label>
            <input type="text" name="name" required placeholder="nt. Track Cycling">
        </div>
        
        <button class="btn">Lisa kategooria</button>
    </form>
    
    <br>
    <a class="btn" href="index.php">Tagasi avalehele</a>
</div>

<?php include __DIR__ . "/components/footer.php"; ?>

