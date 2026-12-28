# Task 5: Transaksi Penjualan (`sales`, `sale_items`, `sale_item_batches`) dengan Prinsip FEFO

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Membangun modul transaksi **Penjualan Obat / Kasir (`sales`, `sale_items`)** beserta tabel pelacakan alokasi batch **`sale_item_batches`** yang menerapkan prinsip **FEFO (*First Expired, First Out*)**, strategi konsistensi stok SQLite, cetak struk, dan pembatalan penjualan yang mengembalikan stok ke batch asal secara presisi.

## 2. Ketergantungan
- Selesai **Task 2** (`customers`), **Task 3** (`medicines`, `stocks`), dan **Task 4** (`medicine_expirations`, `stock_mutations`).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Migration & Model (Sesuai Urutan Ketergantungan FK di `PRD.md`)
- [ ] Buat migration `create_sales_table`: `id` (PK), `invoice_number` (UK), `customer_id` (FK → `customers.id`, nullable, `nullOnDelete`), `user_id` (FK → `users.id`, `restrictOnDelete`), `sale_date` (datetime), `subtotal` (decimal 15,2), `discount` (decimal 15,2, default `0`), `total_amount` (decimal 15,2), `paid_amount` (decimal 15,2), `change_amount` (decimal 15,2), `payment_method` (enum `tunai`, `transfer`, `qris`), `transaction_status` (enum `active`, `cancelled`, default `active`), `cancelled_at` (timestamp, nullable), `cancelled_by` (FK → `users.id`, nullable, `restrictOnDelete`), `cancellation_reason` (text, nullable), `notes` (text, nullable), timestamps.
- [ ] Buat migration `create_sale_items_table`: `id` (PK), `sale_id` (FK, `cascadeOnDelete`), `medicine_id` (FK, `restrictOnDelete`), `quantity` (integer), `unit_price` (decimal 15,2), `subtotal` (decimal 15,2), timestamps.
- [ ] Buat migration `create_sale_item_batches_table` (**setelah** `sale_items` dan `medicine_expirations`): `id` (PK), `sale_item_id` (FK → `sale_items.id`, `restrictOnDelete`), `medicine_expiration_id` (FK → `medicine_expirations.id`, `restrictOnDelete`), `quantity` (integer), timestamps, serta **composite unique constraint `unique(['sale_item_id', 'medicine_expiration_id'])`**.
- [ ] Buat Model `Sale`, `SaleItem`, dan `SaleItemBatch` (`#[Fillable]`, `casts()`, relasi lengkap).

### B. Controller, Prinsip FEFO & Konsistensi Stok SQLite (`SaleController`)
- [ ] Daftarkan route penjualan di `routes/web.php` (buat, lihat, cetak struk untuk `Superadmin` dan `Admin`; pembatalan khusus `Superadmin`).
- [ ] Pada `store` di dalam `DB::transaction(..., attempts: 3)`:
  - Validasi ulang stok di dalam transaksi: `stocks.quantity >= quantity` dan total `medicine_expirations.remaining_quantity` (untuk `status = 'active'` dan `expired_date >= today()`) `>= quantity`.
  - Hitung ulang `subtotal`, `total_amount`, dan `change_amount` di server (validasi `paid_amount >= total_amount`).
  - Simpan `sales` (`transaction_status = 'active'`) dan `sale_items`.
  - **Alokasi FEFO**: Ambil batch aktif (`status = 'active'`) yang belum kedaluwarsa (`expired_date >= today()`) urut `expired_date ASC, id ASC`—**pastikan batch yang sudah kedaluwarsa (`expired_date < today()`) atau berstatus `cancelled` tidak dapat digunakan untuk penjualan baru**. Kurangi `remaining_quantity` secara bersyarat atomik (`WHERE id = ? AND status = 'active' AND remaining_quantity >= ?`) dan simpan rincian ke `sale_item_batches`.
  - Kurangi `stocks.quantity` secara bersyarat atomik (`WHERE id = ? AND quantity >= ?`), cek *affected rows*.
  - Catat ke `stock_mutations` (`type = 'out'`, `reference_type = 'sale'`, `reference_id = sale.id`).
- [ ] Pada pembatalan penjualan (khusus `Superadmin`, bukan *hard delete*):
  - Wajib isi `cancellation_reason`, dijalankan di dalam `DB::transaction(..., attempts: 3)`.
  - **Tolak pembatalan** apabila `sales.transaction_status` sudah berstatus `cancelled`.
  - Validasi ulang di dalam transaksi: pastikan `sales.transaction_status === 'active'` dan seluruh alokasi `sale_item_batches` terkait tersedia/valid sebelum pembalikan dieksekusi.
  - Kembalikan `medicine_expirations.remaining_quantity` **tepat ke batch asal** berdasarkan `sale_item_batches` (bukan ke batch lain).
  - Tambah kembali `stocks.quantity`.
  - **Jangan hapus** `stock_mutations` maupun `sale_item_batches`; tambahkan entri mutasi pembalikan (`reference_type = 'sale_cancellation'`, `reference_id = sale.id`).
  - Ubah `sales.transaction_status = 'cancelled'`, isi `cancelled_at`, `cancelled_by`, dan `cancellation_reason`.

### C. Views, Cetak Struk & Seeder
- [ ] Buat view `resources/views/sale/{index,create,show,print}.blade.php` sesuai `rule.MD` (kasir multi-item, info stok layak jual, tampilan struk siap cetak).
- [ ] Tambahkan menu **Penjualan Obat / Kasir** di bawah grup **Transaksi** pada sidebar `layouts/app.blade.php`.
- [ ] Buat `SaleSeeder` berisi minimal 5 transaksi penjualan dummy yang mengeksekusi alokasi FEFO nyata ke `sale_item_batches`, `stocks`, dan `stock_mutations`, lalu daftarkan ke `DatabaseSeeder`.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Penjualan memotong batch dengan `expired_date` terdekat terlebih dahulu (FEFO), melewati batch kedaluwarsa/cancelled, dan mencatat alokasi per batch di `sale_item_batches`.
2. Tidak ada alokasi ganda `(sale_item_id, medicine_expiration_id)` di `sale_item_batches`.
3. Pembatalan penjualan yang sudah berstatus `cancelled` ditolak; pembatalan penjualan aktif memvalidasi `sale_item_batches`, mengembalikan stok tepat ke batch asal, mengisi `cancelled_at`/`cancelled_by`/`cancellation_reason`, dan menambah mutasi pembalikan tanpa menghapus riwayat `stock_mutations`.
4. Transaksi bersamaan di SQLite tidak pernah menghasilkan stok negatif.
