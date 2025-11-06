<?php
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM posts WHERE expires_at IS NULL OR expires_at > NOW() ORDER BY pinned DESC, created_at DESC LIMIT 30");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Mural de Postagens</title>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<h1 class="text-3xl font-bold mb-6">Mural de Postagens</h1>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($posts as $post): 
        $media = json_decode($post['media'], true) ?: [];
        $firstMedia = $media[0]['url'] ?? '';
    ?>
    <div class="bg-white rounded shadow p-4">
        <?php if($firstMedia): ?>
            <img src="<?= $firstMedia ?>" alt="" class="w-full h-48 object-cover rounded mb-2">
        <?php endif; ?>
        <h2 class="text-xl font-semibold mb-1"><?= htmlspecialchars($post['title']) ?></h2>
        <p class="text-gray-600 mb-2 line-clamp-3"><?= htmlspecialchars($post['description']) ?></p>
        <div class="text-xs text-gray-500 mb-2">Expira: <?= $post['expires_at'] ?? '-' ?></div>
        <?php if(count($media) > 1): ?>
            <a href="post.php?id=<?= $post['id'] ?>" class="text-blue-500 text-sm">Ver mais mídias</a>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>
