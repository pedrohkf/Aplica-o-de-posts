<?php
require 'config.php';
require_login();


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// buscar post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();
if (!$post) {
    die('Post não encontrado.');
}

// tratar submissão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $expire_at = !empty($_POST['expire_at']) ? $_POST['expire_at'] : null;
    $pinned = isset($_POST['pinned']) ? 1 : 0;

    if ($title === '') {
        $error = "Título obrigatório.";
    } else {
      $upd = $pdo->prepare("UPDATE posts 
      SET title = :t, description = :d, expire_at = :e, pinned = :p, updated_at = NOW() 
      WHERE id = :id");
    
        $upd->execute([':t'=>$title, ':d'=>$description, ':e'=>$expire_at, ':p'=>$pinned, ':id'=>$id]);

        // remover mídias selecionadas
        if (!empty($_POST['remove_media']) && is_array($_POST['remove_media'])) {
            $rmIds = array_map('intval', $_POST['remove_media']);
            if (!empty($rmIds)) {
                // buscar arquivos e apagar do disco
                $in = implode(',', array_fill(0, count($rmIds), '?'));
                $sel = $pdo->prepare("SELECT filename FROM post_media WHERE id IN ($in)");
                $sel->execute($rmIds);
                foreach ($sel->fetchAll() as $r) {
                    $f = UPLOAD_DIR . $r['filename'];
                    if (file_exists($f)) @unlink($f);
                }
                $del = $pdo->prepare("DELETE FROM post_media WHERE id IN ($in)");
                $del->execute($rmIds);
            }
        }

        // tratar novos uploads (reusa lógica do upload_handler)
        if (!empty($_FILES['media_files']) && is_array($_FILES['media_files']['name'])) {
            $allowedMime = [
                'image/jpeg', 'image/png', 'image/gif', 'image/webp',
                'application/pdf', 'application/zip', 'text/plain'
            ];
            $files = $_FILES['media_files'];
            // obter última ord atual para este post
            $ordRow = $pdo->prepare("SELECT COALESCE(MAX(ord), -1) AS m FROM post_media WHERE post_id = :pid");
            $ordRow->execute([':pid' => $id]);
            $mrow = $ordRow->fetch();
            $ord = $mrow ? ($mrow['m'] + 1) : 0;

            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
                $tmp = $files['tmp_name'][$i];
                $name = basename($files['name'][$i]);
                $mime = mime_content_type($tmp) ?: 'application/octet-stream';

                if (!in_array($mime, $allowedMime)) continue;
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $safeName = bin2hex(random_bytes(8)) . ($ext ? '.' . $ext : '');
                $dest = UPLOAD_DIR . $safeName;

                if (move_uploaded_file($tmp, $dest)) {
                    $ins = $pdo->prepare("INSERT INTO post_media (post_id, filename, mime, ord) VALUES (:pid, :fn, :mime, :ord)");
                    $ins->execute([':pid' => $id, ':fn' => $safeName, ':mime' => $mime, ':ord' => $ord++]);
                }
            }
        }

        header('Location: index.php');
        exit;
    }
}

// buscar mídias
$mediaStmt = $pdo->prepare("SELECT * FROM post_media WHERE post_id = :pid ORDER BY ord ASC, id ASC");
$mediaStmt->execute([':pid' => $id]);
$medias = $mediaStmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Editar Post</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="topbar">
    <h1>Editar Postagem</h1>
    <nav>
      <a href="index.php" class="btn">Voltar</a>
    </nav>
  </header>

  <main class="container form-container">
    <?php if (!empty($error)): ?><p class="error"><?php echo htmlentities($error); ?></p><?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
      <label>
        Título
        <input type="text" name="title" required maxlength="255" value="<?php echo htmlentities($post['title']); ?>">
      </label>

      <label>
        Descrição
        <textarea name="description" rows="6"><?php echo htmlentities($post['description']); ?></textarea>
      </label>

      <label>
        Mídias atuais (marque para remover)
        <div class="existing-media">
          <?php foreach ($medias as $m): 
            $url = 'uploads/' . rawurlencode($m['filename']);
            $isImage = preg_match('/^image\//', $m['mime']);
          ?>
            <div class="media-item">
              <?php if ($isImage): ?>
                <img src="<?php echo $url; ?>" alt="">
              <?php else: ?>
                <a href="<?php echo $url; ?>" target="_blank">Arquivo</a>
              <?php endif; ?>
              <label><input type="checkbox" name="remove_media[]" value="<?php echo $m['id']; ?>"> Remover</label>
            </div>
          <?php endforeach; ?>
        </div>
      </label>

      <label>
        Adicionar novas mídias
        <input type="file" name="media_files[]" multiple>
      </label>

      <label>
        Data de expiração (opcional)
        <input type="datetime-local" name="expire_at" value="<?php echo $post['expire_at'] ? date('Y-m-d\TH:i', strtotime($post['expire_at'])) : ''; ?>">
      </label>

      <label class="inline">
        <input type="checkbox" name="pinned" value="1" <?php echo $post['pinned'] ? 'checked' : ''; ?>> Fixar no topo
      </label>

      <div class="form-actions">
        <button type="submit" class="btn primary">Salvar</button>
        <a href="index.php" class="btn">Cancelar</a>
      </div>
    </form>
  </main>
</body>
</html>
