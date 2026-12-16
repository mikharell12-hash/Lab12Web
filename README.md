# Lab10Web: PHP OOP, Framework Modular, Autentikasi Sesi, dan REST API (Praktikum 10, 11, & 12)

Aplikasi web modular berbasis PHP OOP yang dikembangkan secara bertahap pada satu repository yang sama:
- **Praktikum 10:** Class library `Form` dan `Database` (MySQLi prepared statement), front controller `index.php`, routing whitelist, `.htaccess`, template bersama, dan CRUD modular.
- **Praktikum 11:** Registrasi (`password_hash`), login (`password_verify` + `session_regenerate_id`), logout (POST + CSRF), proteksi route `$protectedRoutes`, serta hak akses berbasis role (`admin` dan `user`, HTTP 403).
- **Praktikum 12:** Endpoint REST API JSON (`api/artikel.php`) untuk `GET`, `POST`, `PUT`, `PATCH`, dan `DELETE`, serta klien web dinamis berbasis Fetch API (`module/artikel/api-demo.php` dan `assets/js/artikel-api.js`) tanpa reload halaman.

## Identitas Mahasiswa

| Komponen | Keterangan |
|---|---|
| Nama | Alleizandro Lim |
| NIM | 312510395 |
| Kelas | I252A |
| Program Studi | Teknik Informatika |
| Mata Kuliah | Pemrograman Web |
| Praktikum | Praktikum 10, 11, dan 12 (Integrasi API dan Web Dinamis) |

---

## Kebutuhan Perangkat

- Web server Apache melalui XAMPP atau Laragon dengan modul `mod_rewrite` dan `AllowOverride All` aktif.
- PHP 8.x dengan ekstensi `mysqli` aktif.
- MySQL atau MariaDB beserta phpMyAdmin atau MySQL CLI.
- Visual Studio Code, Git, dan browser modern dengan DevTools (Network & Console).

---

## Instalasi, Konfigurasi Database, dan Cara Menjalankan

1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP atau Laragon.
2. Letakkan folder `Lab10Web` di direktori `htdocs/Lab10Web` (atau `htdocs/lab10_php_oop`; helper `basePath()` membaca prefix otomatis dari `SCRIPT_NAME`).
3. Periksa pengaturan database pada [`config.php`](config.php):
   ```php
   $config = [
       'host' => 'localhost',
       'username' => 'root',
       'password' => '',
       'db_name' => 'latihan_oop',
   ];
   ```
4. Impor [`database.sql`](database.sql) (atau jalankan [`migration_praktikum11.sql`](migration_praktikum11.sql) jika meng-upgrade tabel `users` lama):
   ```bash
   mysql -u root < database.sql
   ```
   Skrip membuat database `latihan_oop` beserta empat tabel: `users` (`password_hash` bcrypt dan `role`), `kategori`, `artikel`, dan `data_barang`.
5. Buka browser dan akses:
   - Aplikasi utama (daftar artikel): `http://localhost/Lab10Web/artikel/index`
   - Halaman Login / Registrasi: `http://localhost/Lab10Web/auth/login` dan `http://localhost/Lab10Web/auth/register`
   - Halaman Demo Fetch API (Praktikum 12): `http://localhost/Lab10Web/artikel/api-demo`
   - Endpoint JSON Murni (Praktikum 12): `http://localhost/Lab10Web/api/artikel.php`

### Akun Uji (Tanpa Password Asli)

Password asli tidak disimpan ataupun dicantumkan di repository. Seluruh akun menyimpan hash bcrypt (`$2y$...`) pada kolom `password_hash`:

| Email | Role | Keterangan |
|---|---|---|
| `alleizandro@kampus.ac.id` | `admin` | Administrator untuk `/admin/kelola`, CRUD, dan operasi tulis API |
| `nadia.editor@kampus.ac.id` | `user` | Pengguna standar (HTTP 403 pada `/admin/kelola`) |
| `dimas.gudang@kampus.ac.id` | `user` | Pengguna standar |

Untuk pengujian mandiri, buat akun baru lewat `/Lab10Web/auth/register` (role otomatis `user`), lalu perbarui role lewat phpMyAdmin bila ingin menguji akses `admin`.

---

## Struktur Direktori

```text
Lab10Web/
├── .htaccess                                            # File fisik (api/artikel.php) dilayani langsung; rute virtual ke index.php
├── .gitignore                                           # Mengecualikan berkas sementara OS dan editor
├── config.php                                           # Konfigurasi koneksi database latihan_oop
├── database.sql                                         # Skema lengkap latihan_oop (users, kategori, artikel, data_barang)
├── migration_praktikum11.sql                            # Migrasi bertahap kolom password_hash & role pada tabel users
├── index.php                                            # Front controller, session_start(), whitelist, & proteksi route
├── README.md                                            # Dokumentasi Praktikum 10, 11, dan 12
├── Laporan_Praktikum_10_PHP_OOP.pdf                     # Laporan resmi Praktikum 10
├── Laporan_Praktikum_11_Autentikasi_Session_PHP.pdf     # Laporan resmi Praktikum 11
├── Laporan_Praktikum_12_Integrasi_API_Web_Dinamis.pdf   # Laporan resmi Praktikum 12
├── api/                                                 # [P12] Endpoint REST API JSON mandiri
│   └── artikel.php                                      # GET, POST, PUT, PATCH, DELETE + auth 401 + CSRF 403 + validasi
├── class/
│   ├── Auth.php                                         # [P11] Autentikasi sesi, regenerasi ID, requireLogin & requireRole
│   ├── Database.php                                     # [P10+P11+P12] MySQLi prepared statement terenkapsulasi + method API
│   ├── Form.php                                         # [P10+P11] Generator form dinamis + minlength + CSRF
│   └── Mobil.php, Mahasiswa.php, Produk.php             # [P10] Class OOP dasar
├── assets/
│   ├── css/style.css                                    # Desain Editorial Hangat (terang/gelap, responsif, WCAG AA)
│   └── js/
│       ├── app.js                                       # Toggle tema, drawer mobile, lipat sidebar, dialog konfirmasi
│       └── artikel-api.js                               # [P12] Klien Fetch API (GET/POST/PUT/PATCH/DELETE), textContent, & log HTTP
├── module/
│   ├── artikel/
│   │   ├── api-demo.php                                 # [P12] Halaman pemanggil Fetch API + form JSON + Log Inspector HTTP
│   │   └── index.php, tambah.php, ubah.php, hapus.php   # [P10+P11] CRUD Artikel klasik
│   ├── auth/                                            # [P11] register.php, login.php, logout.php
│   ├── dashboard/, profil/, admin/kelola.php            # [P11] Dashboard, profil sesi, panel role admin
│   ├── kategori/, barang/, user/, latihan/              # [P10+P11] Modul CRUD dan Laboratorium OOP
├── template/
│   └── header.php, sidebar.php, footer.php, 403.php, 404.php
└── docs/
    ├── screenshots/                                     # 14 screenshot Praktikum 10
    ├── screenshots_p11/                                 # 12 screenshot Praktikum 11
    └── screenshots_p12/                                 # 12 screenshot Praktikum 12
```

---

## Spesifikasi REST API Praktikum 12 (`api/artikel.php`)

### Endpoint, Method, dan Autentikasi

Seluruh respons memakai header `Content-Type: application/json; charset=utf-8` tanpa HTML template. Enkapsulasi `protected $conn` pada `class/Database.php` tetap terjaga karena endpoint hanya memanggil method publik terenkapsulasi (`getAllArticles()`, `getArticleByIdForApi()`, `insertArtikel()`, `updateArtikel()`, `updateArtikelPartial()`, `deleteArtikelReturningAffected()`).

| Method | URL Endpoint | Autentikasi & Keamanan | Tujuan | Status Sukses |
|---|---|---|---|---|
| `GET` | `/Lab10Web/api/artikel.php` | Publik | Mengambil daftar artikel (mendukung `?kategori=1` dan `?q=kata`) | `200 OK` |
| `GET` | `/Lab10Web/api/artikel.php?id={id}` | Publik | Mengambil satu artikel berdasarkan ID | `200 OK` |
| `POST` | `/Lab10Web/api/artikel.php` | Wajib Login (Session Cookie) + Header `X-CSRF-Token` | Menambahkan artikel baru dari JSON body | `201 Created` |
| `PUT` | `/Lab10Web/api/artikel.php?id={id}` | Wajib Login + Header `X-CSRF-Token` | Memperbarui seluruh data artikel (wajib `judul` dan `isi`) | `200 OK` |
| `PATCH` | `/Lab10Web/api/artikel.php?id={id}` | Wajib Login + Header `X-CSRF-Token` | Memperbarui sebagian field (misalnya `status` atau `judul` saja) | `200 OK` |
| `DELETE` | `/Lab10Web/api/artikel.php?id={id}` | Wajib Login + Header `X-CSRF-Token` | Menghapus artikel berdasarkan ID via prepared statement | `200 OK` |

### Format Request dan Response JSON

**1. `GET /Lab10Web/api/artikel.php` (`200 OK`)**
```json
{
  "success": true,
  "data": [
    {
      "id": 3,
      "judul": "Pola Front Controller dan Whitelist Route di index.php",
      "kategori_id": 3,
      "nama_kategori": "Arsitektur Web",
      "status": "Draf",
      "tag": "routing, htaccess, keamanan",
      "isi": "Seluruh permintaan diarahkan ke index.php melalui .htaccess...",
      "created_at": "2026-12-16 09:31:35",
      "updated_at": "2026-12-16 09:31:35"
    }
  ]
}
```
*(Saat tabel atau hasil filter kosong, respons tetap `200 OK` dengan `"data": []`.)*

**2. `POST /Lab10Web/api/artikel.php` (`201 Created`)**
Header: `Content-Type: application/json` dan `X-CSRF-Token: <token_sesi>`
```json
{
  "judul": "Integrasi REST API & Tag <b>Aman</b>",
  "kategori_id": 3,
  "status": "Terbit",
  "tag": "api, fetch, json",
  "isi": "Data dikirim via Fetch POST tanpa reload halaman."
}
```
Response (`201 Created`):
```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 4,
  "data": { "id": 4, "judul": "Integrasi REST API & Tag <b>Aman</b>", "...": "..." }
}
```
*(Apabila `kategori_id` tidak dikirim pada payload minimal `{"judul": "...", "isi": "..."}`, server otomatis mengisi ID kategori default valid dari tabel `kategori`.)*

**3. `PATCH /Lab10Web/api/artikel.php?id=4` (`200 OK`)**
```json
{ "status": "Draf" }
```

**4. Daftar Kode Status Error JSON**

| Kode HTTP | Kondisi | Contoh Respons JSON |
|---|---|---|
| `400 Bad Request` | JSON rusak, `judul`/`isi` kosong, kategori/status tidak valid, atau `id < 1` | `{"success":false,"message":"Judul dan isi wajib diisi"}` |
| `401 Unauthorized` | Mengirim `POST`/`PUT`/`PATCH`/`DELETE` tanpa login (bukan redirect HTML) | `{"success":false,"message":"Silakan login terlebih dahulu"}` |
| `403 Forbidden` | Sesi aktif namun header/field `X-CSRF-Token` hilang atau tidak cocok | `{"success":false,"message":"Token CSRF tidak valid atau sesi kedaluwarsa"}` |
| `404 Not Found` | ID artikel tidak ditemukan saat `GET ?id=`, `PUT`, `PATCH`, atau `DELETE` | `{"success":false,"message":"Artikel tidak ditemukan"}` |
| `405 Method Not Allowed` | Method di luar `GET`, `POST`, `PUT`, `PATCH`, `DELETE` (misal `OPTIONS`) | `{"success":false,"message":"Method tidak diizinkan"}` |
| `500 Internal Server Error` | Koneksi database gagal atau error internal (detail dicatat ke `error_log`) | `{"success":false,"message":"Terjadi kesalahan pada server"}` |

---

## Daftar Route Web Aplikasi (`index.php`)

| Route | URL Clean (`.htaccess`) | Hak Akses |
|---|---|---|
| `artikel/index` *(default)* | `/Lab10Web/artikel/index` | Publik |
| `artikel/api-demo` | `/Lab10Web/artikel/api-demo` | Publik (operasi tulis tetap diperiksa API dengan `401`/`403`) |
| `artikel/tambah`, `ubah`, `hapus` | `/Lab10Web/artikel/tambah` | Wajib Login |
| `kategori/index` / `tambah`, `ubah`, `hapus` | `/Lab10Web/kategori/index` | `index` Publik; mutasi Wajib Login |
| `barang/index` / `tambah`, `ubah`, `hapus` | `/Lab10Web/barang/index` | `index` Publik; mutasi Wajib Login |
| `user/index`, `tambah`, `ubah`, `hapus` | `/Lab10Web/user/index` | Wajib Login |
| `auth/register`, `auth/login`, `auth/logout` | `/Lab10Web/auth/login` | Publik / Login (`POST` + CSRF) |
| `dashboard/index`, `profil/index` | `/Lab10Web/dashboard/index` | Wajib Login |
| `admin/kelola` | `/Lab10Web/admin/kelola` | Khusus Role `admin` (HTTP 403 untuk `user`) |
| `latihan/oop`, `form`, `database` | `/Lab10Web/latihan/oop` | Publik |
| *(di luar whitelist)* | `/Lab10Web/admin/rahasia` | HTTP 404 (`template/404.php`) |

---

## Pengujian 9 Skenario API dan Bukti Screenshot (Praktikum 12)

Seluruh 9 skenario Bagian 9 serta pengayaan `PUT`/`PATCH`/`DELETE`, mode gelap, dan responsivitas tablet (`820x1024`) serta ponsel (`390x844`) lulus dengan `0` error JavaScript tidak tertangani dan `0` overflow horizontal:

| No. | Skenario Pengujian | Hasil Aktual | Bukti Screenshot |
|---|---|---|---|
| 1 | `GET` endpoint artikel | Status `200 OK`, `Content-Type: application/json`, array JSON 3 artikel tanpa HTML | `docs/screenshots_p12/02_endpoint_get_json.png` |
| 2 | `GET` saat tabel / filter kosong | Status `200 OK` dengan `{"success":true,"data":[]}` dan tampilan empty state di UI | Diverifikasi langsung via HTTP & UI pencarian |
| 3 | `POST` tanpa judul/isi | Status `400 Bad Request` dan pesan `Judul dan isi wajib diisi` | `docs/screenshots_p12/04_post_validasi_400.png` |
| 4 | `POST` tanpa login | Status `401 Unauthorized` JSON `Silakan login terlebih dahulu` (tanpa redirect HTML) | `docs/screenshots_p12/03_fetch_get_401_tanpa_login.png` |
| 5 | `POST` valid setelah login | Status `201 Created`, tersimpan di `latihan_oop.artikel`, daftar terbarui tanpa reload | `docs/screenshots_p12/05_post_201_escaping_html.png`, `07_database_phpmyadmin_artikel.png` |
| 6 | Method tidak didukung (`OPTIONS`) | Status `405 Method Not Allowed` + header `Allow` dan JSON error | `docs/screenshots_p12/08_network_inspector_log.png` |
| 7 | Database tidak tersedia | Status `500 Internal Server Error` dengan `{"success":false,"message":"Terjadi kesalahan pada server"}` | Diverifikasi via curl + error log |
| 8 | Fetch gagal jaringan / endpoint error | Error state tampil jelas di `#daftar-artikel` beserta tombol `Coba Lagi` | `docs/screenshots_p12/09_error_state_fetch.png` |
| 9 | Data berisi karakter HTML (`<b>`, `<script>`) | Ditampilkan sebagai teks literal lewat `textContent`, tidak dieksekusi (`0` dialog XSS) | `docs/screenshots_p12/05_post_201_escaping_html.png` |
| + | Pengayaan `PATCH`, `PUT`, `DELETE` | Status `200 OK` untuk ubah status parsial, ubah penuh, dan hapus via dialog konfirmasi | `docs/screenshots_p12/06_put_patch_api.png`, `08_network_inspector_log.png` |
| + | Mode gelap, mobile 390px, & regresi P10-P11 | Kontras WCAG AA, `0` overflow mobile, CRUD P10 dan Dashboard P11 tetap utuh | `docs/screenshots_p12/10_dark_mode_api_demo.png`, `11_mobile_api_demo.png`, `12_regresi_p10_p11.png` |

### Pratinjau Praktikum 12

![Fetch GET dan Uji POST 401 Tanpa Login](docs/screenshots_p12/03_fetch_get_401_tanpa_login.png)

![Log Inspector Request & Response HTTP](docs/screenshots_p12/08_network_inspector_log.png)

---

## Kendala dan Langkah Debugging (Praktikum 12)

1. **Foreign Key `kategori_id` pada Tabel `artikel` Saat `POST` JSON Minimal**
   - *Kendala:* Contoh dasar modul hanya mengirim `{"judul": "...", "isi": "..."}`, sedangkan skema `artikel` pada `Lab10Web` mewajibkan kolom `kategori_id INT NOT NULL` yang berelasi ke tabel `kategori`.
   - *Debugging & Solusi:* Menambahkan `Database::resolveDefaultKategoriId()` agar payload minimal tetap tersimpan dengan kategori valid pertama, sekaligus tetap menerima dan memvalidasi `kategori_id` eksplisit bila dikirim dari form Fetch.
2. **Menjaga Enkapsulasi `protected $conn` pada `class/Database.php`**
   - *Kendala:* Mengakses `$db->conn->prepare(...)` langsung dari `api/artikel.php` gagal karena `$conn` bertipe `protected`.
   - *Debugging & Solusi:* Menambahkan method publik terenkapsulasi pada `Database.php` (`getAllArticles()`, `getArticleByIdForApi()`, `updateArtikelPartial()`, dan `deleteArtikelReturningAffected()`) sehingga endpoint tidak pernah menyentuh properti internal koneksi.
3. **Atribut `hidden` pada Tombol `Batal Ubah` Tertimpa oleh `.btn { display: inline-flex; }`**
   - *Kendala:* Inspeksi tangkapan layar memperlihatkan tombol `#btn-cancel-edit[hidden]` tetap tampak ketika form tidak dalam mode ubah (`PUT`), dan teks `OPTIONS` pada kolom Method log inspector terpecah menjadi dua baris.
   - *Debugging & Solusi:* Menambahkan aturan global `[hidden] { display: none !important; }` serta `white-space: nowrap` pada kolom Method tabel log di `assets/css/style.css`, lalu memverifikasi ulang di browser.
4. **Pengujian Skenario `HTTP 500` Tertahan Cache OPcache PHP 8.5**
   - *Kendala:* Saat menguji kegagalan database dengan mengubah nama database sementara di `config.php`, permintaan dalam rentang 1 detik masih mendapat `HTTP 200` karena PHP OPcache menyimpan berkas selama `opcache.revalidate_freq` (2 detik).
   - *Debugging & Solusi:* Menunggu jeda revalidasi 3 detik sebelum menembak endpoint, memverifikasi respons persis `HTTP/1.1 500 Internal Server Error` dengan body `{"success":false,"message":"Terjadi kesalahan pada server"}` tanpa bocoran detail SQL, lalu langsung mengembalikan `config.php`.

---

## Jawaban Pertanyaan Pemahaman Praktikum 12 (Bagian 12)

1. **Apa perbedaan API dan REST API?** API (*Application Programming Interface*) adalah kontrak atau antarmuka umum yang memungkinkan satu perangkat lunak berkomunikasi dengan perangkat lunak lain (dapat berupa library lokal, RPC, SOAP, GraphQL, atau HTTP). REST API adalah gaya perancangan API di atas protokol HTTP yang memodelkan data sebagai *resource* beralamat URL jelas, memanfaatkan HTTP method standar (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`), bersifat *stateless*, dan umumnya bertukar data berformat JSON.
2. **Apa fungsi endpoint?** Endpoint adalah alamat URL spesifik tempat sebuah *resource* atau layanan API menerima permintaan (*request*) dari client dan mengirimkan balasan (*response*), misalnya `/Lab10Web/api/artikel.php` untuk daftar artikel atau `/Lab10Web/api/artikel.php?id=4` untuk artikel tertentu.
3. **Jelaskan perbedaan `GET`, `POST`, `PUT`/`PATCH`, dan `DELETE`:**
   - `GET`: membaca atau mengambil data dari server tanpa mengubah state.
   - `POST`: membuat *resource* baru pada server (mengembalikan `201 Created`).
   - `PUT`: mengganti atau memperbarui seluruh representasi *resource* yang sudah ada (wajib mengirim seluruh field utama).
   - `PATCH`: memperbarui sebagian field tertentu dari *resource* tanpa harus mengirim semua kolom (contoh: mengubah `status` saja).
   - `DELETE`: menghapus *resource* tertentu dari server.
4. **Mengapa API sering menggunakan JSON?** Karena JSON ringan, mudah dibaca manusia maupun mesin, didukung secara bawaan oleh JavaScript di browser (`JSON.stringify()` / `response.json()`) serta PHP (`json_encode()` / `json_decode()`), dan lintas bahasa pemrograman.
5. **Apa perbedaan request body JSON dengan `form-urlencoded`?** `application/x-www-form-urlencoded` mengirim pasangan `key=value&key2=value2` yang langsung diparsing PHP ke `$_POST` dan kurang cocok untuk struktur bersarang atau tipe data eksplisit (boolean, angka, array). `application/json` mengirim string JSON terstruktur pada body mentah (`php://input`) dengan tipe data jelas dan perlu di-decode di PHP menggunakan `json_decode(file_get_contents('php://input'), true)`.
6. **Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?** Karena `fetch()` hanya melempar error (`reject`) pada kegagalan jaringan (misalnya offline atau DNS gagal), bukan pada status error HTTP seperti `400`, `401`, `404`, `405`, atau `500`. Pemeriksaan `if (!response.ok)` memastikan error HTTP ditangani sebagai kegagalan dan tidak diproses seolah-olah data sukses.
7. **Apa fungsi `JSON.stringify()` dan `response.json()`?** `JSON.stringify()` mengubah objek atau array JavaScript menjadi string JSON agar dapat dikirim melalui `body` pada permintaan Fetch (`POST`/`PUT`/`PATCH`). `response.json()` membaca stream body respons HTTP secara asynchronous dan menguraikannya dari string JSON kembali menjadi objek atau array JavaScript.
8. **Mengapa `POST` harus divalidasi di server?** Karena validasi HTML (`required`) maupun JavaScript di browser mudah dilewati lewat DevTools, curl, Postman, atau skrip otomatis. Validasi server menjamin integritas data, panjang/tipe field, relasi foreign key, dan keamanan sebelum menyentuh database.
9. **Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?** Karena browser otomatis menyertakan cookie sesi (`PHPSESSID`) pada setiap request ke domain asal, termasuk permintaan yang dipicu diam-diam oleh situs jahat (*Cross-Site Request Forgery*). Menambahkan verifikasi token anti-CSRF (`X-CSRF-Token`) yang hanya tersedia pada halaman sah memastikan operasi tulis (`POST`, `PUT`, `PATCH`, `DELETE`) benar-benar berasal dari pengguna pada aplikasi sendiri.
10. **Apa perbedaan status `401`, `403`, `404`, dan `500`?**
    - `401 Unauthorized`: client belum terautentikasi (belum login atau sesi tidak valid).
    - `403 Forbidden`: identitas atau sesi diketahui, tetapi permintaan ditolak karena tidak memiliki hak akses (role salah) atau token CSRF tidak valid.
    - `404 Not Found`: resource atau endpoint yang diminta tidak ditemukan (misalnya ID artikel tidak ada).
    - `500 Internal Server Error`: kegagalan terjadi di sisi server (misalnya koneksi database mati atau error tak terduga saat memproses query).
