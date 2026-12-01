# PRD: Aplikasi Task Board (Mini Trello)

v1.1 · Nov 29, 2026 · @H3cker

## Changelog v1.1

- Target Laravel 13, MySQL 8, Tailwind 4.
- Arah visual baru: kertas hangat, tinta, satu aksen rust.
- Ekspor JSON dihapus, CSV saja.
- Detail task jadi halaman penuh, bukan modal.
- Status memakai `role` (intake/done) supaya aturan status tidak bergantung nama.
- Aturan edit tanggal, hapus status arsip, duplikat, restore, dan progress 0 sub task diperjelas.
- Tag memakai token warna, bukan hex bebas.
- Kontradiksi hapus tag dan pivot tanpa id diperbaiki.
- Batas baru untuk status, tag, sub task, task, dan panjang teks.
- Tahapan pengerjaan memakai checklist.

## Ringkasan & tujuan

Task Board adalah aplikasi web kanban sederhana, mirip Trello versi ringkas, yang bisa dipakai banyak orang dengan login Google. Setiap akun hanya melihat dan mengelola datanya sendiri.

**Tujuan**

- Mengelola pekerjaan per proyek dalam board, dengan kolom status yang bisa diatur sendiri.
- Memecah task menjadi sub task lengkap dengan keterangan, lampiran, dan URL.
- Memantau tanggal mulai, deadline, dan kemajuan pekerjaan sekilas.

**Target pengguna:** individu yang butuh pencatatan tugas pribadi. Siapa pun dengan akun Google boleh daftar, tanpa whitelist.

**Di luar scope (v2)**

- Kolaborasi: anggota board, assignee, komentar.
- Notifikasi dan reminder email.
- Recurring task dan tampilan kalender.
- Hapus akun beserta seluruh datanya.
- Import data dan lampiran di dalam rich text.
- Bahasa selain Indonesia.

## Keputusan terkunci

| # | Keputusan | Status |
| --- | --- | --- |
| 1 | DB MySQL 8.0, hindari fitur MariaDB-only. Validasi utama di aplikasi, constraint DB sebagai jaring pengaman | Terkunci |
| 2 | Laravel 13, PHP 8.4 (minimum 8.3). Laravel 12 sudah security-only sejak Agustus 2026 | Terkunci |
| 3 | Tailwind 4 (token di `@theme`, dark lewat `data-theme`) + Alpine 3 + SortableJS | Terkunci |
| 4 | Arah visual: kertas hangat, tinta, satu aksen rust, judul serif, label mono, radius 2px | Terkunci |
| 5 | Ekspor CSV saja | Terkunci |
| 6 | Detail task memakai halaman penuh | Terkunci |
| 7 | Hapus akun tetap v2, tapi halaman Kebijakan Privasi dan jalur permintaan hapus data masuk MVP | Terkunci |
| 8 | Zona waktu Asia/Jakarta, kolom tanggal bertipe `date` | Terkunci |
| 9 | Tanpa queue worker, tanpa Node di server, semua proses sinkron | Terkunci |
| 10 | Kepemilikan data dicek lewat Policy dan scoped route binding, bukan hanya kedisiplinan query | Terkunci |

## Fitur inti (MVP)

### 1. Autentikasi

- Login hanya dengan Google. Tidak ada registrasi manual atau password.
- `google_id` unik. Login mencari `google_id` dulu, lalu `email` (email dari Google selalu terverifikasi).
- Nama dan foto profil diambil dari Google. Avatar memakai fallback inisial bila URL gagal dimuat.
- Logout, dan `session()->regenerate()` setelah login berhasil.
- Halaman Kebijakan Privasi (statis) dan kontak permintaan hapus data.

### 2. Board

- Daftar board tampil di panel kiri. Bisa dibuat, di-rename, dihapus, dan diurutkan dengan drag.
- Hapus board memakai konfirmasi ketik nama board.
- Board baru otomatis berisi 3 status default: Pending, Progress, Selesai.
- Batas: 20 board per akun.

### 3. Status (kolom kanban)

- Tiga status bawaan (`is_system`) bisa di-rename tetapi tidak bisa dihapus.
- Status tambahan bisa dibuat, di-rename, di-drag, dan dihapus.
- Tiap board punya tepat 1 status `role=intake` (Pending) dan 1 status `role=done` (Selesai).
- `role` tidak bisa dipindah ke status lain di v1. Rename tetap boleh.
- Menghapus status yang masih berisi task aktif atau task arsip diblokir dengan pesan berisi jumlah.
- Batas: 20 status per board.

### 4. Task

- Judul, deskripsi rich text, prioritas (rendah/sedang/tinggi, opsional), tgl mulai, deadline, dan banyak tag.
- Task baru selalu masuk ke status `role=intake`, bukan berdasarkan nama atau posisi.
- Bisa di-drag antar status dan diurutkan dalam status.
- Progress bar otomatis dari jumlah sub task yang tercentang.
- Duplikat task, lengkap dengan sub task (tanpa lampiran).
- Arsip task, dilihat di halaman Arsip per board. Bisa dipulihkan atau dihapus permanen.
- Detail task memakai halaman penuh dengan URL sendiri.

### 5. Sub task

- Judul, keterangan rich text, 1 kolom URL, deadline opsional, dan checkbox selesai.
- Lampiran maks 10 MB per file, maks 10 file per sub task.
- Bisa di-drag untuk diurutkan.
- Batas: 100 sub task per task.

### 6. Tag

- Milik tiap board, punya nama dan token warna. Nama unik dalam 1 board (tidak case-sensitive).
- Tag hanya boleh dipasang dari board yang sama.
- Batas: 20 tag per board.

## Aturan bisnis

1. Task baru selalu masuk status `role=intake` milik board.
2. Task dipindah ke status `role=done`: semua sub task otomatis tercentang.
3. Task keluar dari status done: sub task tetap tercentang.
4. Uncheck sub task saat task berada di done: diizinkan, status task tidak berubah, progress menjadi parsial.
5. Semua sub task tercentang tidak memindahkan status task. Pindah status selalu manual.
6. Hapus status diblokir bila masih ada task aktif atau task arsip di dalamnya, dan untuk status `is_system`.
7. Hapus board: kumpulkan path file, hapus DB bottom-up dalam transaksi, lalu hapus file fisik setelah commit.
8. Hapus task atau sub task: hapus lampiran dan file fisiknya.
9. Hapus task hanya menghapus baris pivot tag. Tag tetap ada di board.
10. Hapus tag hanya menghapus baris pivot. Task tidak terhapus.
11. Duplikat task: status sama, posisi setelah task asli, tag dan sub task disalin (termasuk status centang), lampiran tidak disalin.
12. Arsip: `archived_at` diisi, task hilang dari board, sub task dan lampiran tetap ada, tetap dihitung kuota.
13. Restore: kembali ke status asal, posisi paling akhir.
14. Tag dari board lain ditolak di server.
15. Deadline task digeser lebih awal dari deadline sub task: tolak, tampilkan maksimal 5 judul sub task bermasalah plus jumlah sisanya.
16. Deadline task dikosongkan: diizinkan, deadline sub task tetap.
17. Start date setelah due date: tolak.
18. Overdue: `archived_at` null, status bukan done, dan `due_date < today`. Dihitung saat query, tanpa kolom khusus.
19. Filter aktif: drag dinonaktifkan, urutan tidak berubah. Pindah status lewat menu.
20. Cek kuota dan jumlah file dilakukan dalam transaksi dengan lock baris user, lalu insert.
21. Progress: total sub task 0 tampil "0/0" dengan bar kosong, selain itu selesai/total.
22. Posisi di-reindex penuh per list dalam satu transaksi setelah drag.

## Aturan tanggal

Tanggal mulai dan deadline dipasang di level task. Sub task hanya punya deadline opsional, tanpa tanggal mulai, supaya form tetap ringan dan tetap terisi.

| Level | Tgl mulai | Deadline | Wajib |
| --- | --- | --- | --- |
| Task | Ya | Ya | Tidak |
| Sub task | Tidak | Ya | Tidak |

**Validasi**

- Deadline task tidak boleh lebih awal dari tgl mulai.
- Deadline sub task tidak boleh melewati deadline task.
- Overdue: deadline lewat dan status task bukan done. Dihitung saat query, tanpa kolom khusus.
- Warna deadline: merah jika lewat, kuning jika hari ini atau besok, netral selain itu.
- Zona waktu tetap Asia/Jakarta (`APP_TIMEZONE`), kolom tanggal bertipe `date`, perbandingan memakai `today()`.

## Struktur database

MySQL 8.0, Laravel 13. Setiap tabel punya `id` dan `timestamps`, kecuali pivot `tag_task` yang memakai primary key gabungan.

Rantai relasi: users → boards → statuses → tasks → subtasks → attachments. Tags milik board dan berelasi N-N dengan tasks.

| Tabel | Kolom | Relasi & catatan |
| --- | --- | --- |
| users | google_id (unique), name, email (unique), avatar_url, theme (system/light/dark, default system), remember_token | Tanpa password |
| boards | user_id, name (60), position | Cascade dari users. Index (user_id, position) |
| statuses | board_id, name (40), position, role (intake/done, null), is_system | Unique (board_id, role) menjamin maksimal 1 intake dan 1 done. Unique (board_id, name). Cascade dari boards |
| tasks | board_id, status_id, title (120), description (mediumtext, null), priority (rendah/sedang/tinggi, null), start_date (date, null), due_date (date, null), position, archived_at (null) | status_id restrict. Index (status_id, position), (board_id, archived_at), (board_id, due_date), (board_id, status_id, position) |
| subtasks | task_id, title (120), description (mediumtext, null), url (500, null), due_date (date, null), is_done, position | Cascade dari tasks. Index (task_id, position) |
| attachments | subtask_id, user_id, original_name, path, mime_type, size (unsigned bigint) | Cascade dari subtasks dan users. Index (user_id) untuk hitung kuota dengan SUM(size) |
| tags | board_id, name (24), color (token) | Cascade dari boards. Unique (board_id, name) |
| tag_task | task_id, tag_id | Pivot, primary key gabungan, cascade keduanya, tanpa id dan timestamps |

**Catatan desain**

- **Role status:** `role` menggantikan pasangan flag intake/done supaya unique index `(board_id, role)` bisa dipakai tanpa generated column.
- **Kepemilikan:** hanya attachments yang punya `user_id`. Tabel lain dicek lewat `board.user_id`, memakai Policy dan scoped route binding, dan semua akses data akun lain dibalas 404.
- **board_id di tasks** sengaja diulang supaya filter, pencarian, dan halaman Arsip tidak perlu join lewat status.
- **Hapus file fisik:** cascade DB tidak menghapus file di disk dan tidak memicu event model anak. Hapus lewat service: kumpulkan path, hapus DB bottom-up dalam transaksi, hapus file setelah commit.
- **Urutan drag:** kolom position integer. Setelah drag, urutan satu list disimpan ulang sekaligus dalam transaksi.
- **Rich text** disimpan sebagai HTML yang sudah disanitasi di server. Deskripsi kosong dinormalisasi menjadi null.
- **Tag warna** disimpan sebagai token (misal `bata`, `tarum`), bukan hex bebas, supaya kontras dark mode terjaga.

## Tampilan & arah visual

**Design Read:** personal kanban utility untuk individu, bahasa visual kertas hangat utilitarian, dial ENERGY 1 / RHYTHM 2 / MOTION 1.

Referensi bahasa visual: kertas hangat, tinta, satu aksen rust. Layout, wordmark, dan identitas tetap milik Task Board, bukan tiruan.

**Token Tailwind 4 (`@theme`)**

| Token | Light | Dark |
| --- | --- | --- |
| paper | #f6f3ec | #14130f |
| surface | #fffdf8 | #1c1a15 |
| surface-alt | #efeae0 | #24211a |
| ink | #17150f | #ece6d8 |
| ink-soft | #3d382e | #cdc5b3 |
| muted | #6a6152 | #9c9382 |
| line | #d9d2c2 | #37322a |
| line-strong | #b9b0a0 | #4d4739 |
| accent | #a83c1d | #e47a4b |
| accent-ink | #fffdf8 | #1a1813 |
| focus | #1f5f8b | #7fb8dd |
| danger | #8f2413 | #e88470 |

- Radius 2px untuk panel, input, dan tombol. Tidak ada bentuk pill.
- Bayangan hanya untuk overlay (dialog, drawer, dropdown), bukan untuk card.
- Tipografi: serif sistem untuk judul, sans sistem untuk isi, mono untuk label huruf kecil, angka, dan meta.
- Tap target minimal 44px, `:focus-visible` outline 2px, `color-scheme` mengikuti tema.
- Dark mode dirender dari `users.theme` di server, inline script hanya untuk mode `system`, supaya tidak ada flash saat load.

**Palet tag:** 8 token (bata, tarum, lumut, kunyit, nila, jambu, tebu, arang), masing-masing punya pasangan latar dan teks untuk light dan dark. Kontras diverifikasi dengan alat contrast check saat implementasi.

**Komponen utama**

- Sidebar: wordmark teks, daftar board dengan hitungan task, tombol board baru, baris akun di bawah.
- Header board: nama board (serif), bar filter, tautan Arsip dan Ekspor CSV.
- Kolom: header status dengan hitungan dan menu, body scroll, quick add task di bawah.
- Card: judul, chip tag, baris meta (chip deadline, progress "3/5" plus bar tipis), penanda overdue.
- Halaman task: dua kolom di desktop (isi: deskripsi dan sub task; sisi: tanggal, prioritas, tag, aksi), satu kolom di HP.
- Dialog konfirmasi memakai `<dialog>` native dan bisa ditutup dengan Escape.

**State wajib**

- Kosong: belum ada board, board kosong, arsip kosong, hasil pencarian kosong, belum ada tag.
- Loading: teks mono "Memuat" plus kontrol nonaktif.
- Error: panel inline dengan tombol coba lagi, dan toast saat simpan drag gagal (posisi dikembalikan).
- Progress: 0/0 tanpa bar, selain itu bar tipis.

**Aksesibilitas**

- Drag bukan satu-satunya cara. Menu task berisi "Pindah ke status", "Naik", dan "Turun".
- Fokus terlihat di semua kontrol, urutan tab mengikuti urutan visual.
- `aria-live` untuk status simpan, `aria-pressed` untuk toggle tema.

**Responsif**

- 360px ke atas tanpa overflow horizontal.
- Kolom kanban bisa di-scroll horizontal dengan snap, header board tetap terlihat.
- Drag di HP memakai handle dengan long-press, supaya tidak bentrok dengan scroll.

## Filter & pencarian

- Filter di board: tag, status, prioritas, dan deadline (terlambat, hari ini, 7 hari, tanpa deadline).
- Pencarian task lintas board pada judul task dan nama tag, tidak termasuk arsip.
- Penanda overdue pada task yang lewat deadline dan belum done.
- Saat filter aktif, drag dinonaktifkan.

## Ekspor CSV

- Ekspor 1 board ke CSV sebagai backup.
- Satu baris per task, tag digabung, progres sub task disertakan, task arsip ikut ditandai.
- Lampiran tidak disertakan sebagai file, hanya metadata bila ada.
- UTF-8 BOM agar rapi di Excel, dan prefix `'` untuk sel yang dimulai `=`, `+`, `-`, `@` untuk mencegah CSV injection.
- Nama file: `board-{slug}-{YYYYMMDD}.csv`.

## Alur pengguna

1. Buka aplikasi, klik Login dengan Google.
2. Pertama kali masuk, akun dibuat otomatis lalu diarahkan ke pembuatan board pertama.
3. Buat board, otomatis berisi status Pending, Progress, Selesai.
4. Tambah task (masuk ke Pending), isi deskripsi, tanggal, dan tag.
5. Tambah sub task, isi keterangan, URL, dan lampiran, lalu centang saat selesai.
6. Drag task ke Progress, lalu ke Selesai secara manual.
7. Task lama diarsipkan, atau diekspor sebagai backup.

## Keamanan

- Setiap akses data di-scope ke user login lewat Policy dan scoped route binding. Akses ke data akun lain dibalas 404.
- HTML rich text (deskripsi task dan sub task) disanitasi di server dengan whitelist tag. Whitelist harus mengizinkan `div` karena Trix menghasilkan HTML berbasis `div`.
- URL sub task hanya boleh `http` dan `https`. Skema lain ditolak.
- File disimpan di storage privat dan disajikan lewat controller yang mengecek pemilik.
- Ekstensi diblokir: php, phtml, phar, exe, sh, bat, cmd, js, mjs, html, htm, svg.
- Respons unduhan memakai `X-Content-Type-Options: nosniff` dan `Content-Disposition: attachment`.
- Nama file di disk diacak (ULID), nama asli disimpan di database.
- Rate limit pada login, upload, pembuatan board, ekspor, dan pencarian.
- HTTPS wajib (syarat Google OAuth). `SESSION_SECURE_COOKIE=true` di produksi.
- Aset di-host sendiri, tanpa CDN, supaya CSP ketat.
- Tangani POST yang melebihi `post_max_size` dengan pesan jelas, bukan "file wajib diisi".

## Batas penggunaan & rate limit

| Item | Batas |
| --- | --- |
| Ukuran file | 10 MB per file |
| Lampiran per sub task | 10 file |
| Storage per akun | 200 MB |
| Board per akun | 20 |
| Status per board | 20 |
| Tag per board | 20 |
| Sub task per task | 100 |
| Task per board (aktif + arsip) | 1000 |
| Panjang deskripsi | 20.000 karakter |
| Panjang URL sub task | 500 karakter |

| Aksi | Batas |
| --- | --- |
| Login callback | 20 per 10 menit per IP |
| Buat board | 10 per jam per akun |
| Upload lampiran | 60 per jam per akun |
| Ekspor CSV | 5 per jam per akun |
| Pencarian | 60 per menit per akun |

## Lingkungan & kinerja

- Target shared hosting dengan PHP 8.4 (minimum 8.3, sesuai kebutuhan Laravel 13).
- `upload_max_filesize` dan `post_max_size` minimal 10 MB.
- Tanpa queue worker dan tanpa Node di server. Semua proses sinkron.
- Google OAuth: consent screen harus berstatus Production, bukan Testing (batas 100 test user).
- Kebijakan Privasi dan homepage URL wajib tersedia untuk publishing consent screen.
- Halaman board terbuka kurang dari 2 detik untuk sekitar 200 task.
- Hindari N+1 dengan eager loading dan `withCount` untuk progress sub task.

## Tech stack & deployment

Laravel dipilih, bukan pure JS, karena aplikasi butuh backend untuk database, upload file, dan Google OAuth (client secret tidak boleh ada di sisi browser).

| Kebutuhan | Pilihan |
| --- | --- |
| Backend | Laravel 13, PHP 8.4 |
| Database | MySQL 8.0 |
| Login Google | laravel/socialite 5.33 |
| Tampilan | Blade + Alpine 3 + Tailwind 4 + Vite |
| Drag & drop | SortableJS |
| Rich text editor | Trix 2 (tombol lampiran dimatikan) |
| Sanitasi HTML | mews/purifier 3.4 |
| Test | PHPUnit (bawaan Laravel 13) |
| Build asset | Di lokal, hasil build di-commit dan diupload ke hosting |

- `public/build` ikut di-commit, jangan masuk `.gitignore`.
- Produksi: `APP_DEBUG=false`, `APP_URL` HTTPS, `APP_TIMEZONE=Asia/Jakarta`, `config:cache` hanya di produksi.
- Callback OAuth: `https://domain/auth/google/callback`, harus persis sama dengan yang didaftarkan.
- File privat di `storage/app/private/attachments/{user_id}/{ulid}`. Tidak perlu `storage:link` karena file di-stream.

## Catatan implementasi Tahap 1

- Lingkungan lokal memakai MySQL 8 (`task_board`); test otomatis tetap SQLite in-memory lewat `phpunit.xml`.
- `public/build` ikut di-commit dan tidak masuk `.gitignore`.
- Folder tooling agen (`.agents/`, `.claude/`, `.grok/`) di-ignore.
- Ketiga status default dibuat dengan `is_system = true`.
- Rate limit 20 per 10 menit per IP dipasang di `auth/google/redirect` dan `auth/google/callback`.
- PHPUnit: 23 test, 64 assertion.
- Prototipe dummy hanya untuk lokal: `DemoSeeder` dipanggil manual, dan route `/prototype/*` tidak didaftarkan saat produksi maupun test. Form tambah/edit task, sub task, board, status, dan tag hanya menampilkan toast; tidak ada data yang dikirim ke server.

## Tahapan & checklist

### Tahap 1: Fondasi

- [x] Buat proyek Laravel 13, set `APP_TIMEZONE`, siapkan `.env.example`.
- [x] Migrasi users, boards, statuses, tasks, subtasks, attachments, tags, tag_task.
- [x] Factory dan seeder untuk data uji.
- [x] Login Google, logout, regenerate session, middleware auth.
- [x] Layout dasar: sidebar, header, token Tailwind 4, dark mode tanpa flash.
- [x] Test: user dibuat sekali walau login dua kali, perubahan email tidak membuat duplikat.

### Tahap 2: Board dan status

- [ ] Policy dan scoped route binding untuk semua model.
- [ ] CRUD board, reindex posisi, batas 20 board.
- [ ] Buat board + 3 status default dalam satu transaksi.
- [ ] Rename status, drag status, hapus status dengan blokir task aktif dan arsip.
- [ ] Test isolasi antar akun (404), hapus status, dan unique role.

### Tahap 3: Task dan tag

- [ ] CRUD task, halaman detail penuh, prioritas, tanggal, dan tag.
- [ ] Drag antar status dan urut dalam status, transaksi dua list.
- [ ] Filter dan menu "Pindah ke status" saat filter aktif.
- [ ] Duplikat task, arsip, restore, dan hapus permanen.
- [ ] Test: task baru masuk intake, validasi tanggal, tag beda board ditolak.

### Tahap 4: Sub task

- [ ] CRUD sub task, URL http/https, rich text tersanitasi, drag urutan.
- [ ] Auto-centang saat pindah ke done, aturan uncheck.
- [ ] Progress dan tampilan 0/0.
- [ ] Test: auto-centang, deadline sub task, progress.

### Tahap 5: Lampiran

- [ ] Upload dengan validasi MIME dan ekstensi, nama acak, batas 10 file.
- [ ] Kuota 200 MB dengan lock transaksi.
- [ ] Unduh lewat controller ber-otorisasi, hapus file fisik.
- [ ] Test: kuota, blokir ekstensi, akses lintas akun 404, file yatim saat upload gagal.

### Tahap 6: Cari, arsip, ekspor

- [ ] Pencarian lintas board pada judul dan tag.
- [ ] Halaman arsip per board.
- [ ] Ekspor CSV (BOM, anti formula injection, sertakan arsip).
- [ ] Test: filter, overdue, isi CSV.

### Tahap 7: Hardening dan rilis

- [ ] Rate limit, CSP, dan header keamanan.
- [ ] Uji kuota, batas upload, dan pesan error di hosting.
- [ ] Uji keyboard, kontras light dan dark, breakpoint 360px.
- [ ] Halaman Kebijakan Privasi dan kontak hapus data.
- [ ] Uji beban 200 task di board, target di bawah 2 detik.
- [ ] Checklist OAuth: consent Production, privacy URL, domain terverifikasi.

## Rencana versi berikutnya (v2)

Fitur ini sengaja ditunda agar MVP tetap sederhana. Struktur database MVP sudah memungkinkan penambahannya nanti tanpa merombak tabel inti.

- **Kolaborasi:** anggota board, assignee, komentar. Perlu tabel pivot board_user dan pengecekan akses berbasis keanggotaan, bukan hanya pemilik.
- **Notifikasi:** reminder deadline lewat email, memakai scheduler cron dari hosting.
- **Recurring task** dan tampilan kalender.
- **Hapus akun** beserta seluruh datanya.
- **Import data** dan bahasa selain Indonesia.

## Pertanyaan terbuka

- [ ] Nama board wajib unik per akun? Default: tidak.
- [ ] Prioritas tampil sebagai chip teks atau titik warna? Default: chip mono kecil.
- [x] Test memakai Pest (default) atau PHPUnit? Sudah diputuskan: PHPUnit.
- [ ] Wordmark dan ikon: pakai teks "Task Board" sebagai placeholder, atau ada nama dan logo?
- [ ] Perlu import CSV di v1? Default: tidak.