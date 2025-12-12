<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Jalgrattaeksamite haldussüsteem</title>
    <link rel="stylesheet" href="styles.css">


</head>
<body>
<div class="container">
    <h1>Jalgrattaeksamite haldussüsteem</h1>

    <nav>
        <?php
        require_once __DIR__ . "/../auth.php";
        if (isLoggedIn()):
            $currentUser = getCurrentUser();
        ?>
            <?php if (isAdmin()): ?>
                <a class="btn" href="admin.php">Admin paneel</a>
                <a class="btn" href="index.php">Eksamid</a>
                <a class="btn" href="add.php">Lisa eksam</a>
                <a class="btn" href="add_category.php">Lisa kategooria</a>
                <a class="btn" href="add_examiner.php">Lisa eksamineerija</a>
            <?php else: ?>
                <a class="btn" href="user_dashboard.php">Minu eksamid</a>
            <?php endif; ?>
            <span style="margin-left: 20px;">
                <a class="btn" href="logout.php">Logi välja (<?= htmlspecialchars($currentUser['username']) ?>)</a>
            </span>
        <?php else: ?>
            <a class="btn" href="index.php">Avaleht</a>
            <a class="btn" href="login.php">Logi sisse</a>
            <a class="btn" href="register.php">Registreeri</a>
        <?php endif; ?>
    </nav>
    <hr>
