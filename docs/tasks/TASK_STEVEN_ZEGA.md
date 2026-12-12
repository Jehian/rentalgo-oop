# Tugas Steven Zega — RentalGo: Landing Page Part 2

> Diperbarui 2026-12-11 setelah pemilik proyek merevisi urutan kerja. Fakta di bawah sudah dicek terhadap kode dan dokumen pada `main` (`80ee924`). Kalau ada yang tidak cocok dengan repo, percayai repo lalu laporkan selisihnya. Kalau file ini bertentangan dengan `AGENTS.md` atau dokumen UAS di `docs/reference/`, ikuti keduanya dan beri tahu manusia.

**Ringkasan 30 detik:** Setelah Benny me-merge landing page Part 1, kamu menambah bagian "Tarif dan ketentuan" di landing page (angkanya dari konfigurasi), membuat test-nya, dan merapikan responsif serta aksesibilitas (±30%). Setelah PR-mu di-merge, Jason dan Steven (422024001) melakukan QC dan memperbaiki bug jika ada.

## 0. Cara memakai file ini

Buka repo RentalGo di AI assistant kamu (yang bisa membaca file di repo dan menjalankan perintah terminal), lalu kirim prompt ini apa adanya:

```text
Kamu adalah AI assistant untuk Steven Zega (NIM 422024020) di repo RentalGo. Baca seluruh file docs/tasks/TASK_STEVEN_ZEGA.md, lalu kerjakan tugas di bagian 5. Ikuti semua aturan di file itu dan di AGENTS.md. Jangan commit, push, atau membuat PR sebelum saya memintanya secara eksplisit. Mulai dari bagian 5.0 (langkah awal).
```

File ini ikut di repo (`docs/tasks/`): jalankan `git pull` dari `main` kalau belum ada, dan jangan mengubah atau meng-commit-nya. Setelah tugas selesai dan semua verifikasi lulus, pakai prompt commit dan push di bagian 10.

## 1. Konteks proyek

- **RentalGo** adalah aplikasi web rental kendaraan (mobil dan motor) untuk UAS Pemrograman Berorientasi Objek (SI2WPO084), Sistem Informasi. Bukan aplikasi enterprise.
- **Stack:** Laravel 13, PHP 8.3+ (lokal 8.4), MySQL 8.4 untuk demo, SQLite in-memory untuk test, Blade, Tailwind CSS 4, Vite 8, PHPUnit 12, SweetAlert2, Dompdf. Tidak memakai Docker.
- **Peran pengguna:** Admin dan Staff (guard `web`, masuk lewat `/login`, dashboard di `/dashboard`) serta Pelanggan (guard `customer`, masuk lewat `/customer/login`, portal publik).
- **Arsitektur:** route → middleware → controller → Form Request → service → domain/model → database. OOP inti: interface `Rentable`, abstract class `Vehicle`, `Car` dan `Motorcycle` (override `calculateRentalCost()`), `VehicleFactory`, `RentalService`, `PaymentService`.
- **Status 2026-12-11:** semua fase implementasi (1–4) dan bonus (REST API, invoice PDF, notifikasi booking, skema bayar lunas atau DP) sudah merged di `main` lewat PR #1–#6. `php artisan test` = 122 test lulus (612 assertions), `vendor/bin/pint --test` lulus. Ada 54 route dan 5 tabel bisnis (`users`, `customers`, `vehicles`, `rentals`, `payments`).
- **Pembaruan 2026-12-12:** tugas ini selesai; landing page Part 2 sudah merged lewat PR #8 (`9e34398`). `main` = 128 test lulus (655 assertions), 55 route. Angka 122/127 test dan 54 route di atas adalah catatan sebelum Part 1 dan Part 2 di-merge.
- **Yang dikerjakan sekarang:** landing page di `/` (katalog pindah ke `/catalog`) oleh Benny (Part 1) lalu Steven Zega (Part 2). Setelah itu Jason dan Steven (422024001) melakukan QC dan memperbaiki bug jika ada.
- **Kenapa jangan merusak yang sudah jalan:** UAS memberi pengurangan −20 bila sistem tidak bisa dijalankan saat demo; fungsionalitas bernilai 20% dan UI/UX 10% (konsistensi tampilan dan kemudahan penggunaan).
- **Akun demo** dari seeder: lihat `README.md`, bagian "Akun Demo".

## 2. Aturan inti (WAJIB)

1. Baca `AGENTS.md` dulu, lalu `docs/AI_HANDOFF.md` (§5–§7) dan `docs/PROJECT_STATUS.md`.
2. **Jangan `git commit`, `git push`, atau membuat PR sampai manusia memintanya secara eksplisit.** Saat diminta: pakai identitas Git manusia itu (bagian 3), Conventional Commits, dan **jangan** menambahkan `Co-Authored-By`, "Generated with ...", atau atribusi AI/alat apa pun di commit, PR, maupun file. Kontributor hanya manusia.
3. Jangan bekerja di `main`. Buat branch dari `main` terbaru. Jangan force-push. Jangan menghapus atau menimpa pekerjaan orang lain.
4. Jangan menambah dependency (`composer require`, `npm install <paket>`). Jangan memakai Docker.
5. Jangan mengubah migration, model, seeder, atau skema database. Jangan mengubah `docs/reference/**`. Jangan mengubah requirement inti UAS.
6. Hanya ubah file yang tercantum di bagian 5 tugasmu. Menemukan bug di luar scope: catat di laporan, jangan diperbaiki diam-diam (QC akan menanganinya).
7. Jangan over-engineer: perubahan sekecil mungkin, tanpa abstraksi, pattern, atau library baru; ikuti gaya kode yang sudah ada. Ini permintaan eksplisit pemilik proyek.
8. Teks UI berbahasa Indonesia; identifier kode berbahasa Inggris.
9. Jujur: jangan mengklaim selesai atau lulus tanpa menjalankannya dan menunjukkan buktinya. Kalau sesuatu tidak bisa diverifikasi, tulis apa adanya.
10. Jangan commit `.env`, password, token, `vendor/`, `node_modules/`, `public/build`, atau file besar/biner yang tidak diminta. Jangan menampilkan isi `.env` atau password di output.
11. Ambigu, atau butuh keputusan di luar tugasmu: berhenti dan tanya manusia. Jangan mengarang requirement.
12. **Di luar scope:** dokumen UAS (diagram/UML, laporan akhir, presentasi atau video, SQL dump) dan dokumen status proyek. Jangan dikerjakan kecuali manusia memintanya.
13. Lingkungan Windows + PowerShell: kutip path yang berspasi, pakai `Copy-Item` (bukan `cp`).

## 3. Identitas Git dan alur kerja

- **Identitas Steven Zega:** `user.email` **harus** `steven.422024020@civitas.ukrida.ac.id` (nama di histori: `StevenZega`). Cek dengan `git config user.name` dan `git config user.email` sebelum commit pertama. Kalau tidak cocok, berhenti dan minta manusia mengaturnya (`git config user.email "steven.422024020@civitas.ukrida.ac.id"` tanpa `--global` bila perlu).
- Alur untuk setiap branch:

```powershell
git fetch
git switch main
git pull
git switch -c <nama-branch>
# ...kerja...
php artisan test
vendor/bin/pint --test
```

- **Commit** (hanya saat diminta): Conventional Commits, kecil dan satu tujuan, contoh `feat(portal): add rates and terms section to landing page`.
- **PR** (hanya saat diminta): target `main`; isi ringkasan, daftar file, cara verifikasi, screenshot (jika UI), dan catatan kontribusi (nama + email). Merge memakai **merge commit** (bukan squash); Benny yang me-merge. Hapus branch setelah merge.

## 4. Urutan kerja tim

| Urutan | Siapa | Tugas | Branch | Mulai kalau |
|---|---|---|---|---|
| 1 | Benny | Landing page Part 1 (`/` jadi landing page, katalog pindah ke `/catalog`) | `phase/05-landing-page` | Sekarang |
| 2 | Steven Zega | Landing page Part 2 (bagian tarif dan ketentuan, test, pass responsif dan aksesibilitas) | `phase/05-landing-extras` | PR Part 1 sudah di-merge ke `main` |
| 3 | Jason | QC sisi admin/staff, REST API, MySQL, dan clone bersih; perbaiki bug yang terbukti | `fix/<area>-<singkat>` | PR Part 2 sudah di-merge ke `main` |
| 3 | Steven (422024001) | QC sisi pelanggan (landing, katalog, booking, pesanan, profil), responsif, dan konsistensi UI; perbaiki bug yang terbukti | `fix/<area>-<singkat>` | PR Part 2 sudah di-merge ke `main` |

- Tidak ada yang bekerja paralel di file yang sama: Part 2 membangun di atas Part 1, dan QC baru mulai setelah website selesai. Jason dan Steven (422024001) bekerja paralel karena area uji mereka berbeda.
- Benny me-merge semua PR dengan merge commit, satu per satu, dan memberi tahu orang berikutnya kapan boleh mulai. Sebelum membuat branch baru, selalu `git pull` dari `main` terbaru.
- **Di luar scope semua orang di file ini:** dokumen UAS (diagram/UML, laporan akhir, presentasi atau video, SQL dump). Jangan dikerjakan kecuali manusia memintanya.

**Kepemilikan file**
- Selama landing page dibangun: `routes/customer.php`, `app/Http/Controllers/PortalController.php`, `resources/views/portal/**`, `resources/views/layouts/public.blade.php`, `resources/views/layouts/guest.blade.php`, `resources/views/components/vehicle-card.blade.php`, `resources/views/components/plate.blade.php`, `resources/views/components/button.blade.php`, `resources/views/components/modal.blade.php`, `resources/views/layouts/app.blade.php`, `resources/css/app.css`, `resources/js/app.js`, `public/images/hero/**`, `tests/Feature/Customer/CustomerPortalTest.php`, dan `tests/Feature/Dashboard/DashboardTest.php` hanya diubah Benny (Part 1), lalu Zega (Part 2) setelah Part 1 merged.
- Selama QC: siapa pun yang mengumumkan sebuah bug memiliki perbaikannya. Dua bug yang menyentuh file yang sama dikerjakan berurutan (yang kedua rebase setelah PR pertama di-merge).

## 5. Tugas Steven Zega

### 5.0 Langkah awal
1. Baca dokumen di aturan 1.
2. Cek identitas Git (bagian 3). `git status` harus bersih (biarkan folder tak terlacak `docs/assets/diagrams/` kalau ada).
3. **Mulai hanya setelah Benny memberi tahu bahwa PR Part 1 sudah di-merge.** Lalu: `git fetch; git switch main; git pull; git switch -c phase/05-landing-extras`.
4. Pastikan Part 1 benar-benar ada di `main`: route `home` → `PortalController@home`; route `portal.vehicles.index` (`/catalog`); view `resources/views/portal/home.blade.php`; komponen `resources/views/components/vehicle-card.blade.php` dan `resources/views/components/plate.blade.php`; foto slideshow di `public/images/hero/` (4 file JPEG dan `CREDITS.md`). Kalau ada yang belum ada, berhenti dan tanya Benny.
5. Baseline: `php artisan test` = 127 lulus (122 lama + 5 baru dari Part 1).

### 5.1 Landing page — Part 2 (±30%)

**Konteks:** pelanggan sekarang melihat landing page di `/` dan katalog di `/catalog`. Part 1 (Benny) berisi hero slideshow foto (4 foto di `public/images/hero/`, tagline, dan satu tombol "Lihat Kendaraan") dan bagian "Cara sewa", serta header dan footer baru di layout publik. Halamannya memakai `@section('full')` (section selebar layar) dan font Plus Jakarta Sans dari layout. Part 2 menambah bagian tarif dan ketentuan, test-nya, dan merapikan responsif serta aksesibilitas. Jangan mengubah dokumen (PRD, README, ADR) di PR ini.

**a. Refactor kecil.** Di `app/Http/Controllers/PortalController.php`, `show()` mengisi key `pricingConfig` (asuransi mobil, diskon mingguan motor, minimal hari, DP) langsung di array data view, sedangkan `home()` buatan Part 1 hanya mengirim `dpPercent`. Ekstrak `pricingConfig` ke satu method private yang dipakai `show()` dan `home()` (tanpa duplikasi; perilaku `show()` tidak berubah), dan tambahkan key `late_fee_rate_per_day` (`(float) config('rental.late_fee_rate_per_day', 0.50)`) untuk baris Keterlambatan. Lalu hapus `dpPercent` dari `home()` dan hitung di blok `@php` pada `portal/home.blade.php`: `$dpPercent = (int) round($pricingConfig['dp_rate'] * 100);`, supaya DP hanya punya satu sumber. Untuk persentase di bagian baru pakai `(int) round($rate * 100)` (seperti DP di `show.blade.php` baris 157), bukan `(int) ($rate * 100)` yang bisa terpotong (mis. 0.29 menjadi 28).

**b. Bagian "Tarif dan ketentuan"** di `resources/views/portal/home.blade.php`, sebagai `<section>` baru di dalam `@section('full')`, sesudah "Cara sewa". Pola yang sama dengan section lain: `<section aria-labelledby="rates-heading" class="border-t border-slate-200 bg-white">` berisi `<div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">`, judul `<h2>` `text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl`. Gunakan daftar sederhana (`<dl>`) dengan baris dipisah garis tipis (`divide-y divide-slate-200`), bukan grid kartu berikon. Isi 4 baris, **semua angka dari config, tidak boleh ditulis langsung**:
- Mobil: total = tarif harian × durasi + asuransi {car_insurance_rate}%.
- Motor: diskon {motorcycle_weekly_discount_rate}% untuk sewa minimal {motorcycle_weekly_min_days} hari.
- Pembayaran: bayar lunas atau DP {dp_rate}%, sisa dilunasi di tempat; pembayaran dikonfirmasi Admin/Staff.
- Keterlambatan: denda {late_fee_rate_per_day}% dari tarif harian untuk setiap hari terlambat.

Sumber nilai: `config/rental.php`. Samakan istilah dengan halaman detail kendaraan (`resources/views/portal/vehicles/show.blade.php`, sekitar baris 74–76 dan 157) dan halaman rental (`resources/views/rentals/show.blade.php`, sekitar baris 209: "Denda 50%/hari ...").

**Aturan desain (anti "AI slop") — WAJIB:**
- Ikuti halaman yang sudah ada (`portal/home.blade.php`): warna netral `slate`, satu aksen `indigo-600`, kontainer `max-w-6xl`, komponen `x-button`. Font (Plus Jakarta Sans) sudah diatur di layout: jangan menambah font, ikon, gambar, atau library baru.
- Tanpa gradient, blob, glow, glassmorphism, bayangan besar, animasi, emoji, atau ikon dalam lingkaran. Tanpa label huruf kapital di atas judul, tanda panah "→" di akhir teks tautan, dan teks meta yang dipisah titik tengah.
- Konten hanya yang nyata (angka dari config/database). Tanpa testimoni, rating, nomor telepon, alamat, atau klaim yang tidak bisa dibuktikan.
- Bahasa Indonesia lugas, tanpa kata promosi berlebihan.

**c. Test** (di `tests/Feature/Customer/CustomerPortalTest.php`): satu test yang mengubah config lalu memeriksa halaman mengikutinya. Pakai nilai yang berbeda satu sama lain agar assertion tidak ambigu, mis. `config(['rental.dp_rate' => 0.4, 'rental.car_insurance_rate' => 0.15, 'rental.motorcycle_weekly_discount_rate' => 0.2, 'rental.late_fee_rate_per_day' => 0.75])`, lalu `get('/')` harus memuat "40%", "15%", "20%", "75%".

**d. Pass responsif dan aksesibilitas** untuk landing page, navigasi, dan katalog pada 390, 768, dan 1440 px: satu `<h1>` per halaman dan urutan heading benar; tautan punya teks yang jelas; `alt` gambar kendaraan berisi merek dan model; fokus keyboard terlihat pada navigasi dan tombol; menu mobile dan dropdown akun (ikon pengguna, hanya saat login) bisa dibuka dengan keyboard dan `aria-expanded` berubah, dan dropdown tertutup dengan Esc; tidak ada scroll horizontal. Periksa juga header (menu di tengah mulai 768 px) dan footer. Foto slideshow hero sengaja dekoratif (`alt=""` dan `aria-hidden`) dan tetap berganti walau `prefers-reduced-motion` aktif (yang berubah hanya opacity): itu bukan temuan. Perbaiki hanya masalah yang kamu temukan, dan catat daftarnya di laporan.

**Selesai kalau:**
- [ ] Bagian tarif dan ketentuan tampil dan angkanya berubah mengikuti `config/rental.php` (dibuktikan test).
- [ ] `show()` dan `home()` memakai satu sumber `pricingConfig`; halaman detail kendaraan tidak berubah perilakunya.
- [ ] `php artisan test` lulus (128 test: 127 + 1 baru), `vendor/bin/pint --test` lulus, `npm run build` lulus.
- [ ] Daftar temuan responsif/aksesibilitas ada di laporan, masalah yang ditemukan sudah diperbaiki.
- [ ] Tidak ada perubahan di luar `PortalController.php`, `portal/home.blade.php`, `CustomerPortalTest.php`, dan perbaikan kecil di view portal/layout publik (serta `resources/js/app.js` untuk dropdown akun) yang memang bermasalah.

**Usulan commit** (hanya saat Zega meminta): `refactor(portal): share pricing config between home and detail`, `feat(portal): add rates and terms section to landing page`, `test(portal): cover config-driven rates section`, `fix(portal): improve landing page responsiveness and accessibility`.

### 5.2 Setelah PR-mu di-merge
Kabari Benny bahwa Part 2 selesai; Benny memberi aba-aba mulai QC kepada Jason dan Steven (422024001). Kalau QC menemukan bug di bagian yang kamu tulis, mereka yang memperbaikinya; kamu cukup menjawab pertanyaan mereka.

## 6. Verifikasi sebelum melapor

```powershell
php artisan test
vendor/bin/pint --test
npm run build
git status
```

Untuk perubahan UI: cek manual di browser (390, 768, 1440 px) dan catat hasilnya. Tempel ringkasan output nyata, bukan perkiraan. Pastikan `git status` tidak memuat `.env` atau file di luar daftar tugasmu.

## 7. Format laporan ke manusia

1. Ringkasan (apa yang selesai).
2. File dibuat/diubah.
3. Hasil verifikasi nyata (perintah + ringkasan output; tanpa secret).
4. Acceptance criteria yang terpenuhi, beserta buktinya.
5. Asumsi, deviasi, dan yang belum dikerjakan.
6. Risiko dan langkah berikutnya.

## 8. Kalau macet atau perlu keputusan

Berhenti dan tanya manusia kalau: Part 1 belum ada saat kamu mau mulai Part 2, test yang tidak terkait mulai gagal, tugas menuntut perubahan skema/dependency/requirement, dokumen saling bertentangan (dokumen UAS menang, lalu `AGENTS.md`), atau kamu ragu apakah sebuah file boleh disentuh. Jangan mengarang requirement; catat asumsi di laporan.

## 9. Gotcha lingkungan

- Kalau PHP CLI mencetak peringatan startup tentang ekstensi yang gagal dimuat (mis. DLL diblokir antivirus atau kebijakan sistem), itu masalah mesin, bukan bug proyek; selama `php artisan` tetap jalan, abaikan. Kalau perintah gagal karena ekstensi hilang, cek `php -m` dan `php.ini`.
- MySQL (WAMP/Laragon/XAMPP) harus menyala dulu bila kamu menjalankan aplikasi. Jangan menjalankan `migrate:fresh` di database yang berisi data penting.
- Jangan bergantung pada ekstensi `intl` (tidak aktif di mesin pengembangan Benny): pakai `number_format`, bukan `Number::format`.
- `php artisan test` memakai SQLite in-memory dari `phpunit.xml`; jangan ubah file itu.
- Setelah `git pull` yang mengubah `package.json`: jalankan `npm install`. Untuk melihat CSS terbaru: `npm run build` (atau `npm run dev`).
- Tailwind 4: jangan menambah `tailwind.config.js`.

## 10. Commit dan push (setelah tugas selesai dan semua verifikasi lulus)

Kirim prompt di bawah ini ke AI-mu. Isinya izin eksplisit untuk `git add`, `git commit`, dan `git push` (hanya untuk branch tugasmu), cek identitas Git, daftar file yang boleh masuk, dan larangan. AI tidak membuat Pull Request: kamu yang membukanya di GitHub.
```text
Saya Steven Zega (NIM 422024020). Tugas "Landing Page Part 2" di repo RentalGo sudah selesai. Saya secara eksplisit mengizinkan kamu menjalankan git add, git commit, dan git push untuk branch phase/05-landing-extras, hanya dengan langkah di bawah. Kerjakan berurutan; kalau ada langkah yang gagal atau hasilnya tidak sesuai, berhenti dan laporkan ke saya, jangan lanjut.

1. Identitas Git: `git config user.email` harus steven.422024020@civitas.ukrida.ac.id (nama di histori: StevenZega). Kalau beda, berhenti dan minta saya mengaturnya (tanpa --global). Jangan mengubah config global.
2. Branch: `git branch --show-current` harus phase/05-landing-extras (bukan main).
3. Sinkron dengan main: jalankan `git fetch origin`. Kalau `git log --oneline HEAD..origin/main` menampilkan commit, jalankan `git merge origin/main`. Kalau ada konflik, berhenti dan beri tahu saya (jangan selesaikan sendiri).
4. Verifikasi: `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` harus lulus. Kalau test gagal, tampilkan outputnya dan berhenti. Kalau hanya Pint yang gagal, boleh jalankan `vendor/bin/pint` pada file yang saya ubah saja, lalu ulangi pengecekan.
5. Periksa perubahan dengan `git status` dan `git diff --stat`. Hanya file ini yang boleh di-commit: app/Http/Controllers/PortalController.php, resources/views/portal/home.blade.php, tests/Feature/Customer/CustomerPortalTest.php, dan hanya bila memang saya perbaiki pada pass responsif/aksesibilitas: file di resources/views/portal/, resources/views/layouts/public.blade.php, resources/js/app.js, resources/views/components/vehicle-card.blade.php, resources/views/components/plate.blade.php. Kalau ada file lain yang berubah, berhenti dan tanya saya. Jangan pernah meng-commit .env, vendor/, node_modules/, public/build/, atau perubahan apa pun di docs/tasks/.
6. Stage dengan nama file satu per satu (jangan `git add .` atau `git add -A`), lalu cek `git diff --cached --stat`.
7. Commit dengan Conventional Commits, kecil dan satu tujuan per commit. Usulan: `refactor(portal): share pricing config between home and detail`, `feat(portal): add rates and terms section to landing page`, `test(portal): cover config-driven rates section`, `fix(portal): improve landing page responsiveness and accessibility`. Jangan menambahkan Co-Authored-By, "Generated with ...", atau nama AI/alat apa pun di pesan commit.
8. Push: pastikan `git remote -v` menunjuk ke github.com/Jehian/rentalgo-oop, lalu `git push -u origin phase/05-landing-extras`. Jangan pakai --force dan jangan push ke main. Kalau ditolak, berhenti dan laporkan.
9. Laporkan: hasil `git log --oneline -n 5`, link pull/new yang dicetak git, dan draf deskripsi PR siap tempel (ringkasan, daftar file, cara verifikasi + hasil test, nama dan email Git saya; tanpa atribusi AI). Jangan membuat Pull Request sendiri; saya yang membukanya di GitHub.

Dilarang: git push --force, git reset --hard, git clean, git stash -u, git add . / git add -A, dan perintah apa pun yang membuang perubahan atau file yang belum di-commit.
```

Setelah push (di GitHub, bukan di terminal):
1. Buka link `pull/new/...` dari output push (atau `https://github.com/Jehian/rentalgo-oop/pull/new/phase/05-landing-extras`). Pilih base `main` dan compare `phase/05-landing-extras`, tempel draf deskripsi dari AI, lalu **Create pull request**.
2. Kirim link PR ke Benny. Benny yang me-merge (merge commit) dan menghapus branch-nya.
3. Setelah di-merge: `git switch main`, `git pull`, `git branch -d phase/05-landing-extras`.

### Fetch dan pull (ringkas)

- `git fetch origin`: cek kabar terbaru dari GitHub. Tidak mengubah file kerjamu, aman kapan saja.
- `git log --oneline HEAD..origin/main`: commit baru di `main` yang belum ada di branch-mu. `git diff --stat HEAD...origin/main`: file yang berubah.
- `git switch main` lalu `git pull`: tarik update ke `main` (sebelum membuat branch baru).
- Di branch kerjamu: `git fetch origin` lalu `git merge origin/main` untuk membawa update `main` ke branch. Kalau konflik dan tidak yakin: `git merge --abort`, lalu tanya Benny.
- Setelah pull: `composer.lock` berubah → `composer install`; `package-lock.json` berubah → `npm install`; `database/migrations/` atau `database/seeders/` berubah → `php artisan migrate:fresh --seed` (mengosongkan database lokal); `resources/` berubah → `npm run build`.
- Jangan pernah: `git push --force`, `git add .`, `git stash -u`, `git clean`. Peringatan `LF will be replaced by CRLF` di Windows normal, abaikan.
