<?php

require_once __DIR__ . '/../models/Candidate.php';

class CandidateController {
    private Candidate $model;

    public function __construct() {
        $this->model = new Candidate();
    }

    public function index(): array {
        return $this->model->getAll();
    }

    public function show(int $id): ?array {
        return $this->model->getById($id);
    }

    public function store(array $data): array {
        if (empty($data['name']) || empty($data['vision']) || empty($data['mission'])) {
            return ['success' => false, 'message' => 'Nama, Visi, dan Misi wajib diisi.'];
        }

        if (!empty($data['photo'])) {
            $data['photo'] = $this->handleBase64Photo($data['photo']);
        }

        $newId = $this->model->create($data);
        return [
            'success' => true,
            'message' => 'Kandidat berhasil ditambahkan.',
            'id' => $newId
        ];
    }

    public function update(int $id, array $data): array {
        if (!empty($data['photo'])) {
            $data['photo'] = $this->handleBase64Photo($data['photo']);
        }

        $updated = $this->model->update($id, $data);
        if ($updated) {
            return ['success' => true, 'message' => 'Kandidat berhasil diperbarui.'];
        }
        return ['success' => false, 'message' => 'Kandidat tidak ditemukan atau gagal memperbarui.'];
    }

    private function handleBase64Photo(string $photoData): string {
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $data = substr($photoData, strpos($photoData, ',') + 1);
            $type = strtolower($type[1]); // png, jpg, jpeg, webp

            if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png', 'webp'])) {
                return 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80';
            }

            $data = base64_decode($data);
            if ($data === false) {
                return 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80';
            }

            $uploadDir = __DIR__ . '/../public/uploads/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = 'candidate_' . time() . '_' . uniqid() . '.' . $type;
            $filePath = $uploadDir . $fileName;
            file_put_contents($filePath, $data);

            return '/public/uploads/' . $fileName;
        }

        return $photoData;
    }

    public function destroy(int $id): array {
        $deleted = $this->model->delete($id);
        if ($deleted) {
            return ['success' => true, 'message' => 'Kandidat berhasil dihapus.'];
        }
        return ['success' => false, 'message' => 'Kandidat tidak ditemukan atau gagal menghapus.'];
    }
}
