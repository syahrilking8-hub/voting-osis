<?php

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dbDir = __DIR__ . '/../db';
            if (!file_exists($dbDir)) {
                mkdir($dbDir, 0777, true);
            }

            $dbPath = $dbDir . '/voting.sqlite';
            self::$instance = new PDO("sqlite:" . $dbPath);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            self::initTables();
        }

        return self::$instance;
    }

    private static function initTables(): void {
        $db = self::$instance;

        // Create candidates table
        $db->exec("
            CREATE TABLE IF NOT EXISTS candidates (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                class_name TEXT NOT NULL,
                vision TEXT NOT NULL,
                mission TEXT NOT NULL,
                photo TEXT,
                votes INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Create voters table
        $db->exec("
            CREATE TABLE IF NOT EXISTS voters (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                voter_code TEXT UNIQUE NOT NULL,
                name TEXT NOT NULL,
                has_voted INTEGER DEFAULT 0
            )
        ");

        // Create votes table
        $db->exec("
            CREATE TABLE IF NOT EXISTS votes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                candidate_id INTEGER NOT NULL,
                voter_code TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (candidate_id) REFERENCES candidates(id)
            )
        ");

        // Seed initial data if candidates table is empty
        $stmt = $db->query("SELECT COUNT(*) as count FROM candidates");
        $result = $stmt->fetch();
        if ((int)$result['count'] === 0) {
            $seedCandidates = [
                [
                    'name' => '01. Ahmad Fauzi & Siti Nurhaliza',
                    'class_name' => 'XI MIPA 1 & XI IPS 2',
                    'vision' => 'Mewujudkan sekolah yang berprestasi, inovatif, dan berwawasan lingkungan berbasis kekeluargaan.',
                    'mission' => "1. Mengoptimalkan kegiatan ekstrakurikuler untuk mengasah bakat siswa.\n2. Mengadakan program Digital Student Hub untuk aspirasi siswa.\n3. Mewujudkan gerakan OSIS Peduli Lingkungan dan Kebersihan.",
                    'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80'
                ],
                [
                    'name' => '02. Bima Arya & Clara Anggraini',
                    'class_name' => 'XI MIPA 3 & XI MIPA 2',
                    'vision' => 'Menciptakan generasi OSIS yang adaptif, kolaboratif, dan berdaya saing global.',
                    'mission' => "1. Mengembangkan Pekan Seni & Olahraga Antar Kelas yang lebih kompetitif.\n2. Memfasilitasi program pelatihan leadership & public speaking.\n3. Memperkuat transparansi anggaran dan kegiatan OSIS.",
                    'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80'
                ],
                [
                    'name' => '03. Dani Pratama & Vanessa Putri',
                    'class_name' => 'XI IPS 1 & XI MIPA 4',
                    'vision' => 'Menjadikan OSIS sebagai wadah kreasi siswa yang inklusif, cerdas, dan religius.',
                    'mission' => "1. Mempererat hubungan antar-organisasi dan ekstrakurikuler di sekolah.\n2. Meluncurkan e-Kantin & Pojok Literasi Kreatif.\n3. Menyelenggarakan bakti sosial dan kajian keagamaan rutin.",
                    'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&auto=format&fit=crop&q=80'
                ]
            ];

            $insertStmt = $db->prepare("
                INSERT INTO candidates (name, class_name, vision, mission, photo)
                VALUES (:name, :class_name, :vision, :mission, :photo)
            ");

            foreach ($seedCandidates as $c) {
                $insertStmt->execute($c);
            }
        }
    }
}
