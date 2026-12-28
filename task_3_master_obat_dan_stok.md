# Task 3: Master Data Obat (`medicines`) dan Stok Terpusat (`stocks`)

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Membangun modul **Data Obat (`medicines`)** dan tabel **Stok (`stocks`)** dengan relasi 1-to-1 (`medicine_id` unik) sesuai `PRD.md`, di mana `medicines` menyimpan katalog & harga obat sedangkan `stocks` menyimpan jumlah stok terkini dan stok minimum.

## 2. Ketergantungan
- Selesai **Task 2** (tabel `categories` sudah tersedia).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Migration & Model (Sesuai Urutan FK di `PRD.md`)
- [ ] Buat migration `create_medicines_table` (setelah `categories`): `id` (PK), `category_id` (FK → `categories.id`, `restrictOnDelete`), `code` (UK), `name`, `unit`, `purchase_price` (decimal 15,2), `selling_price` (decimal 15,2), `image` (nullable), `description` (nullable), timestamps. *(Tanpa kolom `stock`, `min_stock`, `batch_number`, `expired_date`)*.
- [ ] Buat migration `create_stocks_table` (setelah `medicines`): `id` (PK), `medicine_id` (FK → `medicines.id`, **UNIQUE**, `cascadeOnDelete`), `quantity` (integer, default `0`), `min_stock` (integer, default `0`), timestamps.
- [ ] Buat Model `Medicine` (`#[Fillable]`, `casts()`, relasi `belongsTo(Category::class)`, `hasOne(Stock::class)`, `hasMany(MedicineExpiration::class)`) dan Model `Stock` (`#[Fillable]`, `belongsTo(Medicine::class)`).

### B. Routing, Controller & Logika Bisnis (`MedicineController`)
- [ ] Daftarkan `Route::resource('/medicine', MedicineController::class)` (akses penuh `Superadmin`; `Admin` dapat melihat daftar & detail).
- [ ] Saat `store` obat baru: pembuatan `Medicine` dan `Stock` **wajib bersifat atomik dalam satu transaksi** (`DB::transaction(..., attempts: 3)`) untuk menyimpan record `medicines` sekaligus otomatis membuat tepat satu record `stocks` dengan **`quantity` awal wajib bernilai `0`** (agar konsisten dengan total `remaining_quantity` batch pada `medicine_expirations`) dan `min_stock` sesuai input form. Penambahan stok awal/batch dilakukan melalui transaksi pembelian atau penyesuaian stok.
- [ ] Saat `update`: perbarui data `medicines` dan `stocks.min_stock` secara konsisten. **Perubahan jumlah stok (`stocks.quantity`) tidak boleh dilakukan melalui CRUD master obat** (hanya melalui transaksi pembelian, penjualan, atau penyesuaian stok).
- [ ] Kelola upload gambar kemasan obat ke `storage/app/public/medicines` sesuai standar `rule.MD` (hapus gambar lama saat update berhasil, hapus *orphan file* saat gagal).
- [ ] Proteksi `destroy`: **tolak penghapusan obat** jika memiliki riwayat pembelian (`purchase_items`), riwayat penjualan (`sale_items`), batch kedaluwarsa (`medicine_expirations`), atau mutasi stok (`stock_mutations`).

### C. Views & Navigasi Sidebar
- [ ] Buat `resources/views/medicine/{index,create,edit,show}.blade.php` sesuai `rule.MD`.
- [ ] Pada `index.blade.php` dan `show.blade.php`: tampilkan stok terkini & stok minimum dari relasi `stock` dengan badge status visual:
  - **Stok Habis** (merah) jika `quantity == 0`
  - **Stok Menipis** (kuning) jika `0 < quantity <= min_stock`
  - **Stok Aman** (hijau) jika `quantity > min_stock`
- [ ] Tambahkan menu **Data Obat** di bawah grup **Master Data** pada sidebar `layouts/app.blade.php`.

### D. Data Dummy Seeder
- [ ] Buat `MedicineSeeder` yang membuat minimal 10–15 data obat realistis beserta record `stocks` terkait dengan **`quantity = 0`** dan variasi `min_stock` (pengisian saldo stok & batch dilakukan melalui `PurchaseSeeder` / penyesuaian stok agar selalu sinkron dengan `medicine_expirations`), lalu daftarkan ke `DatabaseSeeder`.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Tabel `medicines` tidak memiliki kolom `stock` dan `min_stock`; setiap record `medicines` memiliki tepat satu record `stocks` dengan `medicine_id` unik, `quantity` awal bernilai `0` saat obat baru dibuat, dan keduanya dibuat secara atomik dalam satu transaksi.
2. Jumlah stok (`stocks.quantity`) tidak dapat diubah melalui form edit master obat.
3. Penghapusan obat ditolak apabila obat sudah memiliki riwayat `purchase_items`, `sale_items`, `medicine_expirations`, atau `stock_mutations`.
4. Upload gambar, modal detail `#detailModal`, konfirmasi hapus `#deleteModal`, dan validasi Parsley.js + server-side Bahasa Indonesia berjalan sesuai `rule.MD`.
5. Badge status stok tampil akurat sesuai perbandingan `stocks.quantity` dan `stocks.min_stock`.
