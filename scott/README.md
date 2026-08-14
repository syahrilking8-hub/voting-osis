# Aplikasi E-Voting Calon Ketua OSIS (Native PHP MVC + REST API + SQLite)

Aplikasi voting pemilihan Ketua OSIS sederhana berbasis **Native PHP MVC**, **REST API lengkap (GET, POST, PUT, DELETE)**, **Database SQLite**, dan antarmuka web modern bernuansa gelap dengan efek animasi **particles.js**.

---

## 🚀 Cara Running via CMD

1. Buka **Command Prompt (CMD)** atau **PowerShell**.
2. Masuk ke direktori projek:
   ```cmd
   cd c:\laragon\www\scott
   ```
3. Jalankan server bawaan PHP:
   ```cmd
   php -S localhost:8080
   ```
4. Buka browser dan akses: `http://localhost:8080`

*Database SQLite (`db/voting.sqlite`) akan dibuat dan diisi data calon awal secara otomatis saat aplikasi pertama kali dijalankan.*

---

## 📡 Panduan Pengujian REST API di Postman

Aplikasi ini dilengkapi dengan endpoint API terpisah untuk masing-masing HTTP Method (`GET`, `POST`, `PUT`, `DELETE`).

### 1. HTTP GET - Ambil Data (`api/get.php`)

* **Ambil Semua Calon OSIS:**
  * **Method:** `GET`
  * **URL:** `http://localhost:8080/api/get.php?action=candidates`
* **Ambil Detail 1 Calon (by ID):**
  * **Method:** `GET`
  * **URL:** `http://localhost:8080/api/get.php?action=candidate&id=1`
* **Ambil Statistik Hasil Voting Real-Time:**
  * **Method:** `GET`
  * **URL:** `http://localhost:8080/api/get.php?action=results`

---

### 2. HTTP POST - Tambah Data & Voting (`api/post.php`)

* **Kirim Suara Voting (Vote):**
  * **Method:** `POST`
  * **URL:** `http://localhost:8080/api/post.php?action=vote`
  * **Headers:** `Content-Type: application/json`
  * **Body (raw JSON):**
    ```json
    {
      "voter_code": "NIS12345",
      "candidate_id": 1
    }
    ```

* **Tambah Calon OSIS Baru:**
  * **Method:** `POST`
  * **URL:** `http://localhost:8080/api/post.php?action=candidate`
  * **Headers:** `Content-Type: application/json`
  * **Body (raw JSON):**
    ```json
    {
      "name": "04. Galih & Ratna",
      "class_name": "XI IPS 3 & XI MIPA 1",
      "vision": "Menjadikan sekolah aktif dan inovatif.",
      "mission": "1. Program kewirausahaan siswa\n2. Turnamen e-sports sekolah",
      "photo": "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80"
    }
    ```

---

### 3. HTTP PUT - Update Data (`api/put.php`)

* **Update Data Calon OSIS:**
  * **Method:** `PUT`
  * **URL:** `http://localhost:8080/api/put.php?id=1`
  * **Headers:** `Content-Type: application/json`
  * **Body (raw JSON):**
    ```json
    {
      "name": "01. Ahmad Fauzi & Siti Nurhaliza (Update)",
      "class_name": "XI MIPA 1 & XI IPS 2",
      "vision": "Visi terbaru untuk kemajuan bersama.",
      "mission": "1. Misi baru poin pertama\n2. Misi baru poin kedua"
    }
    ```

---

### 4. HTTP PATCH - Update Sebagian Data (`api/patch.php`)

* **Update Sebagian Field (misal hanya Visi):**
  * **Method:** `PATCH`
  * **URL:** `http://localhost:8080/api/patch.php?id=1`
  * **Headers:** `Content-Type: application/json`
  * **Body (raw JSON):**
    ```json
    {
      "vision": "Visi baru khusus diperbarui lewat PATCH API"
    }
    ```

---

### 5. HTTP DELETE - Hapus Data & Reset (`api/delete.php`)

* **Hapus Calon OSIS (by ID):**
  * **Method:** `DELETE`
  * **URL:** `http://localhost:8080/api/delete.php?id=3`

* **Reset Semua Suara Voting Ke 0:**
  * **Method:** `DELETE`
  * **URL:** `http://localhost:8080/api/delete.php?action=reset_votes`

---

## 🛠️ Struktur Direktori MVC

```
scott/
├── config/
│   └── Database.php          # Koneksi SQLite & Seed awal
├── controllers/
│   ├── CandidateController.php # Logika Bisnis Kandidat
│   └── VoteController.php      # Logika Bisnis Voting & Hasil
├── models/
│   ├── Candidate.php         # Query SQLite untuk kandidat
│   └── Vote.php              # Query SQLite untuk suara & pemilih
├── views/
│   ├── layout/
│   │   ├── header.php        # Layout Atas & Particles backdrop
│   │   └── footer.php        # Layout Bawah & Scripts
│   └── home.php              # Tampilan Utama & Modal
├── api/
│   ├── get.php               # Endpoint GET REST API
│   ├── post.php              # Endpoint POST REST API
│   ├── put.php               # Endpoint PUT REST API
│   └── delete.php            # Endpoint DELETE REST API
├── public/
│   ├── css/
│   │   └── style.css         # Dark theme & glassmorphic styling
│   └── js/
│       ├── particles.min.js  # Engine particles.js
│       └── app.js            # Interaksi JS & Fetch API
├── db/                       # Auto-created SQLite db location
├── index.php                 # Entry Point & Router
└── README.md
```
