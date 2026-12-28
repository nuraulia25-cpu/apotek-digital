# Task 4: Transaksi Pembelian (`purchases`, `purchase_items`) & Pencatatan Batch (`medicine_expirations`)

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Membangun modul transaksi **Pembelian Obat dari Supplier (`purchases` & `purchase_items`)**, pencatatan batch & kedaluwarsa (`medicine_expirations`), pencatatan audit mutasi stok (`stock_mutations`), serta mekanisme pembatalan pembelian yang aman dan konsisten di SQLite.

## 2. Ketergantungan
- Selesai **Task 2** (`suppliers`, `users`) dan **Task 3** (`medicines`, `stocks`).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Migration & Model (Sesuai Urutan Ketergantungan FK di `PRD.md`)
- [ ] Buat migration `create_purchases_table`: `id` (PK), `invoice_number` (UK), `supplier_id` (FK, `restrictOnDelete`), `user_id` (FK, `restrictOnDelete`), `purchase_date` (date), `total_amount` (decimal 15,2), `status` (enum `lunas`, `hutang`), `transaction_status` (enum `active`, `cancelled`, default `active`), `cancelled_at` (timestamp, nullable), `cancelled_by` (FK → `users.id`, nullable, `restrictOnDelete`), `cancellation_reason` (text, nullable), `notes` (text, nullable), timestamps.
- [ ] Buat migration `create_purchase_items_table`: `id` (PK), `purchase_id` (FK, `cascadeOnDelete`), `medicine_id` (FK, `restrictOnDelete`), `quantity` (integer), `unit_price` (decimal 15,2), `subtotal` (decimal 15,2), timestamps. *(Tanpa duplikasi kolom batch/kedaluwarsa)*.
- [ ] Buat migration `create_medicine_expirations_table` (**setelah** `purchase_items`): `id` (PK), `medicine_id` (FK, `restrictOnDelete`), `purchase_item_id` (FK → `purchase_items.id`, **UNIQUE**, nullable, `restrictOnDelete`), `batch_number` (string), `expired_date` (date), `initial_quantity` (integer), `remaining_quantity` (integer), `status` (enum `active`, `cancelled`, default `active`), timestamps.
- [ ] Buat migration `create_stock_mutations_table`: `id` (PK), `medicine_id` (FK, `restrictOnDelete`), `user_id` (FK, `restrictOnDelete`), `type` (enum `in`, `out`, `adjustment`), `quantity` (integer), `stock_before` (integer), `stock_after` (integer), `reference_type` (string, nullable), `reference_id` (bigint, nullable), `notes` (text, nullable), timestamps.
- [ ] Buat Model `Purchase`, `PurchaseItem`, `MedicineExpiration`, dan `StockMutation` (`#[Fillable]`, `casts()`, relasi lengkap).

### B. Controller & Logika Transaksi (`PurchaseController`)
- [ ] Daftarkan route pembelian di `routes/web.php` (akses buat & lihat untuk `Superadmin` dan `Admin`; pembatalan khusus `Superadmin`).
- [ ] Pada `store`:
  - Validasi setiap item pembelian wajib memiliki `batch_number` (`required`, `string`, `max:255`) dan `expired_date` (`required`, `date`, `after:purchase_date`) sehingga **tanggal kedaluwarsa wajib lebih besar dari tanggal pembelian** (`expired_date > purchase_date`), dengan pesan error Bahasa Indonesia.
  - Jalankan dalam `DB::transaction(..., attempts: 3)` untuk menyimpan `purchases` (`transaction_status = 'active'`), `purchase_items`, membuat **tepat satu** record batch pada `medicine_expirations` yang terhubung melalui `purchase_item_id` (`status = 'active'`, `initial_quantity = quantity`, `remaining_quantity = quantity`), menambah `stocks.quantity`, dan mencatat `stock_mutations` (`type = 'in'`).
- [ ] Pada pembatalan transaksi (bukan *hard delete*, mengikuti mekanisme transaksi SQLite di `PRD.md`):
  - Wajib input `cancellation_reason`, hanya untuk `Superadmin`.
  - **Tolak pembatalan** apabila `purchases.transaction_status` sudah berstatus `cancelled`.
  - Seluruh proses pembatalan pembelian **wajib dijalankan dalam satu `DB::transaction(..., attempts: 3)`**, meliputi validasi ulang batch, perubahan status batch, pengurangan stok, pencatatan mutasi pembalikan, dan pembaruan status pembelian. Apabila salah satu proses gagal, seluruh perubahan **wajib dibatalkan melalui mekanisme rollback** agar jumlah stok dan riwayat transaksi tetap konsisten:
    - Validasi ulang di dalam transaksi: verifikasi jumlah (`remaining_quantity == initial_quantity`) dan status (`status === 'active'`) seluruh batch `medicine_expirations` yang terhubung dengan `purchase_items` transaksi tersebut sebelum pembatalan dieksekusi.
    - Pertahankan seluruh riwayat batch: record `medicine_expirations` tidak dihapus, melainkan diubah menjadi `status = 'cancelled'` dan `remaining_quantity = 0`.
    - Kurangi `stocks.quantity` secara bersyarat atomik (`WHERE id = ? AND quantity >= ?` dengan pengecekan *affected rows*).
    - **Pertahankan seluruh riwayat `stock_mutations`**: jangan hapus mutasi lama; tambahkan entri mutasi pembalikan (`reference_type = 'purchase_cancellation'`, `reference_id = purchase.id`).
    - Ubah `purchases.transaction_status = 'cancelled'`, isi `cancelled_at`, `cancelled_by`, dan `cancellation_reason`.

### C. Views, Navigasi & Seeder
- [ ] Buat view `resources/views/purchase/{index,create,show}.blade.php` (form multi-item dinamis dengan Select2 di mana **setiap baris item wajib memiliki input `batch_number` dan `expired_date`**, badge status pembayaran & status transaksi, serta aksi pembatalan dengan alasan).
- [ ] Tambahkan menu **Pembelian Obat** di bawah grup **Transaksi** pada sidebar `layouts/app.blade.php`.
- [ ] Buat `PurchaseSeeder` berisi minimal 5 transaksi pembelian dummy (termasuk variasi batch kedaluwarsa dekat dan jauh agar konsisten mengisi `stocks`, `medicine_expirations`, dan `stock_mutations`) serta daftarkan ke `DatabaseSeeder`.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Setiap baris item pada form pembelian memiliki input `batch_number` dan `expired_date`, tervalidasi dengan aturan `expired_date > purchase_date`, menghasilkan **tepat satu** record batch di `medicine_expirations` yang terhubung melalui `purchase_item_id` unik, menambah `stocks.quantity`, dan mencatat `stock_mutations`.
2. Transaksi pembelian yang sudah memengaruhi stok tidak dapat dihapus langsung; seluruh proses pembatalan berjalan atomik dalam satu `DB::transaction(..., attempts: 3)` (validasi batch, perubahan status batch menjadi `cancelled` & `remaining_quantity = 0`, pengurangan stok, pencatatan mutasi pembalikan tanpa menghapus `stock_mutations`, dan pembaruan `transaction_status = 'cancelled'`) dan melakukan **rollback penuh** apabila ada satu langkah yang gagal sehingga stok dan riwayat transaksi tetap konsisten.
3. Pembatalan pembelian yang sudah berstatus `cancelled` ditolak, dan pembatalan ditolak jika ada batch terkait yang sudah terpakai (`remaining_quantity < initial_quantity`) atau tidak berstatus `active`.
