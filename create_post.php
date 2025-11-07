<?php
require 'config.php';
require_login();

?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Criar Post</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="topbar">
    <h1>Criar Postagem</h1>
    <nav>
      <a href="index.php" class="btn">Voltar ao Mural</a>
    </nav>
  </header>

  <main class="container form-container">
    <form action="upload_handler.php" method="post" enctype="multipart/form-data">
      <label>
        Título
        <input type="text" name="title" required maxlength="255">
      </label>

      <label>
        Descrição
        <textarea name="description" rows="6"></textarea>
      </label>

      <label>
        Mídias (imagens/arquivos). Você pode selecionar múltiplos arquivos.
        <input type="file" name="media_files[]" multiple>
      </label>

      <label>
        Links de imagens (URLs externas) — separe por vírgulas
        <input type="text" name="image_links" placeholder="Ex: https://site.com/img1.jpg, https://site.com/img2.png">
      </label>


      <label>
        Data de expiração (opcional)
        <input type="datetime-local" name="expire_at">
      </label>

      <label class="inline">
        <input type="checkbox" name="pinned" value="1"> Fixar no topo
      </label>

      <div class="form-actions">
        <button type="submit" class="btn primary">Publicar</button>
        <a href="index.php" class="btn">Cancelar</a>
      </div>
    </form>
  </main>
</body>
</html>
