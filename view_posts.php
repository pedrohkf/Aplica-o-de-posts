<?php
require 'config.php';

// Buscar posts ativos (não expirados ou sem data de expiração)
$now = date('Y-m-d H:i:s');
$sql = "SELECT * FROM posts 
        WHERE (expire_at IS NULL OR expire_at > :now)
        ORDER BY pinned DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':now' => $now]);
$posts = $stmt->fetchAll();

// Preparar statement para buscar mídias de cada post
$mediaStmt = $pdo->prepare("SELECT * FROM post_media WHERE post_id = :pid ORDER BY ord ASC, id ASC");
?>
<!doctype html>
<html lang="pt-BR" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Postagens</title>
  <!-- Importa Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Custom scrollbar para carrossel */
    #carousel::-webkit-scrollbar {
      height: 8px;
    }
    #carousel::-webkit-scrollbar-thumb {
      background-color: #6366F1; /* indigo-500 */
      border-radius: 4px;
    }
    #carousel::-webkit-scrollbar-track {
      background-color: #E0E7FF; /* indigo-100 */
      border-radius: 4px;
    }
  </style>
</head>

<body class="bg-gradient-to-r from-blue-50 to-indigo-50 font-sans text-gray-800">

<header class="bg-white shadow-md sticky top-0 z-20">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-indigo-700">Postagens Recentes</h1>
    <nav>
      <a href="index.php" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">Painel Administrativo</a>
    </nav>
  </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-10">

  <section class="relative group">
    <!-- Botão Anterior -->
    <button aria-label="Anterior" id="prevBtn" class="absolute top-1/2 -left-8 transform -translate-y-1/2 bg-indigo-600 text-white p-3 rounded-full shadow-lg opacity-60 hover:opacity-100 transition z-10 hidden sm:flex items-center justify-center">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    </button>

    <!-- Carrossel -->
    <div id="carousel" class="flex space-x-6 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-thin scrollbar-thumb-indigo-500 scrollbar-track-indigo-100">
      <?php foreach ($posts as $post): ?>
        <?php
          $mediaStmt->execute([':pid' => $post['id']]);
          $medias = $mediaStmt->fetchAll();

          // Encontrar a primeira imagem válida (link externo ou arquivo local)
          $img = null;
          foreach ($medias as $m) {
            if (!empty($m['link'])) {
              $img = $m['link'];
              break;
            } elseif (preg_match('/^image\//', $m['mime'])) {
              $img = 'uploads/' . rawurlencode($m['filename']);
              break;
            }
          }
        ?>
        <article class="post-card snap-start flex-shrink-0 w-72 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition p-4 cursor-pointer select-none">

          <div class="h-44 rounded-xl overflow-hidden relative bg-indigo-100 flex items-center justify-center">
            <?php if ($img): ?>
              <img src="<?php echo htmlspecialchars($img); ?>" alt="Imagem do post" loading="lazy" class="w-full h-full object-cover rounded-xl" />
            <?php else: ?>
              <div class="text-indigo-300 text-sm italic select-none">Sem imagem disponível</div>
            <?php endif; ?>
          </div>

          <div class="mt-4">
            <h2 class="text-lg font-semibold text-indigo-900 mb-2 line-clamp-2"><?php echo htmlspecialchars($post['title']); ?></h2>
            <p class="text-gray-600 text-sm leading-relaxed line-clamp-3"><?php echo nl2br(htmlspecialchars(mb_strimwidth($post['description'], 0, 140, '...'))); ?></p>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

    <!-- Botão Próximo -->
    <button aria-label="Próximo" id="nextBtn" class="absolute top-1/2 -right-8 transform -translate-y-1/2 bg-indigo-600 text-white p-3 rounded-full shadow-lg opacity-60 hover:opacity-100 transition z-10 hidden sm:flex items-center justify-center">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  </section>

</main>

<script>
  const carousel = document.getElementById('carousel');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  const cardWidth = 288 + 24; // largura do card (w-72 = 288px) + gap (space-x-6 = 24px)

  // Scroll suave ao clicar nos botões
  prevBtn.addEventListener('click', () => {
    carousel.scrollBy({ left: -cardWidth, behavior: 'smooth' });
  });

  nextBtn.addEventListener('click', () => {
    carousel.scrollBy({ left: cardWidth, behavior: 'smooth' });
  });

  // Mostrar/Ocultar botões baseado na posição do scroll
  function toggleButtons() {
    prevBtn.style.display = carousel.scrollLeft <= 0 ? 'none' : 'flex';
    nextBtn.style.display = (carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - 1) ? 'none' : 'flex';
  }

  carousel.addEventListener('scroll', toggleButtons);

  // Inicializa visibilidade dos botões
  window.addEventListener('load', toggleButtons);
  window.addEventListener('resize', toggleButtons);
</script>

</body>
</html>
