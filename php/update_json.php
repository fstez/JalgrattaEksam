<?php

require_once __DIR__ . "/database_handler.php";

try {
    $db = new DatabaseHandler();
    
    $id = $_POST["id"];
    
    $updatedExam = [
        "date"     => $_POST["date"],
        "place"    => $_POST["place"],
        "time"     => $_POST["time"],
        "duration" => (int) $_POST["duration"],
        "examiner" => $_POST["examiner"],
        "category" => $_POST["category"],
    ];
    
    $result = $db->updateExam($id, $updatedExam);
    
    if ($result['status'] === 'updated') {
        echo "OK";
    } else {
        echo "Error: " . ($result['message'] ?? 'Exam not found');
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
