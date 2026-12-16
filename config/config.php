<?php
declare(strict_types=1);
const DB_HOST = '127.0.0.1';
const DB_NAME = 'veranza_premium';
const DB_USER = 'root';
const DB_PASS = '';
const SITE_NAME = 'VÉRANZA';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function db(): PDO {
 static $pdo = null;
 if ($pdo instanceof PDO) return $pdo;
 $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
 return $pdo;
}
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function is_admin(): bool { return !empty($_SESSION['vz_admin']); }
function require_admin(): void { if (!is_admin()) { header('Location: login.php'); exit; } }
