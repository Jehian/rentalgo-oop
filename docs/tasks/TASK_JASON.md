# Tugas Jason — RentalGo: QC Sisi Admin/Staff dan Perbaikan Bug

> Diperbarui 2026-12-11 setelah pemilik proyek merevisi urutan kerja. Fakta di bawah sudah dicek terhadap kode dan dokumen pada `main` (`80ee924`). Kalau ada yang tidak cocok dengan repo, percayai repo lalu laporkan selisihnya. Kalau file ini bertentangan dengan `AGENTS.md` atau dokumen UAS di `docs/reference/`, ikuti keduanya dan beri tahu manusia.

**Ringkasan 30 detik:** Setelah Benny (landing page Part 1) dan Steven Zega (Part 2) selesai dan di-merge, kamu dan Steven (422024001) melakukan QC. Bagianmu: sisi **admin/staff**, REST API, test di MySQL, dan clone bersih. Bug yang terbukti kamu perbaiki sendiri **jika ada**; kalau tidak ada bug, laporkan "tidak ada temuan" beserta bukti hasil checklist.

## 0. Cara memakai file ini

Buka repo RentalGo di AI assistant kamu (yang bisa membaca file di repo dan menjalankan perintah terminal), lalu kirim prompt ini apa adanya:

```text
Kamu adalah AI assistant untuk Jason di repo RentalGo. Baca seluruh file docs/tasks/TASK_JASON.md, lalu kerjakan tugas di bagian 5 sesuai urutannya. Ikuti semua aturan di file itu dan di AGENTS.md. Jangan commit, push, atau membuat PR sebelum saya memintanya secara eksplisit. Mulai dari bagian 5.0 (langkah awal).
```

File ini ikut di repo (`docs/tasks/`): jalankan `git pull` dari `main` kalau belum ada, dan jangan mengubah atau meng-commit-nya. Kalau ada bug yang kamu perbaiki, pakai prompt commit dan push di bagian 10 setelah semua verifikasi lulus.

## 1. Konteks proyek

- **RentalGo** adalah aplikasi web rental kendaraan (mobil dan motor) untuk UAS Pemrograman Berorientasi Objek (SI2WPO084), Sistem Informasi. Bukan aplikasi enterprise.
- **Stack:** Laravel 13, PHP 8.3+ (lokal 8.4), MySQL 8.4 untuk demo, SQLite in-memory untuk test, Blade, Tailwind CSS 4, Vite 8, PHPUnit 12, SweetAlert2, Dompdf. Tidak memakai Docker.
- **Peran pengguna:** Admin dan Staff (guard `web`, masuk lewat `/login`, dashboard di `/dashboard`) serta Pelanggan (guard `customer`, masuk lewat `/customer/login`, portal publik).
- **Arsitektur:** route → middleware → controller → Form Request → service → domain/model → database. OOP inti: interface `Rentable`, abstract class `Vehicle`, `Car` dan `Motorcycle` (override `calculateRentalCost()`), `VehicleFactory`, `RentalService`, `PaymentService`.
- **Status 2026-12-11:** semua fase implementasi (1–4) dan bonus (REST API, invoice PDF, notifikasi booking, skema bayar lunas atau DP) sudah merged di `main` lewat PR #1–#6. `php artisan test` = 122 test lulus (612 assertions), `vendor/bin/pint --test` lulus. Ada 54 route dan 5 tabel bisnis (`users`, `customers`, `vehicles`, `rentals`, `payments`).
- **Pembaruan 2026-12-12:** landing page Part 1 (PR #7) dan Part 2 (PR #8) sudah merged ke `main` (`9e34398`). Baseline sekarang: `php artisan test` = 128 test lulus (655 assertions), 55 route, dan semua branch `phase/05-*` sudah dihapus dari GitHub (angka 122 test dan 54 route di atas adalah catatan 2026-12-11).
- **Yang dikerjakan sekarang:** landing page di `/` (katalog pindah ke `/catalog`) oleh Benny (Part 1) lalu Steven Zega (Part 2). Setelah itu Jason dan Steven (422024001) melakukan QC dan memperbaiki bug jika ada.
- **Kenapa QC penting:** UAS memberi pengurangan −20 bila sistem tidak bisa dijalankan saat demo; fungsionalitas bernilai 20% dan UI/UX 10% (konsistensi tampilan dan kemudahan penggunaan).
- **Akun demo** dari seeder: lihat `README.md`, bagian "Akun Demo".

## 2. Aturan inti (WAJIB)

1. Baca `AGENTS.md` dulu, lalu `docs/AI_HANDOFF.md` (§5–§7) dan `docs/PROJECT_STATUS.md`.
2. **Jangan `git commit`, `git push`, atau membuat PR sampai manusia memintanya secara eksplisit.** Saat diminta: pakai identitas Git manusia itu (bagian 3), Conventional Commits, dan **jangan** menambahkan `Co-Authored-By`, "Generated with ...", atau atribusi AI/alat apa pun di commit, PR, maupun file. Kontributor hanya manusia.
3. Jangan bekerja di `main`. Buat branch dari `main` terbaru. Jangan force-push. Jangan menghapus atau menimpa pekerjaan orang lain.
4. Jangan menambah dependency (`composer require`, `npm install <paket>`). Jangan memakai Docker.
5. Jangan mengubah migration atau skema database (butuh persetujuan Benny), `docs/reference/**`, atau requirement inti UAS. Model dan seeder hanya diubah bila itu penyebab bug yang sudah terbukti.
6. Perbaiki hanya bug yang terbukti dan tercatat di laporan QC (bagian 5.3). File penyebab bug boleh diubah secara minimal; jangan merapikan, merefaktor, atau "sekalian memperbaiki" hal lain. Bug di bagian orang lain: catat dan kabari manusia.
7. Jangan over-engineer: perubahan sekecil mungkin, tanpa abstraksi, pattern, atau library baru; ikuti gaya kode yang sudah ada. Ini permintaan eksplisit pemilik proyek.
8. Teks UI berbahasa Indonesia; identifier kode berbahasa Inggris.
9. Jujur: jangan mengklaim selesai atau lulus tanpa menjalankannya dan menunjukkan buktinya. Jangan menulis "Lulus" untuk langkah yang tidak benar-benar dijalankan. Kalau sesuatu tidak bisa diverifikasi, tulis apa adanya.
10. Jangan commit `.env`, password, token, `vendor/`, `node_modules/`, `public/build`, atau file besar/biner yang tidak diminta. Jangan menampilkan isi `.env` atau password di output.
11. Ambigu, atau butuh keputusan di luar tugasmu: berhenti dan tanya manusia. Jangan mengarang requirement.
12. **Di luar scope:** dokumen UAS (diagram/UML, laporan akhir, presentasi atau video, SQL dump) dan dokumen status proyek. Jangan dikerjakan kecuali manusia memintanya.
13. Lingkungan Windows + PowerShell: kutip path yang berspasi, pakai `Copy-Item` (bukan `cp`).

## 3. Identitas Git dan alur kerja

- **Identitas Jason:** `user.email` **harus** `jason.422024004@civitas.ukrida.ac.id` (nama di histori: `Jason`). Cek dengan `git config user.name` dan `git config user.email` sebelum commit pertama. Kalau tidak cocok, berhenti dan minta manusia mengaturnya (`git config user.email "jason.422024004@civitas.ukrida.ac.id"` tanpa `--global` bila perlu).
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

- **Commit** (hanya saat diminta): Conventional Commits, kecil dan satu tujuan, contoh `fix(rental): prevent negative late fee`, `test(payment): cover overpayment guard`.
- **PR** (hanya saat diminta): target `main`; isi ID bug, langkah reproduksi, penyebab, perbaikan, bukti test, dan catatan kontribusi (nama + email). Merge memakai **merge commit** (bukan squash); Benny yang me-merge. Hapus branch setelah merge.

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

## 5. Tugas Jason: QC sisi admin/staff

### 5.0 Langkah awal
1. Baca dokumen di aturan 1, lalu `README.md` ("Akun Demo" dan "Instalasi") dan `PRD.md` §6.1–§6.9 sebagai acuan "hasil seharusnya".
2. Cek identitas Git (bagian 3). `git status` harus bersih (biarkan folder tak terlacak `docs/assets/diagrams/` kalau ada).
3. **Mulai hanya setelah Benny memberi tahu bahwa PR Part 2 sudah di-merge.** Lalu `git fetch; git switch main; git pull`.
4. Siapkan lingkungan (detail ada di `README.md` "Instalasi"; kalau ada langkah README yang salah atau usang, catat sebagai temuan, jangan menulis ulang README): `composer install`, `npm install`, `Copy-Item .env.example .env` (bila belum ada), `php artisan key:generate`, buat database MySQL milikmu sendiri dan isi `DB_*` di `.env` (password diketik manusia; jangan ditulis ke file atau perintah), `php artisan migrate:fresh --seed` (menghapus isi database itu), `php artisan storage:link`, `npm run build`, lalu `php artisan serve` → `http://127.0.0.1:8000`.
5. Baseline: `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` harus lulus (rencananya 128 test; angka boleh sedikit berbeda, yang penting tidak ada yang gagal). Kalau baseline gagal: berhenti dan lapor Benny.
6. Siapkan dua jendela browser: biasa untuk admin/staff, incognito untuk pelanggan (untuk uji lintas sisi).

### 5.1 Checklist QC sisi admin/staff
Jalankan tiap baris dan catat hasilnya (Lulus / Gagal / Tidak dijalankan + alasan). Kalau AI-mu tidak bisa mengendalikan browser, serahkan langkah UI ke manusia dan isi hasil dari laporan manusia. Pesan error yang tertulis di bawah diambil dari kode (Form Request dan service); kalau pesan di aplikasi beda, catat sebagai temuan P2.

| # | Area | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| J1 | Login staf | `/login`: password salah; lalu benar (akun admin, lalu staff); logout; buka `/login` saat sudah login; **terakhir**, salah 5× berturut-turut dan coba lagi | Salah: pesan error Indonesia di form. Benar: `/dashboard`. Logout: kembali ke login. `/login` saat sudah login: diarahkan ke dashboard (bukan error). Setelah 5× salah: "Terlalu banyak percobaan login. Silakan coba lagi dalam N detik." (lockout ±1 menit untuk email dan IP itu) |
| J2 | Dashboard dan layout | Buka `/dashboard`; bandingkan angka dengan `/customers`, `/vehicles`, `/rentals`; ciutkan dan perluas sidebar (layar ≥1024 px) | Kartu ringkasan, grafik, dan rental terbaru tampil; angka cocok dengan data; kepala sidebar tanpa logo; sidebar yang diciutkan menjadi rel ikon (hanya ikon menu, tooltip saat kursor di atas ikon, konten bergeser) dan bisa diperluas lagi tanpa merusak layout; status ciut bertahan setelah reload dan pindah halaman; tidak ada teks Inggris atau placeholder tersisa |
| J3 | Pelanggan | `/customers`: tambah dengan field kosong; tambah dengan email, NIK, atau nomor SIM yang sudah ada; tambah valid; edit; detail; cari, urutkan, pagination | Kosong: error per field (Indonesia). Duplikat email/NIK/SIM ditolak. Valid: tersimpan dan muncul di daftar. Detail memuat riwayat rental. Cari, urut, dan pagination bekerja |
| J4 | Kendaraan | `/vehicles`: tambah mobil (kursi dan transmisi wajib) dengan foto JPG/PNG/WebP ≤ 2 MB; tambah motor (kapasitas mesin wajib) tanpa foto; plat duplikat; tarif 0; foto > 2 MB; edit dan ganti foto; filter tipe dan status | Valid: **benar-benar tersimpan dan muncul di daftar (bukan kembali ke form kosong)**. Plat duplikat dan tarif ≤ 0 ditolak. Foto > 2 MB: alert "Foto terlalu besar" dan file tidak terkirim. Foto tampil di daftar dan di portal (jika tidak: cek `php artisan storage:link`). Filter bekerja |
| J5 | Rental baru | `/rentals/create`: mobil beberapa hari; motor ≥ 7 hari; tanggal selesai < mulai; kendaraan yang sedang disewa; periode yang bentrok | Mobil: total = tarif harian × durasi inklusif (tanggal mulai dan selesai sama-sama dihitung) + asuransi 10%. Motor ≥ 7 hari: diskon 10%. Selesai < mulai: "Tanggal selesai tidak boleh lebih awal dari tanggal mulai." Kendaraan tidak tersedia atau bentrok: ditolak dengan pesan. Berhasil: kode rental terbentuk dan kendaraan berstatus Disewa |
| J6 | Edit rental | Edit rental aktif (ubah tanggal); coba edit rental yang sudah Selesai atau Dibatalkan; ubah sampai total lebih kecil dari pembayaran yang sudah lunas | Total dihitung ulang. Rental non-aktif: "Hanya rental aktif yang dapat diubah." Total baru < pembayaran lunas: "Total biaya baru tidak boleh lebih kecil dari pembayaran yang sudah lunas." |
| J7 | Pembayaran | `/payments`: catat Menunggu dan Lunas; nominal 0; nominal melebihi sisa tagihan; rental yang sudah lunas; rental yang dibatalkan; tandai lunas; tandai gagal; edit dan hapus saat Menunggu; edit atau hapus yang sudah diproses | Nominal 0: "Nominal pembayaran harus lebih dari 0." Melebihi: "Nominal pembayaran melebihi sisa tagihan (Rp ...)." Sudah lunas: "Tagihan rental sudah lunas." Rental dibatalkan: "Pembayaran tidak dapat dicatat untuk rental yang dibatalkan." Yang sudah diproses: "Pembayaran yang sudah diproses tidak dapat diubah atau dihapus." Status berubah sesuai tombol |
| J8 | Pengembalian | Detail rental → tombol pengembalian (modal "Proses Pengembalian Kendaraan", isian "Waktu Pengembalian"): sekali pada tanggal selesai atau sebelumnya (jam berapa pun), sekali beberapa hari setelah tanggal selesai | Tepat waktu: tanpa denda. Terlambat N hari: denda = tarif harian × 50% × N (N = selisih hari kalender, jam diabaikan), ikut dihitung dalam total tagihan dan tampil di invoice. Rental berstatus Selesai; kendaraan Tersedia lagi |
| J9 | Pembatalan | Batalkan rental aktif yang punya pembayaran Menunggu dan satu yang sudah Lunas | Rental Dibatalkan; kendaraan Tersedia; pembayaran Menunggu ikut Dibatalkan; pembayaran Lunas tetap tercatat (riwayat tidak dihapus) |
| J10 | Invoice PDF | `/rentals/{id}/invoice` untuk rental Aktif, Selesai (dengan denda), Dibatalkan, dan rental yang pelanggan atau kendaraannya sudah dihapus (soft delete, lihat J11) | PDF terunduh sebagai `invoice-<kode rental>.pdf`; memuat kode rental, pelanggan, kendaraan, periode, total, denda, total tagihan, sudah dibayar, sisa, dan riwayat pembayaran; angka cocok dengan halaman detail; tidak ada error 500 |
| J11 | Hak akses hapus | Sebagai staff: hapus pelanggan dan kendaraan (lewat tombol bila ada, atau kirim request DELETE langsung). Sebagai admin: hapus yang tanpa rental aktif; hapus yang punya rental aktif. Setelah satu pelanggan atau kendaraan yang punya riwayat rental terhapus, buka `/rentals`, detail dan invoice rental terkait, `/payments`, `/dashboard`, dan (jendela pelanggan) `/my-rentals` | Staff: halaman 403 Indonesia. Admin tanpa rental aktif: "Pelanggan berhasil dihapus. Riwayat transaksi tetap tersimpan." (atau "Kendaraan berhasil dihapus. ..."), data hilang dari daftar. Admin dengan rental aktif: "Pelanggan tidak dapat dihapus karena masih memiliki rental aktif." (atau "Kendaraan tidak dapat ..."), data tetap. Halaman riwayat tetap terbuka tanpa error 500; data yang dihapus tampil dengan nama aslinya atau teks pengganti ("Kendaraan dihapus", "Pelanggan dihapus") |
| J12 | Proteksi rute | Sebagai tamu: buka `/dashboard`, `/customers`, `/vehicles`, `/rentals`, `/payments`, `/notifications/bookings`. Sebagai pelanggan (login di portal): buka rute yang sama | Tamu: diarahkan ke `/login`. Pelanggan: diarahkan ke login staf atau ditolak; tidak ada data staf yang tampil dan tidak ada error 500 |
| J13 | Notifikasi booking | (Jendela incognito) pelanggan membuat booking; di jendela admin tunggu | Lonceng bertambah dalam ±5 detik (polling 5 detik); toast muncul lalu hilang sendiri; dropdown lonceng memuat booking itu beserta riwayat sebelumnya; booking yang sama tidak diumumkan berulang |
| J14 | Konfirmasi pembayaran lintas sisi | Admin menandai pembayaran booking pelanggan Lunas (satu booking bayar lunas, satu booking DP) | Status di `/my-rentals/{id}` (jendela pelanggan) ikut berubah. DP: pembayaran DP Lunas, "Pelunasan di tempat" masih Menunggu sampai ditandai; jumlah keduanya = total sewa |
| J15 | REST API | Pakai `curl` atau Postman dengan header `Accept: application/json`: `GET /api/vehicles` dan `/api/vehicles/{id}` tanpa login; `GET /api/rentals` dan `/api/rentals/{id}` tanpa kredensial, dengan HTTP Basic akun admin/staff, dengan password salah, dan dengan akun pelanggan; ID yang tidak ada dan kendaraan yang sudah dihapus | Kendaraan: JSON publik. Rental tanpa kredensial, password salah, atau akun pelanggan: 401; akun admin/staff: 200 JSON. ID tidak ada atau kendaraan yang sudah dihapus: 404 JSON, bukan halaman HTML atau 500. Tidak ada data sensitif (mis. hash password) di respons. Rate limit 60 request per menit (cukup cek header `X-RateLimit-Limit`) |
| J16 | Alert dan pesan | Kirim form dengan input salah di beberapa halaman; sukses menyimpan data; aksi yang membuka modal konfirmasi (hapus pelanggan/kendaraan/pembayaran, batalkan atau selesaikan rental) | Error validasi tampil dekat field dan/atau sebagai alert (SweetAlert2); notifikasi sukses hilang sendiri; tidak ada alert muncul berulang; tombol Batal pada modal menutupnya tanpa menjalankan aksi; modal tampil di tengah layar (juga di 390 px) dan klik di luar panel menutupnya |
| J17 | Log | Setelah semua langkah di atas, buka console browser dan `storage/logs/laravel.log` | Tidak ada error baru yang tidak terjelaskan |

### 5.2 MySQL dan clone bersih (kritis untuk demo)

#### a. Seluruh test di MySQL
Test biasanya berjalan di SQLite in-memory (`phpunit.xml`). Variabel environment dari shell **mengalahkan** nilai di `phpunit.xml` (dicek 2026-12-11), jadi cukup arahkan ke database test MySQL.

**BAHAYA:** `RefreshDatabase` menghapus semua tabel di database yang dipakai. **Jangan pernah** mengisi `DB_DATABASE` dengan database demo (`rentalgo`) saat menjalankan test. Pakai `rentalgo_test`.

```powershell
mysql -u root -p -e "CREATE DATABASE rentalgo_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
$env:DB_CONNECTION = "mysql"
$env:DB_DATABASE = "rentalgo_test"
$env:DB_DATABASE    # harus tercetak rentalgo_test, BUKAN rentalgo
php artisan test
Remove-Item Env:DB_CONNECTION, Env:DB_DATABASE
```

Host, user, dan password MySQL diambil dari `.env`-mu (yang sudah dipakai untuk database demo). Kalau untuk test berbeda, set `$env:DB_HOST`, `$env:DB_USERNAME`, `$env:DB_PASSWORD` di sesi PowerShell yang sama, hapus lagi sesudahnya dengan `Remove-Item Env:...`, dan jangan menulisnya ke file.

- Catat: jumlah test, assertions, durasi, versi MySQL (`mysql --version`).
- Test yang gagal di MySQL tetapi lulus di SQLite adalah temuan P1 (perbedaan perilaku database). Catat nama test, pesan error, dan dugaan penyebab; perbaiki lewat alur 5.3 bila penyebabnya jelas (hindari SQL khusus vendor).
- Hapus `rentalgo_test` setelah selesai (database milikmu sendiri; periksa ulang namanya sebelum `DROP DATABASE`).

#### b. Clone bersih (mensimulasikan mesin demo)
Tujuannya memastikan aplikasi bisa dipasang dari nol dan berjalan.
1. `git clone https://github.com/Jehian/rentalgo-oop.git "$env:TEMP\rentalgo-clean"` (di luar folder proyek).
2. Ikuti `README.md` "Instalasi" **persis seperti tertulis**, dengan database baru `rentalgo_clean` (ubah `DB_DATABASE=rentalgo_clean` di `.env` clone, bukan lewat `$env:`; password diketik manusia). Kalau server proyek utama masih jalan di port 8000, pakai `php artisan serve --port=8001`.
3. Setiap langkah README yang gagal atau usang: catat sebagai temuan (langkah dan pesan error). Jangan menulis ulang README; Benny yang memutuskan.
4. Setelah aplikasi hidup, smoke test 5 menit: buka `/` dan `/catalog`, login admin dan pelanggan, buka `/dashboard`, buat satu booking sebagai pelanggan.
5. Selesai: hentikan server yang kamu jalankan (Ctrl+C), lalu hapus database `rentalgo_clean` dan folder clone yang kamu buat sendiri (periksa nama dan path sebelum menghapus).

### 5.3 Alur perbaikan bug (jalankan hanya kalau ada temuan)

**Tingkat keparahan**
- **P0:** aplikasi tidak bisa dijalankan atau error 500 di alur utama, akses yang seharusnya ditolak ternyata terbuka, atau data rusak/hilang. Perbaiki lebih dulu.
- **P1:** alur utama salah (booking, pembayaran, pengembalian, pembatalan, login, hak akses) atau angka/total salah.
- **P2:** validasi atau pesan error salah, tampilan rusak di salah satu ukuran layar, teks tidak Indonesia.
- **P3:** kosmetik. Perbaiki hanya kalau cukup beberapa baris; selain itu catat saja.

**Langkah**
1. **Pastikan itu bug.** Reproduksi dua kali dan cek `storage/logs/laravel.log`. Kalau perilaku sesuai aturan bisnis di `PRD.md`, `docs/UAS_REQUIREMENTS.md`, atau test yang ada, itu bukan bug. Ragu: tanya Benny.
2. **Catat temuan** dengan format di bawah, beri ID (`QC-J-01`, `QC-J-02`, ... untuk Jason; `QC-S-01`, ... untuk Steven).
3. **Umumkan dulu.** Minta manusia memberi tahu grup bahwa "QC-J-03 saya yang memperbaiki", supaya dua orang tidak memperbaiki bug yang sama.
4. **Branch:** `git fetch; git switch main; git pull; git switch -c fix/<area>-<singkat>` (mis. `fix/rental-late-fee`). Satu bug (atau beberapa bug kecil di file yang sama) per branch.
5. **Perbaiki akar masalah** di kode bersama (cari semua pemanggilnya dengan grep), dengan perubahan sekecil mungkin: tanpa refactor, abstraksi, dependency baru, atau migration. Kalau perbaikan butuh perubahan skema: berhenti dan tanya Benny.
6. **Tambah test** yang gagal sebelum perbaikan dan lulus sesudahnya (Feature test dengan `RefreshDatabase` dan factory). Jangan melemahkan atau menghapus test yang ada. Kalau bug murni tampilan dan sulit dites otomatis, tulis langkah verifikasi manualnya di laporan.
7. **Verifikasi:** `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` bila view/CSS/JS berubah. Ulangi baris checklist yang gagal dan baris terkait.
8. **Commit dan PR** hanya saat manusia memintanya: Conventional Commits (`fix(rental): ...`, `test(rental): ...`), PR ke `main` berisi ID bug, langkah reproduksi, penyebab, perbaikan, dan bukti test. Benny me-merge.
9. **Kalau tidak ada bug:** tidak perlu branch atau PR. Laporkan "tidak ada temuan" bersama tabel hasil checklist sebagai bukti.

**Format temuan**

```text
ID: QC-J-01
Area: Rental / Pengembalian
Tingkat: P1
Langkah: 1) ... 2) ... 3) ...
Hasil seharusnya: ...
Hasil sebenarnya: ...
Bukti: URL, pesan error, potongan log (tanpa secret)
Dugaan penyebab: file:baris
Status: Belum diperbaiki | Diperbaiki di branch fix/... | Ditunda (alasan, disetujui Benny)
```

### 5.4 Gerbang akhir QC
- [ ] Setiap baris checklist (J1–J17), test MySQL, dan clone bersih punya hasil nyata: Lulus, Gagal, atau Tidak dijalankan (dengan alasan).
- [ ] Setiap bug P0–P2 sudah diperbaiki dan di-merge, atau ditunda dengan persetujuan Benny (tercatat di laporan).
- [ ] Setelah semua PR perbaikan di-merge: `git switch main; git pull`, lalu `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` lulus; ulangi baris checklist yang tersentuh perbaikan.
- [ ] Laporan QC dikirim ke Benny (format di bagian 7).

## 6. Verifikasi sebelum melapor

```powershell
php artisan test
vendor/bin/pint --test
npm run build
git status
```

Tempel ringkasan output nyata (jumlah test, hasil, versi MySQL), bukan perkiraan. Pastikan `git status` tidak memuat `.env`, dump sementara, atau file di luar perbaikan bug.

## 7. Format laporan ke manusia

1. Ringkasan: jumlah baris checklist yang dijalankan, lulus, gagal, dan tidak dijalankan.
2. Tabel hasil per baris checklist (ID, hasil, catatan singkat), plus hasil test MySQL dan clone bersih.
3. Daftar temuan (format di 5.3) beserta statusnya.
4. Perbaikan: branch, file yang diubah, test yang ditambahkan, hasil verifikasi.
5. Yang tidak sempat atau tidak bisa diuji, dan alasannya.
6. Risiko dan saran langkah berikutnya.

## 8. Kalau macet atau perlu keputusan

Berhenti dan tanya manusia kalau: baseline test gagal sebelum kamu mengubah apa pun, test gagal hanya di MySQL dan penyebabnya tidak jelas, perbaikan menuntut perubahan skema/dependency/requirement, dokumen saling bertentangan (dokumen UAS menang, lalu `AGENTS.md`), dua bug menyentuh file yang sama dengan PR lain yang belum di-merge, atau kamu ragu apakah perilaku tertentu memang bug. Jangan mengarang requirement; catat asumsi di laporan.

## 9. Gotcha lingkungan

- Kalau PHP CLI mencetak peringatan startup tentang ekstensi yang gagal dimuat (mis. DLL diblokir antivirus atau kebijakan sistem), itu masalah mesin, bukan bug proyek; selama `php artisan` tetap jalan, abaikan. Kalau perintah gagal karena ekstensi hilang, cek `php -m` dan `php.ini`.
- MySQL (WAMP/Laragon/XAMPP) harus menyala dulu. Jangan menjalankan `migrate:fresh` atau test di database yang berisi data penting.
- Jangan bergantung pada ekstensi `intl` (tidak aktif di mesin pengembangan Benny): pakai `number_format`, bukan `Number::format`.
- `phpunit.xml` jangan diubah; arahkan test ke MySQL lewat `$env:` seperti 5.2a.
- `php artisan serve` **tidak** meneruskan variabel `$env:` (selain beberapa seperti `APP_ENV`) bila `.env` ada (lihat `ServeCommand::startProcess`). Untuk menjalankan aplikasi ke database lain, ubah baris `DB_DATABASE` di `.env` (pakai editor atau tool edit file, bukan `Set-Content` atau `>`), jangan `$env:`.
- Setelah `git pull` yang mengubah `package.json`: jalankan `npm install`. Untuk melihat CSS terbaru: `npm run build` (atau `npm run dev`).
- Login dibatasi 5 percobaan per email dan IP; uji lockout paling akhir supaya tidak menghambat langkah lain.

## 10. Commit dan push (hanya kalau ada bug yang kamu perbaiki)

Kalau QC tidak menemukan bug, tidak ada yang di-commit atau di-push; cukup kirim laporan "tidak ada temuan" ke Benny. Kalau ada perbaikan, kirim prompt di bawah ini ke AI-mu setelah semua verifikasi lulus. Isinya izin eksplisit untuk `git add`, `git commit`, dan `git push` (hanya untuk branch `fix/...`-mu), cek identitas Git, file yang boleh masuk, dan larangan. AI tidak membuat Pull Request: kamu yang membukanya di GitHub.
```text
Saya Jason (NIM 422024004). QC sisi admin/staff RentalGo sudah selesai dan saya sudah memperbaiki bug yang tercatat di laporan QC. Saya secara eksplisit mengizinkan kamu menjalankan git add, git commit, dan git push untuk branch kerja saya (nama diawali fix/), hanya dengan langkah di bawah. Kerjakan berurutan; kalau ada langkah yang gagal atau hasilnya tidak sesuai, berhenti dan laporkan ke saya, jangan lanjut.

0. Kalau `git status` tidak menunjukkan perubahan pada file kode (abaikan folder docs/tasks/), artinya tidak ada bug yang diperbaiki: berhenti, jangan commit atau push apa pun, cukup tampilkan ringkasan hasil QC.
1. Identitas Git: `git config user.email` harus jason.422024004@civitas.ukrida.ac.id (nama di histori: Jason). Kalau beda, berhenti dan minta saya mengaturnya (tanpa --global). Jangan mengubah config global.
2. Branch: `git branch --show-current` harus diawali fix/ (bukan main). Sebutkan nama branch-nya ke saya.
3. Sinkron dengan main: jalankan `git fetch origin`. Kalau `git log --oneline HEAD..origin/main` menampilkan commit, jalankan `git merge origin/main`. Kalau ada konflik, berhenti dan beri tahu saya (jangan selesaikan sendiri).
4. Verifikasi: `php artisan test` dan `vendor/bin/pint --test` harus lulus (plus `npm run build` kalau ada perubahan di resources/). Pastikan setiap bug punya test regresi. Kalau test gagal, tampilkan outputnya dan berhenti. Kalau hanya Pint yang gagal, boleh jalankan `vendor/bin/pint` pada file yang saya ubah saja, lalu ulangi pengecekan.
5. Periksa perubahan dengan `git status` dan `git diff --stat`. Hanya file yang diubah untuk memperbaiki bug yang tercatat di laporan QC (ID QC-J-xx), beserta test regresinya di tests/, yang boleh di-commit. Kalau ada perubahan di database/migrations/, composer.json, composer.lock, package.json, package-lock.json, atau file di luar bug itu, berhenti dan tanya saya. Jangan pernah meng-commit .env, vendor/, node_modules/, public/build/, atau perubahan apa pun di docs/tasks/.
6. Stage dengan nama file satu per satu (jangan `git add .` atau `git add -A`), lalu cek `git diff --cached --stat`.
7. Commit dengan Conventional Commits, satu bug per commit, mis. `fix(<area>): <ringkas>` dan `test(<area>): <ringkas>`. Jangan menambahkan Co-Authored-By, "Generated with ...", atau nama AI/alat apa pun di pesan commit.
8. Push: pastikan `git remote -v` menunjuk ke github.com/Jehian/rentalgo-oop, lalu `git push -u origin <nama branch dari langkah 2>`. Jangan pakai --force dan jangan push ke main. Kalau ditolak, berhenti dan laporkan.
9. Laporkan: hasil `git log --oneline -n 5`, link pull/new yang dicetak git, dan draf deskripsi PR siap tempel (ID bug, langkah reproduksi, penyebab, perbaikan, bukti test, nama dan email Git saya; tanpa atribusi AI). Jangan membuat Pull Request sendiri; saya yang membukanya di GitHub.

Dilarang: git push --force, git reset --hard, git clean, git stash -u, git add . / git add -A, dan perintah apa pun yang membuang perubahan atau file yang belum di-commit.
```

Setelah push (di GitHub, bukan di terminal):
1. Buka link `pull/new/...` dari output push. Pilih base `main` dan compare branch `fix/...`-mu, tempel draf deskripsi dari AI, lalu **Create pull request**.
2. Kirim link PR ke Benny. Benny yang me-merge (merge commit, P0 lebih dulu) dan menghapus branch-nya.
3. Setelah di-merge: `git switch main`, `git pull`, lalu hapus branch lokal dengan `git branch -d <nama branch>`.

### Fetch dan pull (ringkas)

- `git fetch origin`: cek kabar terbaru dari GitHub. Tidak mengubah file kerjamu, aman kapan saja.
- `git log --oneline HEAD..origin/main`: commit baru di `main` yang belum ada di branch-mu. `git diff --stat HEAD...origin/main`: file yang berubah.
- `git switch main` lalu `git pull`: tarik update ke `main` (sebelum membuat branch baru).
- Di branch kerjamu: `git fetch origin` lalu `git merge origin/main` untuk membawa update `main` ke branch. Kalau konflik dan tidak yakin: `git merge --abort`, lalu tanya Benny.
- Setelah pull: `composer.lock` berubah → `composer install`; `package-lock.json` berubah → `npm install`; `database/migrations/` atau `database/seeders/` berubah → `php artisan migrate:fresh --seed` (mengosongkan database lokal); `resources/` berubah → `npm run build`.
- Jangan pernah: `git push --force`, `git add .`, `git stash -u`, `git clean`. Peringatan `LF will be replaced by CRLF` di Windows normal, abaikan.
