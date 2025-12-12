<?php

session_start();

require_once __DIR__ . "/database_handler.php";

/**
 * Проверка, авторизован ли пользователь
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Проверка, является ли пользователь администратором
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Получить текущего пользователя
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'email' => $_SESSION['email'],
        'full_name' => $_SESSION['full_name'] ?? '',
        'role' => $_SESSION['user_role']
    ];
}

/**
 * Требовать авторизацию
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Требовать права администратора
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php");
        exit;
    }
}

/**
 * Вход пользователя
 */
function loginUser($username, $password) {
    try {
        $db = new DatabaseHandler();
        $user = $db->getUserByUsername($username);
        
        if ($user && password_verify($password, $user['Password'])) {
            $_SESSION['user_id'] = $user['Id'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['email'] = $user['Email'];
            $_SESSION['full_name'] = $user['FullName'] ?? '';
            $_SESSION['user_role'] = $user['Role'];
            return true;
        }
        return false;
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

/**
 * Выход пользователя
 */
function logoutUser() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

/**
 * Регистрация нового пользователя
 */
function registerUser($username, $email, $password, $fullName = '') {
    try {
        $db = new DatabaseHandler();
        return $db->createUser($username, $email, $password, $fullName);
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        throw $e;
    }
}

