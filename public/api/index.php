<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../../app/Controllers/FilmController.php';

header('Content-Type: application/json');
$response = [];

try {
    $controller = new FilmController();
    $apiResponse = $controller->listFilmsApi();

    if (is_array($apiResponse) && isset($apiResponse['success'])) {
        $response = $apiResponse;
    } else {
        http_response_code(500);
        $response = ['success' => false, 'error' => 'Resposta inesperada do controlador.'];
    }
} catch (Exception $e) {
    http_response_code(500);
    $response = ['success' => false, 'error' => $e->getMessage()];
}

echo json_encode($response);
