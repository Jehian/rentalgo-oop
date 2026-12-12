# RentalGo

Aplikasi web sistem informasi **rental kendaraan** yang dibangun dengan Laravel dan PHP OOP untuk
UAS mata kuliah Pemrograman Berorientasi Objek (SI2WPO084), Program Studi Sistem Informasi.

> **Status:** Phase 0–4 selesai dan sudah merged ke `main` (PR #1 `1b5caee`, PR #2 `c4847c2`,
> PR #3 `9a738fb`, PR #4 `9bcdf98`). Phase 5 sedang berjalan: bonus (REST API, invoice PDF,
> notifikasi booking), skema bayar lunas/DP, SweetAlert2, dan landing page publik sudah merged lewat
> PR #5–#8 (PR #8 `9e34398`; 128 test lulus, 655 assertions). Tersisa di Phase 5: QC oleh Jason dan
> Steven (422024001), verifikasi E2E MySQL, SQL dump, screenshot final, dan laporan akhir.

## Tentang Proyek

RentalGo membantu pengelolaan operasional rental kendaraan: data pelanggan, data mobil/motor,
transaksi penyewaan, pengembalian, denda keterlambatan, pembayaran, dan dashboard ringkas.
Fokus proyek adalah penerapan OOP yang dapat dipahami, MVC sederhana, CRUD, relasi database,
autentikasi sederhana, validasi, dan dokumentasi.

## Fitur

Sudah tersedia (Phase 2–5):

- Landing page publik (`/`): hero slideshow, langkah sewa, serta bagian "Tarif dan ketentuan" yang angkanya dibaca dari `config/rental.php`.
- Portal pelanggan publik: katalog kendaraan (`/catalog`), pencarian, filter tipe/status, sorting tarif, detail kendaraan, dan estimasi biaya otomatis.
- Header publik dengan menu akun pelanggan (ikon pengguna berisi Profil dan Keluar) serta footer; komponen `x-plate` (plat nomor) dan `x-vehicle-card` (kartu kendaraan).
- Registrasi pelanggan publik (`/customer/register`), login, logout, session, serta pemisahan akses operator (Admin dan Staff, guard `web`) dan Pelanggan (guard `customer`).
- Booking mandiri pelanggan dengan pilihan bayar lunas atau DP (sisa dilunasi di tempat, lalu dikonfirmasi Admin/Staff), riwayat dan detail pesanan pribadi, pembatalan rental aktif pribadi, serta pengelolaan profil pelanggan.
- Layout responsif operator (`app.blade.php`; sidebar desktop dapat diciutkan menjadi rel ikon) dan layout publik/pelanggan (`public.blade.php`).
- Dashboard Admin/Staff: ringkasan, grafik pendapatan enam bulan, komposisi status kendaraan, dan rental terbaru.
- CRUD pelanggan: daftar dengan pencarian/sorting/pagination, tambah, edit, detail + riwayat rental, dan soft delete khusus Admin.
- CRUD kendaraan: daftar dengan pencarian/filter tipe-status/sorting/pagination, tambah, edit, detail + riwayat rental, upload/ganti gambar, dan soft delete khusus Admin.
- Transaksi rental: buat rental (cek ketersediaan & hitung biaya via `RentalService`), daftar dengan pencarian/filter status-tanggal/sorting/pagination, edit rental aktif, proses pengembalian + denda keterlambatan, dan pembatalan.
- CRUD pembayaran: catat pembayaran (`pending`/`paid`) dengan validasi sisa tagihan, daftar dengan pencarian/filter status-metode/sorting/pagination, edit/hapus selama `pending`, detail, serta aksi tandai lunas/gagal via `PaymentService`.
- Komponen Blade reusable dan halaman error 403 berbahasa Indonesia.

Bonus (Phase 5, sudah merged lewat PR #5 dan #6):

- REST API read-only: `GET /api/vehicles`, `/api/vehicles/{id}` (publik) dan `GET /api/rentals`, `/api/rentals/{id}` (HTTP Basic dengan akun Admin/Staff). Contoh: `curl http://127.0.0.1:8000/api/vehicles`.
- Export invoice rental ke PDF: tombol "Unduh Invoice (PDF)" di halaman detail rental.
- Notifikasi booking baru dari pelanggan di dashboard Admin/Staff: lonceng dengan dropdown riwayat booking terbaru (yang belum dibaca ditandai) dan toast yang hilang sendiri, polling tiap 5 detik.
- Antarmuka dashboard: pesan sukses/error/validasi memakai SweetAlert2, dan sidebar desktop dapat diciutkan menjadi rel ikon (pilihan diingat per browser).

Direncanakan (sisa Phase 5):

- QC oleh Jason (admin/staff, REST API, MySQL, clone bersih) dan Steven 422024001 (sisi pelanggan, responsif, konsistensi UI); perbaikan bug hanya jika ditemukan.
- Integrasi E2E MySQL, SQL dump, screenshot final, dan laporan akhir.

Fitur tambahan yang sudah tersedia: search, pagination, sorting, filter, upload gambar, dan dashboard
chart (UAS mewajibkan minimal dua).

## OOP yang Diterapkan

- **Encapsulation** — property domain private/protected dan getter.
- **Inheritance** — `Car` dan `Motorcycle` extends abstract `Vehicle`.
- **Polymorphism** — override `calculateRentalCost()`.
- **Abstraction** — interface `Rentable` dan abstract class `Vehicle`.
- **Constructor** — constructor domain dan dependency injection service.
- **Static method** — `VehicleFactory::fromModel()` dan `DocumentCodeGenerator`.
- **Exception handling** — custom exception dan try-catch.
- **Namespace** — PSR-4 `App\...`.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Bahasa | PHP 8.4 (minimum 8.3) |
| Framework | Laravel 13 |
| Database utama | MySQL 8+/9.x (MariaDB kompatibel) |
| Database test | SQLite in-memory |
| Frontend | Blade, Tailwind CSS 4, Vite 8, Chart.js 4, SweetAlert2 11 |
| PDF | Dompdf 3 (`dompdf/dompdf`) |
| Aset publik | Font Plus Jakarta Sans (fonts.bunny.net) dan 4 foto hero dari Pexels/Unsplash (lisensi gratis pakai; kredit di [`public/images/hero/CREDITS.md`](public/images/hero/CREDITS.md)) |
| Testing | PHPUnit 12 |
| Code style | Laravel Pint |
| Version control | Git + GitHub |

Tidak digunakan: Docker, Breeze/Jetstream, framework SPA.

## Requirements

- PHP >= 8.3 dengan ekstensi standar Laravel.
- Composer.
- Node.js dan npm.
- MySQL 8.4 (WAMP/Laragon/XAMPP) untuk aplikasi; SQLite hanya untuk automated test.

## Instalasi

Langkah berikut dijalankan setelah clone repository. Setelah `git pull`, jalankan ulang `composer install`
dan `npm install` jika `composer.json` atau `package.json` berubah (Dompdf dipasang lewat Composer;
Chart.js dan SweetAlert2 lewat npm):

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
```

Buat database MySQL:

```powershell
mysql -u root -p -e "CREATE DATABASE rentalgo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atur koneksi database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rentalgo
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan seeder:

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

## Akun Demo

Seeder membuat tiga akun lokal:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@rentalgo.test` | `password` |
| Staff | `staff@rentalgo.test` | `password` |
| Pelanggan | `customer@rentalgo.test` | `password` |

Alamat penting (setelah `php artisan serve`, basis `http://127.0.0.1:8000`):

| Halaman | Alamat |
|---|---|
| Landing page | `/` |
| Katalog kendaraan | `/catalog` |
| Login dan registrasi pelanggan | `/customer/login`, `/customer/register` |
| Login Admin/Staff | `/login` |
| Dashboard Admin/Staff | `/dashboard` |
| REST API read-only | `/api/vehicles`, `/api/rentals` (rental memakai HTTP Basic Admin/Staff) |

Jalankan aplikasi:

```powershell
npm run dev
php artisan serve
```

Jalankan test:

```powershell
php artisan test
```

## Screenshot

Screenshot berikut adalah halaman Admin/Staff dari Phase 2–4. Screenshot landing page dan portal pelanggan akan ditambahkan pada screenshot final Phase 5.

| Halaman | Desktop | Mobile |
|---|---|---|
| Login | [login-desktop.png](docs/assets/phase-02/login-desktop.png) | [login-mobile.png](docs/assets/phase-02/login-mobile.png) |
| Dashboard | [dashboard-desktop.png](docs/assets/phase-02/dashboard-desktop.png) | [dashboard-mobile.png](docs/assets/phase-02/dashboard-mobile.png) |
| Pelanggan | [customers-desktop.png](docs/assets/phase-03/customers-desktop.png) | [customers-mobile.png](docs/assets/phase-03/customers-mobile.png) |
| Kendaraan | [vehicles-desktop.png](docs/assets/phase-03/vehicles-desktop.png) | [vehicles-mobile.png](docs/assets/phase-03/vehicles-mobile.png) |
| Rental | [rentals-desktop.png](docs/assets/phase-04/rentals-desktop.png) | [rentals-mobile.png](docs/assets/phase-04/rentals-mobile.png) |
| Buat Rental | [rental-create-desktop.png](docs/assets/phase-04/rental-create-desktop.png) | — |
| Detail Rental | [rental-show-desktop.png](docs/assets/phase-04/rental-show-desktop.png) | — |
| Pembayaran | [payments-desktop.png](docs/assets/phase-04/payments-desktop.png) | [payments-mobile.png](docs/assets/phase-04/payments-mobile.png) |
| Detail Pembayaran | [payment-show-desktop.png](docs/assets/phase-04/payment-show-desktop.png) | — |

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [PRD.md](PRD.md) | Product requirements, fitur, aturan bisnis, acceptance criteria |
| [docs/UAS_REQUIREMENTS.md](docs/UAS_REQUIREMENTS.md) | Ekstraksi requirement UAS |
| [docs/UAS_TRACEABILITY.md](docs/UAS_TRACEABILITY.md) | Traceability requirement → implementasi → verifikasi |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Arsitektur, OOP class design, UML |
| [docs/DATABASE_SCHEMA.md](docs/DATABASE_SCHEMA.md) | Skema database dan ERD |
| [docs/DECISIONS.md](docs/DECISIONS.md) | Keputusan teknis (ADR) |
| [docs/PHASE_PLAN.md](docs/PHASE_PLAN.md) | Rencana fase dan pembagian tim |
| [docs/PROJECT_STATUS.md](docs/PROJECT_STATUS.md) | Status proyek terkini |
| [docs/CONTRIBUTION_LOG.md](docs/CONTRIBUTION_LOG.md) | Catatan kontribusi per anggota berdasarkan commit |
| [docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) | Konteks handoff untuk anggota/AI agent |
| [docs/progress/](docs/progress/) | Laporan penyelesaian per fase |
| [docs/tasks/](docs/tasks/) | Brief kerja per anggota (landing page Part 2 dan QC) |
| [AGENTS.md](AGENTS.md) | Aturan kerja dan konvensi kode |

Dokumen UAS asli ada di `docs/reference/` dan tidak diubah.

## Alur Kolaborasi

- Phase 0 (dokumentasi) dikerjakan langsung di `main`; perubahan dokumentasi kecil juga boleh langsung ke `main` (lihat `AGENTS.md`).
- Fase implementasi memakai branch `phase/XX-nama` dan pull request ke `main`; perbaikan bug hasil QC memakai branch `fix/<area>-<singkat>`. Branch dihapus setelah merge.
- Commit memakai Conventional Commits.
- Setiap fase memperbarui laporan di `docs/progress/`, `PROJECT_STATUS.md`, `UAS_TRACEABILITY.md`,
  dan `CONTRIBUTION_LOG.md`.
- Pembagian kerja bersifat fleksibel: setiap anggota boleh mengerjakan task pada fase mana saja
  selama commit menggunakan **email Git masing-masing**. Kontribusi dicatat berdasarkan histori
  commit, review PR, dan dokumentasi di `docs/CONTRIBUTION_LOG.md`, lalu difinalkan pada Phase 5.

## Tim

| Nama | NIM | Email Git | Kontribusi Tercatat (`git log`) |
|---|---|---|---|
| Benny Anderson | 422024008 | `benanderson2nds@gmail.com` | Phase 0, Phase 1, merge PR #1–#8; Phase 5: REST API, invoice PDF, notifikasi booking, skema bayar lunas/DP, SweetAlert2, landing page Part 1 |
| Steven Credentia Ivanemaga Zega | 422024020 | `steven.422024020@civitas.ukrida.ac.id` | Phase 2; Phase 5: landing page Part 2 (PR #8) |
| Jason | 422024004 | `jason.422024004@civitas.ukrida.ac.id` | Phase 4 (PR #4); QC Phase 5 belum dimulai |
| Steven | 422024001 | `steven.422024001@civitas.ukrida.ac.id` | Phase 3; QC Phase 5 belum dimulai |

> **Catatan kontribusi:** Pembagian kerja **tidak dikunci per fase per orang**. Siapa saja boleh
> mengerjakan task di fase mana pun selama commit memakai **email Git masing-masing**. Kolom
> "Kontribusi Tercatat" di atas hanya merangkum histori `git log` saat ini dan akan bertambah
> seiring berjalannya proyek. Rekap lengkap ada di [`docs/CONTRIBUTION_LOG.md`](docs/CONTRIBUTION_LOG.md)
> dan difinalkan pada Phase 5.

## Lisensi

Proyek akademik untuk UAS. Tidak untuk distribusi komersial. Seluruh kode ditulis untuk keperluan
pembelajaran dan harus dipahami oleh seluruh anggota tim.
