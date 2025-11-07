<?php
// config.php (atualizado para autenticação mínima)
// Ajuste conforme seu ambiente
$DB_HOST = 'localhost';
$DB_NAME = 'postapp';
$DB_USER = 'root';
$DB_PASS = '';

// pasta de uploads (relativa à raiz deste projeto)
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('BASE_URL', '/postapp'); // ajuste conforme caminho público (sem barra no final)

// cria uploads se não existir
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Inicia sessão (session cookie seguro em produção)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexão PDO
try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// Helper: verifica se usuário está logado
function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

// Helper: protege rota (redireciona para login se não estiver)
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
