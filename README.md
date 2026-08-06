# 🏦 BSI Virtual Assistant - Dokumentasi Proyek & Jawaban Ujian Framework

Dokumentasi lengkap proyek aplikasi **BSI Virtual Assistant** (Asisten Virtual Perbankan Syariah BSI) berbasis framework **Laravel**, disusun untuk memenuhi tugas pengumpulan proyek dan jawaban soal **Knowledge & Analisa** serta **Soal Praktek Framework Web**.

---

## 📌 BAGIAN I: JAWABAN SOAL KNOWLEDGE DAN ANALISA

### 1. Analisa Waktu Load Awal Framework vs PHP Native & Kelebihannya

#### **A. Mengapa Aplikasi Framework Lebih Lambat Saat Load Pertama Kali?**
Developer pemula sering mendapati bahwa skrip PHP *native* (tanpa framework) memuat halaman pertama kali lebih cepat daripada framework. Hal ini disebabkan oleh beberapa faktor teknis:

1. **Overhead Inisialisasi & Bootstrapping:** 
   Saat request HTTP pertama kali masuk, framework (seperti Laravel) melakukan *bootstrapping* arsitektur yang kompleks, meliputi pemuatan *Service Container*, pendaftaran *Service Providers*, inisialisasi *Routing Engine*, pemuatan *Configuration Files*, pengesetan *Middleware Stack*, dan penyiapan *Event Listeners*. Sebaliknya, PHP native langsung mengeksekusi file `.php` secara prosedural tanpa overhead arsitektur ini.
2. **Autoloading Banyak File (File I/O):** 
   Framework memanfaatkan autoloader (PSR-4 via Composer) untuk me-load puluhan hingga ratusan kelas/file dependensi pada *vendor directory*. PHP native hanya me-load file terpilih secara langsung menggunakan `require` atau `include`.
3. **Layer Abstraksi (Call Stack):** 
   Framework memiliki banyak abstraksi OOP (seperti ORM Eloquent, Template Engine Blade, Request/Response Pipeline). Setiap layer menambah lintasan instruksi CPU & *memory footprint* dibandingkan kueri `mysqli_query` langsung di PHP native.

#### **B. Kelebihan Framework yang Menutupi Kekurangan Waktu Load Awal:**
Meskipun ada *micro-delay* pada load awal, framework memberikan keuntungan luar biasa yang sangat vital untuk pengembangan perangkat lunak modern:
- **Keamanan Bawaan (Built-in Security):** Mencegah celah berbahaya seperti SQL Injection, CSRF, XSS, dan Session Hijacking secara otomatis.
- **Kemudahan Perawatan & Skalabilitas (Maintainability & Scalability):** Penerapan pola MVC (*Model-View-Controller*) memisahkan logika aplikasi dengan tampilan, memudahkan kolaborasi tim besar dan pengembangan jangka panjang.
- **Produktivitas Tinggi:** Menyediakan fitur siap pakai seperti ORM, Authentication System, Database Migration & Seeder, Validation, Queue System, serta CLI Tool (seperti `artisan`).
- **Optimasi Produksi (Production Caching):** Pada lingkungan produksi (*production*), framework dapat dioptimalkan menggunakan *route caching*, *config caching*, *view compilation*, dan *OPcache/Redis*, sehingga perbedaan kecepatan dengan PHP native menjadi hampir tidak terasa.

---

### 2. Analisa Client-Side Framework vs Server-Side Framework

| Parameter | Client-Side Framework (React, Vue, Angular) | Server-Side Framework (Laravel, Django, Express) |
| :--- | :--- | :--- |
| **Eksekusi & Rendering** | Dilakukan di browser pengguna (Client-Side Rendering - CSR) via JavaScript | Dilakukan di server (Server-Side Rendering - SSR), server mengirim HTML siap pakai |
| **Komunikasi Data** | Mengonsumsi API (RESTful API / GraphQL) berupa JSON | Terintergrasi langsung dengan Database & Business Logic |
| **Pengalaman Pengguna (UX)** | Sangat dinamis tanpa *full page reload* (Single Page Application - SPA) | Menggunakan reload halaman standar (bisa dikombinasikan dengan AJAX/HTMX) |

#### **Kondisi / Jenis Aplikasi yang Paling Cocok:**

1. **Client-Side Framework (React / Vue) Paling Cocok Untuk:**
   - **Rich Interactive Web Applications / SaaS:** Aplikasi dengan interaksi UI tinggi seperti Dashboard Analitik Real-time, Project Management Tools (misal: Trello/Jira), Streaming Video, Chat App, atau Social Media.
   - **Cross-Platform Ecosystem:** Jika proyek berencana membangun aplikasi Web, Android, dan iOS yang berbagi backend API yang sama.
   - **Aplikasi yang Tidak Membutuhkan SEO Ketat:** Aplikasi internal/portal tertutup yang memerlukan autentikasi login sebelum masuk.

2. **Server-Side Framework (Laravel / Django) Paling Cocok Untuk:**
   - **Portal Berita, E-Commerce & Public Content:** Aplikasi yang sangat bergantung pada **SEO (Search Engine Optimization)** agar konten mudah diindeks mesin pencari (Googlebot).
   - **Sistem Informasi Enterprise & CRUD Complex:** Sistem ERP, SIM Akademik, Sistem Keuangan, dan Portal Layanan Bank yang membutuhkan keamanan tingkat server ketat dan pengelolaan transaksi database kompleks.
   - **Waktu Pengembangan Cepat (Fast Time-to-Market):** Cocok untuk tim yang ingin membangun produk utuh (*full-stack*) dengan cepat tanpa memisahkan repository Frontend dan Backend.

---

### 3. Penanganan Celah Keamanan CSRF & SQL Injection secara Default

#### **A. Cross-Site Request Forgery (CSRF)**
*CSRF adalah Serangan di mana pihak ketiga yang tidak sah memaksa browser pengguna untuk mengeksekusi aksi yang tidak diinginkan pada aplikasi tempat pengguna sedang terautentikasi.*

- **Penanganan Default Framework:**
  Framework modern seperti Laravel menggunakan **Synchronizer Token Pattern**.
- **Cara Kerja:**
  Setiap form HTTP bernilai ubah (`POST`, `PUT`, `PATCH`, `DELETE`) secara otomatis diwajibkan menyertakan Token CSRF unik terenkripsi (misal melalui `@csrf` di Blade). Token ini disimpan dalam sesi pengguna. Ketika form disubmit, middleware proteksi (seperti `VerifyCsrfToken`) memverifikasi apakah token pada request sesuai dengan token pada sesi. Jika tidak cocok/hilang, request langsung ditolak dengan kode HTTP `419 Page Expired`.

#### **B. SQL Injection**
*SQL Injection terjadi ketika input pengguna yang tidak disaring dimasukkan langsung ke dalam kueri SQL, sehingga penyerang dapat memanipulasi instruksi database.*

- **Penanganan Default Framework:**
  Framework menggunakan **PDO (PHP Data Objects) Prepared Statements & Parameter Binding** melalui ORM (Eloquent) atau Query Builder.
- **Cara Kerja:**
  Saat kita melakukan pencarian atau penyimpanan data via ORM (contoh: `User::where('email', $input)->first()`), input dari pengguna tidak pernah digabungkan secara mentah (*string concatenation*) ke kueri SQL. Database engine mengompilasi struktur kueri SQL terlebih dahulu, kemudian input pengguna dimasukkan sebagai parameter terisolasi (*bound parameters*). Input jahat seperti `' OR '1'='1` hanya dibaca sebagai nilai string harfiah, bukan sebagai perintah SQL executable.

---

### 4. Templating Engine (Blade/Twig/JSX) & Separasi Logika

#### **Apa itu Templating Engine?**
Templating Engine adalah alat pendukung pada framework web yang memungkinkan pengembang menulis sintaks ekspresif untuk menggabungkan data dari backend ke dalam struktur HTML secara bersih, mendukung variabel, kontrol alur (perulangan/kondisional), serta pewarisan tata letak (*layout inheritance*).

#### **Mengapa Lebih Baik Daripada Mencampur Kode Logic (PHP Native Spaghetti Code) di HTML?**
1. **Prinsip Separation of Concerns (SoC):** 
   Memisahkan *Business Logic* (di Controller/Model) dari *Presentation Logic* (di View). Kode HTML menjadi bersih dan mudah dibaca.
2. **Proteksi Otomatis terhadap XSS (Cross-Site Scripting):** 
   Templating Engine seperti Blade secara otomatis meng-escape karakter HTML berbahaya. Sintaks `{{ $variable }}` diubah menjadi `htmlspecialchars($variable)` secara internal sehingga skrip berbahaya (`<script>`) tidak akan dieksekusi browser.
3. **Pewarisan Tata Letak (Layout Inheritance & Components):** 
   Menerapkan prinsip DRY (*Don't Repeat Yourself*). Komponen header, navbar, footer, dan sidebar cukup dibuat satu kali dan diwariskan menggunakan sintaks seperti `@extends`, `@section`, atau `<x-component>`.
4. **Efisiensi Kolaborasi:** 
   Developer Frontend dan Backend dapat bekerja pada berkas terpisah tanpa risiko merusak kueri database atau logika aplikasi.

---

### 5. Pengertian ORM (Object-Relational Mapping) & Kemudahannya

#### **Apa itu ORM?**
ORM (*Object-Relational Mapping*) adalah teknik pemrosesan data yang memetakan tabel dan baris pada database relasional ke dalam objek-objek berbasis kelas (OOP) dalam bahasa pemrograman. Di Laravel, ORM bawaan yang digunakan adalah **Eloquent ORM**.

#### **Bagaimana ORM Mempermudah Interaksi dengan Database?**
1. **Mengganti Kueri SQL Rumit dengan Sintaks Objek yang Intuitif:**
   Pengembang tidak perlu menulis kueri SQL mentah. Operasi database ditulis dalam bentuk method OOP sederhana:
   - Tambah Data: `Conversation::create(['user_id' => $id, 'title' => $title]);`
   - Ambil Data: `$user = User::find(1);`
2. **Pengelolaan Relasi Antar Tabel yang Sangat Mudah:**
   Relasi seperti *One-to-Many* atau *Belongs-To* didefinisikan sebagai method pada Model. Memanggil data relasi cukup menggunakan properti objek (misal: `$user->conversations` atau `$conversation->messages`).
3. **Database Agnostic (Independensi Database):**
   Aplikasi dapat berpindah dari SQLite, MySQL, PostgreSQL, hingga SQL Server hanya dengan mengubah konfigurasi di berkas `.env`, tanpa perlu merubah satu baris pun kode kueri di aplikasi.
4. **Fitur Mutator, Accessor, & Auto-Timestamps:**
   ORM menangani secara otomatis konversi tipe data (*casting*), enkripsi password otomatis, *soft deletes*, serta pencatatan waktu pembaruan data (`created_at` & `updated_at`).

---

## 🏛️ BAGIAN II: DOKUMENTASI PROYEK PRAKTEK (BSI VIRTUAL ASSISTANT)

### 1. Konsep & Perancangan Proyek (Bobot 10%)
- **Judul Proyek:** **BSI Virtual Assistant** (Portal & Asisten Virtual Perbankan Syariah BSI)
- **Tema Proyek:** Layanan Informasi & Chatbot Cerdas Perbankan Syariah Berbasis AI (Groq LLaMA Engine) & Sistem Antrean Virtual Active-Session.
- **Latar Belakang & Ide Kreatif:**
  Nasabah Bank Syariah Indonesia (BSI) sering kali memerlukan informasi cepat mengenai produk tabungan (Wadiah/Mudharabah), pembiayaan (Mitraguna/Griya), gadai emas, lokasi cabang, hingga informasi transaksi BSI Mobile. Sistem **BSI Virtual Assistant** hadir untuk memberikan respon cerdas otomatis secara real-time via AI, dilengkapi integrasi suara Text-to-Speech (TTS), fitur kuota harian chat nasabah, serta manajemen antrean portal (*active session queueing*).

---

### 2. Database & Relasi (Bobot 15%)

Aplikasi ini memiliki 6 tabel utama yang terorganisir dan saling terhubung menggunakan relasi Eloquent ORM:

```
[ users ] (1) ───< (N) [ conversations ] (1) ───< (N) [ messages ]
   │
   ├───< (N) [ chat_usages ]
   └───< (1) [ active_sessions ]

[ faqs ] (Tabel Pustaka Pengetahuan BSI - Standalone)
```

#### **Penjelasan Skema Tabel:**
1. **`users`**: Menyimpan data pengguna (Nasabah / Administrator).
   - Kolom: `id`, `name`, `email`, `password`, `no_hp`, `is_nasabah`, `role` (`admin`/`user`), `google_id`, `timestamps`.
2. **`conversations`**: Menyimpan sesi percakapan chat.
   - Kolom: `id`, `user_id` (FK ke `users.id`), `title`, `timestamps`.
   - *Relasi:* `User` *hasMany* `Conversation` / `Conversation` *belongsTo* `User`.
3. **`messages`**: Menyimpan riwayat setiap balon pesan (user & assistant).
   - Kolom: `id`, `conversation_id` (FK ke `conversations.id`), `sender` (`user`/`assistant`), `content`, `timestamps`.
   - *Relasi:* `Conversation` *hasMany* `Message` / `Message` *belongsTo* `Conversation`.
4. **`chat_usages`**: Pencatatan kuota pesan harian nasabah.
   - Kolom: `id`, `user_id` (FK ke `users.id`), `usage_date`, `count`, `timestamps`.
   - *Relasi:* `User` *hasMany* `ChatUsage`.
5. **`active_sessions`**: Pengelolaan antrean portal aktif pengguna (*queue system*).
   - Kolom: `id`, `user_id` (FK ke `users.id`), `status` (`active`/`waiting`), `last_heartbeat`, `timestamps`.
   - *Relasi:* `User` *belongsTo* `ActiveSession`.
6. **`faqs`**: Database artikel FAQ informasi perbankan BSI.
   - Kolom: `id`, `question`, `answer`, `category`, `is_active`, `timestamps`.

---

### 3. Fitur Autentikasi & Keamanan (Bobot 15%)

- **Multi-Authentication System:**
  - Login & Register Standar (Bcrypt Hashing Password via `LoginController` & `RegisterController`).
  - Google OAuth Single Sign-On (SSO) via Laravel Socialite (`GoogleAuthController`).
- **Role-Based Access Control (RBAC):**
  - **Role Admin:** Hak akses khusus ke Dashboard Monitoring (`/admin/dashboard`), bebas kuota batasan chat, dan bypass antrean portal.
  - **Role User (Nasabah):** Akses fitur assistant dengan kuota harian (5 pesan/hari) dan melalui antrean *Active Session*.
- **Proteksi Keamanan Default:**
  - `CSRF Token Protection` pada setiap endpoint form & API AJAX request.
  - `SQL Injection Prevention` via Eloquent ORM Prepared Statements.
  - `XSS Escaping` via Blade Engine.
  - Middleware `auth`, `IsAdmin`, dan `active.session` untuk mengamankan lorong akses endpoint.

---

### 4. Fungsionalitas CRUD Terintegrasi (Bobot 30%)

Aplikasi mengimplementasikan operasi **CRUD (Create, Read, Update, Delete)** secara penuh:

1. **Create (Tambah Data):**
   - Registrasi pengguna baru (`User::create`).
   - Membuat percakapan chat baru (`Conversation::create`) dan menyimpan pesan kiriman (`Message::create`).
   - Inisialisasi kuota harian (`ChatUsage::firstOrCreate`).
   - Inisialisasi sesi antrean pengguna (`ActiveSession::firstOrCreate`).
2. **Read (Tampil / Baca Data):**
   - Menampilkan Landing Page BSI (`HomeController`).
   - Menampilkan riwayat chat dan status sisa kuota (`AssistantController` & `ChatController`).
   - Menampilkan statistik sesi pengguna di Admin Dashboard (`DashboardController`).
   - Monitoring antrean secara real-time via Polling (`QueueController::status`).
3. **Update (Ubah Data):**
   - Promosi status antrean pengguna dari `waiting` menjadi `active` (`ActiveSession::update`).
   - Pembaruan sinyal keaktifan sesi (`last_heartbeat`).
   - Penambahan jumlah pesan yang terpakai (`ChatUsage::increment`).
4. **Delete (Hapus Data):**
   - Pembersihan otomatis sesi yang tidak aktif / kadaluarsa (> 60 detik tanpa heartbeat).
   - Pelepasan sesi antrean pengguna saat meninggalkan halaman chat (`QueueController::leave`).
   - Sesi Logout Pengguna (`LogoutController`).

---

### 5. User Interface (UI) & User Experience (UX) (Bobot 10%)

- **Desain Khas BSI (Brand Aesthetics):** 
  Antarmuka didesain modern menggunakan palet warna hijau emerald/teal dan aksen emas khas Bank Syariah Indonesia, dilengkapi efek *Glassmorphism*, typography bersih, serta tata letak responsif.
- **Interaktivitas Chat Real-time:** 
  Dilengkapi indikator pengetikan (*typing indicator*), balon chat terpisah antara user dan asisten, serta widget kuota sisa pesan.
- **Fitur Text-to-Speech (TTS):** 
  Sistem terintegrasi dengan Web Speech Synthesis API (`TtsController`), memungkinkan balasan AI dibacakan secara lisan dalam Bahasa Indonesia.
- **UX Antrean Pintar (Waiting Room):** 
  Jika pengguna melebihi limit sesi bersamaan, antarmuka otomatis menampilkan layar antrean dengan nomor urut yang diperbarui secara otomatis tanpa *refresh* halaman.

---

## 🔑 BAGIAN III: INFORMASI AKUN LOGIN TESTING

Untuk memudahkan Evaluator melakukan pengujian (*testing*) aplikasi, gunakan kredensial berikut:

> [!IMPORTANT]
> ### 1. Akun Administrator (Full Privilege)
> - **Email:** `ghidev@bsi-assistant.test`
> - **Password:** `Ghi04#`
> - **Fasilitas:** Akses Admin Dashboard (`/admin/dashboard`), Tanpa batas kuota chat (Unlimited), Bypass antrean *Active Session*.

> [!NOTE]
> ### 2. Akun User / Nasabah
> Evaluator dapat mendaftarkan akun baru secara langsung via halaman **Register** (`/register`) atau menggunakan tombol login **Google OAuth** jika konfigurasi OAuth diaktifkan.

---

## 🛠️ BAGIAN IV: PANDUAN INSTALASI & MENJALANKAN PROYEK

### Requirements:
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite / MySQL Database Engine

### Langkah-Langkah Jalankan Aplikasi:

1. **Clone / Ekstrak Project:**
   Pastikan Anda berada di direktori utama proyek `bsi-virtual-assistant`.

2. **Instal Dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Pengesetan Berkas Lingkungan (.env):**
   Salin `.env.example` menjadi `.env` jika belum ada:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi Database & Seeder:**
   Jalankan migrasi tabel beserta seeder akun Admin bawaan:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Menjalankan Server Lokal:**
   Buka 2 terminal terpisah:
   - **Terminal 1 (Laravel Development Server):**
     ```bash
     php artisan serve
     ```
   - **Terminal 2 (Vite Asset Bundler):**
     ```bash
     npm run dev
     ```

6. **Akses Aplikasi:**
   Buka browser dan akses alamat: `http://127.0.0.1:8000`

---
