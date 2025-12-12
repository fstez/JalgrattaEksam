<?php

require_once __DIR__ . "/database_handler.php";

try {
    $db = new DatabaseHandler();
    
    // Получаем ID категории и экзаменатора
    $categoryId = (int)$_POST["category_id"];
    $examinerId = (int)$_POST["examiner_id"];
    
    // Получаем названия из базы для обратной совместимости с addExam
    $categories = $db->getAllCategories();
    $examiners = $db->getAllExaminers();
    
    $categoryName = "";
    $examinerName = "";
    
    foreach ($categories as $cat) {
        if ($cat['Id'] == $categoryId) {
            $categoryName = $cat['Name'];
            break;
        }
    }
    
    foreach ($examiners as $exam) {
        if ($exam['Id'] == $examinerId) {
            $examinerName = $exam['FullName'];
            break;
        }
    }
    
    if (empty($categoryName) || empty($examinerName)) {
        throw new Exception("Kategooria või eksamineerija ei leitud");
    }
    
    $newExam = [
        "id"       => 0, // AUTO_INCREMENT сгенерирует ID автоматически
        "date"     => $_POST["date"],
        "place"    => $_POST["place"],
        "time"     => $_POST["time"],
        "duration" => (int) $_POST["duration"],
        "examiner" => $examinerName,
        "category" => $categoryName,
    ];
    
    $result = $db->addExam($newExam);
    
    if ($result['status'] === 'created') {
        // Успешно добавлено, сообщение будет показано в форме
        return;
    } else {
        throw new Exception($result['message'] ?? 'Unknown error');
    }
} catch (Exception $e) {
    throw $e;
}

