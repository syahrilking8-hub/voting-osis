<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../controllers/CandidateController.php';
require_once __DIR__ . '/../controllers/VoteController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima HTTP POST.'
    ]);
    exit();
}

$rawInput = file_get_contents("php://input");
$jsonInput = json_decode($rawInput, true);

$data = is_array($jsonInput) ? $jsonInput : $_POST;

$action = $_GET['action'] ?? ($data['action'] ?? '');

$candidateCtrl = new CandidateController();
$voteCtrl = new VoteController();

if ($action === 'vote' || (isset($data['voter_code']) && isset($data['candidate_id']))) {
    // Voting action
    $result = $voteCtrl->vote($data);
    $httpCode = $result['success'] ? 200 : 400;
    http_response_code($httpCode);
    echo json_encode(array_merge(['status' => $httpCode], $result));
} else {
    // Add Candidate action
    $result = $candidateCtrl->store($data);
    $httpCode = $result['success'] ? 201 : 400;
    http_response_code($httpCode);
    echo json_encode(array_merge(['status' => $httpCode], $result));
}
