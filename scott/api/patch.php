<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PATCH");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../controllers/CandidateController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'PATCH') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima HTTP PATCH.'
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
        'message' => 'ID Kandidat wajib diberikan untuk partial update (?id=1 atau body {"id": 1}).'
    ]);
    exit();
}

$candidateCtrl = new CandidateController();
$candidate = $candidateCtrl->show($id);

if (!$candidate) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Kandidat tidak ditemukan.'
    ]);
    exit();
}

// Partial update: merge payload on top of existing candidate record
$updatedData = array_merge($candidate, $data);

$result = $candidateCtrl->update($id, $updatedData);

$httpCode = $result['success'] ? 200 : 400;
http_response_code($httpCode);
echo json_encode(array_merge([
    'status' => $httpCode,
    'message' => $result['success'] ? 'Data kandidat berhasil diperbarui sebagian (PATCH).' : 'Gagal memperbarui kandidat.'
], ['updated_fields' => array_keys($data)]));
