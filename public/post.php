<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    header('Location: index.php');
    exit;
}

$media = json_decode($post['media'], true) ?: [];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title><?= htmlspecialchars($post['title']) ?></title>
<style>
.carousel { position: relative; overflow: hidden; }
.slides { display: flex; transition: transform 0.3s ease-in-out; }
.slides img { width: 100%; flex-shrink: 0; }
.prev, .next { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; padding: 0.5rem; cursor: pointer; }
.prev { left: 0.5rem; }
.next { right: 0.5rem; }
</style>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($post['title']) ?></h1>
<p class="mb-4"><?= htmlspecialchars($post['description']) ?></p>

<?php if($media): ?>
<div class="carousel mb-4">
    <div class="slides">
        <?php foreach ($media as $file): ?>
            <img src="<?= $file['url'] ?>" alt="">
        <?php endforeach; ?>
    </div>
    <div class="prev">&#10094;</div>
    <div class="next">&#10095;</div>
</div>
<script>
const slides = document.querySelector('.slides');
const imgs = slides.querySelectorAll('img');
let index = 0;
document.querySelector('.next').onclick = () => {
    index = (index + 1) % imgs.length;
    slides.style.transform = `translateX(-${index * 100}%)`;
};
document.querySelector('.prev').onclick = () => {
    index = (index - 1 + imgs.length) % imgs.length;
    slides.style.transform = `translateX(-${index * 100}%)`;
};
</script>
<?php endif; ?>
</body>
</html>
