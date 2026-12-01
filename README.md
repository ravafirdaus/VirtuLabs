<div align="center">

# 🧪 VirtuLabs — Interactive Virtual Science Laboratory

**Platform Laboratorium Sains Virtual 3D Interaktif Berbasis Web untuk Pembelajaran Fisika, Kimia, dan Biologi dengan Asisten AI & Konsultasi Guru Pembimbing Real-Time**

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Three.js](https://img.shields.io/badge/Three.js-0.187-000000?style=for-the-badge&logo=threedotjs&logoColor=white)](https://threejs.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Supabase-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![Vite](https://img.shields.io/badge/Vite-8.0-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev)

</div>

---

## 📋 Daftar Isi

1. [Latar Belakang](#-latar-belakang)
2. [Tujuan Pengembangan](#-tujuan-pengembangan)
3. [Fitur Utama & Keunggulan](#-fitur-utama--keunggulan)
4. [Tech Stack](#-tech-stack)
5. [Arsitektur Sistem](#-arsitektur-sistem)
6. [Struktur Database](#-struktur-database)
7. [Struktur Proyek](#-struktur-proyek)
8. [Panduan Instalasi & Menjalankan Secara Lokal](#-panduan-instalasi--menjalankan-secara-lokal)
9. [Pengujian & Kualitas Kode](#-pengujian--kualitas-kode)
10. [Deployment](#-deployment)
11. Apoyyyyyyyyyy

---

## 🌍 Latar Belakang

Pembelajaran Ilmu Pengetahuan Alam (**Fisika, Kimia, dan Biologi**) di tingkat SMP dan SMA sangat bergantung pada kegiatan praktikum untuk menjembatani konsep teoritis dengan pengamatan nyata. Namun, di lapangan masih terdapat sejumlah kendala struktural:

1. **Keterbatasan Fasilitas & Alat Laboratorium**: Tidak semua sekolah memiliki peralatan praktikum yang lengkap—seperti mikroskop beresolusi baik, set rangkaian listrik DC, maupun bahan kimia yang harus selalu diperbarui.
2. **Risiko Keselamatan & Biaya Operasional**: Eksperimen kimia maupun kelistrikan memiliki risiko tumpahan bahan, kerusakan alat ukur, serta keterbatasan bahan habis pakai yang membuat siswa jarang mendapat kesempatan mencoba berbagai variasi variabel secara bebas.
3. **Keterbatasan Waktu & Pendampingan**: Jam praktikum di kelas sering kali terlalu singkat sehingga siswa tidak sempat mengulang percobaan atau berkonsultasi secara personal dengan guru pembimbing saat mengalami kebingungan konsep.
4. **Kebutuhan Media Belajar Digital yang Terkontekstualisasi**: Siswa membutuhkan platform terpadu yang tidak hanya menampilkan teks materi, tetapi juga menyatukan simulasi eksperimen visual, latihan soal, asisten tanya-jawab AI yang fokus pada sains, serta akses bimbingan guru secara langsung.

**VirtuLabs** hadir sebagai solusi laboratorium virtual berbasis web yang dapat diakses kapan saja dan dari perangkat apa saja tanpa instalasi perangkat lunak tambahan.

---

## 🎯 Tujuan

VirtuLabs dibangun dengan tujuan berikut:

1. **Memeratakan Akses Praktikum Sains**: Menyediakan laboratorium virtual interaktif untuk bidang **Fisika, Kimia, dan Biologi** yang dapat dijalankan langsung melalui browser.
2. **Mendorong Pembelajaran Berbasis Eksperimen (*Inquiry-Based Learning*)**: Memungkinkan siswa memanipulasi variabel percobaan (seperti sudut elevasi, massa pereaksi, nilai resistor, dan perbesaran lensa mikroskop) secara aman dan berulang untuk memahami hubungan sebab-akibat secara ilmiah.
3. **Menyediakan Pendampingan Belajar Cerdas & Terarah**: Mengintegrasikan **Asisten Belajar AI** yang terkunci khusus pada domain **Fisika, Kimia, dan Biologi**, serta fitur **Video Call Guru Pembimbing** secara *real-time* langsung dari ruang laboratorium.
4. **Mengintegrasikan Ekosistem Pembelajaran & Evaluasi**: Menyatukan modul teori terstruktur, panduan praktikum, simulasi 3D, pencatatan hasil pengamatan, dan kuis evaluasi otomatis dalam satu alur belajar yang tercatat di dashboard siswa maupun administrator.

---

## ✨ Fitur Utama

### 1. Laboratorium Simulasi 3D Interaktif (`Three.js`)
VirtuLabs menyediakan **4 ruang simulasi interaktif** yang masing-masing dilengkapi panel kontrol parameter, rumus kunci, langkah kerja, catatan keselamatan, dan visualisasi real-time:

| Bidang | Nama Simulasi | Parameter & Konsep yang Dipelajari |
| :--- | :--- | :--- |
| **Fisika** | **Gerak Parabola** (`physics`) | Pengaturan kecepatan awal ($v_0$), sudut elevasi ($\theta$), dan gravitasi ($g$) untuk mengamati lintasan proyektil, waktu total, tinggi maksimum, dan jarak horizontal. |
| **Fisika (Elektro)** | **Rangkaian Listrik** (`electrical`) | Penyusunan konfigurasi rangkaian **seri** dan **paralel**, pengaturan tegangan sumber dan resistor, sakelar arus, serta analisis Hukum Ohm ($V = I \times R$) dan daya listrik. |
| **Kimia** | **Reaksi Asam–Basa** (`chemistry`) | Simulasi reaksi asam asetat ($\text{CH}_3\text{COOH}$) dan natrium bikarbonat ($\text{NaHCO}_3$) dengan variasi volume & massa untuk mengamati pembentukan gas $\text{CO}_2$ dan konsep pereaksi pembatas. |
| **Biologi** | **Mikroskop & Struktur Sel** (`biology`) | Pengamatan preparat **Sel Tumbuhan** dan **Sel Hewan**, pengaturan perbesaran total ($M_{\text{okuler}} \times M_{\text{objektif}}$), ketajaman fokus mikrometer, dan efek pewarnaan (*staining*). |

### 2. Asisten Belajar AI (Khusus Fisika, Kimia & Biologi)
- **Context-Aware Tutor**: Membaca konteks materi atau laboratorium yang sedang dibuka siswa untuk merangkum konsep, menjelaskan rumus, memberikan 3 soal latihan, atau memandu langkah praktikum.
- **Pembatasan Domain Ketat**: AI secara eksplisit dibatasi hanya menjawab topik **Fisika, Kimia, dan Biologi** (menolak permintaan di luar sains seperti pembuatan kode program, game, atau topik umum non-sains).
- **Resilient Fallback & Rate Limiting**: Mendukung integrasi **Google Gemini** maupun **OpenAI API** dengan *local grounded fallback* saat API tidak tersedia, serta dilindungi *rate limiter* (`30 request/menit`).

### 3. Konsultasi Guru Pembimbing Real-Time (Jitsi Meet & WebRTC)
- **Tombol "Bertemu Guru Pembimbing" di Setiap Lab**: Siswa dapat mengirim permintaan panggilan video langsung dari halaman laboratorium dengan menyertakan nama, topik, dan catatan kendala praktikum.
- **Panel Antrean Panggilan Admin**: Administrator menerima notifikasi panggilan masuk berstatus `ringing` secara real-time, lalu dapat memilih **Terima** (masuk ke ruang Jitsi Meet terintegrasi), **Tolak** (beserta alasan), **Abaikan**, atau **Akhiri Sesi**.
- **Dukungan WebRTC P2P (`MentorCall`)**: Tersedia modul signaling SDP/ICE candidate (`offer_sdp`, `answer_sdp`, `caller_ice_candidates`, `callee_ice_candidates`) dengan kode ruangan unik untuk sesi konsultasi 1-on-1.

### 4. Materi Pembelajaran, Panduan Eksperimen & Kuis Evaluasi
- **Katalog Bidang Sains (`/laboratories/{slug}`)**: Menampilkan topik & modul materi dalam bentuk *clickable card* bernomor urut kontinu lintas halaman, lengkap dengan pagination bertema konsisten.
- **Panduan & Pencatatan Praktikum (`/experiments/{experiment}`)**: Berisi tujuan percobaan, instruksi langkah demi langkah, serta penyimpanan hasil observasi dan kesimpulan siswa (`experiment_results`).
- **Kuis Interaktif & Penilaian Otomatis (`/quizzes`)**: Soal pilihan ganda per bidang sains dengan kalkulasi skor otomatis (`quiz_results`) dan riwayat pencapaian.

### 5. Dashboard Peran & Manajemen RBAC (`Admin` & `Student`)
- **Role-Based Access Control (`App\UserRole`)**: Pemisahan akses ketat antara `admin` (`Administrator`) dan `student` (`Siswa`) menggunakan middleware `EnsureUserHasRole`.
- **Dashboard Siswa (`/student/dashboard`)**: Menampilkan progres belajar, riwayat eksperimen, dan skor kuis yang telah dikerjakan.
- **Dashboard Administrator (`/admin/dashboard`)**: Statistik pengguna & konten, **CRUD Materi & Eksperimen**, **Manajemen Role Pengguna** (dilengkapi proteksi transaksi database agar admin tidak menurunkan role sendiri atau admin terakhir), serta manajemen panggilan konsultasi siswa.

---

## 🛠 Tech Stack

### Backend & Core Framework
- **Bahasa Pemrograman**: PHP `^8.3`
- **Web Framework**: Laravel Framework `^13.17`
- **ORM & Query Layer**: Eloquent ORM + PostgreSQL PDO (`pgsql`)
- **CLI & REPL**: Laravel Artisan & Laravel Tinker `^3.0`

### Frontend & Visualisasi 3D
- **Templating**: Laravel Blade Templates
- **Build Tool**: Vite `^8.0.0` (`laravel-vite-plugin ^3.1`)
- **Styling**: Tailwind CSS `^4.0.0` (`@tailwindcss/vite`) + Custom Glassmorphism Design System (`resources/css/virtulab.css`)
- **3D Rendering Engine**: **Three.js `^0.187.0`** (`resources/js/virtulab.js`)
- **Ikonografi**: Iconify (`@iconify/tailwind4 ^1.2.3`, `@iconify-json/hugeicons ^1.2.36`)

### Database & Infrastruktur Data
- **Database Utama**: **PostgreSQL** (mendukung deployment cloud via **Supabase** Session Pooler dengan `DB_SSLMODE=require` maupun PostgreSQL lokal)
- **Skema Terkelola**: 12 file migration Laravel (17 tabel relasional lengkap dengan *foreign key constraints*, *composite indexes*, dan *cascade rules*)

### Kecerdasan Buatan & Komunikasi Real-Time
- **AI Tutor Engine**: Google Gemini API / OpenAI Chat Completions API (`app/Services/AiTutorService.php`)
- **Video Conference**: **Jitsi Meet** (`jitsi_calls`) + **WebRTC Signaling** (`mentor_calls`, `resources/js/mentor-call.js`)

### Pengujian, Kualitas Kode & Deployment
- **Testing Framework**: PHPUnit `^12.5.12` (Feature Tests untuk Auth, RBAC, Admin CRUD, Jitsi Call, AI Tutor, dan UI)
- **Code Formatter**: Laravel Pint `^1.27`
- **Deployment Target**:
  - **Vercel Serverless** (`vercel.json` + `api/index.php` menggunakan runtime `vercel-php@0.7.3`)
  - **Container / Docker** (`Dockerfile.vercel`, `Caddyfile`, `.dockerignore`)

---

## 🏗 Arsitektur Sistem

```mermaid
flowchart LR
    subgraph Client["Browser Pengguna (Siswa & Admin)"]
        UI["Blade + Tailwind CSS v4"]
        Sim3D["Three.js 3D Lab Engine"]
        CallUI["Jitsi Meet / WebRTC Client"]
        AIChat["Asisten AI Widget"]
    end

    subgraph App["Laravel 13 Application (PHP 8.3+)"]
        Router["Web Routes & Rate Limiter"]
        Auth["RBAC Middleware (admin / student)"]
        Controllers["Lab, Quiz, Admin & Call Controllers"]
        AIService["AiTutorService (Physics/Chem/Bio Guard)"]
    end

    subgraph External["Database & Layanan Eksternal"]
        DB[("PostgreSQL / Supabase")]
        LLM["Gemini / OpenAI API"]
        Jitsi["Jitsi Meet Server"]
    end

    UI --> Router
    Sim3D --> UI
    AIChat --> Router
    CallUI --> Router
    Router --> Auth --> Controllers
    Controllers --> DB
    Controllers --> AIService --> LLM
    CallUI <--> Jitsi
```

---

## 🗄 Struktur Database

Skema database dibangun melalui 12 file migration di `database/migrations`:

- **Autentikasi & Infrastruktur Laravel**: `users` (dengan kolom `role` berindeks), `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`
- **Konten & Pembelajaran**: `laboratories`, `materials`, `experiments`, `experiment_results`
- **Evaluasi Kuis**: `quizzes`, `questions`, `quiz_results`
- **Komunikasi Real-Time**: `mentor_calls` (WebRTC SDP/ICE), `jitsi_calls` (antrean panggilan ke admin/guru pembimbing)

---

## 📁 Struktur Proyek

```text
virtulabs/
├── api/
│   └── index.php                 # Entry point serverless untuk Vercel
├── app/
│   ├── Console/Commands/         # Perintah Artisan kustom (virtulabs:assign-role)
│   ├── Enums/                    # Status panggilan Jitsi (JitsiCallStatus)
│   ├── Http/
│   │   ├── Controllers/          # Lab, Quiz, AI Tutor, Jitsi, MentorCall, Admin & Student
│   │   ├── Middleware/           # EnsureUserHasRole (RBAC)
│   │   └── Requests/             # Form Request validation
│   ├── Models/                   # User, Laboratory, Material, Experiment, Quiz, Call models
│   ├── Services/                 # AiTutorService (prompting, API integration, local fallback)
│   └── UserRole.php              # Backed Enum ('admin', 'student')
├── database/
│   ├── factories/                # Model factories untuk pengujian
│   ├── migrations/               # 12 file migration (17 tabel PostgreSQL)
│   └── seeders/                  # DatabaseSeeder, AdminUserSeeder, VirtuLabSeeder
├── resources/
│   ├── css/                      # Tailwind v4 + virtulab.css
│   ├── js/                       # virtulab.js (Three.js 3D labs), ai-tutor.js, mentor-call.js
│   └── views/                    # Blade UI (landing, labs, quizzes, admin, student, pagination)
├── routes/
│   └── web.php                   # Definisi seluruh rute aplikasi & middleware
├── tests/
│   └── Feature/                  # Pengujian otomatis fitur & keamanan RBAC
├── Dockerfile.vercel             # Konfigurasi container opsional
└── vercel.json                   # Konfigurasi routing & build Vercel
```

---

## 🚀 Panduan Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **PHP** `>= 8.3` (dengan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer**
- **Node.js** `>= 20` & **npm**
- **PostgreSQL** (lokal atau Supabase)

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/Linggasasi/virtulabs.git
   cd virtulabs
   ```

2. **Install dependensi backend & frontend**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi PostgreSQL (dan opsional `GEMINI_API_KEY`) di file `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=virtulabs
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   DB_SSLMODE=prefer

   # Opsional untuk Asisten AI berbasis LLM
   GEMINI_API_KEY=your_gemini_api_key
   ```

4. **Jalankan migrasi & seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Build aset frontend & jalankan server pengembangan**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan mode development bersamaan (Laravel + Vite + Queue/Logs):
   ```bash
   composer run dev
   ```
   Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

### Akun Demo Default (Seeder)
Setelah menjalankan `AdminUserSeeder`, akun administrator bawaan tersedia dengan kredensial:
- **Email**: `admin@virtulabs.test`
- **Password**: `password`
- **Role**: `Administrator`

Anda juga dapat menetapkan role pengguna secara manual melalui perintah Artisan:
```bash
php artisan virtulabs:assign-role email@contoh.com admin
```

---

## 🧪 Pengujian & Kualitas Kode

Jalankan seluruh suite pengujian PHPUnit dan formatter Laravel Pint:

```bash
# Menjalankan seluruh feature & unit test
php artisan test

# Memeriksa & merapikan gaya kode PHP (Laravel Pint)
php vendor/bin/pint
```

---

## ☁️ Deployment

Proyek ini telah dilengkapi konfigurasi siap pakai untuk **Vercel** ([vercel.json](file:///d:/Projects/virtulabs/vercel.json) & [api/index.php](file:///d:/Projects/virtulabs/api/index.php)) serta **Docker** ([Dockerfile.vercel](file:///d:/Projects/virtulabs/Dockerfile.vercel)):

1. Hubungkan database PostgreSQL cloud (misalnya **Supabase** Session Pooler dengan `DB_SSLMODE=require`).
2. Pastikan migrasi dan seeder telah dijalankan ke database production (`php artisan migrate --seed`).
3. Import repository ke Vercel dan atur **Environment Variables** (`APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE`, dan `GEMINI_API_KEY`).
4. Deploy — Vercel akan menjalankan `npm run build` dan menyajikan aplikasi melalui serverless entry point `api/index.php`.

---

<div align="center">
  Dibangun dengan dedikasi untuk memajukan pembelajaran sains interaktif di Indonesia.
</div>
