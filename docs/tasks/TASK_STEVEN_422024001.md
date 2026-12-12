# Tugas Steven (422024001) — RentalGo: QC Sisi Pelanggan dan Perbaikan Bug

> Diperbarui 2026-12-11 setelah pemilik proyek merevisi urutan kerja. Fakta di bawah sudah dicek terhadap kode dan dokumen pada `main` (`80ee924`). Kalau ada yang tidak cocok dengan repo, percayai repo lalu laporkan selisihnya. Kalau file ini bertentangan dengan `AGENTS.md` atau dokumen UAS di `docs/reference/`, ikuti keduanya dan beri tahu manusia.

**Ringkasan 30 detik:** Setelah Benny (landing page Part 1) dan Steven Zega (Part 2) selesai dan di-merge, kamu dan Jason melakukan QC. Bagianmu: sisi **pelanggan** (landing, katalog, booking, pesanan, profil), tampilan responsif, dan konsistensi UI. Bug yang terbukti kamu perbaiki sendiri **jika ada**; kalau tidak ada bug, laporkan "tidak ada temuan" beserta bukti hasil checklist.

## 0. Cara memakai file ini

Buka repo RentalGo di AI assistant kamu (yang bisa membaca file di repo dan menjalankan perintah terminal), lalu kirim prompt ini apa adanya:

```text
Kamu adalah AI assistant untuk Steven (NIM 422024001) di repo RentalGo. Baca seluruh file docs/tasks/TASK_STEVEN_422024001.md, lalu kerjakan tugas di bagian 5 sesuai urutannya. Ikuti semua aturan di file itu dan di AGENTS.md. Jangan commit, push, atau membuat PR sebelum saya memintanya secara eksplisit. Mulai dari bagian 5.0 (langkah awal).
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
6. Perbaiki hanya bug yang terbukti dan tercatat di laporan QC (bagian 5.2). File penyebab bug boleh diubah secara minimal; jangan merapikan, merefaktor, atau "sekalian memperbaiki" hal lain. Bug di bagian orang lain: catat dan kabari manusia.
7. Jangan over-engineer: perubahan sekecil mungkin, tanpa abstraksi, pattern, atau library baru; ikuti gaya kode yang sudah ada. Ini permintaan eksplisit pemilik proyek.
8. Teks UI berbahasa Indonesia; identifier kode berbahasa Inggris.
9. Jujur: jangan mengklaim selesai atau lulus tanpa menjalankannya dan menunjukkan buktinya. Jangan menulis "Lulus" untuk langkah yang tidak benar-benar dijalankan. Kalau sesuatu tidak bisa diverifikasi, tulis apa adanya.
10. Jangan commit `.env`, password, token, `vendor/`, `node_modules/`, `public/build`, atau file besar/biner yang tidak diminta. Jangan menampilkan isi `.env` atau password di output.
11. Ambigu, atau butuh keputusan di luar tugasmu: berhenti dan tanya manusia. Jangan mengarang requirement.
12. **Di luar scope:** dokumen UAS (diagram/UML, laporan akhir, presentasi atau video, SQL dump) dan dokumen status proyek. Jangan dikerjakan kecuali manusia memintanya.
13. Lingkungan Windows + PowerShell: kutip path yang berspasi, pakai `Copy-Item` (bukan `cp`).

## 3. Identitas Git dan alur kerja

- **Identitas Steven (422024001):** `user.email` **harus** `steven.422024001@civitas.ukrida.ac.id` (nama di histori: `Steven 422024001`). Cek dengan `git config user.name` dan `git config user.email` sebelum commit pertama. Kalau tidak cocok, berhenti dan minta manusia mengaturnya (`git config user.email "steven.422024001@civitas.ukrida.ac.id"` tanpa `--global` bila perlu).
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

- **Commit** (hanya saat diminta): Conventional Commits, kecil dan satu tujuan, contoh `fix(portal): keep catalog filters after login`, `test(portal): cover booking validation`.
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

## 5. Tugas Steven (422024001): QC sisi pelanggan

### 5.0 Langkah awal
1. Baca dokumen di aturan 1, lalu `README.md` ("Akun Demo" dan "Instalasi") dan `PRD.md` §6.10 (portal pelanggan) sebagai acuan "hasil seharusnya".
2. Cek identitas Git (bagian 3). `git status` harus bersih (biarkan folder tak terlacak `docs/assets/diagrams/` kalau ada).
3. **Mulai hanya setelah Benny memberi tahu bahwa PR Part 2 sudah di-merge.** Lalu `git fetch; git switch main; git pull`.
4. Siapkan lingkungan (detail ada di `README.md` "Instalasi"; kalau ada langkah README yang salah atau usang, catat sebagai temuan, jangan menulis ulang README): `composer install`, `npm install`, `Copy-Item .env.example .env` (bila belum ada), `php artisan key:generate`, buat database MySQL milikmu sendiri dan isi `DB_*` di `.env` (password diketik manusia; jangan ditulis ke file atau perintah), `php artisan migrate:fresh --seed` (menghapus isi database itu), `php artisan storage:link`, `npm run build`, lalu `php artisan serve` → `http://127.0.0.1:8000`.
5. Baseline: `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` harus lulus (rencananya 128 test; angka boleh sedikit berbeda, yang penting tidak ada yang gagal). Kalau baseline gagal: berhenti dan lapor Benny.
6. Siapkan dua jendela browser: biasa untuk pelanggan, incognito untuk admin (untuk melihat sisi admin saat dibutuhkan).
7. Foto kendaraan tidak ikut seeder, jadi kartu kendaraan menampilkan plat nomor sebagai placeholder. Untuk menguji tampilan dengan foto, unggah beberapa foto lewat `/vehicles` sebagai admin (foto sendiri atau berlisensi bebas).

### 5.1 Checklist QC sisi pelanggan
Jalankan tiap baris dan catat hasilnya (Lulus / Gagal / Tidak dijalankan + alasan). Kalau AI-mu tidak bisa mengendalikan browser, serahkan langkah UI ke manusia dan isi hasil dari laporan manusia. Pesan error yang tertulis di bawah diambil dari kode (Form Request dan service); kalau pesan di aplikasi beda, catat sebagai temuan P2.

| # | Area | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| S1 | Landing `/` (tamu) | Buka `/` di 1440 px dan tunggu ±30 detik; lalu cek tautan footer satu per satu | Satu `<h1>` dengan tagline "Pesan mudah, langsung jalan."; hero berupa slideshow 4 foto mobil dan motor yang berganti sendiri tiap ±6 detik dengan cross-fade halus (tanpa kedipan atau foto "hantu" saat halaman baru dibuka) dan teks tetap terbaca di semua foto; hanya satu tombol "Lihat Kendaraan" ke `/catalog` (tidak ada tombol Masuk di hero dan tidak ada daftar kendaraan); header: logo di kiri, "Beranda" dan "Katalog" di tengah, "Masuk" dan "Daftar" berupa teks biasa di kanan; bagian "Cara sewa" 3 langkah bernomor; bagian "Tarif dan ketentuan" memuat angka sesuai `config/rental.php` (asuransi mobil 10%, diskon motor 10% mulai 7 hari, DP 30%, denda 50% tarif harian per hari terlambat). Footer gelap dengan kolom Layanan, Akun, dan Bantuan: "Sewa Mobil" dan "Sewa Motor" membuka katalog yang sudah terfilter tipe, "Semua Kendaraan" membuka katalog, "Masuk" dan "Daftar" membuka halamannya, "Cara sewa" menggulir ke bagian Cara sewa, "Hubungi kami" membuka surel contoh (`halo@rentalgo.test` memang placeholder, bukan temuan). Tidak ada testimoni atau angka palsu. Slideshow tetap berganti walau sistem diatur "kurangi gerakan" (Windows: "Animation effects" mati), karena yang berubah hanya opacity |
| S2 | Landing sebagai pelanggan | Login sebagai pelanggan, lalu buka `/` | Header menampilkan "Pesanan Saya" dan ikon pengguna di kanan (tanpa tautan "Profil" atau tombol "Keluar" di bilah menu); klik ikon membuka dropdown berisi nama, surel, "Profil", dan "Keluar", dan dropdown tertutup saat klik di luar atau tekan Esc; tidak ada "Masuk" atau "Daftar" di header maupun footer (kolom Akun berisi "Pesanan Saya" dan "Profil"); navigasi "Beranda" aktif |
| S3 | Katalog `/catalog` | Cari (mis. "Avanza"); filter tipe; filter status; urut tarif naik dan turun; pagination; tombol Reset; klik kartu. Periksa semua tautan "kembali", "Sewa Kendaraan Lain", dan navigasi | Semua filter bekerja dan Reset kembali ke `/catalog`; kartu menampilkan status (Tersedia/Disewa/Perawatan); tanpa foto: placeholder rapi; tidak ada tautan internal yang masih mengarah ke `/` padahal maksudnya katalog |
| S4 | Detail kendaraan | `/catalog/{id}` untuk mobil dan motor; ubah tanggal; sebagai tamu tekan booking | Spesifikasi, status, aturan tarif, dan estimasi biaya yang mengikuti tanggal (mobil +10% asuransi; motor diskon 10% mulai 7 hari); tamu diminta login (arah ke `/customer/login`), tanpa error; kendaraan tidak tersedia tidak bisa dibooking dan pesannya jelas |
| S5 | Registrasi | `/customer/register`: kosong; email, NIK, atau SIM yang sudah ada; password < 8 karakter; konfirmasi password beda; data valid | Error per field berbahasa Indonesia: "Email sudah terdaftar.", "NIK sudah terdaftar.", "Nomor SIM sudah terdaftar.", "Password minimal 8 karakter.", "Konfirmasi password tidak cocok." Valid: akun terbentuk dan pengguna diarahkan ke landing `/` |
| S6 | Login dan logout pelanggan | `/customer/login`: salah; benar; akun staff/admin dicoba di sini dan akun pelanggan dicoba di `/login`; buka `/customer/login` saat sudah login; logout (lewat dropdown ikon pengguna) lalu buka `/my-rentals`; **terakhir**, salah 5× berturut-turut | Salah: "Email atau password tidak sesuai." Benar: landing `/` (atau halaman terproteksi yang tadi dituju, mis. `/my-rentals`). Guard terpisah: kredensial tidak bisa dipakai silang. Sudah login: diarahkan ke landing `/`, bukan error. Setelah logout `/my-rentals` mengarah ke login pelanggan. Setelah 5× salah: "Terlalu banyak percobaan login. Silakan coba lagi dalam N detik." |
| S7 | Booking bayar lunas | Pilih kendaraan Tersedia, tanggal valid, skema "Bayar Lunas", metode, catatan opsional | Diarahkan ke detail pesanan; tepat 1 pembayaran Menunggu sebesar total; total = tarif × durasi inklusif (+ aturan mobil/motor); kendaraan menjadi Disewa (di `/catalog` statusnya "Disewa" dan angka "N dari M kendaraan tersedia" berkurang satu) |
| S8 | Booking DP | Booking dengan skema DP | 2 pembayaran Menunggu: DP 30% (metode pilihan) dan "Pelunasan di tempat" (tunai) untuk sisanya; jumlah keduanya = total sewa; teks "DP 30%" konsisten dengan config |
| S9 | Validasi booking | Tanggal mulai lampau; selesai < mulai; tanpa skema atau metode; kendaraan yang sudah disewa; catatan > 500 karakter | "Tanggal mulai minimal hari ini."; "Tanggal selesai tidak boleh lebih awal dari tanggal mulai."; "Pilih skema pembayaran: bayar lunas atau DP."; "Pilih metode pembayaran."; "Catatan maksimal 500 karakter."; kendaraan tidak tersedia: pesan error. Dalam semua kasus tidak ada rental atau pembayaran baru |
| S10 | Pesanan Saya | `/my-rentals` dan detail; coba `/my-rentals/{id}` milik pelanggan lain; batalkan rental aktif milik sendiri lewat modal "Batalkan Pesanan Rental?" (coba juga tombol Batal; modal harus berada di tengah layar, juga di 390 px); coba batalkan rental yang bukan aktif | Hanya pesanan sendiri; label Indonesia (Aktif/Selesai/Dibatalkan; Menunggu/Lunas/Gagal/Dibatalkan); milik orang lain: 403; pembatalan: rental Dibatalkan, kendaraan Tersedia, pembayaran Menunggu ikut Dibatalkan; rental non-aktif tidak bisa dibatalkan |
| S11 | Status pembayaran | Setelah admin menandai pembayaran Lunas (jendela incognito, `/payments`), muat ulang detail pesanan | Status pembayaran dan ringkasan di detail pesanan ikut berubah |
| S12 | Profil `/my-profile` | Ubah nama, telepon, NIK, SIM, alamat; kosongkan field wajib; pakai NIK atau SIM milik pelanggan lain; simpan NIK dan SIM sendiri tanpa diubah | Valid: tersimpan. Kosong: error Indonesia. NIK/SIM orang lain: "NIK sudah terdaftar pada akun lain." / "Nomor SIM sudah terdaftar pada akun lain." NIK/SIM sendiri tidak dianggap duplikat |
| S13 | Responsif | Pada 390, 768, dan 1440 px: landing, katalog, detail dan form booking, pesanan, profil, login, registrasi; plus sisi admin: dashboard, daftar rental, pembayaran, form rental | Tidak ada scroll horizontal yang tidak disengaja; menu mobile dan dropdown akun pelanggan bisa dibuka dan ditutup (dropdown tidak terpotong di 390 px); footer tersusun rapi; tombol mudah disentuh; tabel tidak meluber; sidebar admin berfungsi di layar kecil |
| S14 | Konsistensi UI dan aksesibilitas | Telusuri semua halaman pelanggan dan beberapa halaman admin; navigasi memakai Tab | Semua teks UI Indonesia; tombol, kartu, badge status, dan form konsisten antar-halaman; satu `<h1>` per halaman; fokus keyboard terlihat; gambar punya `alt` (kecuali foto slideshow hero yang sengaja dekoratif: `alt=""` dan `aria-hidden`); kontras cukup; keadaan kosong ramah (mis. belum ada pesanan); pesan error tidak membocorkan detail exception; URL acak menampilkan halaman 404 yang tidak rusak (halaman 404 bawaan Laravel berbahasa Inggris cukup dicatat sebagai P3; jangan menambah view baru tanpa persetujuan Benny) |
| S15 | Keamanan dasar | Isi nama, catatan, dan alamat dengan `<script>alert(1)</script>`; lihat di halaman pelanggan dan admin; coba aksi pada rental milik orang lain (buka detail dan kirim pembatalan) | Teks ter-escape (tidak dieksekusi); akses ke rental orang lain ditolak (403) |
| S16 | Log | Setelah semua langkah di atas, buka console browser dan `storage/logs/laravel.log` | Tidak ada error baru yang tidak terjelaskan |

### 5.2 Alur perbaikan bug (jalankan hanya kalau ada temuan)

**Tingkat keparahan**
- **P0:** aplikasi tidak bisa dijalankan atau error 500 di alur utama, akses yang seharusnya ditolak ternyata terbuka, atau data rusak/hilang. Perbaiki lebih dulu.
- **P1:** alur utama salah (booking, pembayaran, pengembalian, pembatalan, login, hak akses) atau angka/total salah.
- **P2:** validasi atau pesan error salah, tampilan rusak di salah satu ukuran layar, teks tidak Indonesia.
- **P3:** kosmetik. Perbaiki hanya kalau cukup beberapa baris; selain itu catat saja.

**Langkah**
1. **Pastikan itu bug.** Reproduksi dua kali dan cek `storage/logs/laravel.log`. Kalau perilaku sesuai aturan bisnis di `PRD.md`, `docs/UAS_REQUIREMENTS.md`, atau test yang ada, itu bukan bug. Ragu: tanya Benny.
2. **Catat temuan** dengan format di bawah, beri ID (`QC-J-01`, `QC-J-02`, ... untuk Jason; `QC-S-01`, ... untuk Steven).
3. **Umumkan dulu.** Minta manusia memberi tahu grup bahwa "QC-S-03 saya yang memperbaiki", supaya dua orang tidak memperbaiki bug yang sama.
4. **Branch:** `git fetch; git switch main; git pull; git switch -c fix/<area>-<singkat>` (mis. `fix/portal-booking-dates`). Satu bug (atau beberapa bug kecil di file yang sama) per branch.
5. **Perbaiki akar masalah** di kode bersama (cari semua pemanggilnya dengan grep), dengan perubahan sekecil mungkin: tanpa refactor, abstraksi, dependency baru, atau migration. Kalau perbaikan butuh perubahan skema: berhenti dan tanya Benny.
6. **Tambah test** yang gagal sebelum perbaikan dan lulus sesudahnya (Feature test dengan `RefreshDatabase` dan factory). Jangan melemahkan atau menghapus test yang ada. Kalau bug murni tampilan dan sulit dites otomatis, tulis langkah verifikasi manualnya di laporan.
7. **Verifikasi:** `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` bila view/CSS/JS berubah. Ulangi baris checklist yang gagal dan baris terkait.
8. **Commit dan PR** hanya saat manusia memintanya: Conventional Commits (`fix(portal): ...`, `test(portal): ...`), PR ke `main` berisi ID bug, langkah reproduksi, penyebab, perbaikan, dan bukti test. Benny me-merge.
9. **Kalau tidak ada bug:** tidak perlu branch atau PR. Laporkan "tidak ada temuan" bersama tabel hasil checklist sebagai bukti.

**Format temuan**

```text
ID: QC-S-01
Area: Portal / Booking
Tingkat: P1
Langkah: 1) ... 2) ... 3) ...
Hasil seharusnya: ...
Hasil sebenarnya: ...
Bukti: URL, pesan error, potongan log (tanpa secret)
Dugaan penyebab: file:baris
Status: Belum diperbaiki | Diperbaiki di branch fix/... | Ditunda (alasan, disetujui Benny)
```

### 5.3 Gerbang akhir QC
- [ ] Setiap baris checklist (S1–S16) punya hasil nyata: Lulus, Gagal, atau Tidak dijalankan (dengan alasan).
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

Tempel ringkasan output nyata (jumlah test, hasil), bukan perkiraan. Pastikan `git status` tidak memuat `.env` atau file di luar perbaikan bug.

## 7. Format laporan ke manusia

1. Ringkasan: jumlah baris checklist yang dijalankan, lulus, gagal, dan tidak dijalankan.
2. Tabel hasil per baris checklist (ID, hasil, catatan singkat).
3. Daftar temuan (format di 5.2) beserta statusnya.
4. Perbaikan: branch, file yang diubah, test yang ditambahkan, hasil verifikasi.
5. Yang tidak sempat atau tidak bisa diuji, dan alasannya.
6. Risiko dan saran langkah berikutnya.

## 8. Kalau macet atau perlu keputusan

Berhenti dan tanya manusia kalau: baseline test gagal sebelum kamu mengubah apa pun, perbaikan menuntut perubahan skema/dependency/requirement, dokumen saling bertentangan (dokumen UAS menang, lalu `AGENTS.md`), dua bug menyentuh file yang sama dengan PR lain yang belum di-merge, atau kamu ragu apakah perilaku tertentu memang bug. Jangan mengarang requirement; catat asumsi di laporan.

## 9. Gotcha lingkungan

- Kalau PHP CLI mencetak peringatan startup tentang ekstensi yang gagal dimuat (mis. DLL diblokir antivirus atau kebijakan sistem), itu masalah mesin, bukan bug proyek; selama `php artisan` tetap jalan, abaikan. Kalau perintah gagal karena ekstensi hilang, cek `php -m` dan `php.ini`.
- MySQL (WAMP/Laragon/XAMPP) harus menyala dulu. Jangan menjalankan `migrate:fresh` atau test di database yang berisi data penting.
- Jangan bergantung pada ekstensi `intl` (tidak aktif di mesin pengembangan Benny): pakai `number_format`, bukan `Number::format`.
- `php artisan test` memakai SQLite in-memory dari `phpunit.xml`; jangan ubah file itu.
- `php artisan serve` **tidak** meneruskan variabel `$env:` (selain beberapa seperti `APP_ENV`) bila `.env` ada. Untuk menjalankan aplikasi ke database lain, ubah baris `DB_DATABASE` di `.env` (pakai editor atau tool edit file, bukan `Set-Content` atau `>`).
- Setelah `git pull` yang mengubah `package.json`: jalankan `npm install`. Untuk melihat CSS terbaru: `npm run build` (atau `npm run dev`).
- Login dibatasi 5 percobaan per email dan IP; uji lockout paling akhir supaya tidak menghambat langkah lain.

## 10. Commit dan push (hanya kalau ada bug yang kamu perbaiki)

Kalau QC tidak menemukan bug, tidak ada yang di-commit atau di-push; cukup kirim laporan "tidak ada temuan" ke Benny. Kalau ada perbaikan, kirim prompt di bawah ini ke AI-mu setelah semua verifikasi lulus. Isinya izin eksplisit untuk `git add`, `git commit`, dan `git push` (hanya untuk branch `fix/...`-mu), cek identitas Git, file yang boleh masuk, dan larangan. AI tidak membuat Pull Request: kamu yang membukanya di GitHub.
```text
Saya Steven (NIM 422024001). QC sisi pelanggan RentalGo sudah selesai dan saya sudah memperbaiki bug yang tercatat di laporan QC. Saya secara eksplisit mengizinkan kamu menjalankan git add, git commit, dan git push untuk branch kerja saya (nama diawali fix/), hanya dengan langkah di bawah. Kerjakan berurutan; kalau ada langkah yang gagal atau hasilnya tidak sesuai, berhenti dan laporkan ke saya, jangan lanjut.

0. Kalau `git status` tidak menunjukkan perubahan pada file kode (abaikan folder docs/tasks/), artinya tidak ada bug yang diperbaiki: berhenti, jangan commit atau push apa pun, cukup tampilkan ringkasan hasil QC.
1. Identitas Git: `git config user.email` harus steven.422024001@civitas.ukrida.ac.id (nama di histori: Steven 422024001). Kalau beda, berhenti dan minta saya mengaturnya (tanpa --global). Jangan mengubah config global.
2. Branch: `git branch --show-current` harus diawali fix/ (bukan main). Sebutkan nama branch-nya ke saya.
3. Sinkron dengan main: jalankan `git fetch origin`. Kalau `git log --oneline HEAD..origin/main` menampilkan commit, jalankan `git merge origin/main`. Kalau ada konflik, berhenti dan beri tahu saya (jangan selesaikan sendiri).
4. Verifikasi: `php artisan test` dan `vendor/bin/pint --test` harus lulus (plus `npm run build` kalau ada perubahan di resources/). Pastikan setiap bug punya test regresi. Kalau test gagal, tampilkan outputnya dan berhenti. Kalau hanya Pint yang gagal, boleh jalankan `vendor/bin/pint` pada file yang saya ubah saja, lalu ulangi pengecekan.
5. Periksa perubahan dengan `git status` dan `git diff --stat`. Hanya file yang diubah untuk memperbaiki bug yang tercatat di laporan QC (ID QC-S-xx), beserta test regresinya di tests/, yang boleh di-commit. Kalau ada perubahan di database/migrations/, composer.json, composer.lock, package.json, package-lock.json, atau file di luar bug itu, berhenti dan tanya saya. Jangan pernah meng-commit .env, vendor/, node_modules/, public/build/, atau perubahan apa pun di docs/tasks/.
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
