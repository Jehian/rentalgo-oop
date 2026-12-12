# Contribution Log — RentalGo

Dokumen ini mencatat kontribusi **nyata** setiap anggota berdasarkan **histori commit (email Git)**
serta aktivitas review/PR dan deliverable akhir. Pembagian kerja **tidak** berpatokan pada phase
secara kaku: siapa saja boleh mengerjakan task pada phase mana saja selama histori commit tercatat
pada **email Git masing-masing anggota**. Log final direkonsiliasi dengan `git log` pada Phase 5.

## 1. Cara Mengisi

- Dasar pencatatan implementasi dan dokumentasi adalah **author email pada commit Git** (`git log`).
- Setiap anggota bebas berkontribusi di phase mana pun memakai identitas `user.name` dan `user.email`
  Git miliknya sendiri.
- Reviewer PR dan tugas akhir non-kode (presentasi, rehearsal, pengecekan manual) tetap dicatat
  meskipun tidak menghasilkan commit terpisah.
- Isi commit/PR setelah tersedia; gunakan `pending` untuk pekerjaan lokal yang belum di-commit.
- Verifikasi diisi perintah/hasil nyata, bukan asumsi.
- Jangan mengklaim pekerjaan atau commit milik anggota lain; koreksi dengan baris baru atau catatan.

## 2. Format Baris

| Tanggal | Fase | Task | Kontributor (Author Email / Pelaksana) | Commit/PR | File/Bukti | Verifikasi | Reviewer |
|---|---|---|---|---|---|---|---|

## 3. Catatan Kontribusi

| Tanggal | Fase | Task | Kontributor (Author Email / Pelaksana) | Commit/PR | File/Bukti | Verifikasi | Reviewer |
|---|---|---|---|---|---|---|---|
| 2026-11-25 | Phase 0 | Inisialisasi Laravel, requirements, PRD, traceability, arsitektur, schema, phase plan, template, workflow | Benny Anderson (`benanderson2nds@gmail.com`) | `517673f`, `510a309` | `PRD.md`, `AGENTS.md`, `README.md`, `docs/*` | 66/66 ID traceable; 2 test passed; Pint passed; MySQL terverifikasi | — |
| 2026-11-25 | Phase 1 | Fondasi: config, migration, model, domain OOP, service, factory, seeder, test, laporan Phase 1 | Benny Anderson (`benanderson2nds@gmail.com`) | `8510ea6`, `72490c1`, `c9ac1b7`, `c6c4dc8`, `eea47e9`, `22fb7c5`, `6391b28`; merge PR #1 (`1b5caee`) | `app/*`, `config/rental.php`, `database/*`, `routes/*`, `tests/*`, phase report | 25 passed (57 assertions); Pint passed; `migrate:fresh --seed` berhasil | Steven Credentia Ivanemaga Zega (`422024020`) — klaim tim, belum tercatat di GitHub |
| 2026-11-25 | Phase 1 review | Review PR #1 | Steven Credentia Ivanemaga Zega (`422024020`) | PR #1 (`1b5caee`) | PR Phase 1 | PR #1 merged; review belum tercatat di GitHub | — |
| 2026-11-25 | Phase 2 | Auth operator & pelanggan, layout, dashboard, portal pelanggan, test, dokumentasi Phase 2 | Steven Credentia Ivanemaga Zega (`steven.422024020@civitas.ukrida.ac.id`) | `da691a8`, `963c356`, `f68f1e9`, `d670468`, `ee5a754`, `5257642` | `app/Http/*`, `app/Services/*`, `config/auth.php`, `resources/views/*`, `routes/*`, `tests/*`, `docs/*` | 47 passed (153 assertions); Pint passed; `npm run build` passed | Benny Anderson (`422024008`) — klaim tim, belum tercatat di GitHub |
| 2026-11-25 | Phase 2 merge | Merge PR #2 ke `main`; review belum tercatat di GitHub | Benny Anderson (`benanderson2nds@gmail.com`) | PR #2 (`c4847c2`) | PR Phase 2 | Merge commit `c4847c2` | — |
| 2026-11-26 | Phase 3 | Implementasi CRUD pelanggan & kendaraan, validasi Form Request, upload gambar, test, screenshot, dan laporan Phase 3 | Steven (`steven.422024001@civitas.ukrida.ac.id`) | `8336f17`, `be149f3`, `80af0a8`, `25f0193`; merge PR #3 (`9a738fb`) | `app/Http/Controllers/*`, `app/Http/Requests/*`, `app/Services/VehicleImageService.php`, `resources/views/customers/*`, `resources/views/vehicles/*`, `routes/master.php`, `tests/Feature/*`, `docs/*` | 74 passed (293 assertions); Pint passed; build passed; smoke test + screenshot | Benny Anderson (`benanderson2nds@gmail.com`) — klaim tim, belum tercatat di GitHub |
| 2026-11-26 | Phase 4 | Implementasi transaksi rental & CRUD pembayaran (`PaymentService`, `RentalController`, `PaymentController`, 5 Form Request, 8 view, routes, sidebar, JS, test, screenshot, dan laporan Phase 4) | Jason (`jason.422024004@civitas.ukrida.ac.id`) | `448993f` (implementasi), `9a6073d` (test), `ce5ae7d` (dokumentasi), `9622a3b` (dokumentasi status); PR #4 | `app/Services/PaymentService.php`, `app/Services/RentalService.php`, `app/Models/Rental.php`, `app/Http/Controllers/RentalController.php`, `app/Http/Controllers/PaymentController.php`, `app/Http/Requests/*`, `resources/views/rentals/*`, `resources/views/payments/*`, `resources/views/layouts/app.blade.php`, `resources/js/app.js`, `routes/rental.php`, `tests/Feature/Rentals/*`, `tests/Feature/Payments/*`, `docs/assets/phase-04/*`, `docs/*` | 96 passed (499 assertions); Pint passed; build passed; MySQL `migrate:fresh --seed`; browser smoke test; 11 screenshot | merged (PR #4, `9bcdf98`); catatan review di repo belum ada |
| 2026-12-02 | Phase 5 (bonus) | REST API read-only, invoice PDF (`InvoiceService`, Dompdf), notifikasi booking polling (`BookingNotificationController`, lonceng di layout), test, dan pembaruan dokumen | Benny Anderson (`benanderson2nds@gmail.com`) | `856c8f6` (REST API), `37a9cfb` (invoice PDF dan notifikasi), `a8619d0` (dokumentasi), `bb939ce` (log kontribusi); merge PR #5 (`02d8967`) | `routes/api.php`, `app/Http/Controllers/Api/*`, `app/Http/Controllers/BookingNotificationController.php`, `app/Services/InvoiceService.php`, `resources/views/rentals/invoice.blade.php`, `resources/views/layouts/app.blade.php`, `resources/js/app.js`, `composer.json`, `tests/Feature/Api/*`, `tests/Feature/Rentals/*`, `docs/*` | 109 passed (551 assertions); Pint passed; `npm run build` passed; uji browser dengan database SQLite sementara | — |
| 2026-12-02 | Phase 5 (skema pembayaran) | Skema pembayaran booking pelanggan: bayar lunas atau DP + pelunasan di tempat (`PaymentPlan`, `PaymentService::recordBookingPayments`, form booking, tampilan keterangan pembayaran, test, ADR-034) | Benny Anderson (`benanderson2nds@gmail.com`) | `413b5cd`; merge PR #6 (`80ee924`) | `app/Enums/PaymentPlan.php`, `app/Services/PaymentService.php`, `app/Http/Controllers/Customer/CustomerRentalController.php`, `app/Http/Requests/Customer/CustomerBookingRequest.php`, `config/rental.php`, `resources/views/portal/vehicles/show.blade.php`, `resources/js/app.js`, `tests/Feature/Customer/CustomerPortalTest.php`, `tests/Feature/Payments/BookingPaymentPlanTest.php`, `docs/*` | 115 passed (576 assertions); Pint passed; `npm run build` passed | — |
| 2026-12-02 | Phase 5 (antarmuka dashboard) | Dropdown riwayat notifikasi di lonceng dan toast yang hilang sendiri; perbaikan bug form kendaraan "mengulang" (polling menghabiskan flash sesi); SweetAlert2 (`x-flash`, ADR-035); sidebar dapat di-collapse; teks penjelas berlebih dihapus; test | Benny Anderson (`benanderson2nds@gmail.com`) | `422730b`; merge PR #6 (`80ee924`) | `app/Http/Controllers/BookingNotificationController.php`, `app/Http/Requests/StoreVehicleRequest.php`, `app/Http/Requests/UpdateVehicleRequest.php`, `resources/views/components/flash.blade.php`, `resources/views/layouts/*`, `resources/views/{dashboard,customers,vehicles,rentals,payments}/*`, `resources/js/app.js`, `resources/css/app.css`, `package.json`, `package-lock.json`, `tests/Feature/FlashMessageTest.php`, `tests/Feature/Dashboard/DashboardTest.php`, `tests/Feature/Rentals/BookingNotificationTest.php`, `tests/Feature/Vehicles/VehicleCrudTest.php`, `docs/*` | 122 passed (612 assertions); Pint passed; `npm run build` passed; uji browser dengan database SQLite sementara | — |
| 2026-12-11 | Phase 5 (landing page Part 1) | Landing page publik: `/` menjadi landing page dan katalog pindah ke `/catalog` (ADR-036), hero slideshow 4 foto dengan kredit, header/footer, menu akun pelanggan, komponen `x-plate` dan `x-vehicle-card`, varian `x-button`, modal dipusatkan, sidebar admin rel ikon, test, dan brief tugas | Benny Anderson (`benanderson2nds@gmail.com`) | `6f1101b`, `4210dab`, `3e5a3c0`, `ecf4013`, `f499148`, `0ee426f`, `828d316`; merge PR #7 (`7173d88`) | `app/Http/Controllers/PortalController.php`, `routes/customer.php`, `resources/views/layouts/*`, `resources/views/portal/*`, `resources/views/components/*`, `resources/views/customer/*`, `resources/css/app.css`, `resources/js/app.js`, `public/images/hero/*`, `tests/Feature/Customer/CustomerPortalTest.php`, `tests/Feature/Dashboard/DashboardTest.php`, `docs/tasks/*` | 127 passed (649 assertions); Pint passed; `npm run build` passed | — |
| 2026-12-12 | Phase 5 (landing page Part 2) | `PortalController::pricingConfig()` dipakai bersama oleh `home()` dan `show()`, bagian "Tarif dan ketentuan" dari `config/rental.php`, test config-driven, dan pembaruan status/handoff | Steven Credentia Ivanemaga Zega (`steven.422024020@civitas.ukrida.ac.id`) | `9cd142a`, `3dfe171`, `f18a271`, `e1f7e79`; merge PR #8 (`9e34398`) | `app/Http/Controllers/PortalController.php`, `resources/views/portal/home.blade.php`, `tests/Feature/Customer/CustomerPortalTest.php`, `docs/PROJECT_STATUS.md`, `docs/AI_HANDOFF.md` | 128 passed (655 assertions); Pint passed; `npm run build` passed (hasil yang sama terkonfirmasi di `main` pada 12 Des 2026) | — |

> Catatan: commit `1fd5f7b` (sinkronisasi status PR #4 di 11 file dokumentasi, 27 November 2026) dibuat langsung di `main` tanpa PR oleh Benny Anderson.
> Catatan: tidak ada penguncian anggota pada phase tertentu. Commit Phase 3 tercatat di email
> `steven.422024001@civitas.ukrida.ac.id`, sedangkan commit Phase 4 tercatat di email Jason
> (`jason.422024004@civitas.ukrida.ac.id`). Anggota lain bebas mengerjakan task pada phase mana saja
> dengan commit memakai email Git masing-masing.

## 4. Rekap per Anggota (Berdasarkan `git log` Saat Ini)

| Anggota | Email Git | Commit Terhitung (`git log`) | Aktivitas Non-Commit | Status |
|---|---|---:|---|---|
| Benny Anderson (422024008) | `benanderson2nds@gmail.com` | 33 commit sampai `9e34398` (nama 'Benny' dan 'Benny Anderson' untuk email yang sama; 25 commit biasa + 8 merge commit PR #1–#8) | Review PR #2 (klaim tim, belum tercatat di GitHub) | Phase 0–2, dokumen, bonus Phase 5, dan landing page Part 1 merged di `main` |
| Steven Credentia Ivanemaga Zega (422024020) | `steven.422024020@civitas.ukrida.ac.id` | 10 commit sampai `9e34398` (6 Phase 2; 4 Phase 5: `9cd142a`, `3dfe171`, `f18a271`, `e1f7e79`) | Review PR #1 (klaim tim, belum tercatat di GitHub) | Merged di `main` (PR #2 dan PR #8) |
| Steven (422024001) | `steven.422024001@civitas.ukrida.ac.id` | 5 commit (`8336f17`, `be149f3`, `80af0a8`, `9a07789`, `25f0193`) | — | Merged di `main` (PR #3 `9a738fb`) |
| Jason (422024004) | `jason.422024004@civitas.ukrida.ac.id` | 4 commit (`448993f`, `9a6073d`, `ce5ae7d`, `9622a3b`) | Smoke test MySQL, browser, dan 11 screenshot | merged ke `main` (PR #4) |

Catatan nama: nama Git bisa berbeda untuk email yang sama (misalnya 'Benny' dan 'Benny Anderson'), jadi rekap dihitung per email.

Rekap final diperbarui pada Phase 5 setelah semua deliverable selesai dan direkonsiliasi dengan
`git log --all --format="%h %an <%ae> %s"`.

## 5. Aturan Kontribusi

1. Tidak ada pembagian phase secara kaku per anggota; siapa saja boleh berkontribusi pada phase mana pun.
2. Kontribusi kode dan dokumentasi dinilai dari **histori commit pada email Git masing-masing anggota**.
3. Setiap anggota wajib memastikan `git config user.name` dan `git config user.email` memakai identitasnya
   sendiri sebelum melakukan commit.
4. Review PR, uji manual, screenshot, SQL dump, laporan akhir, dan presentasi tetap dicatat sebagai bukti
   pendukung.
5. Finalisasi log dilakukan di Phase 5 melalui rekonsiliasi dengan `git log`, PR, dan reviewer.
6. Jangan memanipulasi histori atau mengklaim commit milik anggota lain.

## 6. Kaitan dengan Penilaian UAS

| Faktor UAS | Bukti di Repository |
|---|---|
| UAS-IND-01 Kontribusi coding | Baris task + author commit + file/PR |
| UAS-IND-02 Commit GitHub | Commit author + riwayat branch + PR |
| UAS-IND-03 Presentasi individu | Bagian slide/demo (dicatat Phase 5) |
| UAS-IND-04 Pemahaman kode | Code walkthrough internal (dicatat Phase 5) |
