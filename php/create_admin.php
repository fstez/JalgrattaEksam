<?php
/**
 * Скрипт для создания первого администратора
 * Запустите один раз через браузер, затем удалите этот файл
 */

require_once __DIR__ . "/database_handler.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $fullName = $_POST["full_name"] ?? "";
    
    try {
        $db = new DatabaseHandler();
        
        // Создаем администратора
        $result = $db->createUser($username, $email, $password, $fullName);
        
        // Обновляем роль на admin
        $pdo = $db->getPdo();
        $stmt = $pdo->prepare("UPDATE `users` SET `Role` = 'admin' WHERE `Id` = ?");
        $stmt->execute([$result['id']]);
        
        $message = "Administraator edukalt loodud! Võite nüüd sisse logida.";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Viga: " . $e->getMessage();
        $messageType = "error";
    }
}

// Проверяем, есть ли уже администраторы
$adminExists = false;
try {
    $db = new DatabaseHandler();
    $pdo = $db->getPdo();
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM `users` WHERE `Role` = 'admin'");
    $result = $stmt->fetch();
    $adminExists = $result['count'] > 0;
} catch (Exception $e) {
    if (empty($message)) {
        $message = "Viga andmebaasiga ühendamisel: " . $e->getMessage();
        $messageType = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Loo administraator</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Loo esimene administraator</h1>
    
    <?php if ($message): ?>
        <p class="<?= $messageType ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    
    <?php if (!$adminExists): ?>
        <div class="form-card">
            <form method="post">
                <div class="input-group">
                    <label>Kasutajanimi *</label>
                    <input type="text" name="username" required autofocus>
                </div>
                
                <div class="input-group">
                    <label>E-posti aadress *</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="input-group">
                    <label>Ees- ja perekonnanimi</label>
                    <input type="text" name="full_name">
                </div>
                
                <div class="input-group">
                    <label>Parool *</label>
                    <input type="password" name="password" required minlength="6">
                    <small>Vähemalt 6 tähemärki</small>
                </div>
                
                <button class="btn" type="submit">Loo administraator</button>
            </form>
        </div>
    <?php else: ?>
        <p>Administraator on juba olemas. <a href="login.php">Logi sisse</a></p>
    <?php endif; ?>
</div>
</body>
</html>

