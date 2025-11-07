<?php
// create_admin.php
// Uso: acesse este arquivo no navegador OU rode via CLI php create_admin.php
// Ele pedirá usuário e senha via prompt no CLI, ou usa parâmetros GET/POST no navegador.
// Após criar, delete este arquivo por segurança.

if (php_sapi_name() === 'cli') {
    // CLI mode
    echo "Criar usuário admin (CLI)\nUsername: ";
    $u = trim(fgets(STDIN));
    echo "Senha: ";
    // não é possível esconder no STDIN simples; digite a senha normalmente
    $p = trim(fgets(STDIN));

    if ($u === '' || $p === '') {
        echo "Usuário e senha obrigatórios.\n";
        exit(1);
    }

    require 'config.php';
    $hash = password_hash($p, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (:u, :h)");
    try {
        $stmt->execute([':u'=>$u, ':h'=>$hash]);
        echo "Usuário criado com sucesso: {$u}\n";
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage() . "\n";
    }
    exit;
}

// Web mode (simples form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'config.php';
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if ($u === '' || $p === '') {
        $error = "Usuário e senha obrigatórios.";
    } else {
        $hash = password_hash($p, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (:u, :h)");
        try {
            $stmt->execute([':u'=>$u, ':h'=>$hash]);
            $success = "Usuário criado com sucesso: " . htmlentities($u) . ". Apague este arquivo após uso.";
        } catch (Exception $e) {
            $error = "Erro ao criar usuário: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Criar Admin</title>
<link rel="stylesheet" href="assets/css/styles.css"></head>
<body>
  <main class="container form-container">
    <h1>Criar usuário Admin</h1>
    <?php if (!empty($error)): ?><p class="error"><?php echo htmlentities($error); ?></p><?php endif; ?>
    <?php if (!empty($success)): ?><p class="success"><?php echo htmlentities($success); ?></p><?php endif; ?>
    <form method="post">
      <label>Usuário<input type="text" name="username" required></label>
      <label>Senha<input type="password" name="password" required></label>
      <div class="form-actions">
        <button class="btn primary" type="submit">Criar</button>
      </div>
    </form>
    <p><strong>Atenção:</strong> depois de criar o admin, apague este arquivo (por segurança).</p>
  </main>
</body>
</html>
