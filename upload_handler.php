<?php
require 'config.php';
require_login();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create_post.php");
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$expire_at = !empty($_POST['expire_at']) ? $_POST['expire_at'] : null;
$pinned = isset($_POST['pinned']) && $_POST['pinned'] == '1' ? 1 : 0;
$image_links_raw = trim($_POST['image_links'] ?? '');

// Validação
if ($title === '') {
    die("Título é obrigatório.");
}

// Criar post
$stmt = $pdo->prepare("
    INSERT INTO posts (title, description, expire_at, pinned, created_at, updated_at)
    VALUES (:title, :description, :expire_at, :pinned, NOW(), NOW())
");
$stmt->execute([
    ':title' => $title,
    ':description' => $description,
    ':expire_at' => $expire_at,
    ':pinned' => $pinned
]);

$post_id = $pdo->lastInsertId();

// Inserir links externos (se houver)
if ($image_links_raw !== '') {
    $links = array_filter(array_map('trim', explode(',', $image_links_raw)));

    foreach ($links as $link) {
        if (!filter_var($link, FILTER_VALIDATE_URL)) {
            continue; // Ignora links inválidos
        }

        $filename = basename(parse_url($link, PHP_URL_PATH));
        $stmt2 = $pdo->prepare("
            INSERT INTO post_media (post_id, filename, mime, link, uploaded_at)
            VALUES (:post_id, :filename, :mime, :link, NOW())
        ");
        $stmt2->execute([
            ':post_id' => $post_id,
            ':filename' => $filename,
            ':mime' => 'external',
            ':link' => $link
        ]);
    }
}

// Processar uploads de arquivos
if (!empty($_FILES['media_files']['name']) && is_array($_FILES['media_files']['name'])) {
    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    foreach ($_FILES['media_files']['name'] as $i => $original_name) {
        $error = $_FILES['media_files']['error'][$i];

        if ($error !== UPLOAD_ERR_OK) {
            continue; // Pula arquivos com erro
        }

        $tmp_name = $_FILES['media_files']['tmp_name'][$i];
        $safe_name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', $original_name);
        $destination = $upload_dir . $safe_name;

        if (move_uploaded_file($tmp_name, $destination)) {
            $mime_type = mime_content_type($destination);
            $stmt3 = $pdo->prepare("
                INSERT INTO post_media (post_id, filename, mime, link, uploaded_at)
                VALUES (:post_id, :filename, :mime, NULL, NOW())
            ");
            $stmt3->execute([
                ':post_id' => $post_id,
                ':filename' => $safe_name,
                ':mime' => $mime_type
            ]);
        }
    }
}

// Redirecionar após sucesso
header("Location: index.php");
exit;
