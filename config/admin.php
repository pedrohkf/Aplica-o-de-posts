<?php
require_once '../config/db.php';
require_once '../config/auth.php';
ensureAdmin();

$stmt = $pdo->query("SELECT * FROM posts ORDER BY pinned DESC, created_at DESC");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Dashboard Admin</title>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="p-6">
    <h1 class="text-3xl font-bold mb-4">Painel Admin</h1>
    <a href="post-create.php" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Criar Post</a>
    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded mb-4 inline-block">Sair</a>
    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 text-left">ID</th>
                <th class="p-2 text-left">Título</th>
                <th class="p-2 text-left">Expira</th>
                <th class="p-2 text-left">Pinned</th>
                <th class="p-2 text-left">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
            <tr class="border-b">
                <td class="p-2"><?= $post['id'] ?></td>
                <td class="p-2"><?= htmlspecialchars($post['title']) ?></td>
                <td class="p-2"><?= $post['expires_at'] ?? '-' ?></td>
                <td class="p-2"><?= $post['pinned'] ? 'Sim' : 'Não' ?></td>
                <td class="p-2">
                    <a href="post-edit.php?id=<?= $post['id'] ?>" class="text-blue-500 mr-2">Editar</a>
                    <a href="post-delete.php?id=<?= $post['id'] ?>" class="text-red-500" onclick="return confirm('Deseja excluir?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
