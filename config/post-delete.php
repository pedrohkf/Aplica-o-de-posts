<?php
require_once '../config/db.php';
require_once '../config/auth.php';
ensureAdmin();

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("SELECT media FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if ($post) {
        $mediaArray = json_decode($post['media'], true) ?: [];
        foreach ($mediaArray as $file) {
            $path = __DIR__ . '/../public/uploads/' . basename($file['url']);
            if (file_exists($path)) unlink($path);
        }
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header('Location: dashboard.php');
exit;
?>
