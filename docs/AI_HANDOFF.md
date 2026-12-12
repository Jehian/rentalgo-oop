# AI Handoff — RentalGo

Dokumen ini adalah konteks serah-terima untuk anggota tim dan AI agent yang mengerjakan fase
berikutnya. Aturan kerja lengkap ada di `AGENTS.md`; dokumen ini menjelaskan **kondisi proyek** dan
**kontrak antar fase**.

## 1. Urutan Membaca Sebelum Bekerja

1. `docs/UAS_REQUIREMENTS.md` — requirement resmi yang diekstrak.
2. `PRD.md` — kebutuhan produk dan aturan bisnis.
3. `docs/UAS_TRACEABILITY.md` — status dan lokasi setiap requirement.
4. `docs/ARCHITECTURE.md` — struktur, class, diagram.
5. `docs/DATABASE_SCHEMA.md` — tabel, relasi, workflow data.
6. `docs/DECISIONS.md` — keputusan yang sudah disepakati.
7. `docs/PHASE_PLAN.md` — scope fase dan kepemilikan file.
8. `AGENTS.md` — aturan kerja dan konvensi.
9. `docs/PROJECT_STATUS.md` — status terbaru.
10. `docs/progress/` — laporan fase sebelumnya.

Dokumen UAS asli di `docs/reference/` adalah sumber kebenaran utama. Jika dokumen lain bertentangan,
dokumen UAS menang; perbaiki dokumen proyek melalui PR.

## 2. Kondisi Saat Ini

| Item | Status |
|---|---|
| Repository | `https://github.com/Jehian/rentalgo-oop` |
| Branch dokumentasi | `main` |
| Merge terakhir | `main`: PR #8 `9e34398` (PR #5 `02d8967`, PR #6 `80ee924`, dan PR #7 `7173d88` juga sudah merged) |
| Branch | Hanya `main`; semua branch `phase/05-*` sudah merged dan dihapus dari GitHub |
| Framework | Laravel 13.44.1 |
| PHP CLI | 8.4.27 (minimum 8.3) |
| Node/npm | 22.16.0 / 10.9.2 |
| Database lokal | MySQL 8.4.7 WAMP, `127.0.0.1:3306`, database `rentalgo` |
| Implementasi aplikasi | Phase 1–4 merged; Phase 5 sebagian: bonus REST API, invoice PDF, notifikasi booking, skema bayar lunas/DP, SweetAlert2, sidebar collapse/rel ikon, dan landing page (Part 1 dan 2) merged; QC belum dimulai |
| Migration bisnis | 5 tabel + role + auth kolom `customers` + `rentals.user_id` nullable (tidak ada migration baru sejak Phase 2) |
| Model/controller/service/view | Model/service/auth/dashboard/portal pelanggan/master data/rental/payment/API/invoice/landing tersedia |
| Test | 128 lulus (655 assertions) di `main` |
| Docker | Tidak digunakan |

Phase 0–4 sudah selesai dan digabung ke `main` (PR #1–#4). Phase 5 berjalan: PR #5 (`02d8967`)
menambah REST API read-only, invoice PDF, dan notifikasi booking; PR #6 (`80ee924`) menambah skema
bayar lunas/DP, SweetAlert2, dan sidebar collapse; PR #7 (`7173d88`) mengubah `/` menjadi landing page,
memindahkan katalog ke `/catalog`, dan menjadikan sidebar admin yang diciutkan berupa rel ikon; PR #8
(`9e34398`) menambah bagian "Tarif dan ketentuan" (angka dari `config/rental.php`), refactor
`pricingConfig`, dan test config-driven (Steven Zega). Baseline `main` = 128 test lulus (655
assertions), Pint dan `npm run build` lulus (diperiksa 12 Desember 2026).

Berikutnya QC oleh Jason dan Steven (422024001) sesuai `docs/tasks/TASK_JASON.md` dan
`docs/tasks/TASK_STEVEN_422024001.md` (menunggu aba-aba Benny). `docs/tasks/TASK_STEVEN_ZEGA.md`
sudah selesai (PR #8). Keputusan landing page ada di ADR-036.

## 3. Kontrak Phase 1 (Tersedia di Main)

Kontrak ini sudah tersedia di `main` dan boleh dipakai Phase 3–4:

### 3.1 Database dan Model

- Tabel: `users` (+ `role`), `customers`, `vehicles`, `rentals`, `payments`.
- Model: `User`, `Customer`, `Vehicle`, `Rental`, `Payment`.
- Relasi:
  - `User::rentals()`
  - `Customer::rentals()`
  - `Vehicle::rentals()`
  - `Rental::customer()`, `vehicle()`, `user()`, `payments()`
  - `Payment::rental()`
- Cast enum/date/decimal pada model.
- Scope `Vehicle::available()`, `Vehicle::ofType()`.
- Soft delete pada `Customer` dan `Vehicle`.

### 3.2 Enum

`UserRole`, `VehicleType`, `VehicleStatus`, `RentalStatus`, `PaymentMethod`, `PaymentStatus`, dan
`PaymentPlan` (Phase 5: bayar lunas / DP).
Semua memiliki method `label()` untuk UI.

### 3.3 Domain OOP

- `App\Contracts\Rentable`
- `App\Domain\Vehicles\Vehicle` (abstract)
- `App\Domain\Vehicles\Car`
- `App\Domain\Vehicles\Motorcycle`
- `App\Domain\Vehicles\VehicleFactory`
- `App\Exceptions\VehicleNotAvailableException`
- `App\Exceptions\UnsupportedVehicleTypeException`
- `App\Support\DocumentCodeGenerator`

### 3.4 Service

`App\Services\RentalService` dengan method publik yang direncanakan:

```php
createRental(Customer $customer, VehicleModel $vehicle, Carbon $start, Carbon $end, User $user): Rental
updateRental(Rental $rental, array $data): Rental
completeRental(Rental $rental, Carbon $returnedAt): Rental
cancelRental(Rental $rental): Rental
calculateLateFee(Rental $rental, Carbon $returnedAt): float
```

Phase 4 boleh menambah method kecil melalui PR dengan koordinasi Anggota 1; jangan menduplikasi
logika availability/pricing di controller.

### 3.5 Konfigurasi

`config/rental.php` berisi:

```php
return [
    'currency' => 'IDR',
    'timezone' => 'Asia/Jakarta',
    'car_insurance_rate' => 0.10,
    'motorcycle_weekly_discount_rate' => 0.10,
    'motorcycle_weekly_min_days' => 7,
    'late_fee_rate_per_day' => 0.50,
    'dp_rate' => 0.30, // Phase 5: DP booking pelanggan (ADR-034)
    'image_disk' => 'public',
    'image_folder' => 'vehicles',
    'code_prefixes' => ['rental' => 'RNT', 'payment' => 'PAY'],
    'demo_password' => env('RENTAL_DEMO_PASSWORD', 'password'),
];
```

### 3.6 Seeder

Akun demo (lokal saja):

- `admin@rentalgo.test` / `password` (tabel `users`, login `/login`)
- `staff@rentalgo.test` / `password` (tabel `users`, login `/login`)
- `customer@rentalgo.test` / `password` (tabel `customers`, login `/customer/login`)

Data demo saat ini: 8 pelanggan, 4 mobil + 4 motor, 12 rental (6 aktif, 6 selesai), dan 12
pembayaran. Seeder hanya dimiliki Anggota 1.

### 3.7 Route Stub

`routes/web.php` meng-include:

```php
require __DIR__.'/auth.php';
require __DIR__.'/customer.php';
require __DIR__.'/dashboard.php';
require __DIR__.'/master.php';
require __DIR__.'/rental.php';
```

File route modul:

- `auth.php`, `customer.php`, `dashboard.php` — Anggota 2
- `master.php` — Anggota 3 (sudah berisi route CRUD pelanggan/kendaraan Phase 3)
- `rental.php` — Phase 4 (sudah berisi route rental dan payment lengkap)

## 4. Handoff per Fase

### Phase 2 — Anggota 2

**Baca:** PRD §6.1–6.2, ARCHITECTURE §8–9, DATABASE_SCHEMA §3.1, PHASE_PLAN Phase 2.

**Lakukan:**

- Custom auth operator (`AuthController`, `LoginRequest`, `web` guard) dan auth pelanggan terpisah (`CustomerAuthController`, `CustomerLoginRequest`, `CustomerRegisterRequest`, `customer` guard).
- Middleware `auth:web`, `auth:customer`, dan `EnsureUserIsAdmin`.
- Layout utama (`app.blade.php`), guest, dan layout publik/pelanggan (`public.blade.php`) + komponen Blade reusable.
- Portal pelanggan publik: `PortalController`, `CustomerRentalController`, `CustomerProfileController`, katalog kendaraan (kini di `/catalog`; `/` adalah landing page sejak Phase 5), detail & estimasi tarif, booking mandiri, riwayat rental, profil.
- `DashboardService`, `DashboardController`, dashboard cards/chart.
- Chart.js via npm.
- Feature test auth/registrasi/isolasi guard/dashboard/portal pelanggan.

**Jangan:**

- Mengubah file modul Phase 3/4.
- Menambah dependency selain Chart.js tanpa persetujuan.

**Serahkan ke Phase 3/4:** layout, komponen, navigasi, pola controller/request/view.

### Phase 3 — Master Data CRUD (merged)

**Baca:** PRD §6.3–6.4, ARCHITECTURE §3, DATABASE_SCHEMA §3.2–3.3, PHASE_PLAN Phase 3.

**Prasyarat:** Phase 1 merged (model/schema) dan Phase 2 merged (layout).

**Status:** CRUD pelanggan/kendaraan, search/filter/sort/pagination, upload/ganti gambar, detail
riwayat rental, validasi, dan soft delete guard sudah diimplementasikan dan digabung ke `main`
melalui PR #3 (`9a738fb`). Commit Phase 3 tercatat pada email
`steven.422024001@civitas.ukrida.ac.id`.

**Kontrak untuk Phase 4:**

- Route `customers.*` dan `vehicles.*` memakai `auth:web`; hapus memakai middleware `admin`.
- Form/route pelanggan dan kendaraan dapat dipakai untuk memilih data pada transaksi rental.
- `VehicleImageService` menangani simpan/hapus gambar; jangan menyimpan file langsung dari controller.
- Kendaraan dengan rental aktif tidak boleh dihapus atau diubah tipe/statusnya.
- Status `rented` hanya diatur alur rental; form master hanya menampilkan `available`/`maintenance`.

**Jangan:**

- Mengubah schema; jika butuh kolom baru, ajukan ke Anggota 1.
- Menduplikasi logika availability/pricing di controller.
- Menghapus data master yang punya rental aktif.

### Phase 4 — Rental & Payment (implemented + verified locally; sudah merged ke `main`)

**Baca:** PRD §6.5–6.6, ARCHITECTURE §4–5, DATABASE_SCHEMA §8, PHASE_PLAN Phase 4.

**Prasyarat:** Phase 1 (`RentalService`/domain), Phase 2 (layout), Phase 3 (halaman master).

**Status:** Selesai diimplementasikan pada branch `phase/04-rental-payment` oleh Jason
(`jason.422024004@civitas.ukrida.ac.id`), commit `448993f` (implementasi), `9a6073d` (test), dan
`ce5ae7d` (dokumentasi). `RentalController`, `PaymentController`, `PaymentService`, 5 Form Request,
8 view, routes, sidebar, dan JS estimator/sisa tagihan tersedia. Total suite 96 passed (499
assertions); Pint dan Vite build lulus; MySQL `migrate:fresh --seed`, smoke test browser, dan 11
screenshot Phase 4 selesai. PR #4 sudah di-merge ke `main`.

**Lakukan (histori rencana):**

- Rental create/update/return/cancel dengan `RentalService`.
- Payment CRUD pending + mark paid/failed via `PaymentService`.
- Filter/pagination/detail.
- Feature test availability, biaya, denda, overpayment.

**Jangan:**

- Menduplikasi logika pricing/availability di controller.
- Mengubah schema/model tanpa koordinasi.
- Menghapus rental secara permanen.

### Phase 5 — Semua

**Lakukan:**

- E2E test, verifikasi MySQL, SQL dump, screenshot.
- Laporan akhir 8 bagian, slide, rehearsal.
- Verifikasi traceability, LOC, class, tabel, fitur tambahan.
- Bonus REST API, invoice PDF, dan notifikasi booking (polling) sudah **merged** lewat PR #5 (ADR-033).
- Skema bayar lunas/DP sudah merged lewat PR #6 (ADR-034).
- Antarmuka dashboard: pesan flash/validasi dan toast memakai SweetAlert2 lewat `x-flash` (ADR-035), lonceng punya dropdown riwayat booking, sidebar dapat di-collapse (atribut `data-sidebar-collapsed` + `localStorage`) — semua merged di PR #6. Setelah menarik perubahan ini jalankan `npm install`; setelah PR #5 jalankan `composer install` agar Dompdf tersedia.
- Landing page merged lewat PR #7 (Part 1: `/` landing, katalog di `/catalog`, hero slideshow, header/footer, sidebar admin rel ikon) dan PR #8 (Part 2: "Tarif dan ketentuan" dari `config/rental.php`); keputusan di ADR-036. QC oleh Jason dan Steven (422024001) belum dimulai.
- Perbarui contribution log.

## 5. Environment dan Perintah

### 5.1 Setup Awal

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
```

### 5.2 Database MySQL

Pastikan MySQL WAMP berjalan. Database `rentalgo` sudah dibuat di MySQL port 3306.

Jika perlu membuat ulang dari phpMyAdmin atau MySQL client:

```powershell
mysql -u root -p -e "CREATE DATABASE rentalgo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atur `.env` (jangan commit; password lokal sudah diisi oleh pemilik proyek):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rentalgo
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan:

```powershell
php artisan migrate:fresh --seed
```

### 5.3 Menjalankan Aplikasi

```powershell
npm run dev
php artisan serve
```

### 5.4 Test dan Style

```powershell
php artisan test
vendor/bin/pint --test
```

### 5.5 Storage (Phase 3)

```powershell
php artisan storage:link
```

### 5.6 Git

```powershell
git switch main
git pull
git switch -c phase/04-rental-payment
```

Branch Phase 3 (`phase/03-master-data`) sudah merged ke `main` melalui PR #3 (`9a738fb`).
Phase 4 sudah di-merge ke `main`. Semua branch Phase 5 (`phase/05-integration`, PR #5/#6;
`phase/05-landing-page`, PR #7; `phase/05-landing-extras`, PR #8) sudah merged dan dihapus dari
GitHub; saat ini hanya `main` yang ada. QC memakai branch `fix/<area>-<singkat>` yang dibuat dari
`main` terbaru (`git switch main; git pull`) dan hanya dibuat jika ada bug.

## 6. Gotcha Environment

1. **Peringatan startup PHP (ekstensi diblokir)** — pada mesin Windows dengan Application Control, PHP
   CLI dapat menampilkan peringatan startup karena DLL ekstensi (mis. `php_curl.dll` atau
   `php_pdo_mysql.dll`) diblokir. Artisan tetap berjalan, tetapi jika `pdo_mysql` yang diblokir maka
   koneksi MySQL gagal (test SQLite tetap lulus). Jangan menganggapnya bug kode; cek `php -m` sebelum
   E2E MySQL dan demo, dan catat di troubleshooting laporan jika muncul.
2. **MySQL WAMP** — MySQL harus berjalan sebelum migrasi. Environment aktif memakai MySQL 8.4.7
   WAMP di `127.0.0.1:3306` (bukan MariaDB).
3. **SQLite vs MySQL** — test memakai SQLite in-memory; demo memakai MySQL. Hindari SQL manual yang
   hanya valid di salah satu.
4. **Ekstensi `intl`** — belum aktif di PHP CLI. Gunakan `number_format` untuk nominal uang;
   jangan memakai `Number::format`/`Number::currency` tanpa mengaktifkan `intl`.
5. **Laravel 13 attributes** — model skeleton memakai `#[Fillable]`/`#[Hidden]`, bukan `$fillable`
   array. Ikuti gaya yang ada.
6. **Tailwind 4 + Vite 8** — build memakai `npm run build`; dev memakai `npm run dev`. Jangan
   menambah config Tailwind lama (`tailwind.config.js`) tanpa alasan.
7. **Windows PowerShell** — gunakan `Copy-Item`, bukan `cp`; path dengan spasi harus dikutip.
8. **Chart.js** — dependency baru hanya di Phase 2; jalankan `npm install` setelah perubahan
   `package.json`.
9. **Tidak ada Docker** — jangan menambahkan Dockerfile/compose.

## 7. Aturan untuk AI Agent

Aturan lengkap di `AGENTS.md`. Ringkasan:

- Jangan bekerja di `main` untuk implementasi; Phase 0 dokumentasi adalah pengecualian.
- Baca dokumen sebelum mengubah kode.
- Jangan mengubah file milik anggota lain tanpa koordinasi.
- Jangan menambah dependency tanpa persetujuan.
- Jangan mengklaim selesai tanpa test/verifikasi.
- Pembagian kerja tidak dikunci per phase: siapa saja boleh mengerjakan phase mana pun selama commit
  memakai email Git masing-masing anggota.
- Commit memakai identitas dan email Git milik anggota yang menjalankan commit; rekap dicatat di
  `docs/CONTRIBUTION_LOG.md`.
- Jangan commit rahasia/`.env`.
- Jangan menyalin kode dari internet tanpa atribusi; proyek harus orisinal.
- Jika requirement ambigu, tanyakan; jangan mengarang.
- Jelaskan perubahan file dan hasil test di akhir.

## 8. Checklist Handoff

- [ ] Dokumen yang relevan sudah dibaca.
- [ ] Branch fase dibuat dari `main` terbaru.
- [ ] Dependency fase sudah digabung.
- [ ] Scope dan file yang boleh diubah dipahami.
- [ ] Rencana test ditulis sebelum implementasi.
- [ ] Phase report disiapkan.
- [ ] Pertanyaan terbuka dicatat.

## 9. Pertanyaan Terbuka

1. PR #4–#8 sudah di-merge ke `main`; aturan review dihapus (ADR-032, masih `Proposed`), konfirmasi tim lewat WhatsApp. Belum ada catatan review di repo.
2. Format final UML (Mermaid/PNG).
3. Jadwal presentasi.

Nama/NIM anggota, kredensial MySQL lokal, dan bonus REST API + PDF sudah dikonfirmasi.

Jangan memblokir pekerjaan yang tidak bergantung pada jawaban ini; gunakan default yang tercatat di
`docs/DECISIONS.md` dan tandai asumsi.
