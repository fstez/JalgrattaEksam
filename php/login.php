<?php
require_once __DIR__ . "/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    
    if (empty($username) || empty($password)) {
        $error = "Palun täitke kõik väljad";
    } else {
        if (loginUser($username, $password)) {
            // Перенаправляем в зависимости от роли
            if (isAdmin()) {
                header("Location: admin.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit;
        } else {
            $error = "Vale kasutajanimi või parool";
        }
    }
}

// Если уже авторизован, перенаправляем
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Logi sisse</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Logi sisse</h1>
    
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <div class="form-card">
        <form method="post">
            <div class="input-group">
                <label>Kasutajanimi</label>
                <input type="text" name="username" required autofocus>
            </div>
            
            <div class="input-group">
                <label>Parool</label>
                <input type="password" name="password" required>
            </div>
            
            <button class="btn" type="submit">Logi sisse</button>
        </form>
        
        <p style="margin-top: 20px;">
            Ei ole kontot? <a href="register.php">Registreeri siin</a>
        </p>
    </div>
</div>
</body>
</html>

