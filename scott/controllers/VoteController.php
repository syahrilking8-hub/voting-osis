<?php

require_once __DIR__ . '/../models/Vote.php';

class VoteController {
    private Vote $model;

    public function __construct() {
        $this->model = new Vote();
    }

    public function vote(array $data): array {
        $voterCode = trim($data['voter_code'] ?? '');
        $candidateId = (int)($data['candidate_id'] ?? 0);

        if (empty($voterCode) || $candidateId <= 0) {
            return [
                'success' => false,
                'message' => 'Kode Pemilih (NIS) dan ID Candidates harus diisi.'
            ];
        }

        return $this->model->castVote($voterCode, $candidateId);
    }

    public function results(): array {
        return $this->model->getResults();
    }

    public function reset(): array {
        $status = $this->model->resetVotes();
        return [
            'success' => $status,
            'message' => $status ? 'Semua data voting berhasil di-reset!' : 'Gagal memulihkan/reset suara.'
        ];
    }
}
