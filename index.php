<?php
require 'config.php';

// Seleciona posts não expirados (ou sem data de expiração)
// Ordem: pinned primeiro, depois por created_at desc
$now = date('Y-m-d H:i:s');

$sql = "SELECT * FROM posts 
        WHERE (expire_at IS NULL OR expire_at > :now)
        ORDER BY pinned DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':now' => $now]);
$posts = $stmt->fetchAll();

// busca mídias para cada post
$mediaStmt = $pdo->prepare("SELECT * FROM post_media WHERE post_id = :pid ORDER BY ord ASC, id ASC");
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mural de Postagens</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header class="topbar">
        <h1>Mural de Postagens</h1>
        <nav>
            <?php if (is_logged_in()): ?>
                <a href="create_post.php" class="btn">Criar Post</a>
                <a href="logout.php" class="btn">Sair (<?php echo htmlentities($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn">Entrar</a>
            <?php endif; ?>
        </nav>

    </header>

    <main class="container">
        <?php if (empty($posts)): ?>
            <p class="empty">Nenhuma postagem ativa no momento.</p>
        <?php endif; ?>

        <div class="cards">
            <?php foreach ($posts as $post): ?>
                <?php
                $mediaStmt->execute([':pid' => $post['id']]);
                $medias = $mediaStmt->fetchAll();
                $isPinned = $post['pinned'] ? true : false;
                $expire_label = $post['expire_at'] ? date('d/m/Y H:i', strtotime($post['expire_at'])) : 'Sem expiração';
                ?>
                <article class="card <?php echo $isPinned ? 'pinned' : ''; ?>">
                    <div class="card-header">
                        <h2><?php echo htmlentities($post['title']); ?></h2>
                        <?php if ($isPinned): ?><span class="pin">📌 Fixado</span><?php endif; ?>
                    </div>

                    <?php if (!empty($medias)): ?>
                        <div class="carousel" data-post="<?php echo $post['id']; ?>">
                            <button class="carousel-prev" aria-label="Anterior">‹</button>
                            <div class="carousel-track">
                                <?php foreach ($medias as $m):
                                    $url = !empty($m['link']) ? $m['link'] : 'uploads/' . rawurlencode($m['filename']);
                                    $isImage = preg_match('/^image\//', $m['mime']) || preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $url);
                                    
                                ?>
                                    <div class="carousel-item">
                                        <?php if ($isImage): ?>
                                            <img src="<?php echo $url; ?>" alt="">
                                        <?php else: ?>
                                            <a href="<?php echo $url; ?>" target="_blank" class="file-link">Abrir arquivo</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-next" aria-label="Próximo">›</button>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <p><?php echo nl2br(htmlentities($post['description'])); ?></p>
                    </div>

                    <div class="card-footer">
                        <small>Publicado: <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></small>
                        <small>Expira: <?php echo $expire_label; ?></small>
                        <div class="card-actions">
                            <?php if (is_logged_in()): ?>
                                <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="link">Editar</a>
                                <a href="delete_post.php?id=<?php echo $post['id']; ?>" class="link link-danger" onclick="return confirm('Confirma exclusão deste post?')">Excluir</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="assets/js/carousel.js"></script>
</body>

</html>