<?php

require_once __DIR__ . "/database_handler.php";

try {
    $db = new DatabaseHandler();
    
    $id = $_POST["id"];
    
    $result = $db->deleteExam($id);
    
    if ($result['status'] === 'deleted') {
        echo "OK";
    } else {
        echo "Error: " . ($result['message'] ?? 'Exam not found');
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
