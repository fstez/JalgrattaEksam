<?php
require_once __DIR__ . "/auth.php";

$error = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $passwordConfirm = $_POST["password_confirm"] ?? "";
    $fullName = $_POST["full_name"] ?? "";
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Palun täitke kõik kohustuslikud väljad";
    } elseif ($password !== $passwordConfirm) {
        $error = "Paroolid ei kattu";
    } elseif (strlen($password) < 6) {
        $error = "Parool peab olema vähemalt 6 tähemärki";
    } else {
        try {
            registerUser($username, $email, $password, $fullName);
            $success = true;
        } catch (Exception $e) {
            $error = $e->getMessage();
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
    <title>Registreeri</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Registreeri</h1>
    
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="form-card">
            <p class="success">Registreerumine õnnestus! <a href="login.php">Logi sisse</a></p>
        </div>
    <?php else: ?>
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
                    <input type="text" name="full_name" placeholder="nt. Jaan Tamm">
                </div>
                
                <div class="input-group">
                    <label>Parool *</label>
                    <input type="password" name="password" required minlength="6">
                    <small>Vähemalt 6 tähemärki</small>
                </div>
                
                <div class="input-group">
                    <label>Kinnita parool *</label>
                    <input type="password" name="password_confirm" required minlength="6">
                </div>
                
                <button class="btn" type="submit">Registreeri</button>
            </form>
            
            <p style="margin-top: 20px;">
                Juba on konto? <a href="login.php">Logi sisse</a>
            </p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

