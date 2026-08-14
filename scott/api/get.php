<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../controllers/CandidateController.php';
require_once __DIR__ . '/../controllers/VoteController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima HTTP GET.'
    ]);
    exit();
}

$action = $_GET['action'] ?? 'candidates';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$candidateCtrl = new CandidateController();
$voteCtrl = new VoteController();

switch ($action) {
    case 'candidate':
    case 'show':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['status' => 400, 'message' => 'Parameter ID kandidat diperlukan (?id=1)']);
            exit();
        }
        $data = $candidateCtrl->show($id);
        if ($data) {
            echo json_encode(['status' => 200, 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 404, 'message' => 'Kandidat tidak ditemukan.']);
        }
        break;

    case 'results':
    case 'votes':
        $results = $voteCtrl->results();
        echo json_encode(['status' => 200, 'data' => $results]);
        break;

    case 'candidates':
    default:
        if ($id) {
            $data = $candidateCtrl->show($id);
            if ($data) {
                echo json_encode(['status' => 200, 'data' => $data]);
            } else {
                http_response_code(404);
                echo json_encode(['status' => 404, 'message' => 'Kandidat tidak ditemukan.']);
            }
        } else {
            $list = $candidateCtrl->index();
            echo json_encode(['status' => 200, 'total' => count($list), 'data' => $list]);
        }
        break;
}
