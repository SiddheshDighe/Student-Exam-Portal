<?php
// ---- Settings: change these to match your XAMPP / MySQL setup ----
const DB_HOST = 'localhost';
const DB_NAME = 'exam_db';
const DB_USER = 'root';
const DB_PASS = '';          // XAMPP default is empty

const EXAM_QUESTIONS = 5;    // how many random questions per exam
const EXAM_SECONDS   = 120;  // time limit in seconds

session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
