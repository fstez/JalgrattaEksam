<?php

require_once __DIR__ . "/database_handler.php";

function loadData() {
    try {
        $db = new DatabaseHandler();
        return $db->getAllExams();
    } catch (Exception $e) {
        error_log("Error loading data: " . $e->getMessage());
        return [];
    }
}
