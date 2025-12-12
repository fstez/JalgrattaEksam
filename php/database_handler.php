<?php

require_once __DIR__ . "/configuration/conf.php";

class DatabaseHandler {
    private $pdo;
    
    public function getPdo() {
        return $this->pdo;
    }
    
    public function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            throw new Exception("Не удалось подключиться к базе данных: " . $e->getMessage());
        }
    }
    
    /**
     * Получить все экзамены
     */
    public function getAllExams() {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    e.`ID` as id,
                    DATE_FORMAT(e.`Datee`, '%Y-%m-%d') as date,
                    TIME(e.`Datee`) as time,
                    e.`Place` as place,
                    e.`Duration` as duration,
                    CONCAT(ex.`Name`, ' ', ex.`Surname`) as examiner,
                    c.`Name` as category
                FROM `eksamid` e
                LEFT JOIN `examier` ex ON e.`Examier` = ex.`Id`
                LEFT JOIN `category` c ON e.`Category` = c.`Id`
                ORDER BY e.`ID`
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database getAllExams error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Получить экзамен по ID
     */
    public function getExamById($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    e.`ID` as id,
                    DATE_FORMAT(e.`Datee`, '%Y-%m-%d') as date,
                    TIME(e.`Datee`) as time,
                    e.`Place` as place,
                    e.`Duration` as duration,
                    CONCAT(ex.`Name`, ' ', ex.`Surname`) as examiner,
                    c.`Name` as category,
                    e.`Examier` as examiner_id,
                    e.`Category` as category_id
                FROM `eksamid` e
                LEFT JOIN `examier` ex ON e.`Examier` = ex.`Id`
                LEFT JOIN `category` c ON e.`Category` = c.`Id`
                WHERE e.`ID` = ?
            ");
            $stmt->execute([$id]);
            $exam = $stmt->fetch();
            
            if ($exam) {
                // Преобразуем типы
                $exam['id'] = (int)$exam['id'];
                $exam['duration'] = (int)$exam['duration'];
                if (isset($exam['examiner_id'])) {
                    $exam['examiner_id'] = (int)$exam['examiner_id'];
                }
                if (isset($exam['category_id'])) {
                    $exam['category_id'] = (int)$exam['category_id'];
                }
            }
            
            return $exam ?: null;
        } catch (PDOException $e) {
            error_log("Database getExamById error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Получить или создать категорию
     */
    private function getOrCreateCategory($categoryName) {
        try {
            // Сначала пробуем найти существующую категорию
            $stmt = $this->pdo->prepare("SELECT `Id` FROM `category` WHERE `Name` = ?");
            $stmt->execute([$categoryName]);
            $category = $stmt->fetch();
            
            if ($category) {
                return (int)$category['Id'];
            }
            
            // Если категория не найдена, создаем новую
            $stmt = $this->pdo->prepare("INSERT INTO `category` (`Name`) VALUES (?)");
            $stmt->execute([$categoryName]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Database getOrCreateCategory error: " . $e->getMessage());
            throw new Exception("Ошибка при работе с категорией: " . $e->getMessage());
        }
    }
    
    /**
     * Получить или создать экзаменатора
     */
    private function getOrCreateExaminer($examinerName) {
        try {
            // Парсим имя и фамилию
            $parts = explode(' ', trim($examinerName), 2);
            $name = $parts[0];
            $surname = isset($parts[1]) ? $parts[1] : '';
            
            if (empty($surname)) {
                // Если фамилии нет, используем имя как фамилию
                $surname = $name;
            }
            
            // Пробуем найти существующего экзаменатора
            $stmt = $this->pdo->prepare("SELECT `Id` FROM `examier` WHERE `Name` = ? AND `Surname` = ?");
            $stmt->execute([$name, $surname]);
            $examiner = $stmt->fetch();
            
            if ($examiner) {
                return (int)$examiner['Id'];
            }
            
            // Если экзаменатор не найден, создаем нового
            $stmt = $this->pdo->prepare("INSERT INTO `examier` (`Name`, `Surname`) VALUES (?, ?)");
            $stmt->execute([$name, $surname]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Database getOrCreateExaminer error: " . $e->getMessage());
            throw new Exception("Ошибка при работе с экзаменатором: " . $e->getMessage());
        }
    }
    
    /**
     * Добавить новый экзамен
     */
    public function addExam($examData) {
        try {
            $this->pdo->beginTransaction();
            
            // Получаем или создаем категорию
            $categoryId = $this->getOrCreateCategory($examData['category']);
            
            // Получаем или создаем экзаменатора
            $examinerId = $this->getOrCreateExaminer($examData['examiner']);
            
            // Определяем ID экзамена
            $examId = isset($examData['id']) && $examData['id'] > 0 ? (int)$examData['id'] : null;
            
            // Формируем дату и время
            $dateTime = $examData['date'] . ' ' . ($examData['time'] ?? '00:00:00');
            if (strlen($dateTime) == 10) {
                $dateTime .= ' 00:00:00';
            }
            
            if ($examId) {
                // Если указан ID, проверяем, не существует ли уже такой экзамен
                $stmt = $this->pdo->prepare("SELECT `ID` FROM `eksamid` WHERE `ID` = ?");
                $stmt->execute([$examId]);
                if ($stmt->fetch()) {
                    $this->pdo->rollBack();
                    throw new Exception("Экзамен с ID {$examId} уже существует");
                }
                
                $stmt = $this->pdo->prepare("
                    INSERT INTO `eksamid` (`ID`, `Datee`, `Place`, `Duration`, `Examier`, `Category`) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $examId,
                    $dateTime,
                    $examData['place'],
                    (int)$examData['duration'],
                    $examinerId,
                    $categoryId
                ]);
            } else {
                $stmt = $this->pdo->prepare("
                    INSERT INTO `eksamid` (`Datee`, `Place`, `Duration`, `Examier`, `Category`) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $dateTime,
                    $examData['place'],
                    (int)$examData['duration'],
                    $examinerId,
                    $categoryId
                ]);
                $examId = (int)$this->pdo->lastInsertId();
            }
            
            $this->pdo->commit();
            return ['status' => 'created', 'id' => $examId];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Database addExam error: " . $e->getMessage());
            throw new Exception("Ошибка при добавлении экзамена: " . $e->getMessage());
        }
    }
    
    /**
     * Обновить экзамен
     */
    public function updateExam($id, $examData) {
        try {
            $this->pdo->beginTransaction();
            
            // Получаем или создаем категорию, если она указана
            if (isset($examData['category'])) {
                $categoryId = $this->getOrCreateCategory($examData['category']);
                $examData['category_id'] = $categoryId;
            }
            
            // Получаем или создаем экзаменатора, если он указан
            if (isset($examData['examiner'])) {
                $examinerId = $this->getOrCreateExaminer($examData['examiner']);
                $examData['examiner_id'] = $examinerId;
            }
            
            // Формируем SQL запрос
            $fields = [];
            $values = [];
            
            if (isset($examData['date']) || isset($examData['time'])) {
                // Если указана дата, используем её, иначе получаем текущую дату из базы
                if (isset($examData['date'])) {
                    $date = $examData['date'];
                    $time = $examData['time'] ?? '00:00:00';
                } else {
                    // Если только время, получаем текущую дату из базы
                    $currentStmt = $this->pdo->prepare("SELECT `Datee` FROM `eksamid` WHERE `ID` = ?");
                    $currentStmt->execute([$id]);
                    $current = $currentStmt->fetch();
                    if ($current) {
                        $currentDateTime = new DateTime($current['Datee']);
                        $date = $currentDateTime->format('Y-m-d');
                        $time = $examData['time'];
                    } else {
                        throw new Exception("Экзамен не найден для обновления времени");
                    }
                }
                
                $dateTime = $date . ' ' . $time;
                if (strlen($dateTime) == 10) {
                    $dateTime .= ' 00:00:00';
                }
                $fields[] = "`Datee` = ?";
                $values[] = $dateTime;
            }
            
            if (isset($examData['place'])) {
                $fields[] = "`Place` = ?";
                $values[] = $examData['place'];
            }
            
            if (isset($examData['duration'])) {
                $fields[] = "`Duration` = ?";
                $values[] = (int)$examData['duration'];
            }
            
            if (isset($examData['examiner_id'])) {
                $fields[] = "`Examier` = ?";
                $values[] = $examData['examiner_id'];
            }
            
            if (isset($examData['category_id'])) {
                $fields[] = "`Category` = ?";
                $values[] = $examData['category_id'];
            }
            
            if (empty($fields)) {
                $this->pdo->rollBack();
                throw new Exception("Нет данных для обновления");
            }
            
            $values[] = $id;
            $sql = "UPDATE `eksamid` SET " . implode(", ", $fields) . " WHERE `ID` = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);
            
            if ($stmt->rowCount() === 0) {
                $this->pdo->rollBack();
                return ['status' => 'error', 'message' => 'Экзамен не найден'];
            }
            
            $this->pdo->commit();
            return ['status' => 'updated'];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Database updateExam error: " . $e->getMessage());
            throw new Exception("Ошибка при обновлении экзамена: " . $e->getMessage());
        }
    }
    
    /**
     * Обновить только поле examiner
     */
    public function updateExaminer($id, $examiner) {
        try {
            $this->pdo->beginTransaction();
            
            // Получаем или создаем экзаменатора
            $examinerId = $this->getOrCreateExaminer($examiner);
            
            $stmt = $this->pdo->prepare("UPDATE `eksamid` SET `Examier` = ? WHERE `ID` = ?");
            $stmt->execute([$examinerId, $id]);
            
            if ($stmt->rowCount() === 0) {
                $this->pdo->rollBack();
                return ['status' => 'error', 'message' => 'Экзамен не найден'];
            }
            
            $this->pdo->commit();
            return ['status' => 'examiner updated'];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Database updateExaminer error: " . $e->getMessage());
            throw new Exception("Ошибка при обновлении экзаменатора: " . $e->getMessage());
        }
    }
    
    /**
     * Удалить экзамен
     */
    public function deleteExam($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `eksamid` WHERE `ID` = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                return ['status' => 'deleted'];
            }
            
            return ['status' => 'error', 'message' => 'Экзамен не найден'];
        } catch (PDOException $e) {
            error_log("Database deleteExam error: " . $e->getMessage());
            throw new Exception("Ошибка при удалении экзамена: " . $e->getMessage());
        }
    }
    
    /**
     * Получить все категории
     */
    public function getAllCategories() {
        try {
            $stmt = $this->pdo->query("SELECT `Id`, `Name` FROM `category` ORDER BY `Name`");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database getAllCategories error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Добавить категорию
     */
    public function addCategory($name) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO `category` (`Name`) VALUES (?)");
            $stmt->execute([$name]);
            return ['status' => 'created', 'id' => (int)$this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            error_log("Database addCategory error: " . $e->getMessage());
            throw new Exception("Ошибка при добавлении категории: " . $e->getMessage());
        }
    }
    
    /**
     * Получить всех экзаменаторов
     */
    public function getAllExaminers() {
        try {
            $stmt = $this->pdo->query("SELECT `Id`, `Name`, `Surname`, CONCAT(`Name`, ' ', `Surname`) as `FullName` FROM `examier` ORDER BY `Surname`, `Name`");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database getAllExaminers error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Добавить экзаменатора
     */
    public function addExaminer($name, $surname) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO `examier` (`Name`, `Surname`) VALUES (?, ?)");
            $stmt->execute([$name, $surname]);
            return ['status' => 'created', 'id' => (int)$this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            error_log("Database addExaminer error: " . $e->getMessage());
            throw new Exception("Ошибка при добавлении экзаменатора: " . $e->getMessage());
        }
    }
    
    /**
     * Получить пользователя по имени
     */
    public function getUserByUsername($username) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM `users` WHERE `Username` = ?");
            $stmt->execute([$username]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Database getUserByUsername error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Создать нового пользователя
     */
    public function createUser($username, $email, $password, $fullName = '') {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT INTO `users` (`Username`, `Email`, `Password`, `FullName`) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword, $fullName]);
            return ['status' => 'created', 'id' => (int)$this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            error_log("Database createUser error: " . $e->getMessage());
            throw new Exception("Ошибка при создании пользователя: " . $e->getMessage());
        }
    }
    
    /**
     * Зарегистрировать пользователя на экзамен
     */
    public function registerForExam($userId, $examId) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO `exam_registrations` (`UserId`, `ExamId`) VALUES (?, ?)");
            $stmt->execute([$userId, $examId]);
            return ['status' => 'registered', 'id' => (int)$this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            // Если уже зарегистрирован, возвращаем ошибку
            if ($e->getCode() == 23000) {
                throw new Exception("Вы уже зарегистрированы на этот экзамен");
            }
            error_log("Database registerForExam error: " . $e->getMessage());
            throw new Exception("Ошибка при регистрации на экзамен: " . $e->getMessage());
        }
    }
    
    /**
     * Отменить регистрацию на экзамен
     */
    public function cancelRegistration($userId, $examId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `exam_registrations` WHERE `UserId` = ? AND `ExamId` = ?");
            $stmt->execute([$userId, $examId]);
            return ['status' => 'cancelled'];
        } catch (PDOException $e) {
            error_log("Database cancelRegistration error: " . $e->getMessage());
            throw new Exception("Ошибка при отмене регистрации: " . $e->getMessage());
        }
    }
    
    /**
     * Получить регистрации пользователя
     */
    public function getUserRegistrations($userId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    er.`Id` as registration_id,
                    er.`RegisteredAt`,
                    er.`Status`,
                    e.`ID` as exam_id,
                    DATE_FORMAT(e.`Datee`, '%Y-%m-%d') as date,
                    TIME(e.`Datee`) as time,
                    e.`Place`,
                    e.`Duration`,
                    CONCAT(ex.`Name`, ' ', ex.`Surname`) as examiner,
                    c.`Name` as category
                FROM `exam_registrations` er
                JOIN `eksamid` e ON er.`ExamId` = e.`ID`
                LEFT JOIN `examier` ex ON e.`Examier` = ex.`Id`
                LEFT JOIN `category` c ON e.`Category` = c.`Id`
                WHERE er.`UserId` = ?
                ORDER BY e.`Datee` DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database getUserRegistrations error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Получить все регистрации на экзамен (для админа)
     */
    public function getAllRegistrations() {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    er.`Id` as registration_id,
                    er.`RegisteredAt`,
                    er.`Status`,
                    u.`Id` as user_id,
                    u.`Username`,
                    u.`FullName`,
                    u.`Email`,
                    e.`ID` as exam_id,
                    DATE_FORMAT(e.`Datee`, '%Y-%m-%d') as date,
                    TIME(e.`Datee`) as time,
                    e.`Place`,
                    CONCAT(ex.`Name`, ' ', ex.`Surname`) as examiner,
                    c.`Name` as category
                FROM `exam_registrations` er
                JOIN `users` u ON er.`UserId` = u.`Id`
                JOIN `eksamid` e ON er.`ExamId` = e.`ID`
                LEFT JOIN `examier` ex ON e.`Examier` = ex.`Id`
                LEFT JOIN `category` c ON e.`Category` = c.`Id`
                ORDER BY e.`Datee` DESC, er.`RegisteredAt` DESC
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database getAllRegistrations error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Проверить, зарегистрирован ли пользователь на экзамен
     */
    public function isUserRegistered($userId, $examId) {
        try {
            $stmt = $this->pdo->prepare("SELECT `Id` FROM `exam_registrations` WHERE `UserId` = ? AND `ExamId` = ?");
            $stmt->execute([$userId, $examId]);
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            error_log("Database isUserRegistered error: " . $e->getMessage());
            return false;
        }
    }
}

