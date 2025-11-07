<?php
require 'config.php';
require_login();


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// buscar mídias para apagar arquivos
$sel = $pdo->prepare("SELECT filename FROM post_media WHERE post_id = :pid");
$sel->execute([':pid' => $id]);
foreach ($sel->fetchAll() as $r) {
    $f = UPLOAD_DIR . $r['filename'];
    if (file_exists($f)) @unlink($f);
}

// deletar post (cascade apaga post_media por foreign key)
$del = $pdo->prepare("DELETE FROM posts WHERE id = :id");
$del->execute([':id' => $id]);

header('Location: index.php');
exit;
