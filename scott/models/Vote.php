<?php

require_once __DIR__ . '/../config/Database.php';

class Vote {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function castVote(string $voterCode, int $candidateId): array {
        // Check if candidate exists
        $stmt = $this->db->prepare("SELECT * FROM candidates WHERE id = :id");
        $stmt->execute(['id' => $candidateId]);
        $candidate = $stmt->fetch();
        if (!$candidate) {
            return ['success' => false, 'message' => 'Kandidat tidak ditemukan.'];
        }

        // Check if voter code has already voted in votes table
        $stmt = $this->db->prepare("SELECT * FROM votes WHERE voter_code = :voter_code");
        $stmt->execute(['voter_code' => $voterCode]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Kode pemilih ini sudah digunakan untuk voting!'];
        }

        try {
            $this->db->beginTransaction();

            // Record vote
            $stmt = $this->db->prepare("
                INSERT INTO votes (candidate_id, voter_code) 
                VALUES (:candidate_id, :voter_code)
            ");
            $stmt->execute([
                'candidate_id' => $candidateId,
                'voter_code' => $voterCode
            ]);

            // Increment candidate vote count
            $stmt = $this->db->prepare("
                UPDATE candidates 
                SET votes = votes + 1 
                WHERE id = :id
            ");
            $stmt->execute(['id' => $candidateId]);

            // Register or update voter in voters table
            $stmt = $this->db->prepare("SELECT * FROM voters WHERE voter_code = :voter_code");
            $stmt->execute(['voter_code' => $voterCode]);
            $voter = $stmt->fetch();

            if ($voter) {
                $stmt = $this->db->prepare("UPDATE voters SET has_voted = 1 WHERE voter_code = :voter_code");
                $stmt->execute(['voter_code' => $voterCode]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO voters (voter_code, name, has_voted) VALUES (:voter_code, :name, 1)");
                $stmt->execute([
                    'voter_code' => $voterCode,
                    'name' => 'Siswa ' . substr($voterCode, -4)
                ]);
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Suara Anda berhasil disimpan! Terima kasih sudah berpartisipasi.'];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Gagal menyimpan suara: ' . $e->getMessage()];
        }
    }

    public function getResults(): array {
        $stmt = $this->db->query("SELECT id, name, class_name, votes FROM candidates ORDER BY votes DESC, id ASC");
        $candidates = $stmt->fetchAll();

        $stmtTotal = $this->db->query("SELECT COUNT(*) as total FROM votes");
        $totalVotes = (int)$stmtTotal->fetch()['total'];

        foreach ($candidates as &$c) {
            $c['percentage'] = $totalVotes > 0 ? round(($c['votes'] / $totalVotes) * 100, 1) : 0;
        }

        return [
            'total_votes' => $totalVotes,
            'candidates' => $candidates
        ];
    }

    public function resetVotes(): bool {
        try {
            $this->db->beginTransaction();
            $this->db->exec("DELETE FROM votes");
            $this->db->exec("UPDATE candidates SET votes = 0");
            $this->db->exec("UPDATE voters SET has_voted = 0");
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
