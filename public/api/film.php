<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../../app/Controllers/FilmController.php';

header('Content-Type: application/json');
$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID do filme não informado']);
    exit;
}

try {
    $controller = new FilmController();
    $film = $controller->showFilmApi($id); 
    echo json_encode($film);
} catch (Exception $e) {
    http_response_code(404);
    echo json_encode(['error' => 'Filme não encontrado']);
}