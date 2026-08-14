<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../controllers/CandidateController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'PUT') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima HTTP PUT.'
    ]);
    exit();
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    parse_str($rawInput, $data);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'status' => 400,
        'message' => 'ID Kandidat yang valid wajib diberikan (?id=1 atau body {"id": 1}).'
    ]);
    exit();
}

$candidateCtrl = new CandidateController();
$result = $candidateCtrl->update($id, $data);

$httpCode = $result['success'] ? 200 : 400;
http_response_code($httpCode);
echo json_encode(array_merge(['status' => $httpCode], $result));
