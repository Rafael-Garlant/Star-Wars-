<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($film['title']) ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Audiowide&family=Roboto:wght@400;700&display=swap" />
  <link rel="stylesheet" href="assets/css/details.css" />
</head>

<body class="star-wars-background">
  <div class="container details-container">
    <div class="film-card">
      <h1 class="film-title-detail"><?= htmlspecialchars($film['title']) ?></h1>
      
      <div class="details-grid">
        <p><strong>Episódio:</strong> <?= $film['episode_id'] ?></p>
        <p><strong>Lançamento:</strong> <?= $film['release_date'] ?></p>
        <p><strong>Diretor(a):</strong> <?= $film['director'] ?></p>
        <p><strong>Produtor(es):</strong> <?= $film['producer'] ?></p>
      </div>

      <div class="synopsis">
        <h3>Sinopse</h3>
        <p><?= htmlspecialchars($film['opening_crawl']) ?></p>
      </div>

      <div class="film-age">
        <strong>Idade:</strong>
        <span><?= "{$film['age']['years']} anos, {$film['age']['months']} meses, {$film['age']['days']} dias" ?></span>
      </div>

      <div class="characters-section">
        <h3>Personagens:</h3>
        <ul class="characters-list">
          <?php foreach ($characters as $name): ?>
            <li><?= htmlspecialchars($name) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <a href="index.php" class="back-button">Voltar ao Catálogo</a>
    </div>
  </div>
    <script src="../public/assets/js/filmDetails.js"></script> <

</body>

</html>