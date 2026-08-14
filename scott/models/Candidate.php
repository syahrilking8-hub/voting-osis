<?php

require_once __DIR__ . '/../config/Database.php';

class Candidate {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM candidates ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM candidates WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $candidate = $stmt->fetch();
        return $candidate ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO candidates (name, class_name, vision, mission, photo)
            VALUES (:name, :class_name, :vision, :mission, :photo)
        ");
        $stmt->execute([
            'name' => $data['name'],
            'class_name' => $data['class_name'] ?? 'XI MIPA',
            'vision' => $data['vision'],
            'mission' => $data['mission'],
            'photo' => $data['photo'] ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80'
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $candidate = $this->getById($id);
        if (!$candidate) {
            return false;
        }

        $name = $data['name'] ?? $candidate['name'];
        $className = $data['class_name'] ?? $candidate['class_name'];
        $vision = $data['vision'] ?? $candidate['vision'];
        $mission = $data['mission'] ?? $candidate['mission'];
        $photo = $data['photo'] ?? $candidate['photo'];

        $stmt = $this->db->prepare("
            UPDATE candidates 
            SET name = :name, class_name = :class_name, vision = :vision, mission = :mission, photo = :photo
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'class_name' => $className,
            'vision' => $vision,
            'mission' => $mission,
            'photo' => $photo
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM candidates WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
