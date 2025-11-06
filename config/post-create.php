<?php
require_once '../config/db.php';
require_once '../config/auth.php';
ensureAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $expires_at = $_POST['expires_at'] ?: null;
    $pinned = isset($_POST['pinned']) ? 1 : 0;

    $mediaArray = [];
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

    $stmt = $pdo->prepare("INSERT INTO posts (title, description, media, pinned, expires_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, json_encode($mediaArray), $pinned, $expires_at]);

    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Criar Post</title>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<h1 class="text-3xl font-bold mb-4">Criar Postagem</h1>
<form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
    <input type="text" name="title" placeholder="Título" required class="w-full mb-2 p-2 border rounded">
    <textarea name="description" placeholder="Descrição" class="w-full mb-2 p-2 border rounded"></textarea>
    <input type="file" name="media[]" multiple class="w-full mb-2">
    <input type="datetime-local" name="expires_at" class="w-full mb-2 p-2 border rounded">
    <label class="inline-flex items-center mb-2">
        <input type="checkbox" name="pinned" class="mr-2"> Fixar no topo
    </label>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Salvar</button>
</form>
</body>
</html>
