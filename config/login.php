<?php
require_once '../config/db.php';
require_once '../config/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if (login($pdo, $email, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Email ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Login Admin</title>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
<div class="w-full max-w-sm p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Login Admin</h2>
    <?php if (!empty($error)) echo "<p class='text-red-500 mb-2'>$error</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required class="w-full mb-2 p-2 border rounded">
        <input type="password" name="password" placeholder="Senha" required class="w-full mb-4 p-2 border rounded">
        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded">Entrar</button>
    </form>
</div>
</body>
</html>
