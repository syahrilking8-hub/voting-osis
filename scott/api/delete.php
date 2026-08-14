<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../controllers/CandidateController.php';
require_once __DIR__ . '/../controllers/VoteController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'DELETE') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima HTTP DELETE.'
    ]);
    exit();
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    parse_str($rawInput, $data);
}

$action = $_GET['action'] ?? ($data['action'] ?? '');
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);

$candidateCtrl = new CandidateController();
$voteCtrl = new VoteController();

if ($action === 'reset_votes' || $action === 'reset') {
    $result = $voteCtrl->reset();
    $httpCode = $result['success'] ? 200 : 500;
    http_response_code($httpCode);
    echo json_encode(array_merge(['status' => $httpCode], $result));
    exit();
}

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'status' => 400,
        'message' => 'ID Kandidat yang ingin dihapus wajib diberikan (?id=1 atau action=reset_votes untuk reset perolehan suara).'
    ]);
    exit();
}

$result = $candidateCtrl->destroy($id);
$httpCode = $result['success'] ? 200 : 400;
http_response_code($httpCode);
echo json_encode(array_merge(['status' => $httpCode], $result));
