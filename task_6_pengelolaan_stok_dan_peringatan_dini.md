# Task 6: Pengelolaan Mutasi Stok dan Pemantauan Kedaluwarsa / Stok Minimum

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Membangun modul **Riwayat Mutasi & Penyesuaian Stok (`stock_mutations`)** serta modul **Pemantauan Kedaluwarsa & Peringatan Stok Minimum** (`medicine_expirations` & `stocks`) lengkap dengan indikator peringatan dini pada antarmuka aplikasi.

## 2. Ketergantungan
- Selesai **Task 3** (`medicines`, `stocks`), **Task 4** (`medicine_expirations`, `stock_mutations`), dan **Task 5** (`sales`).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Modul Mutasi & Penyesuaian Stok (`StockMutationController`)
- [ ] Daftarkan route `/stock-mutation` di `routes/web.php`:
  - `index` & `show`: dapat diakses `Superadmin` dan `Admin` untuk melihat riwayat audit pergerakan stok (`in`, `out`, `adjustment`).
  - `create` & `store` (Penyesuaian Stok / *Stock Opname*): khusus `role:Superadmin`.
- [ ] Implementasikan logika penyesuaian stok di dalam `DB::transaction(..., attempts: 3)`:
  - **Penyesuaian Tambah**: wajib menyertakan input **`batch_number` (nomor batch)**, **`expired_date` (tanggal kedaluwarsa)**, **`quantity` (jumlah)**, dan `notes` (catatan/alasan)—tanpa perlu input harga pokok:
    - Penggabungan hanya boleh dilakukan ke batch `active` dengan kombinasi `(medicine_id, batch_number, expired_date)` yang sama **serta `purchase_item_id = null`** (agar stok hasil penyesuaian manual tidak tercampur dengan batch yang berasal dari transaksi pembelian); jika ditemukan, tambahkan `quantity` ke batch tersebut (`initial_quantity` dan `remaining_quantity` bertambah sebesar `quantity`).
    - Jika batch yang cocok berasal dari transaksi pembelian (`purchase_item_id` terisi / tidak `null`) **atau** belum ada batch yang cocok sama sekali, buat record batch baru pada `medicine_expirations` dengan `purchase_item_id = null`, `status = 'active'`, `initial_quantity = quantity`, dan `remaining_quantity = quantity`.
    - Dengan pemisahan ini, pembatalan pembelian tetap hanya memengaruhi batch yang berasal dari `purchase_items` terkait (`purchase_item_id` terisi).
    - Tambahkan `stocks.quantity` sebesar `quantity`.
  - **Penyesuaian Kurang** (obat rusak/hilang/pemusnahan kedaluwarsa): wajib memvalidasi bahwa batch yang dipilih benar milik obat terkait (`medicine_expiration.medicine_id === medicine_id`), berstatus `active`, dan memiliki `remaining_quantity >= quantity`; mengurangi `stocks.quantity` dan `medicine_expirations.remaining_quantity` dengan pembaruan bersyarat atomik (`WHERE ... >= ?`).
  - **Konsistensi Total Stok**: pastikan `stocks.quantity` selalu konsisten dengan total `remaining_quantity` seluruh batch `active` milik obat tersebut di `medicine_expirations`.
  - **Pertahankan Audit `stock_mutations`**: setiap penyesuaian wajib mencatat `stock_before`, `stock_after`, `user_id`, dan `notes` tanpa pernah menghapus riwayat mutasi sebelumnya.
- [ ] Buat view `resources/views/stock_mutation/{index,create,show}.blade.php` sesuai `rule.MD`.

### B. Modul Pemantauan Kedaluwarsa & Stok Minimum (`InventoryAlertController`)
- [ ] Daftarkan route `/inventory/alerts` di `routes/web.php` (akses `Superadmin` dan `Admin`).
- [ ] Tampilkan 2 tab/bagian utama pada `resources/views/inventory/alerts.blade.php`:
  1. **Peringatan Stok Minimum**: daftar obat dengan `stocks.quantity <= stocks.min_stock` (status *Stok Habis* dan *Stok Menipis*).
  2. **Pemantauan Kedaluwarsa**: daftar batch `medicine_expirations` dengan `status = 'active'` dan `remaining_quantity > 0`, dilengkapi filter rentang waktu (**Sudah Kedaluwarsa**, **≤ 7 Hari**, **≤ 30 Hari**, **≤ 60 Hari**, **≤ 90 Hari**).
- [ ] Tambahkan badge penghitung peringatan dini pada sidebar/topbar `layouts/app.blade.php` (misal via View Composer atau helper ringkas yang tetap ringan).

### C. Navigasi Sidebar & Seeder Skenario Peringatan
- [ ] Tambahkan grup menu **Inventaris & Peringatan** (Stok & Mutasi Obat, Pemantauan Kedaluwarsa & Stok Minimum) pada sidebar `layouts/app.blade.php`.
- [ ] Pastikan seeder (atau `InventoryAlertSeeder` tambahan) menyediakan data dummy batch yang sudah kedaluwarsa, batch mendekati kedaluwarsa (≤ 30 hari), dan obat dengan stok di bawah minimum agar halaman pemantauan langsung tervisualisasi dengan baik.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Riwayat mutasi stok menampilkan seluruh pergerakan dari pembelian, penjualan, pembatalan, dan penyesuaian secara kronologis.
2. Penyesuaian stok hanya bisa dilakukan oleh `Superadmin` (`Admin` ditolak `403`), wajib menyertakan alasan, mewajibkan `batch_number`/`expired_date`/`quantity` untuk penyesuaian tambah (hanya menggabungkan ke batch `active` dengan `(medicine_id, batch_number, expired_date)` yang sama dan `purchase_item_id = null`, atau membuat batch baru dengan `purchase_item_id = null` jika belum ada / batch yang cocok berasal dari pembelian, serta memperbarui `initial_quantity` dan `remaining_quantity` dengan benar), memvalidasi kepemilikan batch & `remaining_quantity` untuk penyesuaian kurang, menjaga `stocks.quantity` selalu konsisten dengan total `remaining_quantity` seluruh batch aktif, dan mencatat seluruh perubahan ke `stock_mutations`.
3. Halaman `/inventory/alerts` menampilkan daftar obat stok minimum dan batch kedaluwarsa/mendekati kedaluwarsa secara akurat sesuai filter periode.
