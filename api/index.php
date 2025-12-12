<?php

require_once __DIR__ . "/../php/database_handler.php";

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

// Ожидаем URL вида: /api/exams/... 
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$segments = array_values(array_filter(explode("/", $path))); // убираем пустые

// Ищем 'exams' и всё, что после него
$examsIndex = array_search("exams", $segments);
if ($examsIndex === false) {
    http_response_code(404);
    echo json_encode(["error" => "Not found"]);
    exit;
}

$id = $segments[$examsIndex + 1] ?? null;
$subaction = $segments[$examsIndex + 2] ?? null;

// Инициализация базы данных
try {
    $db = new DatabaseHandler();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

function sendJson($payload, int $code = 200): void {
    http_response_code($code);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

/* ==============================
   GET /api/exams
   ============================== */
if ($method === "GET" && $id === null) {
    try {
        $exams = $db->getAllExams();
        sendJson($exams);
    } catch (Exception $e) {
        sendJson(["error" => "Failed to fetch exams: " . $e->getMessage()], 500);
    }
}

/* ==============================
   GET /api/exams/{id}
   ============================== */
if ($method === "GET" && $id !== null) {
    try {
        $exam = $db->getExamById($id);
        if ($exam) {
            sendJson($exam);
        } else {
            sendJson(["error" => "Exam not found"], 404);
        }
    } catch (Exception $e) {
        sendJson(["error" => "Failed to fetch exam: " . $e->getMessage()], 500);
    }
}

/* ==============================
   POST /api/exams
   ============================== */
if ($method === "POST" && $id === null) {
    try {
        $body = json_decode(file_get_contents("php://input"), true);

        if (!is_array($body)) {
            sendJson(["error" => "Invalid JSON body"], 400);
        }

        $result = $db->addExam($body);
        sendJson($result, 201);
    } catch (Exception $e) {
        sendJson(["error" => "Failed to create exam: " . $e->getMessage()], 500);
    }
}

/* ==============================
   DELETE /api/exams/{id}
   ============================== */
if ($method === "DELETE" && $id !== null) {
    try {
        $result = $db->deleteExam($id);
        if ($result['status'] === 'deleted') {
            sendJson(["status" => "deleted"]);
        } else {
            sendJson(["error" => "Exam not found"], 404);
        }
    } catch (Exception $e) {
        sendJson(["error" => "Failed to delete exam: " . $e->getMessage()], 500);
    }
}

/* ==============================
   PUT /api/exams/{id}
   (полная замена записи)
   ============================== */
if ($method === "PUT" && $id !== null) {
    try {
        $body = json_decode(file_get_contents("php://input"), true);

        if (!is_array($body)) {
            sendJson(["error" => "Invalid JSON body"], 400);
        }

        // Убеждаемся, что id в теле соответствует параметру URL
        $body['id'] = is_numeric($id) ? (int)$id : $id;
        
        $result = $db->updateExam($id, $body);
        if ($result['status'] === 'updated') {
            sendJson(["status" => "updated"]);
        } else {
            sendJson(["error" => "Exam not found"], 404);
        }
    } catch (Exception $e) {
        sendJson(["error" => "Failed to update exam: " . $e->getMessage()], 500);
    }
}

/* ==============================
   PATCH /api/exams/{id}/examiner
   (смена экзаменатора)
   ============================== */
if ($method === "PATCH" && $id !== null && $subaction === "examiner") {
    try {
        $body = json_decode(file_get_contents("php://input"), true);

        if (!isset($body["examiner"])) {
            sendJson(["error" => "Field 'examiner' required"], 400);
        }

        $result = $db->updateExaminer($id, $body["examiner"]);
        if ($result['status'] === 'examiner updated') {
            sendJson(["status" => "examiner updated"]);
        } else {
            sendJson(["error" => "Exam not found"], 404);
        }
    } catch (Exception $e) {
        sendJson(["error" => "Failed to update examiner: " . $e->getMessage()], 500);
    }
}

sendJson(["error" => "Unsupported request"], 400);