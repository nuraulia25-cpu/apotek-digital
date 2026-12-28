# Task 6: Pengelolaan Mutasi Stok dan Pemantauan Kedaluwarsa / Stok Minimum

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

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
  - Penyesuaian tambah: menambah `stocks.quantity` dan membuat/menambah batch pada `medicine_expirations` (`purchase_item_id = null`, `status = 'active'`).
  - Penyesuaian kurang (obat rusak/hilang/pemusnahan kedaluwarsa): mengurangi `stocks.quantity` dan `medicine_expirations.remaining_quantity` (pada batch yang dipilih) dengan pembaruan bersyarat atomik (`WHERE ... >= ?`).
  - Wajib mencatat `stock_before`, `stock_after`, `user_id`, dan `notes` (alasan penyesuaian wajib diisi) ke `stock_mutations`.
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
2. Penyesuaian stok hanya bisa dilakukan oleh `Superadmin` (`Admin` ditolak `403`), wajib menyertakan alasan, dan memperbarui `stocks` serta `medicine_expirations` secara konsisten.
3. Halaman `/inventory/alerts` menampilkan daftar obat stok minimum dan batch kedaluwarsa/mendekati kedaluwarsa secara akurat sesuai filter periode.
