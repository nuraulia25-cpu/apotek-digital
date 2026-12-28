# Task 7: Dashboard Analitik Apotek, Laporan Transaksi/Stok, dan Pengujian Akhir

> **INSTRUKSI WAJIB KEPATUHAN:**
> Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.MD`, `PRD.md`**, serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` tanpa membuat pola baru.

---

## 1. Tujuan Task
Memperkaya **Dashboard** dengan KPI & grafik operasional apotek, membangun modul **Laporan Pembelian, Penjualan, dan Stok** (beserta tampilan cetak), serta melengkapi pengujian otomatis menggunakan **Pest** untuk seluruh alur kritikal.

## 2. Ketergantungan
- Selesai **Task 1** s.d. **Task 6** (seluruh master data, transaksi pembelian/penjualan, stok, batch kedaluwarsa, dan seeder sudah tersedia).

## 3. Cakupan & Rincian Pekerjaan Terukur

### A. Pembaruan Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- [ ] Pertahankan kartu/grafik user existing dari Task 1 dan tambahkan metrik operasional apotek:
  - KPI Cards: Total Jenis Obat, Total Unit Stok (`SUM(stocks.quantity)`), Penjualan Hari Ini & Bulan Ini, Pembelian Bulan Ini, Jumlah Obat Stok Minimum (`stocks.quantity <= stocks.min_stock`), Jumlah Batch **Mendekati Kedaluwarsa** (`status = 'active'`, `remaining_quantity > 0`, `today() <= expired_date <= today() + 30 hari`), dan Jumlah Batch **Kedaluwarsa** (`status = 'active'`, `remaining_quantity > 0`, `expired_date < today()`).
  - Grafik Chart.js: Tren Penjualan vs Pembelian (7 hari atau bulanan) dan Distribusi Obat per Kategori.
  - Tabel Prioritas: 5 obat dengan stok paling kritis (`stocks.quantity <= stocks.min_stock`) serta daftar 5 batch aktif (`status = 'active'`, `remaining_quantity > 0`) yang sudah kedaluwarsa (`expired_date < today()`) atau mendekati kedaluwarsa (`today() <= expired_date <= today() + 30 hari`), dengan tautan langsung ke `/inventory/alerts`.
- [ ] **Aturan Agregasi**: Pastikan seluruh perhitungan omzet penjualan dan total pembelian pada Dashboard **hanya** menghitung transaksi dengan `transaction_status = 'active'` (mengecualikan `cancelled`).

### B. Modul Laporan (`ReportController`)
- [ ] Daftarkan route laporan di `routes/web.php` (akses `Superadmin` dan `Admin`):
  - `GET /report/purchase` (Laporan Pembelian)
  - `GET /report/sale` (Laporan Penjualan)
  - `GET /report/stock` (Laporan Stok & Kedaluwarsa)
- [ ] Implementasikan filter & tampilan cetak (*Print View*):
  - **Laporan Pembelian**: filter rentang tanggal, supplier, status pembayaran (`lunas`/`hutang`), dan status transaksi (`active`/`cancelled`); menampilkan informasi **tanggal pembelian, daftar obat & jumlah, supplier, total transaksi, serta status transaksi (`transaction_status`)**. Agregasi total nilai pembelian hanya menghitung transaksi berstatus `transaction_status = 'active'`.
  - **Laporan Penjualan**: filter rentang tanggal, kasir, pelanggan, metode pembayaran, dan status transaksi (`active`/`cancelled`); menampilkan informasi **tanggal penjualan, daftar obat & jumlah, pelanggan, total transaksi, serta status transaksi (`transaction_status`)**. Agregasi total omzet dan diskon hanya menghitung transaksi berstatus `transaction_status = 'active'`.
  - **Laporan Stok**: menampilkan posisi `stocks` (`quantity`, `min_stock`, status stok) serta rincian batch aktif `medicine_expirations` (nomor batch, tanggal kedaluwarsa, sisa stok batch), dengan filter kategori dan status stok.
- [ ] Tambahkan grup menu **Laporan** pada sidebar `resources/views/layouts/app.blade.php`.

### C. Pengujian Otomatis (Pest) & Verifikasi Akhir
- [ ] Lengkapi Feature Tests di `tests/Feature/` untuk memverifikasi:
  - Integritas 1-to-1 `medicines` ↔ `stocks`.
  - Pembelian → pembuatan batch `medicine_expirations`, penambahan `stocks`, dan `stock_mutations`.
  - Penjualan FEFO → pengurangan batch terdekat, pencatatan `sale_item_batches`, dan validasi stok kurang.
  - Pembatalan pembelian & penjualan → pembalikan stok/batch yang tepat, pengisian `cancelled_at`/`cancelled_by`/`cancellation_reason`, dan non-penghapusan `stock_mutations`.
  - Peringatan stok minimum, kedaluwarsa, RBAC (`403` untuk `Admin`), serta pengecualian transaksi `cancelled` pada laporan.
- [ ] Jalankan `php artisan test` dan pastikan seluruh test lulus.

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Dashboard menampilkan KPI, grafik Chart.js, dan tabel prioritas secara akurat berdasarkan data seeder aktif (`transaction_status = 'active'`), termasuk pemisahan statistik batch mendekati kedaluwarsa (`today() <= expired_date <= today() + 30 hari`) dan batch kedaluwarsa (`expired_date < today()`) untuk batch aktif dengan `remaining_quantity > 0`.
2. Laporan Pembelian, Penjualan, dan Stok menampilkan informasi tanggal, obat, jumlah, supplier/pelanggan, total transaksi, dan status transaksi secara lengkap, mendukung filter & cetak (*print-friendly*), serta mengecualikan transaksi `cancelled` dari agregasi total.
3. Seluruh test suite Pest (`php artisan test`) lulus tanpa error.
