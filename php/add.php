<?php
require_once __DIR__ . "/auth.php";
requireAdmin();
include __DIR__ . "/components/header.php";
require_once __DIR__ . "/database_handler.php";

$message = "";
$messageType = "";

try {
    $db = new DatabaseHandler();
    $categories = $db->getAllCategories();
    $examiners = $db->getAllExaminers();
} catch (Exception $e) {
    $message = "Viga andmete laadimisel: " . htmlspecialchars($e->getMessage());
    $messageType = "error";
    $categories = [];
    $examiners = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        include "add_to_json.php";
        $message = "Eksam edukalt lisatud!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Viga: " . htmlspecialchars($e->getMessage());
        $messageType = "error";
    }
}
?>

<div class="form-card">
    <h2>Lisa uus eksam</h2>
    
    <?php if ($message): ?>
        <p class="<?= $messageType ?>"><?= $message ?></p>
    <?php endif; ?>
    
    <form method="post">
        <div class="input-group">
            <label>Kuupäev</label>
            <input type="date" name="date" required>
        </div>

        <div class="input-group">
            <label>Aeg</label>
            <input type="time" name="time" required>
        </div>

        <div class="input-group">
            <label>Asukoht</label>
            <input type="text" name="place" required>
        </div>

        <div class="input-group">
            <label>Kestus (min)</label>
            <input type="number" name="duration" required min="1">
        </div>

        <div class="input-group">
            <label>Eksamineerija</label>
            <select name="examiner_id" required>
                <option value="">-- Vali eksamineerija --</option>
                <?php foreach ($examiners as $examiner): ?>
                    <option value="<?= $examiner['Id'] ?>">
                        <?= htmlspecialchars($examiner['FullName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small><a href="add_examiner.php">Lisa uus eksamineerija</a></small>
        </div>

        <div class="input-group">
            <label>Kategooria</label>
            <select name="category_id" required>
                <option value="">-- Vali kategooria --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['Id'] ?>">
                        <?= htmlspecialchars($category['Name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small><a href="add_category.php">Lisa uus kategooria</a></small>
        </div>

        <button class="btn">Lisa eksam</button>
    </form>
    
    <br>
    <a class="btn" href="index.php">Tagasi avalehele</a>
</div>

<?php include __DIR__ . "/components/footer.php"; ?>
