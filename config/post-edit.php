<?php
require_once '../config/db.php';
require_once '../config/auth.php';
ensureAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $expires_at = $_POST['expires_at'] ?: null;
    $pinned = isset($_POST['pinned']) ? 1 : 0;

    $mediaArray = json_decode($post['media'], true) ?: [];

    if (!empty($_FILES['media']['name'][0])) {
        $uploadDir = __DIR__ . '/../public/uploads/' . date('Y/m/');
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        foreach ($_FILES['media']['tmp_name'] as $i => $tmp) {
            $ext = pathinfo($_FILES['media']['name'][$i], PATHINFO_EXTENSION);
            $filename = bin2hex(random_bytes(8)) . '.' . $ext;
            move_uploaded_file($tmp, $uploadDir . $filename);
            $mediaArray[] = [
                'type' => mime_content_type($uploadDir . $filename),
                'url' => '/uploads/' . date('Y/m/') . $filename,
                'filename' => $filename
            ];
        }
    }

    $stmt = $pdo->prepare("UPDATE posts SET title = ?, description = ?, media = ?, pinned = ?, expires_at = ? WHERE id = ?");
    $stmt->execute([$title, $description, json_encode($mediaArray), $pinned, $expires_at, $id]);

    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta chars
