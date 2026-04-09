<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once __DIR__ . '/../Model/filmModel.php';

class FilmController
{
  private $filmModel;

  public function __construct()
  {
    $this->filmModel = new Film();
  }

  public function listFilmsApi()
  {
    try {
      $films = $this->filmModel->getAllFilms();

      $this->filmModel->insertLog('/api/index.php');

      return [
        'success' => true,
        'data' => $films,
        'timestamp' => time()
      ];
    } catch (Exception $e) {
      return [
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => time()
      ];
    }
  }

  public function showFilmApi($id)
  {
    try {
      $film = $this->filmModel->getFilmById($id);

      if (!$film) {
        throw new Exception("Filme não encontrado");
      }

      $this->filmModel->insertLog("/api/film.php?id={$id}");

      return [
        'success' => true,
        'data' => [
          'title' => $film['title'] ?? 'Título desconhecido',
          'episode_id' => $film['episode_id'] ?? 'N/A',
          'director' => $film['director'] ?? 'Desconhecido',
          'producer' => $film['producer'] ?? 'Desconhecido',
          'release_date' => $film['release_date'] ?? 'Data desconhecida',
          'opening_crawl' => $film['opening_crawl'] ?? 'Sinopse não disponível',
          'characters' => $film['characters'] ?? [],
          'age' => $film['age'] ?? null
        ]
      ];
    } catch (Exception $e) {
      return [
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => time()
      ];
    }
  }

  public function listLogsApi(): array
  {
    try {
      $logs = $this->filmModel->getAllLogs();
      $this->filmModel->insertLog('/api/logs.php');
      return [
        'success' => true,
        'data' => $logs,
        'timestamp' => time()
      ];
    } catch (Exception $e) {
      return [
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => time()
      ];
    }
  }

  public function showFavoritesApi(array $ids): array
  {
    try {
      $favoriteFilms = [];
      foreach ($ids as $id) {
        $film = $this->filmModel->getFilmById((int) $id);
        if ($film) {
          $favoriteFilms[] = $film;
        }
      }

      $this->filmModel->insertLog('/api/favorites.php?ids=' . implode(',', $ids));

      return [
        'success' => true,
        'data' => $favoriteFilms,
        'timestamp' => time()
      ];
    } catch (Exception $e) {
      return [
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => time()
      ];
    }
  }
}
