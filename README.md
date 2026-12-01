<div align="center">

# 🧪 VirtuLabs

### Laboratorium Sains Virtual 3D Interaktif untuk Fisika, Kimia, dan Biologi

**Platform pembelajaran digital interaktif berbasis visualisasi dan simulasi, dilengkapi Asisten AI Sains dan konsultasi video langsung dengan Guru Pembimbing.**

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Three.js](https://img.shields.io/badge/Three.js-0.187-000000?style=for-the-badge&logo=threedotjs&logoColor=white)](https://threejs.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Supabase-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev)
[![SDG 4](https://img.shields.io/badge/SDG-4_Quality_Education-C5192D?style=for-the-badge)](https://sdgs.un.org/goals/goal4)

**Horizon UMN 2026 · Website Development Competition · "Crack the Egg"**
**Subtema 2: Membangun Platform Pembelajaran Digital Interaktif melalui Visualisasi dan Simulasi**

[🌐 Live Demo](#-tautan-pengumpulan) · [📦 Repository](https://github.com/ravafirdaus/VirtuLabs) · [🚀 Cara Menjalankan](#-cara-menjalankan-secara-lokal) · [🧪 Pengujian](#-pengujian-dan-jaminan-kualitas)

</div>

---

## 📋 Daftar Isi

1. [Tautan Pengumpulan](#-tautan-pengumpulan)
2. [Ringkasan Eksekutif](#-ringkasan-eksekutif)
3. [Latar Belakang](#-latar-belakang)
4. [Tujuan](#-tujuan)
5. [Kesesuaian dengan Tema dan SDG 4](#-kesesuaian-dengan-tema-dan-sdg-4)
6. [Fitur](#-fitur)
7. [Katalog Konten Pembelajaran](#-katalog-konten-pembelajaran)
8. [Tech Stack](#-tech-stack)
9. [Arsitektur Sistem](#-arsitektur-sistem)
10. [Rancangan Basis Data](#-rancangan-basis-data)
11. [Alur Pengguna (User Flow)](#-alur-pengguna-user-flow)
12. [Desain dan Aksesibilitas](#-desain-dan-aksesibilitas)
13. [Keamanan](#-keamanan)
14. [Struktur Proyek](#-struktur-proyek)
15. [Cara Menjalankan Secara Lokal](#-cara-menjalankan-secara-lokal)
16. [Cara Penggunaan](#-cara-penggunaan)
17. [Pengujian dan Jaminan Kualitas](#-pengujian-dan-jaminan-kualitas)
18. [Deployment](#-deployment)
19. [Dampak yang Diharapkan](#-dampak-yang-diharapkan)
20. [Keterbatasan dan Rencana Pengembangan](#-keterbatasan-dan-rencana-pengembangan)
21. [Orisinalitas dan Transparansi Penggunaan AI](#-orisinalitas-dan-transparansi-penggunaan-ai)
22. [Tim Pengembang](#-tim-pengembang)

---

## 🔗 Tautan Pengumpulan

| Item | Tautan |
| :--- | :--- |
| 🌐 Website (deploy) | **[https://virtulabs.vercel.app/](https://virtulabs.vercel.app/)** |
| 📦 Repository GitHub | https://github.com/ravafirdaus/VirtuLabs |
| 📄 README | `README.md` (berkas ini) |
| 🔑 Akun demo Administrator | `admin@virtulabs.test` / `password` (hanya untuk lingkungan demo/lokal) |
| 🎓 Akun demo Siswa | Daftar mandiri melalui halaman `/register` (peran otomatis: Siswa) |

---

## 🧭 Ringkasan Eksekutif

**VirtuLabs** adalah website laboratorium sains virtual yang membawa praktikum **Fisika, Kimia, dan Biologi** ke dalam browser. Siswa tidak hanya membaca teori. Mereka masuk ke ruang laboratorium 3D, mengubah parameter percobaan lewat panel kontrol, lalu mengamati hasilnya secara langsung.

Satu alur belajar disatukan dalam satu platform:

- **Teori terstruktur** → konsep, rumus, dan tujuan percobaan.
- **Praktik simulasi 3D** → eksperimen interaktif dengan parameter yang bisa diubah.
- **Evaluasi** → pre-test, post-test, dan kuis per materi dengan penilaian otomatis.
- **Pendampingan** → Asisten AI yang dibatasi pada sains dan panggilan video ke Guru Pembimbing.

Angka kunci proyek (diverifikasi dari kode sumber):

| Aspek | Jumlah |
| :--- | :---: |
| Bidang laboratorium | **3** (Fisika, Kimia, Biologi) |
| Mode simulasi 3D interaktif | **15** |
| Materi pembelajaran | **24** (8 per bidang) |
| Panduan eksperimen | **24** (1 per materi) |
| Kuis evaluasi | **30** (6 pre/post-test + 24 kuis per materi), sekitar 300 soal |
| Tabel basis data | **17** (12 berkas migration) |
| Peran pengguna | **2** (Administrator, Siswa) |
| Rute aplikasi | 40+ endpoint web |
| Feature test otomatis | **39** metode uji pada 12 berkas |

---

## 🌍 Latar Belakang

Pelajaran IPA (Fisika, Kimia, Biologi) pada jenjang SMP dan SMA sangat bergantung pada praktikum. Praktikum menjembatani rumus di papan tulis dengan gejala yang bisa diamati. Di lapangan, jembatan itu sering tidak terbangun karena beberapa kendala nyata.

**Masalah yang dihadapi sekolah dan siswa:**

- **Fasilitas laboratorium tidak merata.** Tidak semua sekolah memiliki mikroskop yang layak, perangkat rangkaian listrik, atau bahan kimia yang selalu tersedia. Sekolah di daerah dengan anggaran terbatas paling terdampak.
- **Risiko keselamatan dan biaya bahan habis pakai.** Eksperimen kimia dan kelistrikan menuntut kehati-hatian. Karena bahan terbatas, siswa jarang diberi kesempatan mencoba banyak variasi atau mengulang percobaan yang gagal.
- **Waktu praktikum singkat dan pendampingan minim.** Satu sesi praktikum biasanya hanya cukup untuk satu kali percobaan. Siswa yang bingung sulit mendapat penjelasan personal.
- **Pembelajaran sains cenderung abstrak.** Konsep seperti lintasan proyektil, arus pada rangkaian paralel, pereaksi pembatas, atau struktur organel sel sulit dibayangkan hanya dari teks dan gambar dua dimensi.
- **Media digital yang ada terpecah.** Siswa harus berpindah antara buku, video, aplikasi kuis, dan aplikasi chat. Tidak ada satu tempat yang menyatukan teori, simulasi, latihan soal, dan bantuan.

**Mengapa visualisasi dan simulasi?**

Simulasi interaktif mengubah siswa dari penonton menjadi pelaku. Ketika siswa mengubah sudut peluncur dari 30 derajat ke 60 derajat dan langsung melihat lintasan serta jarak berubah, hubungan sebab-akibat tertangkap lebih cepat daripada membaca rumus. Simulasi juga aman, bisa diulang tanpa batas, dan tidak memerlukan bahan habis pakai.

**VirtuLabs** dibangun untuk menjawab seluruh masalah tersebut dalam satu website yang dapat dibuka dari perangkat apa pun tanpa instalasi.

---

## 🎯 Tujuan

### Tujuan Umum

Menyediakan platform pembelajaran sains digital yang interaktif, aman, dan dapat diakses kapan saja, sehingga pengalaman praktikum tidak bergantung pada kelengkapan fasilitas fisik sekolah.

### Tujuan Khusus

1. **Memeratakan akses praktikum sains.** Menghadirkan laboratorium virtual Fisika, Kimia, dan Biologi yang berjalan langsung di browser.
2. **Mendorong pembelajaran berbasis eksperimen (inquiry-based learning).** Siswa memanipulasi variabel seperti kecepatan awal, sudut, massa, gaya, hambatan, perbesaran lensa, dan volume larutan untuk memahami hubungan sebab-akibat secara mandiri.
3. **Menyatukan teori, praktik, dan evaluasi dalam satu alur.** Setiap materi tersambung ke panduan eksperimen, simulasi 3D, dan kuis, lalu progres tercatat di dashboard.
4. **Menyediakan pendampingan yang selalu tersedia.** Asisten AI membantu merangkum materi, menjelaskan rumus, dan memberi soal latihan. Untuk kebingungan yang lebih dalam, siswa dapat meminta panggilan video ke guru dari halaman laboratorium.
5. **Memberi guru alat kelola konten dan pantau.** Administrator dapat mengelola materi dan eksperimen, mengatur peran pengguna, serta menerima dan melayani permintaan konsultasi.

### Indikator Keberhasilan

| Tujuan | Indikator yang dapat diamati di website |
| :--- | :--- |
| Akses praktikum merata | Seluruh 15 simulasi dapat dibuka dari browser tanpa instalasi dan tanpa login |
| Pembelajaran eksperimen | Parameter (slider/pilihan) mengubah hasil simulasi dan nilai pengamatan secara langsung |
| Alur terpadu | Materi → panduan eksperimen → simulasi → kuis saling terhubung lewat tautan |
| Pendampingan | Widget Asisten AI dan tombol "Bertemu Guru Pembimbing" tersedia di halaman lab |
| Pemantauan | Dashboard siswa menampilkan progres dan riwayat nilai, dashboard admin menampilkan statistik |

---

## 🌐 Kesesuaian dengan Tema dan SDG 4

VirtuLabs dikembangkan untuk **Subtema 2: Membangun Platform Pembelajaran Digital Interaktif melalui Visualisasi dan Simulasi** dan berkontribusi pada **SDG 4: Pendidikan Berkualitas**.

| Tuntutan Subtema 2 | Wujud di VirtuLabs |
| :--- | :--- |
| Platform pembelajaran digital | Website lengkap dengan autentikasi, peran, dashboard, katalog materi, dan kuis |
| Interaktif | 15 simulasi dengan kontrol parameter, objek 3D yang dapat dipilih, zoom, dan efek parallax kamera |
| Visualisasi | Adegan 3D real-time berbasis Three.js dengan pencahayaan, bayangan, dan material realistis |
| Simulasi | Model fisika dan kimia sederhana: gerak parabola, hukum Newton, kalor, gelombang, rangkaian listrik, pH, struktur atom, osmosis, fotosintesis, pencernaan, peredaran darah, mitosis, dan genetika |

| Target SDG 4 | Kontribusi |
| :--- | :--- |
| 4.1 Pendidikan dasar dan menengah berkualitas | Konten sains terstruktur lengkap dengan evaluasi |
| 4.a Fasilitas pendidikan yang efektif dan aman | Laboratorium virtual sebagai pengganti fasilitas fisik yang tidak tersedia |
| 4.c Peningkatan kualitas tenaga pengajar | Alat bantu guru: kelola konten, pantau statistik, dan layani konsultasi daring |

---

## ✨ Fitur

### 1. Laboratorium Simulasi 3D Interaktif

Setiap laboratorium memiliki dua mode yang dapat dialihkan lewat tab: **Teori** dan **Praktik**.

- **Tab Teori**: tujuan pembelajaran, penjelasan konsep, konsep penting, rumus kunci, dan catatan batasan model.
- **Tab Praktik (Virtual Experiment Room)**: adegan 3D, panel kontrol parameter, langkah kerja, **Live Observation** (nilai hasil yang berubah real-time), dan **lembar kerja (worksheet)** untuk mencatat pengamatan.
- **Interaksi 3D**: pemilihan objek dengan klik, zoom, dan efek parallax kamera mengikuti gerakan pointer.
- **Rendering realistis**: tone mapping ACES Filmic, bayangan lunak (PCF Soft), peta lingkungan prosedural agar kaca dan logam memantulkan cahaya, serta pembatasan pixel ratio agar tetap ringan di perangkat mobile.

**Rumus inti yang diterapkan pada simulasi unggulan** (ditulis dalam notasi sederhana):

```text
Gerak parabola   : t_total = 2*v0*sin(theta)/g
                   h_maks  = v0^2*sin(theta)^2/(2*g)
                   R       = v0^2*sin(2*theta)/g
Hukum Ohm        : V = I*R
Hambatan seri    : R_total = R1 + R2
Hambatan paralel : 1/R_total = 1/R1 + 1/R2
Reaksi asam-basa : CH3COOH + NaHCO3 -> CH3COONa + H2O + CO2   (mol 1 : 1)
Mikroskop        : M_total = M_okuler * M_objektif
```

### 2. Asisten Belajar AI Khusus Sains

- **Sadar konteks**: widget membaca judul dan isi materi yang sedang dibuka, sehingga jawaban relevan dengan halaman aktif.
- **Aksi cepat**: merangkum materi, menjelaskan rumus, memberi soal latihan, dan memandu langkah praktikum.
- **Dibatasi pada Fisika, Kimia, dan Biologi**: instruksi sistem melarang topik di luar sains (misalnya pemrograman, resep, politik, atau hiburan) dan mengarahkan pengguna kembali ke topik sains.
- **Tangguh terhadap gangguan layanan (graceful degradation)**: rantai penyedia berjenjang. Jika satu penyedia gagal atau tidak dikonfigurasi, sistem otomatis lanjut ke berikutnya.

```mermaid
flowchart LR
    Q[Pertanyaan Siswa] --> A{SNIFOXAI_API_KEY ada?}
    A -- ya --> S[SnifoxAI - OpenAI-compatible]
    A -- tidak --> B
    S -- gagal --> B{GEMINI_API_KEY ada?}
    B -- ya --> G[Google Gemini]
    B -- tidak --> C
    G -- gagal --> C{OPENAI_API_KEY ada?}
    C -- ya --> O[OpenAI Chat Completions]
    C -- tidak --> L
    O -- gagal --> L[Local Grounded Reply]
    S --> R[Jawaban]
    G --> R
    O --> R
    L --> R
```

- **Mode lokal (tanpa API key)**: jawaban disusun dari konteks materi di halaman (ringkasan, penjelasan rumus, pembuatan soal latihan, tips praktik) dengan dukungan pencarian ringkasan Wikipedia berbahasa Indonesia. Fitur tetap berguna saat demo tanpa kunci API.
- **Pembatasan laju**: endpoint chat dibatasi 30 permintaan per menit untuk mencegah penyalahgunaan.

### 3. Konsultasi Guru Pembimbing Real-Time

- **Tombol "Bertemu Guru Pembimbing"** di halaman laboratorium. Siswa mengirim permintaan berisi nama, topik, dan catatan kendala.
- **Antrean panggilan untuk Administrator/Guru** dengan status `ringing`, `accepted`, `rejected`, `cancelled`, `missed`, dan `ended`. Guru dapat **Terima**, **Tolak**, **Abaikan**, atau **Akhiri** sesi.
- **Ruang video Jitsi Meet** terintegrasi. Siswa otomatis masuk ke ruang yang sama setelah panggilan diterima. Domain Jitsi dapat dikonfigurasi lewat `JITSI_DOMAIN` (bawaan: `meet.jit.si`).
- **Modul signaling WebRTC peer-to-peer (`mentor_calls`)** untuk sesi 1-on-1 dengan kode ruangan unik, pertukaran SDP offer/answer, dan ICE candidate.
- **Polling status** sehingga siswa dan guru mendapat pembaruan tanpa memuat ulang halaman.

### 4. Materi, Panduan Eksperimen, dan Kuis

- **Katalog per bidang** (`/laboratories/{slug}`): kartu materi bernomor berurutan dengan paginasi.
- **Halaman materi** (`/materials/{id}`): isi teori lengkap dan tautan langsung ke simulasi yang sesuai.
- **Panduan eksperimen** (`/experiments/{id}`): tujuan, instruksi langkah demi langkah, dan tipe simulasi terkait.
- **Kuis pilihan ganda** (`/quizzes`): pre-test, post-test, dan kuis per materi. Skor dihitung otomatis di server, disertai pembahasan jawaban benar dan salah. Skor tersimpan ke akun bila siswa login.
- **Pemetaan cerdas materi ke simulasi**: judul materi dipetakan ke mode simulasi yang tepat (misalnya materi "Hukum Newton" membuka simulasi `newton`, materi "Osmosis" membuka simulasi `osmosis`).

### 5. Dashboard Berbasis Peran (RBAC)

| Peran | Kemampuan |
| :--- | :--- |
| **Siswa** (`student`) | Dashboard progres pembelajaran, aktivitas praktikum terbaru, riwayat evaluasi dan nilai, daftar laboratorium, serta permintaan konsultasi ke guru |
| **Administrator** (`admin`) | Statistik pengguna dan konten, **CRUD Materi dan Eksperimen**, manajemen peran pengguna, serta antrean dan ruang panggilan konsultasi |

- Pemisahan akses ditegakkan middleware `EnsureUserHasRole` pada rute `role:admin` dan `role:student`.
- Perlindungan integritas: Administrator **tidak dapat menurunkan perannya sendiri** dan **tidak dapat menurunkan Administrator terakhir**, baik lewat antarmuka web maupun perintah konsol.
- Validasi relasi: sebuah eksperimen hanya dapat dikaitkan ke materi yang berada pada laboratorium yang sama.
- **Riwayat lab terakhir**: tiga laboratorium yang terakhir dibuka disimpan di sesi dan ditampilkan di dashboard VirtuLab agar siswa mudah melanjutkan.

### 6. Autentikasi dan Pengalaman Awal

- Registrasi dan login dengan validasi (Form Request), kata sandi ter-hash, dan sesi yang diinvalidasi saat logout.
- Landing page memuat daftar laboratorium langsung dari basis data, dengan tampilan kosong yang informatif bila data belum ada.
- Jam digital zona waktu Jakarta pada antarmuka.

---

## 📚 Katalog Konten Pembelajaran

Seluruh konten dimuat melalui seeder dan dapat dikelola Administrator dari dashboard.

### 🔬 Laboratorium Biologi (8 materi, 7 mode simulasi)

| # | Materi | Simulasi |
| :-: | :--- | :--- |
| 1 | Struktur dan Organel Sel Makhluk Hidup | `biology` (mikroskop sel tumbuhan dan hewan) |
| 2 | Mikroskop dan Teknik Pewarnaan Preparat | `biology` |
| 3 | Transpor Membran: Difusi, Osmosis, Transpor Aktif | `osmosis` |
| 4 | Jaringan Tumbuhan dan Proses Fotosintesis | `photosynthesis` |
| 5 | Sistem Pencernaan Manusia dan Enzim | `digestion` |
| 6 | Sistem Peredaran Darah dan Respirasi | `circulation` |
| 7 | Pembelahan Sel: Mitosis dan Meiosis | `mitosis` |
| 8 | Genetika Dasar, Hukum Mendel, dan Ekosistem | `genetics` |

### ⚛️ Laboratorium Fisika (8 materi, 5 mode simulasi)

| # | Materi | Simulasi |
| :-: | :--- | :--- |
| 1 | Besaran, Satuan, dan Pengukuran Presisi | `physics` |
| 2 | Kinematika Gerak Parabola | `physics` (peluncur proyektil 3D) |
| 3 | Hukum Newton tentang Gerak dan Gaya Gesek | `newton` |
| 4 | Usaha, Energi Kinetik, dan Kekekalan Energi Mekanik | `physics` |
| 5 | Suhu, Kalor, dan Perpindahan Panas | `thermo` |
| 6 | Gelombang Mekanik, Bunyi, dan Cahaya (Optika) | `waves` |
| 7 | Hukum Ohm dan Rangkaian Seri-Paralel | `electrical` |
| 8 | Medan Magnet dan Induksi Elektromagnetik | `electrical` |

### 🧪 Laboratorium Kimia (8 materi, 3 mode simulasi)

| # | Materi | Simulasi |
| :-: | :--- | :--- |
| 1 | Struktur Atom, Konfigurasi Elektron, Tabel Periodik | `atom` |
| 2 | Ikatan Kimia: Ion, Kovalen, Logam | `atom` |
| 3 | Tata Nama Senyawa dan Persamaan Reaksi | `chemistry` |
| 4 | Hukum Dasar Kimia dan Stoikiometri (Konsep Mol) | `chemistry` |
| 5 | Reaksi Asam-Basa dan Pembentukan Gas | `chemistry` (beaker cuka dan soda kue) |
| 6 | Larutan Elektrolit, Skala pH, dan Titrasi | `ph` |
| 7 | Laju Reaksi dan Faktor yang Memengaruhinya | `chemistry` |
| 8 | Termokimia: Reaksi Eksoterm dan Endoterm | `chemistry` |

> Total: 5 simulasi Fisika + 3 simulasi Kimia + 7 simulasi Biologi = **15 mode simulasi**.

### 📝 Evaluasi

- **6 kuis pre-test dan post-test** (Pre dan Post untuk masing-masing Fisika, Kimia, Biologi).
- **24 kuis per materi**, masing-masing 10 soal pilihan ganda (240 soal).

---

## 🛠 Tech Stack

### Backend

| Komponen | Teknologi | Peran |
| :--- | :--- | :--- |
| Bahasa | **PHP ^8.3** | Logika server |
| Framework | **Laravel ^13.17** | Routing, middleware, validasi, ORM, sesi, rate limiting |
| ORM | **Eloquent** | Model, relasi, factory, seeder |
| Basis data | **PostgreSQL** (driver `pgsql`) | Penyimpanan relasional. Mendukung Supabase Session Pooler (`DB_SSLMODE=require`) |
| CLI | Artisan, Tinker | Migrasi, seeding, perintah kustom `users:assign-role` |
| HTTP Client | Laravel HTTP Client | Integrasi API AI dan Wikipedia |

### Frontend dan Visualisasi

| Komponen | Teknologi | Peran |
| :--- | :--- | :--- |
| Templating | **Laravel Blade** (komponen anonim) | Antarmuka server-rendered |
| Build tool | **Vite ^8** + `laravel-vite-plugin` | Bundling dan hot reload |
| Styling | **Tailwind CSS ^4** + sistem desain kustom (`virtulab.css`, gaya glassmorphism) | Tampilan responsif |
| Rendering 3D | **Three.js ^0.187** (WebGL) | Seluruh adegan simulasi |
| Ikon | Iconify + set `hugeicons` | Ikonografi konsisten |
| Font | Instrument Sans (self-hosted via Vite) | Tipografi yang konsisten tanpa ketergantungan CDN |
| JavaScript | Vanilla ES Modules | `virtulab.js`, `ai-tutor.js`, `mentor-call.js`, `jakarta-clock.js` |

### AI dan Komunikasi Real-Time

| Komponen | Teknologi |
| :--- | :--- |
| Tutor AI | SnifoxAI (OpenAI-compatible), Google Gemini (`gemini-2.5-flash` bawaan), OpenAI (`gpt-4o-mini` bawaan), dan mode lokal |
| Video konsultasi | **Jitsi Meet** |
| Sinyal P2P | **WebRTC** (SDP dan ICE melalui endpoint Laravel) |

### Kualitas dan Deployment

| Komponen | Teknologi |
| :--- | :--- |
| Pengujian | **PHPUnit ^12.5** (Feature dan Unit test) |
| Format kode | **Laravel Pint ^1.27** |
| Pengembangan berbantuan | Laravel Boost (MCP) dan panduan konvensi di `.github/skills` |
| Kontainer | **Docker** multi-stage: Node 24 (build Vite) lalu **FrankenPHP** dengan PHP 8.4 (runtime) |
| Web server | **Caddy** (bawaan FrankenPHP) dengan kompresi `zstd` dan `gzip` |
| Hosting | Container/Vercel (`Dockerfile.vercel`) dan basis data PostgreSQL cloud |

---

## 🏗 Arsitektur Sistem

```mermaid
flowchart TB
    subgraph Client["Browser (Siswa dan Administrator)"]
        UI["Blade + Tailwind CSS 4"]
        Sim["Three.js - 15 Mode Simulasi 3D"]
        Chat["Widget Asisten AI"]
        Call["Klien Jitsi Meet / WebRTC"]
    end

    subgraph App["Laravel 13 (PHP 8.3+)"]
        Router["Routes + Rate Limiter"]
        RBAC["Middleware RBAC admin / student"]
        Ctrl["Controllers: Lab, Material, Experiment, Quiz, Auth, Admin, Jitsi, MentorCall"]
        Svc["AiTutorService"]
        Models["Eloquent Models"]
    end

    subgraph Ext["Layanan dan Data"]
        DB[("PostgreSQL / Supabase")]
        LLM["SnifoxAI / Gemini / OpenAI"]
        Wiki["Wikipedia ID API"]
        Jitsi["Jitsi Meet"]
    end

    UI --> Router
    Sim --> UI
    Chat -->|POST /ai-tutor/chat| Router
    Call --> Router
    Router --> RBAC --> Ctrl
    Ctrl --> Models --> DB
    Ctrl --> Svc
    Svc --> LLM
    Svc --> Wiki
    Call <--> Jitsi
```

### Prinsip Desain

- **Server-rendered dengan peningkatan progresif.** Halaman utama dirender Blade sehingga cepat dan ramah SEO. JavaScript menambah interaktivitas (simulasi, chat, panggilan).
- **Pemisahan tanggung jawab.** Controller tipis, validasi di Form Request, logika AI di `AiTutorService`, peran di enum `UserRole`, dan status panggilan di enum `JitsiCallStatus`.
- **Degradasi yang anggun.** Fitur AI tetap berfungsi tanpa API key. Halaman laboratorium tetap menampilkan konten bila basis data kosong.
- **Aset ringan.** Hasil build Vite sekitar 1 MB (20 berkas, termasuk font) dengan code splitting per halaman.

---

## 🗄 Rancangan Basis Data

17 tabel dibentuk oleh 12 berkas migration, lengkap dengan foreign key, indeks, dan aturan cascade.

```mermaid
erDiagram
    USERS ||--o{ QUIZ_RESULTS : mengerjakan
    USERS ||--o{ EXPERIMENT_RESULTS : mencatat
    USERS ||--o{ JITSI_CALLS : meminta
    LABORATORIES ||--o{ MATERIALS : memiliki
    LABORATORIES ||--o{ QUIZZES : memiliki
    MATERIALS ||--o{ EXPERIMENTS : memiliki
    EXPERIMENTS ||--o{ EXPERIMENT_RESULTS : menghasilkan
    QUIZZES ||--o{ QUESTIONS : berisi
    QUIZZES ||--o{ QUIZ_RESULTS : dinilai

    USERS { bigint id PK
            string name
            string email
            string role
            string password }
    LABORATORIES { bigint id PK
                   string name
                   string slug
                   text description }
    MATERIALS { bigint id PK
                bigint laboratory_id FK
                string title
                text content }
    EXPERIMENTS { bigint id PK
                  bigint material_id FK
                  string title
                  text objectives
                  text instructions
                  string simulation_type }
    EXPERIMENT_RESULTS { bigint id PK
                         bigint user_id FK
                         bigint experiment_id FK
                         string status }
    QUIZZES { bigint id PK
              bigint laboratory_id FK
              string title }
    QUESTIONS { bigint id PK
                bigint quiz_id FK
                text question
                string correct_answer }
    QUIZ_RESULTS { bigint id PK
                   bigint user_id FK
                   bigint quiz_id FK
                   decimal score }
    JITSI_CALLS { bigint id PK
                  bigint user_id FK
                  string status }
    MENTOR_CALLS { bigint id PK
                   string room_code
                   text offer_sdp
                   text answer_sdp }
```

| Kelompok | Tabel |
| :--- | :--- |
| Autentikasi dan infrastruktur | `users` (kolom `role` berindeks), `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |
| Konten pembelajaran | `laboratories`, `materials`, `experiments`, `experiment_results` |
| Evaluasi | `quizzes`, `questions`, `quiz_results` |
| Komunikasi real-time | `jitsi_calls`, `mentor_calls` |

---

## 🧑‍🎓 Alur Pengguna (User Flow)

```mermaid
flowchart LR
    A[Landing Page] --> B[Pilih Laboratorium]
    B --> C[Pilih Materi]
    C --> D[Baca Teori]
    D --> E[Panduan Eksperimen]
    E --> F[Praktik Simulasi 3D]
    F --> G{Butuh bantuan?}
    G -- Konsep --> H[Asisten AI]
    G -- Mendalam --> I[Video Call Guru]
    H --> F
    I --> F
    F --> J[Kuis Evaluasi]
    J --> K[Skor dan Pembahasan]
    K --> L[Dashboard Progres]
```

**Alur Administrator:** Login → Dashboard statistik → Kelola Materi dan Eksperimen → Atur peran pengguna → Layani antrean panggilan (Terima, Tolak, Abaikan, Akhiri).

---

## 🎨 Desain dan Aksesibilitas

### Prinsip Desain

- **Bahasa visual tenang dan fokus belajar**: palet hijau-teal dengan permukaan kaca (glassmorphism) agar fokus tertuju pada konten dan simulasi.
- **Hirarki jelas**: kicker label, judul, ringkasan, lalu aksi. Setiap bidang sains memiliki warna aksen sendiri.
- **Umpan balik langsung**: nilai pengamatan berubah seiring slider digeser, dengan status dan pesan yang jelas.
- **Antarmuka berbahasa Indonesia** (`lang="id"`) dengan istilah ilmiah yang konsisten.

### Responsivitas

- Meta viewport pada seluruh layout dan tata letak berbasis grid/flex dengan breakpoint untuk layar kecil.
- Kanvas 3D menghitung ulang ukuran (`resize`) saat tab Praktik dibuka dan saat jendela berubah.
- Pixel ratio renderer dibatasi maksimal 2 untuk menjaga performa di ponsel.

### Aksesibilitas yang Diterapkan

| Praktik | Penerapan |
| :--- | :--- |
| Bahasa dokumen | Atribut `lang="id"` pada semua layout |
| Pola WAI-ARIA tab | `role="tablist"`, `role="tab"`, `role="tabpanel"`, `aria-selected`, `aria-controls` pada tab Teori dan Praktik |
| Label kontrol | Setiap slider dan input memakai `<label for>`, nilai ditampilkan lewat elemen `<output>` |
| Pengumuman dinamis | `aria-live`, `role="status"`, dan `role="alert"` untuk pesan status dan galat |
| Indikator progres | `role="progressbar"` dengan `aria-valuenow`, `aria-valuemin`, `aria-valuemax` |
| Elemen dekoratif | `aria-hidden="true"` pada ikon dan ilustrasi dekoratif |
| Nama aksesibel | `aria-label` pada kanvas 3D, tombol ikon, dan navigasi |
| Status halaman | `aria-current` pada navigasi aktif |
| Validasi formulir | `aria-invalid` dan `aria-describedby` pada pesan kesalahan |
| Preferensi gerak | Media query `prefers-reduced-motion: reduce` untuk mengurangi animasi |
| Teks khusus pembaca layar | Kelas `sr-only` |

---

## 🔒 Keamanan

- **Autentikasi**: kata sandi di-hash (bcrypt, `BCRYPT_ROUNDS=12`), sesi diregenerasi dan diinvalidasi saat logout.
- **Otorisasi berlapis**: middleware peran pada seluruh rute admin dan siswa, dengan uji otomatis untuk akses lintas peran.
- **Rate limiting**:
  - Login: **5 percobaan per menit** per kombinasi email dan IP.
  - Registrasi: 10 permintaan per menit.
  - Asisten AI: 30 permintaan per menit.
- **Validasi input** menggunakan Form Request dan aturan `validate()` (misalnya jawaban kuis hanya `a-d`).
- **Perlindungan CSRF** bawaan Laravel pada seluruh permintaan `POST`/`PATCH`.
- **Pencegahan XSS**: Blade meng-escape keluaran secara default, dan ada uji yang memastikan konten tersimpan ditampilkan dengan aman.
- **Integritas peran**: transaksi dan pemeriksaan agar Administrator terakhir tidak dapat diturunkan.
- **Rahasia di luar repository**: kunci API dan kredensial basis data hanya dibaca dari `.env`, dan `.env` tidak boleh di-commit.

---

## 📁 Struktur Proyek

```text
virtulabs/
├── app/
│   ├── Console/Commands/AssignUserRole.php   # php artisan users:assign-role
│   ├── Enums/JitsiCallStatus.php             # ringing, accepted, rejected, cancelled, missed, ended
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                        # Dashboard, Materi, Eksperimen, Pengguna, Jitsi
│   │   │   ├── Auth/                         # Registrasi dan login
│   │   │   ├── Student/                      # Dashboard siswa
│   │   │   ├── VirtuLabController.php        # Katalog 4 lab inti + pemetaan ke 15 simulasi
│   │   │   ├── LaboratoryController.php
│   │   │   ├── MaterialController.php
│   │   │   ├── ExperimentController.php
│   │   │   ├── QuizController.php            # Penilaian kuis otomatis
│   │   │   ├── AiTutorController.php
│   │   │   ├── JitsiCallController.php
│   │   │   └── MentorCallController.php      # Signaling WebRTC
│   │   ├── Middleware/EnsureUserHasRole.php
│   │   └── Requests/                         # Form Request (Admin dan Auth)
│   ├── Models/                               # 10 model Eloquent
│   ├── Services/AiTutorService.php           # Rantai penyedia AI + fallback lokal
│   └── UserRole.php                          # Enum admin / student
├── database/
│   ├── migrations/                           # 12 berkas, 17 tabel
│   ├── seeders/                              # Admin, Laboratory, LearningContent, Quiz, MaterialQuiz
│   └── factories/
├── resources/
│   ├── css/                                  # app.css, virtulab.css (sistem desain)
│   ├── js/                                   # virtulab.js (Three.js), ai-tutor.js, mentor-call.js
│   └── views/                                # Blade: landing, virtulab, lab, kuis, admin, student, auth
├── routes/web.php                            # Seluruh rute dan middleware
├── tests/Feature/                            # 39 metode uji
├── Dockerfile.vercel                         # Build multi-stage Node + FrankenPHP
├── Caddyfile
└── vite.config.js
```

---

## 🚀 Cara Menjalankan Secara Lokal

### Prasyarat

- **PHP ≥ 8.3** dengan ekstensi `pdo_pgsql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `curl`
- **Composer 2**
- **Node.js ≥ 20** dan **npm**
- **PostgreSQL** lokal, atau proyek **Supabase**

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/ravafirdaus/VirtuLabs.git
cd VirtuLabs

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi basis data pada `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=virtulabs
DB_USERNAME=postgres
DB_PASSWORD=isi_password_anda
DB_SSLMODE=prefer          # gunakan "require" untuk Supabase

# OPSIONAL - fitur AI (tanpa kunci, Asisten AI memakai mode lokal)
SNIFOXAI_API_KEY=
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash
OPENAI_API_KEY=
JITSI_DOMAIN=meet.jit.si
```

```bash
# 4. Migrasi dan isi data awal (3 lab, 24 materi, 24 eksperimen, 30 kuis, akun admin)
php artisan migrate --seed

# 5. Build aset dan jalankan
npm run build
php artisan serve
```

Buka **http://127.0.0.1:8000**.

Alternatif cepat:

```bash
composer run setup   # install, key:generate, migrate, npm install, build
composer run dev     # mode pengembangan (server + Vite)
```

### Akun Demo

| Peran | Email | Kata sandi |
| :--- | :--- | :--- |
| Administrator | `admin@virtulabs.test` | `password` |
| Siswa | Daftar di `/register` | (sesuai input) |

> ⚠️ Akun demo hanya untuk lingkungan lokal/demo. Ganti kata sandi sebelum penggunaan nyata.

Menjadikan pengguna yang sudah ada sebagai Administrator atau Siswa:

```bash
php artisan users:assign-role email@contoh.com admin
php artisan users:assign-role email@contoh.com student
```

---

## 📖 Cara Penggunaan

### Sebagai Siswa

1. **Buka beranda** dan pilih laboratorium (Fisika, Kimia, atau Biologi), atau langsung buka **Dashboard VirtuLab** di `/virtulab` untuk 4 laboratorium inti.
2. **Pilih materi** dari katalog. Baca ringkasan dan buka panduan eksperimennya.
3. Di halaman laboratorium, mulai dari **tab Teori** untuk memahami konsep dan rumus.
4. Pindah ke **tab Praktik**. Atur parameter dengan slider atau pilihan, jalankan simulasi, lalu amati **Live Observation**.
5. Ulangi dengan variasi parameter yang berbeda dan bandingkan hasilnya di lembar kerja.
6. Bila bingung, tanyakan ke **Asisten AI** atau tekan **Bertemu Guru Pembimbing** untuk panggilan video.
7. Kerjakan **kuis** dari menu Kuis atau tautan di halaman materi. Lihat skor dan pembahasan.
8. **Daftar dan login** agar skor dan riwayat tersimpan di dashboard progres.

### Sebagai Administrator / Guru

1. Login dengan akun Administrator lalu buka **Dashboard Admin**.
2. **Kelola Materi** dan **Eksperimen** (tambah dan ubah) dari menu konten.
3. Buka **Pengguna** untuk menaikkan atau menurunkan peran.
4. Buka **Panggilan (Jitsi)** untuk melihat antrean. Terima panggilan untuk masuk ke ruang video bersama siswa.

### Skenario Demo Singkat untuk Juri (± 3 menit)

1. Buka beranda → klik **Fisika** → pilih **Kinematika Gerak Parabola**.
2. Tab **Praktik**: ubah sudut elevasi (misalnya 30 → 60 derajat) dan kecepatan awal, lalu amati lintasan serta nilai tinggi maksimum dan jarak berubah.
3. Buka **Kimia** → **Reaksi Asam-Basa**: ubah volume cuka dan massa soda kue, amati gas CO2 dan pereaksi pembatas.
4. Buka **Biologi** → **Struktur dan Organel Sel**: ganti preparat, atur perbesaran, fokus, dan pewarnaan.
5. Ketik pertanyaan ke **Asisten AI**, lalu coba pertanyaan di luar sains untuk melihat pembatasan topik.
6. Kerjakan satu **kuis**, lalu lihat skor dan pembahasan.
7. Login sebagai Administrator untuk melihat **dashboard statistik** dan **antrean panggilan**.

---

## 🧪 Pengujian dan Jaminan Kualitas

### Pengujian Otomatis

Terdapat **39 metode uji** pada 12 berkas di `tests/Feature`.

```bash
php artisan test          # seluruh pengujian
php vendor/bin/pint       # periksa dan rapikan gaya kode
```

| Area | Yang diuji |
| :--- | :--- |
| Autentikasi | Registrasi (peran siswa, kata sandi ter-hash, validasi wajib isi), login valid dan tidak valid, pembatasan percobaan login, logout menginvalidasi sesi |
| RBAC | Akses rute admin dan siswa, penolakan lintas peran, pengalihan tamu |
| Manajemen pengguna | Promosi siswa, larangan menurunkan diri sendiri dan Administrator terakhir, larangan akses siswa |
| Perintah konsol | `users:assign-role`: promosi, penolakan peran tidak dikenal, perlindungan Administrator terakhir |
| Konten admin | Buat dan ubah materi serta eksperimen, validasi relasi materi-laboratorium, akses tabel konten |
| Konsultasi video | Siswa memulai dan membatalkan panggilan, admin menerima dan menolak, panggilan yang sudah ditangani tidak dapat diterima ulang, siswa dilarang mengakses endpoint admin |
| Asisten AI | Pemilihan model saat kunci API dikonfigurasi |
| Antarmuka | Landing page memuat lab dari basis data, dashboard VirtuLab, halaman lab valid (200) dan slug tidak valid (404) |
| Konten | Halaman laboratorium, materi, dan eksperimen menampilkan konten tersimpan secara aman, relasi domain tersimpan benar, seeder hanya menambah katalog yang diperlukan |
| Dashboard | Dashboard siswa hanya memakai progres milik siswa tersebut, dashboard admin menampilkan statistik basis data |

### Daftar Periksa Pengujian Manual

> Centang setelah diuji pada perangkat nyata, lalu cantumkan tanggal dan catatan hasilnya.

| Skenario | Desktop (Chrome) | Desktop (Firefox/Edge) | Mobile (Android/iOS) |
| :--- | :-: | :-: | :-: |
| Beranda dan navigasi | [ ] | [ ] | [ ] |
| Registrasi dan login | [ ] | [ ] | [ ] |
| Simulasi Fisika (gerak parabola, rangkaian) | [ ] | [ ] | [ ] |
| Simulasi Kimia (asam-basa) | [ ] | [ ] | [ ] |
| Simulasi Biologi (mikroskop sel) | [ ] | [ ] | [ ] |
| Asisten AI (dalam dan luar topik sains) | [ ] | [ ] | [ ] |
| Kuis dan pembahasan | [ ] | [ ] | [ ] |
| Permintaan dan penerimaan panggilan guru | [ ] | [ ] | [ ] |
| Dashboard siswa dan admin | [ ] | [ ] | [ ] |

**Bukti pengujian:** [ISI: tautan folder tangkapan layar atau video uji lintas perangkat].

### Kualitas Kode

- Konvensi Laravel dan format otomatis dengan **Laravel Pint**.
- Validasi lewat **Form Request**, logika bisnis terpusat di service dan enum, serta factory untuk setiap model utama.
- Konten ditanam lewat **seeder idempotent** (`firstOrCreate`), aman dijalankan berulang.

---

## ☁️ Deployment

Proyek menyertakan **Dockerfile multi-stage** (`Dockerfile.vercel`):

1. **Stage frontend**: Node 24 Alpine menjalankan `npm ci` dan `npm run build` (Vite).
2. **Stage runtime**: **FrankenPHP** (PHP 8.4, Alpine) dengan ekstensi `pdo_pgsql`, `mbstring`, `curl`, `intl`, `zip`, `bcmath`, dan `opcache`. Dependensi Composer dipasang tanpa paket dev, dan aset build disalin dari stage pertama.
3. **Web server**: Caddy menyajikan `public/` dengan `php_server` serta kompresi `zstd` dan `gzip`.

Langkah deploy:

1. Siapkan PostgreSQL cloud (misalnya **Supabase** Session Pooler) dan jalankan `php artisan migrate --seed`.
2. Atur environment variable pada platform hosting: `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_*` (gunakan `DB_SSLMODE=require`), serta opsional `SNIFOXAI_API_KEY` / `GEMINI_API_KEY` / `OPENAI_API_KEY`.
3. Deploy dari repository GitHub. Platform akan membangun image dan menyajikan aplikasi.
4. Verifikasi: beranda terbuka, login admin berhasil, dan salah satu simulasi 3D tampil.

---

## 🌱 Dampak yang Diharapkan

| Pemangku kepentingan | Dampak |
| :--- | :--- |
| **Siswa** | Memahami konsep abstrak lewat visualisasi, berani bereksperimen tanpa takut merusak alat atau bahan, belajar sesuai kecepatan sendiri |
| **Guru** | Mendapat alat bantu ajar siap pakai, dapat mengelola konten, dan melayani konsultasi dari jarak jauh |
| **Sekolah dengan fasilitas terbatas** | Memperoleh pengalaman praktikum tanpa investasi alat laboratorium fisik |
| **Pendidikan secara luas** | Menyempitkan kesenjangan akses praktikum antar wilayah, sejalan dengan SDG 4 |

Keunggulan pembeda VirtuLabs dibanding sekadar kumpulan simulasi atau aplikasi kuis terpisah:

- **Terpadu**: teori, simulasi, evaluasi, AI, dan guru berada dalam satu alur.
- **Berbasis konten nyata**: 24 materi dan 24 panduan eksperimen yang terhubung ke simulasi yang tepat.
- **Dibatasi pada domain**: asisten AI diarahkan khusus untuk sains agar fokus belajar terjaga.
- **Tangguh**: tetap berguna ketika layanan AI eksternal tidak tersedia.
- **Siap dikelola**: antarmuka admin untuk memperbarui materi tanpa menyentuh kode.

---

## 🔭 Keterbatasan dan Rencana Pengembangan

Transparansi mengenai batasan saat ini:

- **Model simulasi bersifat ideal.** Hambatan udara, hambatan kabel, toleransi komponen, dan faktor lingkungan tidak dimodelkan. Catatan ini ditampilkan pada setiap halaman lab.
- **Penyimpanan hasil praktik otomatis dari ruang simulasi** (`experiment_results`) masih disiapkan di tingkat skema dan dashboard. Perekaman langsung dari adegan 3D menjadi prioritas berikutnya.
- **Pembatasan topik AI** ditegakkan lewat instruksi sistem dan mode lokal. Penyaringan tambahan di sisi server dapat memperkuatnya.
- **Konsultasi video** bergantung pada ketersediaan Jitsi Meet publik dan kesediaan guru daring.

Rencana pengembangan:

1. Perekaman otomatis data percobaan dari simulasi ke akun siswa dan ekspor laporan praktikum.
2. Mode kelas: guru membuat kelas, membagikan kode, dan memantau progres per siswa.
3. Simulasi tambahan (optika geometris, termodinamika lanjut, titrasi interaktif penuh).
4. Dukungan PWA dan mode luring untuk wilayah dengan konektivitas terbatas.
5. Opsi aksesibilitas lanjutan: mode kontras tinggi, kontrol keyboard penuh untuk adegan 3D, dan deskripsi teks hasil simulasi.
6. Dukungan multibahasa (Indonesia dan Inggris).

---

## ✅ Orisinalitas dan Transparansi Penggunaan AI

- **Karya orisinal dan belum dipublikasikan.** VirtuLabs dibangun khusus untuk Horizon UMN 2026. Repository diawali dengan **empty initial commit** sesuai ketentuan, diikuti commit pengembangan.
- **Tanpa template instan.** Website dibangun dengan Laravel, Blade, Tailwind, dan Three.js tanpa WordPress, Wix, atau pembuat situs sejenis.
- **Penggunaan AI secara bertanggung jawab.** [ISI/KONFIRMASI: jelaskan peran AI dalam pengembangan, misalnya sebagai asisten pengkodean dan penyusunan konten]. Seluruh keluaran AI ditinjau, diuji, dan disesuaikan oleh tim, dan tim bertanggung jawab penuh atas isi proyek. Repository memuat berkas panduan konvensi pengembangan (`CLAUDE.md`, `AGENTS.md`, `.github/skills`) sebagai bukti keterbukaan.
- **Asisten AI di dalam produk** diungkapkan jelas kepada pengguna dan dibatasi pada topik sains.
- **Atribusi pustaka.** Three.js (MIT), Laravel (MIT), Tailwind CSS (MIT), Vite (MIT), Iconify (MIT), dan Jitsi Meet (Apache 2.0).

---

## 👥 Tim Pengembang

| Nama | Peran | Kontak |
| :--- | :--- | :--- |
| [ISI: Nama Anggota 1] | [ISI: peran, misalnya Full-stack dan simulasi 3D] | [ISI: GitHub/email] |
| [ISI: Nama Anggota 2] | [ISI: peran] | [ISI: GitHub/email] |
| [ISI: Nama Anggota 3] | [ISI: peran] | [ISI: GitHub/email] |

**Institusi:** [ISI: nama universitas]
**Kompetisi:** Horizon UMN 2026 · Website Development · Crack the Egg (SDG 4: Quality Education)

---

<div align="center">

**VirtuLabs** · Praktikum sains yang aman, berulang, dan bisa diakses semua siswa.

*Dibangun untuk memajukan pembelajaran sains interaktif di Indonesia.*

</div>
