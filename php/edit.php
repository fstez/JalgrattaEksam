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
    
    // Загружаем списки категорий и экзаменаторов
    $categories = $db->getAllCategories();
    $examiners = $db->getAllExaminers();
    
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Получаем ID категории и экзаменатора
        $categoryId = (int)$_POST["category_id"];
        $examinerId = (int)$_POST["examiner_id"];
        
        $updateData = [
            'date' => $_POST["date"],
            'place' => $_POST["place"],
            'time' => $_POST["time"],
            'duration' => (int)$_POST["duration"],
            'examiner_id' => $examinerId,
            'category_id' => $categoryId
        ];
        
        $result = $db->updateExam($id, $updateData);
        
        if ($result['status'] === 'updated') {
            echo "<p class='success'>Eksam edukalt uuendatud!</p>";
            // Обновляем данные экзамена для отображения
            $exam = $db->getExamById($id);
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

<h2>Muuda eksamit</h2>

<form method="post">

    <input type="hidden" name="id" value="<?= $exam["id"] ?>">

    <div class="input-group">
        <label>Kuupäev</label>
        <input type="date" name="date" value="<?= $exam["date"] ?>" required>
    </div>

    <div class="input-group">
        <label>Asukoht</label>
        <input type="text" name="place" value="<?= $exam["place"] ?>" required>
    </div>

    <div class="input-group">
        <label>Aeg</label>
        <input type="time" name="time" value="<?= $exam["time"] ?>" required>
    </div>

    <div class="input-group">
        <label>Kestus (min)</label>
        <input type="number" name="duration" value="<?= $exam["duration"] ?>" required>
    </div>

    <div class="input-group">
        <label>Eksamineerija</label>
        <select name="examiner_id" required>
            <option value="">-- Vali eksamineerija --</option>
            <?php 
            $selectedExaminerId = $exam["examiner_id"] ?? null;
            foreach ($examiners as $ex): 
                $selected = ($selectedExaminerId && $ex['Id'] == $selectedExaminerId) ? 'selected' : '';
            ?>
                <option value="<?= $ex['Id'] ?>" <?= $selected ?>>
                    <?= htmlspecialchars($ex['FullName']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <small><a href="add_examiner.php">Lisa uus eksamineerija</a></small>
    </div>

    <div class="input-group">
        <label>Kategooria</label>
        <select name="category_id" required>
            <option value="">-- Vali kategooria --</option>
            <?php 
            $selectedCategoryId = $exam["category_id"] ?? null;
            foreach ($categories as $cat): 
                $selected = ($selectedCategoryId && $cat['Id'] == $selectedCategoryId) ? 'selected' : '';
            ?>
                <option value="<?= $cat['Id'] ?>" <?= $selected ?>>
                    <?= htmlspecialchars($cat['Name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <small><a href="add_category.php">Lisa uus kategooria</a></small>
    </div>

    <button class="btn">Salvesta muudatused</button>
</form>

<a class="btn" href="index.php">Tagasi</a>

<?php include "components/footer.php"; ?>
