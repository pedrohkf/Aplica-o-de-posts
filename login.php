<?php
// login.php
require 'config.php';

// se já logado, redireciona
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Usuário e senha são obrigatórios.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            // autenticação ok
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Usuário ou senha inválidos.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title>
<link rel="stylesheet" href="assets/css/styles.css"></head>
<body>
  <main class="container form-container">
    <h1>Entrar</h1>
    <?php if ($error): ?><p class="error"><?php echo htmlentities($error); ?></p><?php endif; ?>
    <form method="post">
      <label>Usuário<input type="text" name="username" required></label>
      <label>Senha<input type="password" name="password" required></label>
      <div class="form-actions">
        <button class="btn primary" type="submit">Entrar</button>
        <a href="index.php" class="btn">Voltar</a>
      </div>
    </form>
  </main>
</body>
</html>
