# Task 2: Master Data Kategori Obat, Supplier, dan Pelanggan

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Membangun tiga modul master data independen sesuai `PRD.md`: **Kategori Obat (`categories`)**, **Data Supplier (`suppliers`)**, dan **Data Pelanggan (`customers`)** dengan standar CRUD `rule.MD`.

## 2. Ketergantungan
- Selesai **Task 1** (Autentikasi, role `Superadmin` & `Admin`).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Migration & Model (Sesuai Urutan Ketergantungan FK di `PRD.md`)
- [ ] Buat migration `create_categories_table`: `id` (PK), `name` (UK), `description` (nullable), timestamps.
- [ ] Buat migration `create_suppliers_table`: `id` (PK), `code` (UK), `name`, `contact_person`, `phone`, `email` (nullable), `address` (nullable), `is_active` (boolean, default `true`), timestamps.
- [ ] Buat migration `create_customers_table`: `id` (PK), `code` (UK), `name`, `phone` (nullable), `address` (nullable), `birth_date` (date, nullable), `notes` (nullable), timestamps.
- [ ] Buat Model `Category`, `Supplier`, dan `Customer` menggunakan attribute Laravel 13 `#[Fillable([...])]` dan `casts()` (misal `is_active => 'boolean'`, `birth_date => 'date'`), serta tegaskan definisi relasi:
  - `Category`: `hasMany(Medicine::class)`
  - `Supplier`: `hasMany(Purchase::class)`
  - `Customer`: `hasMany(Sale::class)`

### B. Routing & Hak Akses (`routes/web.php`)
- [ ] Daftarkan resource route di dalam grup `auth`:
  - `Route::resource('/category', CategoryController::class)` (akses penuh `Superadmin`; `Admin` hanya `index` & `show`).
  - `Route::resource('/supplier', SupplierController::class)` (akses penuh `Superadmin`; `Admin` hanya `index` & `show`).
  - `Route::resource('/customer', CustomerController::class)` (akses penuh `Superadmin` dan `Admin`).

### C. Resource Controller (`CategoryController`, `SupplierController`, `CustomerController`)
- [ ] Implementasikan 7 method resource standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding.
- [ ] Validasi `$request->validate([...], [...])` berbahasa Indonesia, gunakan `Rule::unique(...)->ignore(...)` saat `update`.
- [ ] Proteksi penghapusan (*restrict delete*):
  - Tolak penghapusan `Category` yang masih memiliki data `Medicine`.
  - Tolak penghapusan `Supplier` yang sudah memiliki riwayat `Purchase`.
  - **Tolak penghapusan `Customer` yang sudah memiliki riwayat penjualan (`Sale`)** pada level aplikasi/controller, dan tampilkan pesan error ramah pengguna berbahasa Indonesia.
- [ ] Bungkus mutasi data dengan `try ... catch (Throwable $e)` dan `report($e)`.

### D. Views & Navigasi Sidebar
- [ ] Buat view `index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php` pada `resources/views/category/`, `supplier/`, dan `customer/` mengikuti pola `.dash-card`, DataTables (`.datatable`), Parsley.js, `#detailModal`, dan `#deleteModal` sesuai `rule.MD`.
- [ ] Tambahkan grup menu **Master Data** (Kategori Obat, Data Supplier, Data Pelanggan) pada sidebar `resources/views/layouts/app.blade.php` sesuai hak akses role.

### E. Data Dummy Seeder
- [ ] Buat `CategorySeeder`, `SupplierSeeder`, dan `CustomerSeeder` berisi data dummy realistis apotek (minimal 5 kategori obat, 5 supplier PBF, dan 5 pelanggan) serta daftarkan ke `DatabaseSeeder`.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. CRUD Kategori, Supplier, dan Pelanggan berfungsi penuh dengan validasi Bahasa Indonesia dan notifikasi SweetAlert2.
2. `#detailModal` dan `#deleteModal` berfungsi tanpa duplikasi script modal di view.
3. Hak akses `Admin` dan `Superadmin` sesuai matriks `PRD.md`: `Admin` pada `/category` dan `/supplier` hanya dapat melihat (*read-only*, ditolak `403` untuk create/edit/delete), sedangkan `/customer` dapat diakses penuh oleh `Admin` dan `Superadmin`.
4. Penghapusan `Category`, `Supplier`, atau `Customer` yang masih memiliki relasi data/riwayat transaksi ditolak dengan pesan yang jelas.
5. Data dummy hasil seeder tampil rapi di DataTables.
