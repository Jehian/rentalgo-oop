# Architecture Decision Records (ADR) — RentalGo

Dokumen ini mencatat keputusan teknis penting beserta alasannya. Keputusan yang belum disetujui
manusia ditandai `Proposed`; keputusan yang sudah menjadi baseline proyek ditandai `Accepted`.

## Ringkasan Keputusan

| ID | Keputusan | Status |
|---|---|---|
| ADR-001 | Menggunakan Laravel 13 | Accepted |
| ADR-002 | MySQL sebagai database utama, SQLite untuk test | Accepted |
| ADR-003 | Tailwind CSS 4 sebagai framework UI | Accepted |
| ADR-004 | Custom authentication, tanpa Breeze/Jetstream | Accepted |
| ADR-005 | Peran Admin, Staff, dan Customer | Superseded partly by ADR-028 |
| ADR-006 | Satu tabel `vehicles` + domain subclass | Accepted |
| ADR-007 | Lima tabel bisnis | Accepted |
| ADR-008 | Service layer terbatas, tanpa repository pattern | Accepted |
| ADR-009 | Aturan harga kendaraan melalui polymorphism | Accepted |
| ADR-010 | Durasi inklusif dan denda 50% per hari | Accepted |
| ADR-011 | Pembayaran manual 1:N per rental | Accepted |
| ADR-012 | Enam fitur tambahan | Accepted |
| ADR-013 | Soft delete data master; rental tidak dihapus | Accepted |
| ADR-014 | Dokumentasi Phase 0 langsung di `main` | Accepted (keputusan pemilik proyek) |
| ADR-015 | Implementasi memakai branch + PR (review dihapus oleh ADR-032) | Accepted |
| ADR-016 | UML memakai Mermaid di Markdown | Accepted |
| ADR-017 | Docker tidak digunakan | Accepted (keputusan pemilik proyek) |
| ADR-018 | Dokumentasi/UI Indonesia; kode Inggris | Accepted |
| ADR-019 | PHPUnit, bukan Pest | Accepted |
| ADR-020 | Conventional Commits dan merge commit | Accepted |
| ADR-021 | Bonus REST API/PDF/commit direncanakan | Accepted (diperluas oleh ADR-033) |
| ADR-022 | Gambar kendaraan di public disk | Accepted |
| ADR-023 | Chart.js ditambahkan pada Phase 2 | Accepted (diimplementasikan) |
| ADR-024 | Kolom role memakai migration terpisah | Accepted |
| ADR-025 | Nama/NIM anggota sudah diisi | Accepted |
| ADR-026 | Panjang string terindeks untuk MySQL lokal | Accepted |
| ADR-027 | Pendapatan dashboard dari pembayaran `paid` | Accepted |
| ADR-028 | Portal pelanggan dan registrasi publik | Accepted |
| ADR-029 | Aturan CRUD master data, status kendaraan, dan gambar | Accepted (diimplementasikan Phase 3) |
| ADR-030 | Kolaborasi lintas fase dan kontribusi berbasis email commit Git | Accepted |
| ADR-031 | Aturan transaksi rental, pembayaran 1:N, dan validasi overlap | Accepted (diimplementasikan Phase 4) |
| ADR-032 | Aturan kolaborasi lebih fleksibel (tanpa aturan review; docs kecil ke main; fase paralel) | Proposed |
| ADR-033 | Implementasi bonus: REST API, invoice PDF, notifikasi booking (polling) | Accepted (keputusan pemilik proyek; merged PR #5) |
| ADR-034 | Skema pembayaran booking pelanggan: bayar lunas atau DP | Accepted (keputusan pemilik proyek; merged PR #6) |
| ADR-035 | SweetAlert2 untuk pesan flash, dialog validasi, dan toast notifikasi | Accepted (permintaan pemilik proyek; merged PR #6) |
| ADR-036 | Landing page di `/`, katalog di `/catalog`, dan aset publik | Accepted (permintaan pemilik proyek; merged PR #7 dan #8) |

---

## ADR-001 — Laravel 13

**Konteks:** UAS mengizinkan native PHP OOP, CodeIgniter, atau Laravel fitur dasar. Skeleton Laravel
13.44.1 sudah terpasang.

**Keputusan:** Gunakan Laravel 13 dengan fitur dasar (routing, Eloquent, Blade, middleware,
validation).

**Alternatif:** Native PHP OOP (lebih banyak kode infrastruktur), CodeIgniter (tidak terpasang).

**Konsekuensi:** Pengembangan lebih cepat; dosen perlu memahami bahwa konsep OOP tetap ditunjukkan
melalui class domain, bukan hanya fitur framework.

**Status:** Accepted.

## ADR-002 — MySQL Utama, SQLite untuk Test

**Konteks:** UAS menyebut koneksi database MySQL. Skeleton memakai SQLite. MySQL 9.1 dan MariaDB
11.5 tersedia melalui WAMP; MySQL 9.1 dipakai pada port 3306 dengan database `rentalgo`.

**Keputusan:** MySQL menjadi database utama untuk pengembangan integrasi dan demo. SQLite in-memory
dipakai untuk automated test agar cepat dan portabel.

**Alternatif:** SQLite untuk semuanya (risiko tidak memenuhi ekspektasi UAS); MySQL untuk test juga
(lebih lambat, konfigurasi tambahan).

**Konsekuensi:** Schema harus kompatibel dengan keduanya; hindari SQL khusus MySQL di aplikasi.
Phase 1 perlu membuat database `rentalgo` dan mengatur `.env` lokal.

**Status:** Accepted; kredensial lokal sudah diisi di `.env`.

## ADR-003 — Tailwind CSS 4

**Konteks:** UAS mengizinkan Bootstrap, Tailwind, atau admin template. Tailwind 4 dan Vite 8 sudah
terpasang di skeleton.

**Keputusan:** Gunakan Tailwind CSS 4 tanpa menambah framework UI lain.

**Alternatif:** Bootstrap (familiar, tetapi menambah dependency dan styling campuran).

**Konsekuensi:** Layout dan komponen dibuat manual; konsistensi dijaga melalui komponen Blade.

**Status:** Accepted.

## ADR-004 — Custom Authentication

**Konteks:** UAS hanya mewajibkan login, logout, dan session sederhana. Breeze menghasilkan banyak
file yang dapat mengaburkan pemahaman konsep.

**Keputusan:** Buat `AuthController` sederhana dengan `Auth::attempt()`, session regenerate,
invalidate, dan middleware `auth`.

**Alternatif:** Laravel Breeze (cepat, tetapi banyak boilerplate); Jetstream (terlalu besar).

**Konsekuensi:** Lebih sedikit file dan lebih mudah dijelaskan; perlu menulis feature test sendiri.

**Status:** Accepted.

## ADR-005 — Peran Admin dan Staff

**Konteks:** UAS tidak mewajibkan role, tetapi aplikasi rental realistis membutuhkan pembedaan hak
akses. Pelanggan tidak perlu login.

**Keputusan:** Dua role: `admin` (akses penuh) dan `staff` (operasional, tidak boleh hapus master).
Tidak ada registrasi publik atau portal pelanggan.

**Alternatif:** Satu role untuk semua user (lebih sederhana, tetapi dashboard dan keamanan kurang
menarik); portal pelanggan (menambah scope besar).

**Konsekuensi:** Perlu middleware `EnsureUserIsAdmin` pada aksi hapus. Akun dibuat via seeder.

**Status:** Accepted.

## ADR-006 — Satu Tabel Vehicles + Domain Subclass

**Konteks:** Ingin menunjukkan inheritance dan polymorphism tanpa mempersulit CRUD. Alternatifnya
tabel terpisah `cars`/`motorcycles` dengan relasi polimorfik, atau single-table inheritance Eloquent.

**Keputusan:** Satu tabel `vehicles` dengan kolom `type`; class domain `Car` dan `Motorcycle`
merupakan subclass dari abstract `Vehicle`. Eloquent model tetap `App\Models\Vehicle`.

**Alternatif:** Tabel terpisah + morphTo (kompleks untuk mahasiswa); STI Eloquent dengan
`newFromBuilder` (rapuh dan sulit dijelaskan).

**Konsekuensi:** Domain dan persistence terpisah; perlu `VehicleFactory` untuk memetakan model ke
domain object. Kolom khusus mobil/motor nullable.

**Status:** Accepted.

## ADR-007 — Lima Tabel Bisnis

**Konteks:** UAS mewajibkan minimal 4 tabel dengan relasi.

**Keputusan:** Gunakan `users`, `customers`, `vehicles`, `rentals`, `payments`.

**Alternatif:** Empat tabel dengan menggabungkan pembayaran ke rental (mengurangi kemampuan riwayat
pembayaran); menambah tabel kategori (tidak perlu untuk scope).

**Konsekuensi:** Relasi 1:N jelas; dashboard dapat menghitung pendapatan dari pembayaran.

**Status:** Accepted.

## ADR-008 — Service Layer Terbatas

**Konteks:** Bisnis rental terlalu kompleks untuk ditaruh di controller, tetapi repository pattern
generik akan menambah abstraksi yang tidak perlu.

**Keputusan:** Gunakan service hanya untuk use case yang benar-benar mengoordinasikan beberapa
model/aturan: `RentalService`, `PaymentService`, `DashboardService`, `VehicleImageService`.
CRUD sederhana tetap di controller + Form Request + Eloquent.

**Alternatif:** Repository pattern untuk semua model (overengineering); semua logika di controller
(controller gemuk, sulit diuji).

**Konsekuensi:** Controller tetap tipis; service dapat diuji; tidak ada lapisan abstraksi berlebih.

**Status:** Accepted.

## ADR-009 — Pricing Melalui Polymorphism

**Konteks:** Mobil dan motor memiliki aturan harga berbeda. Ini kesempatan alami untuk method
overriding.

**Keputusan:** `Vehicle::calculateRentalCost()` abstract; `Car` menambahkan asuransi 10%; `Motorcycle`
memberi diskon 10% untuk sewa >= 7 hari. Nilai persentase disimpan di `config/rental.php`.

**Alternatif:** Satu method dengan `if type == car` (tidak menunjukkan polymorphism); strategy
pattern terpisah (lebih banyak class, belum perlu).

**Konsekuensi:** Perilaku polimorfik mudah diuji; aturan baru dapat ditambah sebagai subclass.

**Status:** Accepted.

## ADR-010 — Durasi Inklusif dan Denda

**Konteks:** Perlu definisi durasi yang konsisten untuk perhitungan dan tampilan.

**Keputusan:** Durasi = selisih hari + 1. Denda = 50% tarif harian per hari keterlambatan setelah
`end_date`.

**Alternatif:** Durasi eksklusif (lebih membingungkan untuk rental harian); denda 100% (lebih berat,
tidak perlu untuk demo).

**Konsekuensi:** Aturan harus dijelaskan di UI dan dokumentasi; unit test wajib mencakup batas hari.

**Status:** Accepted.

## ADR-011 — Pembayaran Manual 1:N

**Konteks:** Tidak ada payment gateway. Pembayaran dapat dicicil atau dicatat bertahap.

**Keputusan:** Satu rental memiliki banyak pembayaran. Status pembayaran `pending`, `paid`, `failed`,
`cancelled`. Pembayaran paid tidak dapat diubah/dihapus.

**Alternatif:** Satu pembayaran per rental (lebih sederhana, tetapi tidak mendukung cicilan dan
kurang fleksibel).

**Konsekuensi:** Perlu validasi total pembayaran agar tidak melebihi tagihan; riwayat pembayaran
lebih kaya.

**Status:** Accepted.

## ADR-012 — Enam Fitur Tambahan

**Konteks:** UAS mewajibkan minimal dua fitur tambahan.

**Keputusan:** Search, pagination, sorting, filter, upload gambar kendaraan, dan dashboard chart.

**Alternatif:** Memilih dua saja (risiko kehilangan poin fungsionalitas); export PDF (dipindah ke
bonus).

**Konsekuensi:** Beban kerja lebih besar, tetapi tersebar di Phase 2–4 dan memperkuat nilai
fungsionalitas/UI.

**Status:** Accepted.

## ADR-013 — Soft Delete dan Larangan Hapus Rental

**Konteks:** Riwayat transaksi harus tetap ada untuk laporan dan audit sederhana.

**Keputusan:** Pelanggan dan kendaraan memakai soft delete; rental tidak dihapus (gunakan cancel);
pembayaran hanya boleh dihapus saat pending.

**Alternatif:** Hard delete semuanya (risiko kehilangan riwayat dan FK error).

**Konsekuensi:** UAS "hapus data" tetap terpenuhi melalui soft delete dan delete payment pending;
perlu menjelaskan definisi delete di laporan.

**Status:** Accepted.

## ADR-014 — Dokumentasi Phase 0 di Main

**Konteks:** Workflow awal mewajibkan branch per fase. Pemilik proyek meminta penyederhanaan karena
Phase 0 hanya berisi dokumen.

**Keputusan:** Dokumentasi Phase 0 dikerjakan langsung di `main` tanpa PR. Ini adalah pengecualian
khusus dokumentasi.

**Alternatif:** Branch `phase/00-planning` + PR (lebih ketat, tetapi dianggap berlebihan).

**Konsekuensi:** Riwayat `main` berisi commit dokumentasi; implementasi tetap wajib branch + PR.
Aturan ini dicatat di `AGENTS.md` dan `docs/PHASE_PLAN.md`.

**Status:** Accepted (keputusan pemilik proyek).

## ADR-015 — Branch + PR untuk Implementasi

**Konteks:** Tiga anggota lain akan bekerja paralel dan dinilai dari kontribusi/commit.

**Keputusan:** Setiap fase implementasi memakai branch `phase/XX-nama` dan PR ke `main`. PR minimal
direview satu anggota lain, test lulus, dan dokumen status diperbarui.

**Alternatif:** Semua langsung ke main (risiko konflik dan sulit menilai kontribusi).

**Konsekuensi:** Perlu disiplin Git; merge commit mempertahankan histori individual.

**Status:** Accepted.

## ADR-016 — UML dengan Mermaid

**Konteks:** Diagram perlu mudah diubah dan dirender di GitHub.

**Keputusan:** Use case, class diagram, ERD, dan sequence diagram ditulis dengan Mermaid di Markdown.
PNG dapat diekspor untuk slide jika diperlukan.

**Alternatif:** Draw.io/PlantUML/gambar manual (lebih banyak file biner, sulit di-diff).

**Konsekuensi:** Perlu memastikan sintaks Mermaid valid; diagram dapat dilihat langsung di GitHub.

**Status:** Accepted.

## ADR-017 — Docker Tidak Digunakan

**Konteks:** Docker adalah bonus opsional +3, tetapi menambah kompleksitas environment dan tidak
diminta dosen.

**Keputusan:** Tidak membuat Dockerfile, docker-compose, atau dokumentasi container.

**Alternatif:** Docker untuk deployment bonus.

**Konsekuensi:** Kehilangan maksimal 3 poin bonus; fokus pada fitur wajib dan kualitas OOP.

**Status:** Accepted (keputusan pemilik proyek).

## ADR-018 — Bahasa Dokumentasi dan Kode

**Konteks:** UAS, dosen, dan anggota tim menggunakan bahasa Indonesia; identifier kode lebih lazim
dalam bahasa Inggris.

**Keputusan:** Dokumentasi dan label UI berbahasa Indonesia; nama class, method, variabel, route, dan
commit message berbahasa Inggris.

**Alternatif:** Semua bahasa Indonesia (identifier tidak idiomatis); semua bahasa Inggris (dokumen
kurang sesuai konteks UAS).

**Konsekuensi:** Konsisten dan mudah dipahami; perlu menjaga istilah teknis tetap jelas.

**Status:** Accepted.

## ADR-019 — PHPUnit

**Konteks:** Skeleton sudah memakai PHPUnit 12; Pest memerlukan dependency tambahan.

**Keputusan:** Gunakan PHPUnit untuk unit dan feature test.

**Alternatif:** Pest (sintaks lebih ringkas, tetapi dependency dan gaya baru).

**Konsekuensi:** Sesuai default Laravel; test dapat dijalankan dengan `php artisan test`.

**Status:** Accepted.

## ADR-020 — Conventional Commits dan Merge Commit

**Konteks:** UAS memberi bonus untuk commit GitHub yang aktif dan rapi; kontribusi individu dinilai
dari commit.

**Keputusan:** Commit memakai Conventional Commits; PR digabung dengan merge commit (bukan squash)
agar commit tiap anggota tetap terlihat.

**Alternatif:** Squash merge (main lebih rapi, tetapi histori individu hilang); commit bebas (sulit
dibaca).

**Konsekuensi:** `main` memiliki merge commit; setiap anggota harus menjaga commit tetap bermakna.

**Status:** Accepted.

## ADR-021 — Bonus REST API, PDF, dan Commit

**Konteks:** Bonus maksimal 10 poin; Docker dan real-time notification tidak direncanakan. Pemilik
proyek menyetujui REST API dan export PDF dikerjakan.

**Keputusan:** Kerjakan REST API read-only (+3), export PDF invoice/laporan (+2), dan commit rapi
(+2) pada Phase 5 setelah fitur wajib stabil.

**Alternatif:** Mengejar semua bonus (risiko fitur wajib terbengkalai).

**Konsekuensi:** Bonus direncanakan, tetapi prioritas tetap fitur wajib dan presentasi. Jika waktu
tidak cukup, status dikembalikan menjadi `Optional` dengan catatan jujur.

**Status:** Accepted (rencana; diperluas dan diimplementasikan melalui ADR-033).

## ADR-022 — Penyimpanan Gambar Kendaraan

**Konteks:** Fitur upload gambar membutuhkan lokasi penyimpanan yang dapat diakses browser.

**Keputusan:** Simpan di `storage/app/public/vehicles` dan buat symlink `public/storage`. Path
disimpan di `vehicles.image_path`.

**Alternatif:** Simpan di public langsung (tidak disarankan); base64 di database (boros).

**Konsekuensi:** Perlu `php artisan storage:link`; hapus gambar lama saat replace/delete.

**Status:** Accepted.

## ADR-023 — Chart.js pada Phase 2

**Konteks:** Dashboard membutuhkan grafik sederhana.

**Keputusan:** Tambahkan Chart.js melalui npm pada Phase 2; data disiapkan `DashboardService` dan
dikirim sebagai JSON ke view.

**Alternatif:** Grafik CSS manual (terbatas); library lain (tidak perlu).

**Konsekuensi:** Menambah dependency frontend; tidak dipasang pada Phase 0. Pada Phase 2 dipasang
`chart.js` 4.6.2 dan grafik diinisialisasi dari JSON di `resources/js/app.js`.

**Status:** Accepted (diimplementasikan Phase 2).

## ADR-024 — Migration Role Terpisah

**Konteks:** Tabel users bawaan Laravel sudah ada. Menambah role dapat dilakukan dengan mengubah
migration awal atau migration baru.

**Keputusan:** Tambahkan migration `add_role_to_users_table` agar histori skeleton tetap utuh dan
aman untuk anggota yang sudah menjalankan migrasi.

**Alternatif:** Ubah migration awal (lebih bersih untuk proyek baru, tetapi mengubah file skeleton).

**Konsekuensi:** Ada satu migration tambahan; `migrate:fresh` tetap menghasilkan schema yang sama.

**Status:** Accepted.

## ADR-025 — Identitas Anggota Tim

**Konteks:** Nama/NIM anggota sudah diberikan oleh pemilik proyek.

**Keputusan:** Gunakan nama/NIM asli pada `README.md`, `docs/PHASE_PLAN.md`, dan
`docs/CONTRIBUTION_LOG.md`:

- Benny Anderson / 422024008
- Steven Credentia Ivanemaga Zega / 422024020
- Jason / 422024004
- Steven / 422024001

**Alternatif:** Tetap memakai label `Anggota 1`–`Anggota 4` (menyulitkan penilaian individu).

**Konsekuensi:** Dokumen dan laporan harus konsisten dengan identitas ini.

**Status:** Accepted.

## ADR-026 — Panjang String Terindeks untuk MySQL Lokal

**Konteks:** MySQL 9.1 lokal menolak unique/index key `VARCHAR(255)` dengan `utf8mb4` karena batas
key 1000 byte (`SQLSTATE[42000] 1071`). Migration skeleton Laravel memakai panjang default 255 pada
`users.email`, `sessions.id`, `cache.key`, `jobs.queue`, `job_batches.id`, dan `failed_jobs.uuid`.

**Keputusan:** Batasi string yang diindeks pada migration skeleton: `users.email` dan
`password_reset_tokens.email` menjadi 150; `sessions.id`, `cache.key`, `cache_locks.key`,
`jobs.queue`, `job_batches.id`, dan `failed_jobs.uuid` menjadi 191. Schema bisnis tetap mengikuti
`docs/DATABASE_SCHEMA.md`.

**Alternatif:** Mengubah charset database menjadi `utf8` (mengurangi dukungan Unicode); memakai
prefix index manual (kurang portabel).

**Konsekuensi:** Schema tetap kompatibel dengan MySQL lokal dan SQLite test. Panjang ini cukup untuk
email, session ID, cache key, UUID, dan kode dokumen RentalGo.

**Status:** Accepted.

## ADR-027 — Pendapatan Dashboard dari Pembayaran `paid`

**Konteks:** Dashboard menampilkan "Pendapatan Bulan Ini" dan grafik pendapatan enam bulan. Sumber
angka dapat berupa total tagihan rental atau pembayaran yang benar-benar diterima.

**Keputusan:** Pendapatan dihitung dari tabel `payments` berstatus `paid` memakai `paid_at`.
Pembayaran `pending`/`failed`/`cancelled` dan tagihan rental yang belum dibayar tidak dihitung.
Ringkasan bulan ini memakai rentang awal–akhir bulan berjalan; grafik memakai enam bulan terakhir.

**Alternatif:** Menjumlahkan `rentals.total_amount` (mencampur tagihan dan kas diterima); menghitung
semua pembayaran (melebihkan pendapatan).

**Konsekuensi:** Angka dashboard konsisten dengan kas diterima dan dapat direkonsiliasi ke tabel
`payments`. Rental yang belum dibayar tidak menambah pendapatan.

**Status:** Accepted.

## ADR-028 — Portal Pelanggan dan Registrasi Publik

**Konteks:** Pemilik proyek mengonfirmasi bahwa aplikasi tidak hanya berisi dashboard Admin/Staff,
tetapi juga halaman publik dan portal pelanggan (registrasi, login, katalog kendaraan, booking
mandiri, riwayat rental/pembayaran pribadi, dan profil). Keputusan awal ADR-005 yang membatasi
login hanya untuk Admin/Staff perlu diperbarui.

**Keputusan:**
- Memisahkan tabel dan guard autentikasi antara operator (`users` dengan guard `web`, role
  `admin`/`staff`) dan pelanggan (`customers` dengan guard `customer`), sehingga ID `users` dan
  ID `customers` terpisah sepenuhnya.
- Menambahkan kolom `password` (nullable) dan `remember_token` pada tabel `customers`, serta
  membuat `rentals.user_id` nullable (bernilai `NULL` untuk booking mandiri pelanggan) melalui
  migration `2026_11_25_000006_add_auth_columns_to_customers_and_nullable_user_id_on_rentals.php`.
- Mengganti halaman `/` (`welcome.blade.php`) menjadi katalog kendaraan publik (`PortalController`)
  dengan layout publik responsif sederhana (`layouts/public.blade.php`).
- Menambahkan login/registrasi pelanggan terpisah (`/customer/login`, `/customer/register`,
  `/customer/logout`) yang membuat record `Customer` saja tanpa menyentuh tabel `users`.
- Memisahkan route operator (`/login`, `/logout`, `/dashboard` dengan guard `web`) dari portal
  pelanggan (`/my-rentals`, `/my-profile`, `/catalog/{vehicle}/book` dengan guard `customer`).
- Tetap menggunakan `RentalService::createRental()` untuk booking mandiri pelanggan sehingga aturan
  ketersediaan dan pricing OOP tetap tunggal.

**Alternatif:** Menambahkan role `customer` di tabel `users` (mencampur ID operator dan pelanggan
dalam satu tabel/guard).

**Konsekuensi:** Ada satu migration tambahan pada Phase 2 untuk kolom auth `customers` dan
`rentals.user_id` nullable, guard `customer` di `config/auth.php`, serta pemisahan login operator
dan pelanggan.

**Status:** Accepted (keputusan pemilik proyek pada Phase 2).

## ADR-029 — Aturan CRUD Master Data dan Gambar Kendaraan

**Konteks:** Phase 3 menambahkan CRUD pelanggan dan kendaraan. Beberapa aturan perlu disepakati agar
konsisten dengan role Admin/Staff, alur rental Phase 4, schema Phase 1, dan penyimpanan gambar.

**Keputusan:**
- Admin dan Staff boleh melihat, menambah, dan mengedit pelanggan/kendaraan. Hapus data master hanya
  boleh dilakukan Admin melalui middleware `admin`; tombol hapus disembunyikan untuk Staff.
- Pelanggan yang dibuat Admin tidak memiliki password portal. Email boleh diisi untuk kontak, tetapi
  akun portal tetap dibuat melalui registrasi pelanggan agar kredensial tidak dikelola dari form admin.
- Form kendaraan hanya boleh memilih status `available` atau `maintenance`. Status `rented` hanya
  diatur oleh alur rental Phase 4. Saat kendaraan memiliki rental aktif, tipe dan status dikunci dan
  nilai status dipertahankan `rented`.
- Gambar kendaraan menerima JPG/JPEG/PNG/WebP maksimal 2 MB, disimpan di disk `public` folder
  `vehicles` melalui `VehicleImageService`. Gambar lama dihapus saat gambar diganti atau kendaraan
  dihapus.
- Nilai `transmission` mobil dinormalisasi menjadi `manual`/`automatic` sesuai
  `docs/DATABASE_SCHEMA.md`; factory Phase 1 dan data MySQL lokal disesuaikan.
- Layout Phase 2 hanya diubah minimal untuk mengaktifkan link sidebar Pelanggan dan Kendaraan; polish
  UI/UX menyeluruh tetap ditunda ke Phase 5.

**Alternatif:** Memungkinkan Staff menghapus data master (berisiko kehilangan data operasional);
mengelola password pelanggan dari form Admin (mencampur autentikasi portal dan data master); membiarkan
status `rented` dapat dipilih manual (berisiko tidak sinkron dengan transaksi rental).

**Konsekuensi:** Data master memakai soft delete; unique value pada baris terhapus tetap dipakai
sehingga validasi harus memeriksa seluruh tabel. Belum ada fitur restore, dan gambar yang dihapus tidak
dipulihkan otomatis. Phase 4 bertanggung jawab mengubah status kendaraan saat rental dibuat/diakhiri.

**Status:** Accepted (disetujui pemilik proyek sebelum implementasi Phase 3).

## ADR-030 — Kolaborasi Lintas Fase dan Pencatatan Kontribusi Berbasis Email Commit

**Konteks:** Tim sepakat bahwa pembagian kontribusi tidak boleh berpatokan pada phase secara kaku
(misalnya menganggap satu phase hanya dikerjakan satu orang tertentu). Siapa saja boleh mengerjakan
task pada phase mana saja, sementara penilaian UAS membutuhkan bukti histori commit GitHub yang jelas.

**Keputusan:**
- Tidak ada pembagian kepemilikan phase secara kaku; setiap anggota bebas mengerjakan task pada
  phase mana saja dengan koordinasi agar tidak terjadi konflik file.
- **Histori commit Git dengan email masing-masing anggota** menjadi dasar utama pencatatan kontribusi
  implementasi (`benanderson2nds@gmail.com`, `steven.422024020@civitas.ukrida.ac.id`,
  `steven.422024001@civitas.ukrida.ac.id`, dan email Git resmi Jason).
- Peran koordinator (jika disebut pada rencana fase) hanya berfungsi untuk menjaga scope dan alur
  merge, bukan pembatasan kontribusi.
- Review PR, dokumentasi, pengujian, dan persiapan presentasi tetap dicatat di `docs/CONTRIBUTION_LOG.md`
  dan direkonsiliasi dengan `git log --format="%h %an <%ae> %s"` pada Phase 5.

**Alternatif:** Mempertahankan kepemilikan phase secara kaku (menghambat kolaborasi dan tidak sesuai
kenyataan pengerjaan); mencatat kontribusi hanya dari rencana awal phase tanpa melihat author/email
commit di Git.

**Konsekuensi:** Setiap anggota wajib memastikan konfigurasi `user.name` dan `user.email` Git sesuai
identitas masing-masing saat melakukan commit. Satu phase dapat berisi commit dari beberapa anggota,
atau sebaliknya satu anggota dapat berkontribusi di lebih dari satu phase.

**Status:** Accepted (disepakati tim pada 2026-11-26).

## ADR-031 — Aturan Transaksi Rental, Pembayaran 1:N, dan Validasi Overlap

**Konteks:** Phase 4 menghubungkan data pelanggan/kendaraan menjadi transaksi rental dan pembayaran.
Diperlukan aturan yang konsisten untuk lifecycle rental, ketersediaan kendaraan, perhitungan denda,
pembatasan pembayaran, dan konkurensi agar dua request tidak dapat memesan kendaraan yang sama.

**Keputusan:**
- Rental memakai status `active`, `completed`, dan `cancelled`. Rental tidak dihapus permanen; cancel
  membebaskan kendaraan dan membatalkan pembayaran yang masih `pending`. Hanya rental `active` yang
  dapat diubah, dikembalikan, atau dibatalkan.
- Pembuatan dan perubahan rental dijalankan di dalam `DB::transaction`. `createRental()` mengunci
  baris kendaraan dengan `lockForUpdate()` lalu memeriksa ketersediaan di dalam transaksi;
  `updateRental()`, `completeRental()`, dan `cancelRental()` juga mengunci baris rental yang diproses.
- Pengecekan overlap memakai rentang tanggal inklusif dan `whereDate()` agar konsisten antara SQLite
  (test) dan MySQL (demo). Rental yang bersinggungan dengan rental `active` lain untuk kendaraan yang
  sama ditolak.
- Biaya rental dihitung oleh domain object melalui `calculateRentalCost()` (polimorfisme). Tarif harian
  disimpan sebagai snapshot pada rental. Denda keterlambatan = 50% tarif harian per hari setelah
  `end_date`, dan ikut dihitung dalam `totalBill()`.
- Pembayaran bersifat 1:N per rental. Status awal hanya `pending` atau `paid`; pembayaran `pending`
  boleh diedit/dihapus, sedangkan `paid`/`failed`/`cancelled` terkunci.
- Nominal satu pembayaran tidak boleh melebihi sisa tagihan berdasarkan pembayaran `paid`. Aturan ini
  juga diterapkan pada pembayaran `pending` sebagai guard UX; total pembayaran `paid` tetap tidak boleh
  melebihi `totalBill()` (total rental + denda).
- Guard “total biaya baru tidak boleh lebih kecil dari pembayaran yang sudah lunas” berada di
  `RentalService::updateRental()`, bukan di controller, agar aturan bisnis tetap satu sumber.
- Tidak ada perubahan schema pada Phase 4; seluruh kolom yang dibutuhkan sudah tersedia dari Phase 1.

**Alternatif:** Memeriksa ketersediaan di controller (menduplikasi aturan bisnis); memakai
`where()` pada kolom DATE (gagal di SQLite); mengizinkan pembayaran pending melebihi tagihan
(berisiko pembayaran ganda); menghapus rental permanen (kehilangan riwayat).

**Konsekuensi:** Transaksi lebih aman terhadap double booking, tetapi query ketersediaan harus selalu
memakai scope `overlapping`/`whereDate`. Pembayaran pending yang sudah dibuat dapat gagal dilunasi
jika pembayaran lain lebih dulu menghabiskan sisa tagihan; kasus ini ditampilkan sebagai pesan
validasi, bukan error server. Test otomatis tetap memakai SQLite, sedangkan verifikasi MySQL dilakukan
manual melalui `migrate:fresh --seed` dan smoke test browser.

**Status:** Accepted (diimplementasikan Phase 4, 2026-11-26).

## ADR-032 — Aturan Kolaborasi Lebih Fleksibel

**Konteks:** Aturan sebelumnya mewajibkan review anggota lain untuk setiap PR, memulai branch hanya setelah fase prasyarat digabung, dan mewajibkan PR untuk semua perubahan kecuali Phase 0. Requirement UAS tidak mewajibkan review PR. Pada PR #1–#4 tidak ada review yang tercatat di GitHub, sehingga aturan wajib tidak bisa dibuktikan dari repositori.

**Keputusan (Proposed):**
- Perubahan dokumentasi kecil boleh langsung ke `main`. Perubahan kode tetap lewat branch dan pull request.
- Fase boleh berjalan paralel jika file yang disentuh tidak bertabrakan. Branch dibuat dari `main` terbaru.
- Status `Verified` tetap membutuhkan bukti (test, manual check, SQL, atau screenshot).
- Yang tidak berubah: requirement UAS, commit atas nama email Git masing-masing, dan larangan membuat review atau bukti palsu.

**Alternatif:** Tetap mewajibkan review (lebih ketat, tetapi aturan tidak dapat dipenuhi dan tidak tercatat). Menghapus aturan kolaborasi sama sekali (tidak ada pemeriksaan sama sekali).

**Konsekuensi:** Tim bergerak lebih cepat. Konfirmasi pemeriksaan tim dilakukan lewat WhatsApp dan tidak tercatat di repositori. Kualitas bergantung pada disiplin tim karena tidak ada pemeriksaan wajib. Jika branch protection diaktifkan di GitHub, aturannya harus mengizinkan pull request tanpa approval wajib.

**Status:** Proposed, menunggu persetujuan tim.

## ADR-033 — Implementasi Bonus: REST API, Invoice PDF, dan Notifikasi Booking

**Konteks:** Pemilik proyek memutuskan mengerjakan bonus UAS REST API (+3), Export PDF/Excel (+2), dan Real-time notification (+3); Docker tidak dipakai. ADR-021 dan PRD sebelumnya hanya merencanakan REST API dan PDF, dan menyatakan real-time notification tidak dikerjakan.

**Keputusan:**
- **REST API read-only** (`routes/api.php`, dimuat dari `bootstrap/app.php`, stateless). `GET /api/vehicles` dan `GET /api/vehicles/{id}` publik; `GET /api/rentals` dan `GET /api/rentals/{id}` memakai HTTP Basic dengan akun Admin/Staff. Semua endpoint dibatasi 60 permintaan per menit. NIK, SIM, telepon, dan alamat pelanggan tidak ikut dikirim.
- **Export PDF** hanya satu fitur: invoice rental (`InvoiceService`, `RentalController@invoice`) memakai paket baru `dompdf/dompdf` ^3.1 (sesuai PRD §10). Excel tidak dibuat karena bonus "Export PDF/Excel" bernilai +2 satu kali.
- **Notifikasi booking baru** untuk Admin/Staff memakai polling tiap 5 detik ke `GET /notifications/bookings` (booking mandiri pelanggan = `rentals.user_id` NULL). Tampilan: lonceng dengan dropdown riwayat 10 booking mandiri terbaru (yang belum dibaca ditandai) dan toast yang hilang sendiri di layout operator (lihat ADR-035). Status "sudah dibaca" disimpan di `localStorage` browser, tanpa tabel baru.

**Alternatif:** WebSocket (Laravel Reverb/Pusher + Echo): menambah paket dan proses terpisah. Server-Sent Events: `php artisan serve` di Windows hanya satu proses sehingga koneksi yang terbuka memblokir seluruh aplikasi. Notifikasi database Laravel: butuh migration baru.

**Konsekuensi:** "Real-time" berarti near real-time (maksimal sekitar 5 detik). Status baca tidak dibagi antar perangkat atau operator. HTTP Basic hanya aman lewat HTTPS; demo lokal memakai HTTP. Ada satu dependency Composer baru (`dompdf/dompdf`).

**Status:** Accepted (keputusan pemilik proyek, 2026-12-02). Diimplementasikan dan merged ke `main` lewat PR #5 (`02d8967`).

## ADR-034 — Skema Pembayaran Booking Pelanggan: Bayar Lunas atau DP

**Konteks:** Pemilik proyek ingin skema pembayaran yang sederhana tanpa payment gateway. Sebelumnya pelanggan hanya boleh memilih metode pembayaran secara opsional dan sistem selalu membuat satu pembayaran sebesar total sewa.

**Keputusan:**
- Saat booking, pelanggan **wajib** memilih satu skema: **bayar lunas** atau **DP**, plus metode pembayaran pertama (tunai atau transfer). Opsi "bayar nanti" dihapus.
- **Bayar lunas:** satu pembayaran `pending` sebesar total sewa.
- **DP:** dua pembayaran `pending`: "DP" sebesar `config('rental.dp_rate')` × total (default 30%, dibulatkan 2 desimal) dengan metode pilihan pelanggan, dan "Pelunasan di tempat" sebesar sisanya dengan metode tunai. Jumlah keduanya selalu sama dengan total sewa.
- Tidak ada pembayaran online. Pelanggan membayar di luar sistem; **Admin/Staff mengonfirmasi** setiap pembayaran dengan "Tandai Lunas" setelah uang diterima (DP saat diterima, pelunasan saat pengambilan kendaraan).
- Logika dipusatkan di `PaymentService::recordBookingPayments()` memakai enum `PaymentPlan`; label "DP 30%", "Pelunasan di tempat", dan "Bayar lunas" disimpan di kolom `payments.notes` sehingga tidak ada perubahan schema.

**Alternatif:** Satu pembayaran DP saja, sisanya dicatat manual oleh Admin/Staff (lebih banyak langkah operator). DP yang diisi bebas oleh pelanggan (rawan salah hitung). Kolom `payments.type` baru (butuh migration).

**Konsekuensi:** Persentase DP diubah di satu tempat (`config/rental.php`). Pembayaran yang sudah dibuat tidak ikut berubah bila total rental diedit setelah booking; Admin/Staff dapat mengubah pembayaran `pending`. Tidak ada refund otomatis: DP yang sudah `paid` tidak dikembalikan sistem saat rental dibatalkan dan ditangani manual.

**Status:** Accepted (keputusan pemilik proyek, 2026-12-02). Diimplementasikan dan merged ke `main` lewat PR #6 (`80ee924`; commit `413b5cd`).

## ADR-035 — SweetAlert2 untuk Pesan dan Notifikasi

**Konteks:** Pemilik proyek meminta SweetAlert untuk pesan di dashboard. Sebelumnya pesan sukses/error/validasi tampil sebagai kotak statis di atas halaman dan toast notifikasi booking dibuat manual. Saat menambah kendaraan, form tampak "mengulang" karena polling lonceng (tiap 5 detik) ikut menghabiskan flash data sesi (error validasi, input lama, pesan sukses) sebelum halaman tujuan dimuat.

**Keputusan:**
- Menambah dependency npm `sweetalert2` ^11 (lisensi MIT) yang dibundel Vite; ini permintaan eksplisit pemilik proyek (AGENTS.md §4). Dipasang sebagai `window.Swal` dengan warna tombol senada Tailwind agar skrip inline Blade dapat memakainya.
- Komponen Blade `x-flash` merender pesan `success`/`error` (dan error validasi di layout operator dan publik) ke elemen tersembunyi `[data-flash]`. `resources/js/app.js` membacanya lalu menampilkan toast (sukses, hilang sendiri) atau dialog (error dan ringkasan validasi). Teks di-escape oleh Blade; judul dialog statis dan data dinamis hanya masuk sebagai teks.
- Toast booking baru hilang sendiri setelah 6 detik, dapat ditutup atau diklik, dan hanya muncul sekali per booking (beberapa booking sekaligus diringkas menjadi satu toast). Riwayatnya ada di dropdown lonceng.
- Endpoint polling memanggil `$request->session()->reflash()` dan klien mengirim header `X-Requested-With: XMLHttpRequest`, sehingga polling tidak menghapus flash data dan tidak tercatat sebagai halaman sebelumnya. Test regresi ada di `BookingNotificationTest`.
- Foto kendaraan di atas 2 MB ditolak di browser dengan dialog sebelum diunggah; validasi server (Form Request) tetap berlaku.
- Konfirmasi hapus/batal tetap memakai komponen `x-modal` agar perubahan kecil.

**Alternatif:** Toast dan dialog buatan sendiri (lebih banyak kode JavaScript yang harus dirawat). Mengganti seluruh `x-modal` dengan SweetAlert (di luar kebutuhan).

**Konsekuensi:** Bundel JavaScript bertambah. Anggota tim harus menjalankan `npm install` dan me-restart `npm run dev` setelah menarik perubahan ini. Pesan flash tidak terlihat jika JavaScript dimatikan; aplikasi memang tidak dirancang untuk mode tanpa JavaScript.

**Status:** Accepted (permintaan pemilik proyek, 2026-12-02). Diimplementasikan dan merged ke `main` lewat PR #6 (`80ee924`; commit `422730b`).

## ADR-036 — Landing Page di `/`, Katalog di `/catalog`, dan Aset Publik

**Konteks:** Halaman utama (`/`) sebelumnya langsung menampilkan katalog kendaraan. Pemilik proyek meminta landing page sebagai halaman utama portal pelanggan, dikerjakan dua tahap (Part 1: struktur dan tampilan; Part 2: tarif dan ketentuan) lalu di-QC anggota lain. Requirement UAS tidak berubah; yang berubah hanya tampilan dan URL portal publik.

**Keputusan:**
- `/` dilayani `PortalController@home` (route `home`) dan menampilkan landing page `portal/home.blade.php`: hero slideshow, langkah sewa (`#cara-sewa`), dan "Tarif dan ketentuan" (`#tarif`).
- Katalog pindah ke `/catalog` (`portal.vehicles.index`), detail kendaraan ke `/catalog/{vehicle}` (`portal.vehicles.show`), dan booking ke `POST /catalog/{vehicle}/book` (`customer.rentals.store`). Route pelanggan lain (`/my-rentals`, `/my-profile`, `/customer/*`) tidak berubah.
- Angka tarif dan ketentuan di landing page dan halaman detail kendaraan dibaca dari `config/rental.php` lewat satu method privat `PortalController::pricingConfig()` (`car_insurance_rate`, `motorcycle_weekly_discount_rate`, `motorcycle_weekly_min_days`, `late_fee_rate_per_day`, `dp_rate`). View tidak menulis angka tarif langsung.
- Aset publik tanpa dependency baru: font Plus Jakarta Sans dimuat dari fonts.bunny.net lewat tag `<link>` di `layouts/public.blade.php` (token `font-public`, hanya untuk halaman publik/pelanggan; dashboard tetap `font-sans`); empat foto hero berlisensi bebas (Pexels/Unsplash License) disimpan lokal di `public/images/hero/` (lebar 1600 px, JPEG) dengan kredit di `public/images/hero/CREDITS.md`.
- Slideshow hero memakai cross-fade CSS murni (`animate-hero-fade`, 4 foto × 6 detik) tanpa JavaScript. Animasi sengaja tanpa varian `motion-reduce` karena hanya mengubah opacity (tanpa gerakan) dan agar foto tetap berganti di mesin yang mematikan animasi sistem.
- UI publik: header tiga kolom dengan menu akun pelanggan berupa dropdown ikon pengguna (Profil, Keluar), footer, komponen Blade baru `x-plate` dan `x-vehicle-card`, `x-button` dengan varian `outline` dan ukuran `lg`, serta panel `x-modal` yang dipusatkan.
- UI operator: sidebar desktop yang diciutkan menjadi rel ikon 4,75 rem memakai CSS di `resources/css/app.css` dan atribut `data-sidebar-*` yang sudah ada; tidak ada JavaScript baru.

**Alternatif:** Landing page di `/home` dan katalog tetap di `/` (tidak memutus tautan lama, tetapi halaman utama tetap berupa daftar kendaraan). Foto hero di-hotlink dari sumbernya (bergantung pada pihak ketiga). Font lewat paket npm (dependency baru).

**Konsekuensi:** Tautan atau bookmark lama seperti `/?type=car` tidak lagi menampilkan katalog (gunakan `/catalog?type=car`); test dan view sudah disesuaikan. Font butuh koneksi internet; tanpa koneksi browser memakai font sistem. Alamat surel di footer (`halo@rentalgo.test`) masih placeholder karena domain `.test` tidak punya surel sungguhan; ganti bila tim punya alamat resmi. Animasi hero tetap berjalan meski pengguna meminta pengurangan gerakan; risikonya kecil karena hanya opacity yang berubah.

**Status:** Accepted (permintaan pemilik proyek, 2026-12-11). Diimplementasikan dan merged ke `main` lewat PR #7 (`7173d88`, Part 1) dan PR #8 (`9e34398`, Part 2). QC oleh Jason dan Steven (422024001) belum dilakukan.
