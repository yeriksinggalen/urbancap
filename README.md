<p align="center">
  <img src="docs/banner.svg" alt="UrbanCap" width="100%">
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white">
  <img alt="Gemini" src="https://img.shields.io/badge/Gemini-Vision%20AI-8E75B2?style=for-the-badge&logo=googlegemini&logoColor=white">
  <img alt="BMKG" src="https://img.shields.io/badge/BMKG-Cuaca-0EA5E9?style=for-the-badge">
  <img alt="Lisensi" src="https://img.shields.io/badge/Lisensi-MIT-16A34A?style=for-the-badge">
    <img alt="Studi Kasus" src="https://img.shields.io/badge/Studi%20Kasus-BUKU%20SIM-0F766E?style=for-the-badge&logo=bookstack&logoColor=white">
</p>

<p align="center">
  <a href="https://yeriksinggalen.github.io/karya-inovasi/urbancap/"><img alt="Coba Versi Online" src="https://img.shields.io/badge/Coba%20Versi%20Online-Buka%20Aplikasi-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white"></a>
</p>

<p align="center">
  <b>Versi online:</b> <a href="https://yeriksinggalen.github.io/karya-inovasi/urbancap/">https://yeriksinggalen.github.io/karya-inovasi/urbancap/</a><br>
  <sub>Simulasi interaktif di portal Karya Inovasi, dapat dibuka langsung di peramban tanpa instalasi dan tanpa login.</sub>
</p>

<p align="center">
  <b>Portal smart tourism Kota Tua & Jakarta: analisis keramaian CCTV dengan Gemini AI, cuaca BMKG, chatbot Jack, dan dashboard eksekutif untuk pemangku kebijakan.</b>
</p>

<p align="center">
  <a href="docs/ALUR-SISTEM.md">📘 Panduan Alur Sistem</a> ·
  <a href="#-fitur-utama">✨ Fitur</a> ·
  <a href="#️-tampilan-aplikasi">🖼️ Tampilan</a> ·
  <a href="#-menjalankan-secara-lokal">🚀 Instalasi</a> ·
  <a href="#-sitasi">📚 Sitasi</a>
</p>

---

## 📖 Tentang

**UrbanCap** membantu wisatawan dan pemerintah kota membaca kondisi kawasan wisata secara *real time*. Snapshot **CCTV JakCCTV** dianalisis oleh **Google Gemini** untuk memperkirakan tingkat keramaian, kondisi lalu lintas, jumlah orang, dan kendaraan. Hasilnya muncul sebagai **peringatan keramaian** di portal publik dan chatbot **Jack**, serta di **dashboard eksekutif** yang juga memuat cuaca **BMKG** dan *policy advisor* berbasis AI. Portal juga menyediakan informasi aksesibilitas, transportasi umum, dan akomodasi dengan tautan OTA.

> [!TIP]
> **Baru belajar?** Mulailah dari [**Panduan Alur Sistem**](docs/ALUR-SISTEM.md). Panduan ini menjelaskan arsitektur, peran pengguna, alur proses, dan struktur database lewat diagram yang mudah diikuti.

## ✨ Fitur Utama

- **Analisis CCTV dengan AI**: keramaian, lalu lintas, perkiraan orang & kendaraan, plus rekomendasi
- **Chatbot Jack**: info destinasi, transportasi, akomodasi, dan peringatan keramaian
- **Cuaca BMKG**: prakiraan cuaca per kawasan wisata
- **Aksesibilitas inklusif**: info fasilitas ramah disabilitas, mode kontras, dan teks besar
- **Transportasi & akomodasi**: simpul MRT/TransJakarta dan tautan OTA
- **Dashboard eksekutif**: seluruh CCTV, peringatan keamanan/lalu lintas, policy advisor AI
- **Dwibahasa**: Indonesia dan Inggris

## 👥 Peran Pengguna

| Peran | Yang bisa dilakukan |
|---|---|
| `wisatawan` / tamu | Portal publik, cuaca, chatbot Jack |
| `operator_cctv` | Status kamera dan analisis AI CCTV |
| `contributor_mitra` | Info aksesibilitas destinasi dan tautan OTA akomodasi |
| `pemangku_kebijakan` | Dashboard eksekutif dan policy advisor |
| `super_admin` | Semua akses dan pengaturan peran |

## 🖼️ Tampilan Aplikasi

<table>
<tr><td width="50%" align="center"><img src="Screenshot/00_Publik/01_Beranda.jpg" alt="Beranda portal"><br><sub><b>Beranda portal</b></sub></td><td width="50%" align="center"><img src="Screenshot/00_Publik/03_Asisten_Jack.jpg" alt="Asisten Jack"><br><sub><b>Asisten Jack</b></sub></td></tr>
<tr><td width="50%" align="center"><img src="Screenshot/00_Publik/13_CCTV_dan_Peta_Spasial.jpg" alt="CCTV & peta spasial"><br><sub><b>CCTV & peta spasial</b></sub></td><td width="50%" align="center"><img src="Screenshot/00_Publik/12_Cuaca_Kawasan_Wisata.jpg" alt="Cuaca kawasan wisata"><br><sub><b>Cuaca kawasan wisata</b></sub></td></tr>
<tr><td width="50%" align="center"><img src="Screenshot/02_Operator_CCTV/03_Kamera_Formulir_Analisis_dan_Log.jpg" alt="Analisis CCTV (operator)"><br><sub><b>Analisis CCTV (operator)</b></sub></td><td width="50%" align="center"><img src="Screenshot/04_Super_Admin/05_Ringkasan_Eksekutif.jpg" alt="Ringkasan eksekutif"><br><sub><b>Ringkasan eksekutif</b></sub></td></tr>
</table>

Tangkapan layar lengkap per peran ada di folder [`Screenshot`](Screenshot).

## 🧭 Gambaran Arsitektur

```mermaid
flowchart LR
    CAM["CCTV JakCCTV"] --> AI["Analisis Gemini AI"] --> LOG["Log keramaian"]
    LOG --> JACK["Chatbot Jack<br/>& portal publik"]
    LOG --> EXE["Dashboard eksekutif"]
    BMKG["Cuaca BMKG"] --> JACK
    BMKG --> EXE
    EXE --> ADV["Policy advisor AI"]
```

Penjelasan lengkap setiap alur, beserta diagram status dan ERD, ada di [**docs/ALUR-SISTEM.md**](docs/ALUR-SISTEM.md).

## 🛠️ Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Tampilan | Blade, Tailwind CSS 4 |
| AI | Google Gemini (analisis gambar & advisor) |
| Data publik | API BMKG, JakCCTV / Bali Tower |
| Database | MySQL/MariaDB atau SQLite |

## 🚀 Menjalankan Secara Lokal

**Prasyarat:** PHP 8.3+, Composer 2, Node.js 20 atau lebih baru, dan MySQL/MariaDB (misalnya lewat XAMPP). SQLite juga bisa dipakai untuk mencoba.

```bash
git clone https://github.com/yeriksinggalen/urbancap.git
cd urbancap
cd URBANCAP_WEB
composer install
npm install
cp .env.example .env          # sesuaikan koneksi database
php artisan key:generate
php artisan migrate --seed    # membuat tabel dan data contoh
php artisan storage:link
npm run build
php artisan serve             # buka http://127.0.0.1:8000
```

Isi API key Gemini di `.env` agar analisis CCTV dan policy advisor aktif (lihat `URBANCAP_WEB/config/services.php`).


**Akun demo** (dibuat oleh seeder, hanya untuk komputer lokal):

| Peran | Login | Kata sandi |
|---|---|---|
| Super admin | `admin@urbancap.jakarta.go.id` | `password` |
| Operator CCTV | `operator.kotatua@urbancap.jakarta.go.id` | `password` |
| Kontributor mitra | `mitra.kotatua@urbancap.jakarta.go.id` | `password` |
| Pemangku kebijakan | `pemangku.kebijakan@urbancap.jakarta.go.id` | `password` |

## 📁 Struktur Proyek

```
URBANCAP_WEB/                   # aplikasi Laravel
├── app/
│   ├── Http/Controllers/       # Portal, Jack, Dashboard, PolicyDashboard
│   └── Services/               # Gemini, CCTV, BMKG, chatbot Jack
├── routes/web.php
├── database/migrations/
└── resources/views/
Screenshot/                     # tangkapan layar per peran
docs/
├── ALUR-SISTEM.md              # panduan alur sistem untuk pemula
└── banner.svg
```

## 📚 Sitasi

Repositori ini dipakai sebagai studi kasus dalam buku **Sistem Informasi Manajemen (BUKU SIM)**. Jika Anda merujuknya, gunakan format berikut:

```text
Yerik Afrianto Singgalen. (2026). UrbanCap: Portal Smart Tourism Kota Tua dan Jakarta Berbasis Analisis CCTV dan AI [Perangkat lunak]. GitHub. https://github.com/yeriksinggalen/urbancap
```

## ⚖️ Lisensi

Dirilis di bawah [Lisensi MIT](LICENSE). Anda bebas memakai, memodifikasi, dan membagikan kode ini, termasuk untuk pembelajaran, asalkan mencantumkan nama pengembang dan menyertakan teks lisensi.

## 👤 Pengembang

**Yerik Afrianto Singgalen**. Karya inovasi sistem informasi pariwisata.

Lihat juga karya lain dalam seri ini: [NusantaraXR](https://github.com/yeriksinggalen/ar-vr) · [GeoTour](https://github.com/yeriksinggalen/geotour) · [TourCom](https://github.com/yeriksinggalen/tourcom) · [TourDev](https://github.com/yeriksinggalen/tourdev) · [TourLink](https://github.com/yeriksinggalen/tourlink) · [Tourism360](https://github.com/yeriksinggalen/tourism360)

---

<p align="center"><sub>Dibuat dengan Laravel · Dokumentasi alur sistem ada di <a href="docs/ALUR-SISTEM.md">docs/ALUR-SISTEM.md</a></sub></p>
