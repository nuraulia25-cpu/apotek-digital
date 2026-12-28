# Task 1: Autentikasi, Manajemen User, dan Visualisasi Data User pada Dashboard

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Menyelaraskan sistem autentikasi, otorisasi berbasis role, manajemen pengguna (`UserController`), data dummy seeder (`UserSeeder` & `SettingSeeder`), serta visualisasi data pengguna pada Dashboard agar sesuai dengan kebutuhan **Apotek Digital** pada `PRD.md`.

## 2. Ketergantungan
- Fondasi template `laravel-nicedash` (tabel `users`, `settings`, `AuthController`, `UserController`, `DashboardController`, `RoleMiddleware`, `SettingController`).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Pemeriksaan & Penyesuaian Struktur User & Role
- [ ] **Periksa terlebih dahulu** struktur tabel `users` (`id`, `name`, `email`, `password`, `avatar`, `role` `['Superadmin', 'Admin']`, timestamps), model `App\Models\User`, `RoleMiddleware`, dan alur autentikasi existing di `AuthController`. **Jangan membuat ulang atau mengubah struktur yang sudah sesuai.**
- [ ] Pastikan `RoleMiddleware` (`role:Superadmin`, `role:Admin`) berjalan konsisten pada rute `routes/web.php` sesuai matriks hak akses `PRD.md`:
  - `Superadmin`: Apoteker Penanggung Jawab / Pemilik Apotek (akses penuh termasuk manajemen user `/user`).
  - `Admin`: Staf Kasir / Asisten Apoteker / Staf Gudang (operasional harian, ditolak `403` untuk `/user`).
- [ ] Pastikan label/keterangan role pada tampilan (`user/index.blade.php`, `user/create.blade.php`, `user/edit.blade.php`, `user/show.blade.php`, dan topbar *Quick Switch User*) informatif untuk konteks Apotek Digital tanpa merusak nilai enum `Superadmin` dan `Admin`.

### B. Pembaruan Logika CRUD User (`UserController`)
- [ ] Verifikasi `UserController` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) tetap mematuhi `rule.MD`:
  - Validasi `$request->validate([...], [...])` berbahasa Indonesia.
  - Penanganan upload avatar ke `storage/app/public/avatars` dengan pembersihan file lama dan *orphan file cleanup* saat `catch (Throwable $e)`.
  - Penanganan error menggunakan `report($e)` tanpa mengekspos `$e->getMessage()`.
  - Proteksi agar akun yang sedang login tidak dapat menghapus dirinya sendiri.
  - **Perlindungan Superadmin Terakhir**: Pastikan **Superadmin terakhir** tidak dapat dihapus (`destroy`) maupun diturunkan rolenya menjadi `Admin` (`update`)—jika jumlah user dengan `role = 'Superadmin'` tinggal 1, tolak penghapusan atau perubahan role menjadi `Admin` dengan pesan validasi/error Bahasa Indonesia.

### C. Pembuatan / Pembaruan Data Dummy via Seeder
- [ ] Perbarui `UserSeeder` menggunakan mekanisme idempoten seperti `User::updateOrCreate(['email' => ...], [...])` agar tidak menghasilkan akun duplikat ketika seeder dijalankan berulang kali. Sediakan data dummy representatif tiap role (misalnya 1–2 akun `Superadmin` sebagai Apoteker Penanggung Jawab dan 2–3 akun `Admin` sebagai Kasir/Staf Gudang).
- [ ] Perbarui `SettingSeeder` untuk mengisi identitas default **Apotek Digital** (`app_name`, `copyright`, `keywords`, `description`).
- [ ] Pastikan `DatabaseSeeder` memanggil `UserSeeder` dan `SettingSeeder` dengan idempoten atau bersih saat `migrate:fresh --seed`.

### D. Penyesuaian Visualisasi Data User pada Dashboard
- [ ] Periksa `DashboardController@index` dan `resources/views/dashboard/index.blade.php` dalam menampilkan ringkasan data pengguna (`totalUsers`, `superadminCount`, `adminCount`) serta grafik distribusi role menggunakan **Chart.js** sesuai pola existing.
- [ ] Pastikan seluruh tampilan menggunakan komponen `.dash-card`, Bahasa Indonesia, dan modal global (`#detailModal`, `#deleteModal`) di `layouts/app.blade.php`.

## 4. Kriteria Penerimaan (Acceptance Criteria) & Pengujian
1. Pengujian Pest mencakup seluruh skenario berikut dan lulus (`php artisan test`):
   - Login berhasil untuk akun `Superadmin` dan `Admin` hasil `UserSeeder`.
   - Pembatasan akses: pengguna dengan role `Admin` mendapat respons `403` saat mengakses `/user`.
   - Perlindungan Superadmin terakhir: penghapusan Superadmin terakhir dan penurunan role Superadmin terakhir menjadi `Admin` ditolak.
   - CRUD User (`Superadmin`) berjalan normal dengan validasi Bahasa Indonesia, SweetAlert2, `#detailModal`, dan `#deleteModal`.
   - Visualisasi dashboard menampilkan jumlah user per role dan grafik Chart.js secara akurat sesuai data hasil seeder.
2. Menjalankan `php artisan db:seed --class=UserSeeder` berulang kali tidak menimbulkan duplikasi akun maupun error unique email.
