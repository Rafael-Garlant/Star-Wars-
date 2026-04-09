<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

class Film
{
  private $apiBaseUrl = "https://swapi.dev/api/";
  private $pdo;

  public function __construct()
  {
    $dbHost = 'localhost';
    $dbName = 'starwars_db';
    $dbUser = 'root';
    $dbPassword = '';

    $dsn = "mysql:host={$dbHost};dbname={$dbName}";
    try {
      $this->pdo = new PDO($dsn, $dbUser, $dbPassword);
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
      throw new Exception("Erro de conexão com o banco de dados: " . $e->getMessage());
    }
  }

  public function getAllFilms(): array
  {
    try {
      $response = $this->makeRequest($this->apiBaseUrl . 'films/');
      $data = json_decode($response, true);

      if (!isset($data['results'])) {
        throw new Exception("Formato de dados inválido da API");
      }

      $films = $data['results'];
      $this->sortFilmsByReleaseDate($films);

      return $films;
    } catch (Exception $e) {
      error_log("Erro ao buscar filmes: " . $e->getMessage());
      return [];
    }
  }

  public function getFilmById(int $id): array
  {
    try {
      $url = $this->apiBaseUrl . 'films/' . $id . '/';
      $response = $this->makeRequest($url);
      $film = json_decode($response, true);

      if (!$film || !isset($film['title'])) {
        throw new Exception("Filme não encontrado");
      }

      $film['characters'] = $this->getCharacterNames($film['characters'] ?? []);

      $film['age'] = $this->calculateFilmAge($film['release_date']);
      return $film;
    } catch (Exception $e) {
      error_log("Erro ao buscar filme ID {$id}: " . $e->getMessage());
      return [];
    }
  }

  public function getCharacterNames(array $characterUrls): array
  {
    $names = [];

    foreach ($characterUrls as $url) {
      try {
        $response = $this->makeRequest($url);
        $characterData = json_decode($response, true);

        if (isset($characterData['name'])) {
          $names[] = $characterData['name'];
        } else {
          $names[] = 'Nome não disponível';
        }
      } catch (Exception $e) {
        $names[] = 'Nome não disponível';
        continue;
      }
    }

    return $names;
  }

  public function insertLog(string $requestEndpoint): void
  {
    if ($this->pdo) {
      try {
        $sql = "INSERT INTO logs (datetime, request) VALUES (:datetime, :request)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
          ':datetime' => date('Y-m-d H:i:s'),
          ':request' => $requestEndpoint
        ]);
      } catch (PDOException $e) {
        error_log("Erro ao inserir log no banco de dados: " . $e->getMessage());
      }
    }
  }

  private function makeRequest(string $url): string
  {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_TIMEOUT => 5
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
      $error = curl_error($ch);
      curl_close($ch);
      throw new Exception("Erro cURL: " . $error);
    }

    curl_close($ch);
    return $response;
  }

  private function sortFilmsByReleaseDate(array &$films): void
  {
    usort($films, function ($a, $b) {
      return strtotime($a['release_date']) - strtotime($b['release_date']);
    });
  }

  private function calculateFilmAge(string $releaseDate): array
  {
    $release = new DateTime($releaseDate);
    $now = new DateTime();
    $interval = $now->diff($release);

    return [
      'years' => $interval->y,
      'months' => $interval->m,
      'days' => $interval->d
    ];
  }

  public function getAllLogs(): array
  {
    if ($this->pdo) {
      try {
        $sql = "SELECT * FROM logs ORDER BY datetime DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        error_log("Erro ao buscar logs no banco de dados: " . $e->getMessage());
        return [];
      }
    }
    return [];
  }
}
