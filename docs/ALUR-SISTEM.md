# Panduan Alur Sistem UrbanCap (Smart Tourism Kota Tua & Jakarta)

Dokumen ini ditulis untuk pemula. Bacalah berurutan: gambaran besar, peran pengguna, alur kerja, lalu struktur database. Semua diagram ditulis dengan [Mermaid](https://mermaid.js.org/) sehingga langsung tampil sebagai gambar di GitHub. Kode aplikasi ada di folder [`URBANCAP_WEB`](../URBANCAP_WEB), dan tangkapan layar per peran ada di folder [`Screenshot`](../Screenshot).

## 1. Aplikasi ini untuk apa?

UrbanCap adalah portal **smart tourism untuk kawasan Kota Tua dan Jakarta**. Fungsinya:

- **Portal publik**: destinasi, aksesibilitas (ramah disabilitas, dll.), simpul transportasi, akomodasi dengan tautan OTA, prakiraan cuaca BMKG, dan chatbot **"Jack"** yang memberi info serta peringatan keramaian.
- **Pemantauan CCTV**: kamera dari JakCCTV/Bali Tower dianalisis dengan **Google Gemini AI** untuk memperkirakan tingkat keramaian, kondisi lalu lintas, jumlah orang, dan jumlah kendaraan.
- **Dashboard eksekutif**: ringkasan seluruh CCTV, peringatan keamanan dan lalu lintas, data cuaca, dan *policy advisor* berbasis AI untuk pemangku kebijakan.

## 2. Teknologi yang dipakai

| Lapisan | Teknologi | Fungsinya |
|---|---|---|
| Backend | Laravel (PHP) | Routing, logika bisnis, autentikasi |
| Tampilan | Blade + Tailwind CSS | Halaman HTML |
| AI | Google Gemini API | Analisis gambar CCTV, policy advisor |
| Data luar | API BMKG, JakCCTV / Bali Tower | Cuaca dan snapshot kamera |
| Database | MySQL/MariaDB atau SQLite | Menyimpan semua data |

## 3. Gambaran besar arsitektur

```mermaid
flowchart LR
    U["Pengguna<br/>(browser)"] --> R["routes/web.php"]
    R --> MW{"Middleware<br/>auth & role"}
    MW --> C["Controller<br/>Portal, Jack, Dashboard,<br/>PolicyDashboard, Auth"]
    C --> S["Service<br/>JackChatbotService<br/>GeminiCctvAnalyzer<br/>CctvFrameCapture<br/>BmkgWeatherService"]
    S <--> M["Model Eloquent"]
    C <--> M
    M <--> DB[("Database")]
    S -->|"ambil snapshot"| CCTV["JakCCTV / Bali Tower"]
    S -->|"kirim gambar, terima analisis"| GEM["Google Gemini API"]
    S -->|"prakiraan cuaca"| BMKG["API BMKG"]
    C --> V["View Blade"] --> U
```

## 4. Peran pengguna

Peran disimpan di kolom `role` pada tabel `users` (bawaan: `wisatawan`).

```mermaid
flowchart TB
    W["wisatawan / tamu"] --> W1["Portal publik, cuaca,<br/>chatbot Jack & peringatan keramaian"]
    OP["operator_cctv"] --> O1["Dashboard: ubah status kamera,<br/>jalankan analisis AI pada CCTV"]
    CM["contributor_mitra"] --> C1["Dashboard: perbarui info aksesibilitas destinasi,<br/>tambah tautan OTA akomodasi"]
    PK["pemangku_kebijakan"] --> P1["Dashboard eksekutif:<br/>seluruh CCTV, peringatan, cuaca,<br/>tanya policy advisor AI"]
    SA["super_admin"] --> S1["Semua akses di atas<br/>+ ubah peran pengguna"]
```

## 5. Alur utama

### 5a. Analisis keramaian CCTV dengan AI

```mermaid
sequenceDiagram
    actor O as Operator CCTV
    participant APP as UrbanCap
    participant CAM as Sumber CCTV
    participant G as Google Gemini
    participant DB as Database

    O->>APP: Pilih kamera, klik "Analisis AI"
    alt Operator mengunggah foto
        O->>APP: Unggah tangkapan frame
    else Pakai URL snapshot
        APP->>CAM: Ambil gambar snapshot
        CAM-->>APP: Gambar
    end
    APP->>G: Kirim gambar untuk dianalisis
    G-->>APP: Tingkat keramaian, status lalu lintas,<br/>kepadatan %, perkiraan orang & kendaraan,<br/>rekomendasi
    APP->>DB: Simpan ke crowd_logs + perbarui kamera
    APP-->>O: Tampilkan hasil & rekomendasi
```

### 5b. Dari data CCTV ke informasi publik dan kebijakan

```mermaid
flowchart LR
    CL["crowd_logs<br/>(hasil analisis terbaru)"] --> JA["Jack: peringatan keramaian<br/>di portal publik"]
    CL --> EX["Dashboard eksekutif:<br/>peringatan keamanan & lalu lintas"]
    BM["Cuaca BMKG"] --> JA
    BM --> EX
    EX --> AD["Policy advisor AI<br/>(Gemini)"]
    AD --> PK["Pemangku kebijakan<br/>mengambil keputusan"]
```

### 5c. Wisatawan bertanya ke Jack

```mermaid
flowchart TD
    Q["Wisatawan mengetik pertanyaan"] --> API["POST /jack/chat"]
    API --> J["JackChatbotService.answer()"]
    J --> D["Cari data destinasi, transportasi,<br/>akomodasi, keramaian terkini"]
    D --> A["Jawaban dalam bahasa pengguna"]
    A --> U["Ditampilkan di portal"]
```

## 6. Struktur database (ERD)

```mermaid
erDiagram
    AREAS ||--o{ DESTINATIONS : "berisi"
    AREAS ||--o{ ACCOMMODATIONS : "berisi"
    AREAS ||--o{ CCTV_CAMERAS : "dipantau"
    AREAS |o--o{ TRANSPORT_HUBS : "berisi"
    DESTINATIONS ||--o| ACCESSIBILITY_PROFILES : "aksesibilitas"
    DESTINATIONS }o--o{ TRANSPORT_HUBS : "destination_transport"
    ACCOMMODATIONS ||--o{ ACCOMMODATION_OTA_LINKS : "tautan OTA"
    DESTINATIONS |o--o{ CCTV_CAMERAS : "kamera"
    TRANSPORT_HUBS |o--o{ CCTV_CAMERAS : "kamera"
    CCTV_CAMERAS ||--o{ CROWD_LOGS : "hasil analisis"
    USERS |o--o{ CROWD_LOGS : "memverifikasi"

    USERS {
        string name
        string email
        string role "wisatawan, operator_cctv, contributor_mitra, pemangku_kebijakan, super_admin"
    }
    AREAS {
        string name
        string region_category
    }
    CCTV_CAMERAS {
        int area_id FK
        int destination_id FK
        int transport_hub_id FK
        string jakcctv_code
        string stream_url
    }
    CROWD_LOGS {
        int cctv_camera_id FK
        int verified_by FK
        string crowd_level
        string traffic_status
        string ai_model_used
    }
```

## 7. Di mana mencari kodenya?

Semua path di bawah ada di dalam `URBANCAP_WEB/`.

| Kalau ingin mengubah... | Buka file ini |
|---|---|
| Alamat URL dan hak akses | `routes/web.php` |
| Portal publik | `app/Http/Controllers/PortalController.php` |
| Chatbot Jack | `app/Http/Controllers/JackController.php`, `app/Services/JackChatbotService.php` |
| Analisis CCTV dengan Gemini | `app/Http/Controllers/DashboardController.php`, `app/Services/GeminiCctvAnalyzer.php` |
| Pengambilan snapshot CCTV | `app/Services/CctvFrameCapture.php` |
| Cuaca BMKG | `app/Services/BmkgWeatherService.php` |
| Dashboard eksekutif | `app/Http/Controllers/PolicyDashboardController.php` |
| Struktur tabel | `database/migrations/` |

## 8. Menjalankan di komputer sendiri

```bash
cd URBANCAP_WEB
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Isi API key Gemini di `.env` agar fitur analisis CCTV dan policy advisor berjalan (lihat `config/services.php` untuk nama variabelnya).
