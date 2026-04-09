<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <title>Catálogo de Filmes Star Wars</title>
  <link rel="stylesheet" href="assets/css/catalog.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Audiowide&family=Roboto:wght@400;700&display=swap" />

</head>

<body class="star-wars-background">
  <div class="container">
    
    <h1 class="star-wars-title">Catálogo de Filmes Star Wars</h1>
    <ul class="film-list">
      <?php foreach ($films as $film): ?>
        <li class="film-item">
          <a href="film.php?film_id=<?= $film['episode_id'] ?>" class="film-link">
            <span class="film-title-text"><?= htmlspecialchars($film['title']) ?></span>
            <span class="film-release-date"><?= htmlspecialchars($film['release_date']) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <script src="../public/assets/js/catalog.js"></script>
</body>

</html>