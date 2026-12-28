# Product Requirements Document (PRD) — Apotek Digital

| Metadata Dokumen | Keterangan |
| :--- | :--- |
| **Nama Produk** | Apotek Digital |
| **Versi Dokumen** | 1.1 (Revisi Skema Stok & Pelacakan Kedaluwarsa FEFO) |
| **Tanggal** | 28 Desember 2026 |
| **Penyusun** | Senior Product Manager & Tech Lead |
| **Stack Teknologi** | PHP 8.3+, Laravel 13, SQLite, Laravel NiceDash (NiceAdmin Bootstrap 5.3) |
| **Lokalisasi & Zona Waktu** | Bahasa Indonesia (`id` / `id_ID`), `Asia/Makassar` (WITA) |

---

## 1. Ringkasan Eksekutif & Visi Produk

### 1.1 Latar Belakang
Pengelolaan apotek secara manual atau menggunakan pencatatan terpisah rentan menimbulkan kesalahan stok (*stock discrepancy*), keterlambatan deteksi obat yang hampir habis, serta kerugian akibat obat kedaluwarsa (*expired*) yang tidak terpantau. **Apotek Digital** hadir sebagai sistem manajemen apotek berbasis web yang terintegrasi untuk mendigitalisasi seluruh alur operasional—mulai dari pengadaan obat dari supplier, penjualan ke pelanggan, pengendalian stok terpusat, pelacakan batch dan tanggal kedaluwarsa dengan prinsip **FEFO (*First Expired, First Out*)**, hingga pelaporan manajerial.

### 1.2 Tujuan Produk
1. **Akurasi Inventaris Real-Time**: Memastikan setiap transaksi pembelian, penjualan, dan penyesuaian stok memperbarui tabel `stocks` serta sisa batch pada `medicine_expirations` secara atomik dan tercatat dalam riwayat mutasi.
2. **Mitigasi Risiko Kedaluwarsa & Kekosongan Stok**: Menyediakan sistem peringatan dini otomatis berdasarkan `stocks.min_stock` dan `medicine_expirations.expired_date`, serta menerapkan pengeluaran stok berbasis **FEFO**.
3. **Efisiensi Operasional Kasir & Gudang**: Mempercepat proses input transaksi pembelian dan penjualan dengan antarmuka responsif berbasis Bootstrap 5.3 dan komponen tabel interaktif.
4. **Transparansi & Pelaporan**: Menyediakan laporan pembelian, penjualan, dan kondisi stok yang akurat serta siap cetak untuk pengambilan keputusan.

### 1.3 Ruang Lingkup Produk
Aplikasi mencakup modul-modul berikut yang dibangun di atas *starter kit* **Laravel NiceDash**:
- **Master Data**: Kategori Obat (`categories`), Data Obat (`medicines`), Data Supplier (`suppliers`), dan Data Pelanggan (`customers`).
- **Transaksi**: Pembelian Obat (`purchases` & `purchase_items`) dan Penjualan Obat (`sales` & `sale_items`).
- **Inventaris & Pelacakan**: Pengelolaan Stok (`stocks`), Pelacakan Batch & Kedaluwarsa (`medicine_expirations`), Riwayat Mutasi Stok (`stock_mutations`), Peringatan Stok Minimum, dan Peringatan Obat Mendekati Kedaluwarsa.
- **Analitik & Pelaporan**: Dashboard Ringkasan serta Laporan Pembelian, Penjualan, dan Stok.
- **Fondasi Bawaan Template**: Autentikasi, Manajemen User (`users`), Profil Pengguna, dan Pengaturan Aplikasi (`settings`).

---

## 2. Persona Pengguna & Matriks Hak Akses (RBAC)

Aplikasi memanfaatkan mekanisme autentikasi dan middleware `role` bawaan **Laravel NiceDash** dengan dua peran utama:

| Peran (`role`) | Deskripsi Persona | Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Superadmin** | Apoteker Penanggung Jawab / Pemilik Apotek | Mengelola seluruh master data, transaksi, penyesuaian stok, pemantauan batch/kedaluwarsa, melihat seluruh laporan, serta mengelola pengguna (`User`) dan pengaturan aplikasi (`Setting`). |
| **Admin** | Staf Kasir / Asisten Apoteker / Staf Gudang | Melayani transaksi penjualan kepada pelanggan, mencatat pembelian obat masuk beserta batch-nya, memantau peringatan stok & kedaluwarsa, serta melihat data master terkait operasional harian. |

### Matriks Hak Akses Modul

| Modul / Fitur | Superadmin | Admin |
| :--- | :---: | :---: |
| Dashboard & Peringatan Dini | Penuh | Penuh |
| Kategori Obat (`categories`) | Penuh (CRUD) | Lihat (Read) |
| Data Obat (`medicines`) | Penuh (CRUD) | Lihat & Operasional |
| Data Supplier (`suppliers`) | Penuh (CRUD) | Lihat (Read) |
| Data Pelanggan (`customers`) | Penuh (CRUD) | Penuh (CRUD) |
| Transaksi Pembelian (`purchases`, `purchase_items`) | Penuh (Buat, Lihat, Hapus/Batal) | Buat & Lihat |
| Transaksi Penjualan (`sales`, `sale_items`) | Penuh (Buat, Lihat, Hapus/Batal) | Buat & Lihat |
| Pengelolaan Stok & Penyesuaian (`stocks`, `stock_mutations`) | Penuh (Stock Opname / Adjustment) | Lihat Stok & Riwayat |
| Pemantauan Kedaluwarsa (`medicine_expirations`) | Penuh | Penuh |
| Laporan Pembelian, Penjualan & Stok | Penuh (Lihat & Cetak) | Lihat & Cetak |
| Manajemen User (`users`) | Penuh | Tidak Diizinkan |
| Pengaturan Aplikasi (`settings`) | Penuh | Penuh (sesuai bawaan template) |

---

## 3. Spesifikasi Fungsional Mendalam

### 3.1 Manajemen Kategori Obat (`categories`)
- Mengelompokkan obat berdasarkan golongan atau jenis (*Analgesik*, *Antibiotik*, *Vitamin & Suplemen*, *Obat Bebas*, *Obat Keras*).
- CRUD lengkap dengan DataTables, modal detail (`#detailModal`), dan konfirmasi hapus (`#deleteModal`).
- **Aturan Bisnis**: Kategori yang masih memiliki data obat pada `medicines` tidak dapat dihapus (*restrict delete*).

### 3.2 Manajemen Data Obat (`medicines`)
- Mengelola informasi katalog master obat: `category_id`, `code` (unik, misal `OBT-0001`), `name`, `unit` (*Tablet*, *Botol*, *Strip*, *Box*), `purchase_price`, `selling_price`, `image` (opsional, disimpan di `storage/app/public/medicines`), dan `description`.
- **Pemisahan Tanggung Jawab Data**: Tabel `medicines` hanya menyimpan atribut identitas dan harga obat. Data jumlah stok dan ambang batas minimum disimpan pada tabel `stocks`, sedangkan data nomor batch dan tanggal kedaluwarsa disimpan pada tabel `medicine_expirations`.
- Saat obat baru dibuat, sistem otomatis menginisialisasi satu baris terkait pada tabel `stocks` (`quantity` awal dan `min_stock` sesuai input form).
- Indikator visual pada daftar obat menampilkan status stok dari `stocks` (**Stok Aman**, **Stok Menipis**, **Stok Habis**) dan tanggal kedaluwarsa terdekat dari batch aktif pada `medicine_expirations`.

### 3.3 Manajemen Data Supplier (`suppliers`)
- Mengelola data pemasok resmi obat (`code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`).
- Proteksi penghapusan jika supplier sudah memiliki riwayat transaksi di `purchases`.

### 3.4 Manajemen Data Pelanggan (`customers`)
- Mengelola data pelanggan apotek (`code`, `name`, `phone`, `address`, `birth_date`, `notes`).
- Mendukung transaksi pelanggan umum (*Walk-in Customer*) melalui `sales.customer_id` yang bersifat *nullable*.

### 3.5 Transaksi Pembelian Obat (`purchases` & `purchase_items`)
- **Alur Transaksi Pembelian**:
  1. Petugas memilih `supplier_id`, mengisi `invoice_number` (unik), `purchase_date`, `status` pembayaran (`lunas` / `hutang`), dan `notes`. Transaksi baru otomatis memiliki `transaction_status = 'active'`.
  2. Petugas menambahkan satu atau lebih item obat ke dalam daftar pembelian (`medicine_id`, `quantity`, `unit_price`), sekaligus menginput **Nomor Batch (`batch_number`)** dan **Tanggal Kedaluwarsa (`expired_date`)** untuk setiap item yang dibeli.
  3. Seluruh proses penyimpanan dijalankan di dalam **`DB::transaction(..., attempts: 3)`** dengan validasi ulang stok dan pembaruan atomik yang sesuai dengan karakteristik SQLite:
     - Menyimpan header ke `purchases`.
     - Menyimpan setiap baris item ke `purchase_items` (hanya menyimpan `purchase_id`, `medicine_id`, `quantity`, `unit_price`, `subtotal` tanpa menduplikasi kolom batch/kedaluwarsa).
     - Membuat record batch baru di `medicine_expirations` yang terhubung ke `medicine_id` dan `purchase_item_id`, berisi `batch_number`, `expired_date`, `initial_quantity`, `remaining_quantity = quantity`, dan `status = 'active'`.
     - Menambah `stocks.quantity` untuk `medicine_id` terkait sebesar `quantity`.
     - Mencatat riwayat mutasi pada `stock_mutations` (`type = 'in'`, `reference_type = 'purchase'`, `reference_id = purchase.id`).
     - Memperbarui `medicines.purchase_price` jika ada pembaruan harga beli terbaru.
  4. **Pembatalan Pembelian** (khusus `Superadmin`):
     - Transaksi pembelian yang sudah memengaruhi stok **tidak boleh dihapus langsung** (*hard delete* tanpa pembalikan dilarang).
     - Pembatalan wajib dijalankan di dalam `DB::transaction(..., attempts: 3)` melalui mekanisme pembalikan (*reversal*) dengan validasi ulang status dan sisa batch di dalam transaksi:
       - Memverifikasi bahwa seluruh batch pada `medicine_expirations` yang terhubung ke `purchase_items` transaksi tersebut masih berstatus `active` dan belum terpakai (`remaining_quantity == initial_quantity`). Jika sudah ada yang terjual/berkurang, pembatalan ditolak dengan pesan error yang jelas.
       - **Mempertahankan riwayat batch**: Record pada `medicine_expirations` **tidak dihapus**, melainkan ditandai sebagai dibatalkan dengan mengubah `status = 'cancelled'` dan mengatur `remaining_quantity = 0` agar batch tersebut tidak pernah dipilih oleh proses FEFO maupun digunakan kembali.
       - Mengurangi `stocks.quantity` sebesar `quantity` yang dibatalkan.
       - **Mempertahankan riwayat mutasi**: Entri `stock_mutations` sebelumnya **tidak boleh dihapus**; sistem wajib menambahkan catatan mutasi pembalikan baru (`type = 'out'` atau `'adjustment'`, `reference_type = 'purchase_cancellation'`, `reference_id = purchase.id`).
       - Memperbarui `purchases` menjadi `transaction_status = 'cancelled'` (tanpa mengubah atau menghapus `status` pembayaran historis) serta mencatat jejak audit pembatalan: `cancelled_at` (waktu pembatalan), `cancelled_by` (`user_id` pelaku pembatalan), dan `cancellation_reason` (alasan pembatalan wajib diisi).

### 3.6 Transaksi Penjualan Obat (`sales` & `sale_items`)
- **Alur Transaksi Penjualan (Dengan Prinsip FEFO)**:
  1. Kasir memilih pelanggan (`customer_id` opsional), `sale_date`, `payment_method` (`tunai`, `transfer`, `qris`), `discount`, dan `paid_amount`.
  2. Kasir memilih obat dan memasukkan `quantity`. Sistem memvalidasi bahwa `quantity <= stocks.quantity` dan masih tersedia stok pada batch yang belum kedaluwarsa (`expired_date >= today()`).
  3. Seluruh proses penyimpanan dijalankan di dalam **`DB::transaction(..., attempts: 3)`** dengan validasi ulang stok di dalam transaksi serta pembaruan bersyarat atomik pada `stocks` dan `medicine_expirations`:
     - Menyimpan header ke `sales` dengan `transaction_status = 'active'` serta kalkulasi `subtotal`, `total_amount`, dan `change_amount` yang diverifikasi ulang di sisi server.
     - Menyimpan rincian item ke `sale_items` (`sale_id`, `medicine_id`, `quantity`, `unit_price`, `subtotal`).
     - **Pengurangan Batch Secara FEFO & Pencatatan `sale_item_batches`**: Sistem mengambil seluruh batch obat tersebut di `medicine_expirations` yang berstatus `active`, memiliki `remaining_quantity > 0`, dan belum kedaluwarsa (`expired_date >= today()`), diurutkan berdasarkan **`expired_date ASC`** (tanggal kedaluwarsa terdekat lebih dulu, lalu `id ASC`). Pengurangan dilakukan berurutan dari batch paling awal hingga seluruh `quantity` terjual terpenuhi. Setiap pengurangan dari suatu batch **wajib dicatat secara spesifik ke tabel `sale_item_batches`** (`sale_item_id`, `medicine_expiration_id`, `quantity`), dengan *composite unique constraint* pada `(sale_item_id, medicine_expiration_id)` sehingga satu item penjualan tidak dapat memiliki alokasi ganda ke batch yang sama.
     - Mengurangi `stocks.quantity` untuk `medicine_id` terkait sebesar `quantity`.
     - Mencatat riwayat mutasi pada `stock_mutations` (`type = 'out'`, `reference_type = 'sale'`, `reference_id = sale.id`).
  4. Tersedia tampilan detail struk/nota penjualan yang siap cetak (*print-friendly*).
  5. **Pembatalan Penjualan** (khusus `Superadmin`):
     - Transaksi penjualan yang sudah memengaruhi stok **tidak boleh dihapus langsung** tanpa proses pembalikan stok dan batch.
     - Pembatalan wajib dijalankan di dalam `DB::transaction(..., attempts: 3)` melalui mekanisme pembalikan (*reversal*) dengan validasi ulang status transaksi di dalam transaksi:
       - Mengembalikan `medicine_expirations.remaining_quantity` ke **batch yang sama persis** berdasarkan catatan pada tabel `sale_item_batches` (menambah kembali `remaining_quantity` sebesar `sale_item_batches.quantity` pada masing-masing `medicine_expiration_id`, bukan ke batch lain).
       - Menambah kembali `stocks.quantity` sebesar `quantity` pada setiap `sale_items`.
       - **Mempertahankan riwayat mutasi**: Entri `stock_mutations` sebelumnya **tidak boleh dihapus**; sistem wajib menambahkan catatan mutasi pembalikan baru (`type = 'in'` atau `'adjustment'`, `reference_type = 'sale_cancellation'`, `reference_id = sale.id`) agar jejak audit tetap utuh.
       - Memperbarui `sales` menjadi `transaction_status = 'cancelled'` serta menyimpan informasi audit pembatalan: `cancelled_at`, `cancelled_by` (`user_id` pelaku pembatalan), dan `cancellation_reason` (alasan pembatalan wajib diisi).

### 3.7 Pengelolaan Stok & Penyesuaian Stok (`stocks` & `stock_mutations`)
- **Tabel `stocks`** adalah sumber kebenaran tunggal (*single source of truth*) untuk total stok tersedia (`quantity`) dan batas minimum (`min_stock`) setiap obat (`medicine_id` unik).
- **Aturan Sinkronisasi Stok**:
  - Total `stocks.quantity` harus selalu sinkron dengan akumulasi transaksi masuk, keluar, dan penyesuaian.
  - Penyesuaian stok manual (*Stock Opname / Adjustment*, khusus `Superadmin`) dilakukan melalui modul mutasi stok dengan wajib mencantumkan alasan/catatan:
    - Jika penyesuaian menambah stok (misal stok awal / koreksi lebih): menambah `stocks.quantity` dan menambahkan/memperbarui batch terkait pada `medicine_expirations`.
    - Jika penyesuaian mengurangi stok (misal obat rusak/kedaluwarsa/hilang): mengurangi `stocks.quantity` dan mengurangi `remaining_quantity` pada batch terkait di `medicine_expirations` (berdasarkan batch yang dipilih atau urutan FEFO).
  - Setiap perubahan tercatat di `stock_mutations` (`stock_before`, `stock_after`, `quantity`, `type`, `user_id`, `notes`).

### 3.8 Pemantauan Kedaluwarsa & Peringatan Dini (`medicine_expirations` & `stocks`)
1. **Peringatan Stok Minimum**:
   - Memantau record `stocks` di mana `stocks.quantity <= stocks.min_stock`.
   - Menampilkan status **Stok Habis** (`quantity == 0`) dan **Stok Menipis** (`0 < quantity <= min_stock`).
2. **Pemantauan & Peringatan Kedaluwarsa**:
   - Memantau record `medicine_expirations` yang masih memiliki `remaining_quantity > 0`.
   - Klasifikasi status batch:
     - **Kedaluwarsa (`Expired`)**: `expired_date < today()`.
     - **Mendekati Kedaluwarsa (`Near Expiry`)**: `today() <= expired_date <= today() + 30 hari` (tersedia filter rentang 7, 30, 60, dan 90 hari).
     - **Aman**: `expired_date > today() + 30 hari`.
   - Batch yang sudah melewati tanggal kedaluwarsa (`expired_date < today()`) diblokir dari pengeluaran penjualan FEFO agar tidak terjual ke pelanggan, dan diarahkan untuk dimusnahkan/disesuaikan melalui *Stock Adjustment*.

### 3.9 Dashboard & Laporan
- **Aturan Agregasi Transaksi Aktif**: Seluruh metrik, grafik, dan total nominal pada **Dashboard** serta **Laporan Pembelian & Penjualan** hanya menghitung transaksi yang berstatus **`transaction_status = 'active'`**. Transaksi dengan `transaction_status = 'cancelled'` dikecualikan dari perhitungan omzet, total pembelian, dan grafik tren (namun tetap dapat dilihat pada daftar riwayat transaksi dengan badge *Dibatalkan* beserta detail auditnya).
- **Dashboard**:
  - KPI Cards: Total Jenis Obat, Total Unit Stok (`SUM(stocks.quantity)`), Penjualan Hari Ini & Bulan Ini (`transaction_status = 'active'`), Pembelian Bulan Ini (`transaction_status = 'active'`), Jumlah Obat Stok Minimum, dan Jumlah Batch Mendekati/Sudah Kedaluwarsa.
  - Grafik Chart.js: Tren Penjualan vs Pembelian (hanya transaksi `active`) dan Distribusi Obat per Kategori.
  - Tabel Prioritas: 5 obat dengan stok paling kritis dan 5 batch obat dengan tanggal kedaluwarsa terdekat.
- **Laporan Pembelian, Penjualan, dan Stok**:
  - **Laporan Pembelian**: Filter tanggal, supplier, dan status pembayaran (`lunas`/`hutang`); hanya menghitung transaksi `transaction_status = 'active'` dalam rekap faktur dan total nilai pembelian.
  - **Laporan Penjualan**: Filter tanggal, kasir, pelanggan, dan metode pembayaran; hanya menghitung transaksi `transaction_status = 'active'` dalam total omzet, diskon, dan estimasi laba kotor.
  - **Laporan Stok & Kedaluwarsa**: Menampilkan posisi `stocks` (`quantity`, `min_stock`, valuasi stok) serta rincian batch aktif dari `medicine_expirations`. Seluruh laporan mendukung tampilan cetak (*Print View*).

---

## 4. Persyaratan Non-Fungsional & Standar Teknis

1. **Framework & Versi**: Laravel 13 (`^13.17`) dan PHP `^8.3`, menggunakan attribute `#[Fillable([...])]` pada Model serta `casts()`.
2. **UI/UX**: Mempertahankan tata letak **Laravel NiceDash** (Bootstrap 5.3, DataTables 2.2.1, Select2, Chart.js 4.4.4, SweetAlert2, Parsley.js) dan modal global `#detailModal` serta `#deleteModal`.
3. **Database**: **SQLite** (`database/database.sqlite`) dengan foreign key constraints aktif (`PRAGMA foreign_keys = ON`).
4. **Lokalisasi & Waktu**: Bahasa Indonesia (`APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`) dan zona waktu `Asia/Makassar`.
5. **Keamanan & Integritas**:
   - Mempertahankan `SecurityHeadersMiddleware` dan proteksi middleware `auth` + `role`.
   - Seluruh operasi stok & batch dibungkus `DB::transaction(..., attempts: 3)`, validasi ulang stok di dalam transaksi, serta pembaruan bersyarat atomik (*atomic conditional update*) yang sesuai dengan karakteristik SQLite (tanpa bergantung pada `lockForUpdate()` semata).
   - Penanganan error dengan `try ... catch (Throwable $e)` dan `report($e)` tanpa mengekspos detail internal ke pengguna.
6. **Standar Kode**: Mematuhi pedoman pada [rule.MD](file:///D:/Laravel/apotek-digital/rule.MD).

---

## 5. Skema Data & Arsitektur

### 5.1 Penjelasan Naratif Skema Database & Arsitektur

#### A. Arsitektur Sistem
**Apotek Digital** menggunakan arsitektur **Layered MVC** berbasis Laravel 13:
- **Presentation Layer**: View Blade berbasis Bootstrap 5.3 (`layouts/app.blade.php`), DataTables, Parsley.js, dan SweetAlert2.
- **Routing & Middleware Layer**: Dikelompokkan dalam `auth` dan `role` (`Superadmin` / `Admin`) serta `SecurityHeadersMiddleware`.
- **Controller & Transaction Layer**: Resource controller standar untuk master data, serta controller transaksi yang mengeksekusi pembaruan multi-tabel (`purchases`/`purchase_items`/`medicine_expirations`/`stocks`/`stock_mutations` dan `sales`/`sale_items`/`medicine_expirations`/`stocks`/`stock_mutations`) di dalam satu blok atomik `DB::transaction()`.
- **Data Access Layer**: Eloquent ORM di atas database SQLite dengan relasi terstruktur dan integritas referensial yang ketat.

#### B. Daftar Seluruh Tabel, Fungsi, Kolom Penting, Primary Key & Foreign Key

Aplikasi terdiri dari **2 tabel inti bawaan template** (`users`, `settings`), **10 tabel domain inti wajib**, dan **2 tabel domain tambahan** (`sale_item_batches` untuk pelacakan detail batch FEFO serta `stock_mutations` untuk audit stok), sehingga total terdapat **12 tabel domain baru** (14 tabel keseluruhan):

| No | Nama Tabel | Fungsi Utama | Primary Key (PK) | Foreign Key (FK) & Unique (UK) | Kolom Penting Lainnya |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | `users` *(bawaan)* | Menyimpan akun pengguna sistem (`Superadmin`, `Admin`). | `id` | `email` (UK) | `name`, `password`, `avatar`, `role` |
| 2 | `settings` *(bawaan)* | Menyimpan konfigurasi identitas aplikasi/apotek. | `id` | — | `app_name`, `copyright`, `keywords`, `description`, `logo` |
| 3 | `categories` | Master kategori/golongan obat. | `id` | `name` (UK) | `description` |
| 4 | `suppliers` | Master data pemasok/distributor obat (PBF). | `id` | `code` (UK) | `name`, `contact_person`, `phone`, `email`, `address`, `is_active` |
| 5 | `customers` | Master data pelanggan apotek. | `id` | `code` (UK) | `name`, `phone`, `address`, `birth_date`, `notes` |
| 6 | `medicines` | Master katalog obat (identitas & harga, tanpa kolom stok/batch). | `id` | `category_id` (FK → `categories.id`), `code` (UK) | `name`, `unit`, `purchase_price`, `selling_price`, `image`, `description` |
| 7 | `stocks` | Menyimpan jumlah stok terkini & stok minimum tiap obat (1-to-1). | `id` | `medicine_id` (FK → `medicines.id`, UK) | `quantity`, `min_stock` |
| 8 | `medicine_expirations` | Pelacakan batch, nomor batch, tanggal kedaluwarsa, status batch, & sisa stok per batch (FEFO). | `id` | `medicine_id` (FK → `medicines.id`), `purchase_item_id` (FK → `purchase_items.id`, UK, nullable) | `batch_number`, `expired_date`, `initial_quantity`, `remaining_quantity`, `status` (`active` / `cancelled`) |
| 9 | `purchases` | Header transaksi pembelian obat dari supplier. | `id` | `invoice_number` (UK), `supplier_id` (FK → `suppliers.id`), `user_id` (FK → `users.id`), `cancelled_by` (FK → `users.id`, nullable) | `purchase_date`, `total_amount`, `status` (`lunas` / `hutang`), `transaction_status` (`active` / `cancelled`), `cancelled_at`, `cancellation_reason`, `notes` |
| 10 | `purchase_items` | Detail item obat pada setiap transaksi pembelian. | `id` | `purchase_id` (FK → `purchases.id`), `medicine_id` (FK → `medicines.id`) | `quantity`, `unit_price`, `subtotal` |
| 11 | `sales` | Header transaksi penjualan obat kepada pelanggan. | `id` | `invoice_number` (UK), `customer_id` (FK → `customers.id`, nullable), `user_id` (FK → `users.id`), `cancelled_by` (FK → `users.id`, nullable) | `sale_date`, `subtotal`, `discount`, `total_amount`, `paid_amount`, `change_amount`, `payment_method`, `transaction_status` (`active` / `cancelled`), `cancelled_at`, `cancellation_reason`, `notes` |
| 12 | `sale_items` | Detail item obat pada setiap transaksi penjualan. | `id` | `sale_id` (FK → `sales.id`), `medicine_id` (FK → `medicines.id`) | `quantity`, `unit_price`, `subtotal` |
| 13 | `sale_item_batches` *(tambahan)* | Mencatat alokasi pengurangan stok per batch (`medicine_expirations`) pada setiap `sale_items` (FEFO). | `id` | `sale_item_id` (FK → `sale_items.id`), `medicine_expiration_id` (FK → `medicine_expirations.id`), `UNIQUE (sale_item_id, medicine_expiration_id)` | `quantity` |
| 14 | `stock_mutations` *(tambahan)* | Jejak audit (*audit trail*) setiap perubahan stok masuk, keluar, & penyesuaian. | `id` | `medicine_id` (FK → `medicines.id`), `user_id` (FK → `users.id`) | `type`, `quantity`, `stock_before`, `stock_after`, `reference_type`, `reference_id`, `notes` |

#### C. Penjelasan Relasi Antar Tabel & Integritas Referensial
1. **`categories` → `medicines` (One-to-Many)**: Satu kategori mengelompokkan banyak obat (`restrictOnDelete`).
2. **`medicines` → `stocks` (One-to-One)**: Setiap obat memiliki tepat satu baris stok pada `stocks` yang dijamin melalui constraint `UNIQUE` pada `stocks.medicine_id` (`cascadeOnDelete`).
3. **`medicines` → `medicine_expirations` (One-to-Many)**: Satu obat dapat memiliki banyak batch kedaluwarsa (`restrictOnDelete`).
4. **`suppliers` → `purchases` (One-to-Many)** & **`users` → `purchases` (One-to-Many)**: Setiap pembelian berasal dari satu supplier dan dicatat oleh satu user (`user_id`), serta dapat memiliki referensi user pembatal (`cancelled_by`, nullable) jika berstatus `cancelled` (`restrictOnDelete`).
5. **`purchases` → `purchase_items` (One-to-Many)**: Satu transaksi pembelian memiliki minimal satu item pembelian (`cascadeOnDelete`).
6. **`medicines` → `purchase_items` (One-to-Many)**: Satu obat dapat muncul di banyak transaksi pembelian (`restrictOnDelete`).
7. **`purchase_items` → `medicine_expirations` (One-to-One / Optional)**: Setiap item pembelian menghasilkan maksimal satu catatan batch pada `medicine_expirations` melalui `purchase_item_id` yang memiliki constraint **`UNIQUE`**. Kolom ini bersifat `nullable` agar batch dari stok awal atau penyesuaian manual tetap dapat dicatat tanpa harus melalui transaksi pembelian.
8. **`customers` → `sales` (One-to-Many, Optional)** & **`users` → `sales` (One-to-Many)**: Transaksi penjualan dapat terhubung ke pelanggan terdaftar atau bernilai `null` untuk pelanggan umum (`nullOnDelete` untuk `customer_id`, `restrictOnDelete` untuk `user_id` dan `cancelled_by` nullable).
9. **`sales` → `sale_items` (One-to-Many)**: Satu transaksi penjualan memiliki minimal satu item penjualan (`cascadeOnDelete`).
10. **`medicines` → `sale_items` (One-to-Many)**: Satu obat dapat terjual dalam banyak transaksi (`restrictOnDelete`).
11. **`sale_items` → `sale_item_batches` (One-to-Many)**: Satu item penjualan dapat mengambil stok dari satu atau beberapa batch secara FEFO (`restrictOnDelete` selama belum ada pembalikan), dengan *composite unique constraint* pada `(sale_item_id, medicine_expiration_id)` agar tidak ada alokasi ganda ke batch yang sama.
12. **`medicine_expirations` → `sale_item_batches` (One-to-Many)**: Satu batch kedaluwarsa dapat dialokasikan ke banyak item penjualan (`restrictOnDelete`).
13. **`medicines` → `stock_mutations` (One-to-Many)** & **`users` → `stock_mutations` (One-to-Many)**: Mencatat seluruh riwayat mutasi stok beserta petugas yang mengeksekusinya (`restrictOnDelete`). Riwayat mutasi tidak pernah dihapus saat pembatalan transaksi.

#### D. Strategi Konsistensi Stok pada Database SQLite
Karena SQLite menerapkan *database-level write lock* dan tidak mendukung penguncian baris (*row-level lock*) `SELECT ... FOR UPDATE` seperti MySQL/PostgreSQL, sistem **tidak mengandalkan `lockForUpdate()`** sebagai satu-satunya pelindung *race condition*. Konsistensi stok dijamin melalui kombinasi strategi berikut:
1. **Transaksi Database & Retry (`DB::transaction(..., attempts: 3)`)**: Seluruh operasi pengubahan `stocks`, `medicine_expirations`, `sale_item_batches`, dan `stock_mutations` dibungkus dalam satu transaksi atomik. Jika terjadi *write contention* (`SQLITE_BUSY`), Laravel otomatis melakukan *retry* (didukung konfigurasi `busy_timeout` SQLite).
2. **Validasi Ulang Stok di Dalam Transaksi**: Tepat sebelum melakukan pengurangan, sistem membaca ulang saldo `stocks.quantity` dan total `medicine_expirations.remaining_quantity` (batch `active`, belum kedaluwarsa) di dalam blok transaksi untuk memastikan stok masih mencukupi.
3. **Pembaruan Bersyarat Atomik (*Atomic Conditional Update*)**: Pengurangan stok dieksekusi dengan kondisi penjaga di level query (misalnya `WHERE id = ? AND quantity >= ?` pada `stocks` dan `WHERE id = ? AND status = 'active' AND remaining_quantity >= ?` pada `medicine_expirations`) serta memeriksa jumlah baris yang berubah (*affected rows*). Jika baris yang terpengaruh `0`, transaksi langsung di-*rollback* sehingga stok tidak pernah menjadi negatif.

#### E. Urutan Pembuatan Migration Berdasarkan Ketergantungan Foreign Key
Agar proses `php artisan migrate` berjalan tanpa error *foreign key constraint*, file migration **wajib** dibuat berurutan sesuai ketergantungan tabel referensinya:
1. **Tabel Bawaan Template** *(sudah tersedia)*: `users`, `cache`, `jobs`, `settings`.
2. **Tabel Master Independen**: `categories`, `suppliers`, `customers`.
3. **`medicines`**: Dibuat setelah `categories` (memiliki FK `category_id`).
4. **`stocks`**: Dibuat setelah `medicines` (memiliki FK unik `medicine_id`).
5. **`purchases`**: Dibuat setelah `suppliers` dan `users` (memiliki FK `supplier_id`, `user_id`, `cancelled_by`).
6. **`purchase_items`**: Dibuat setelah `purchases` dan `medicines` (memiliki FK `purchase_id`, `medicine_id`).
7. **`medicine_expirations`**: Dibuat **setelah** `medicines` dan **`purchase_items`** (memiliki FK `medicine_id` dan FK unik nullable `purchase_item_id`).
8. **`sales`**: Dibuat setelah `customers` dan `users` (memiliki FK `customer_id`, `user_id`, `cancelled_by`).
9. **`sale_items`**: Dibuat setelah `sales` dan `medicines` (memiliki FK `sale_id`, `medicine_id`).
10. **`sale_item_batches`**: Dibuat **setelah** `sale_items` dan `medicine_expirations` (memiliki FK `sale_item_id` dan `medicine_expiration_id` dengan *composite unique constraint*).
11. **`stock_mutations`**: Dibuat setelah `medicines` dan `users` (memiliki FK `medicine_id`, `user_id`).

---

### 5.2 Visualisasi ERD (Entity-Relationship Diagram)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string avatar
        enum role
        timestamp created_at
        timestamp updated_at
    }

    SETTINGS {
        bigint id PK
        string app_name
        string copyright
        string keywords
        text description
        string logo
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    SUPPLIERS {
        bigint id PK
        string code UK
        string name
        string contact_person
        string phone
        string email
        text address
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    CUSTOMERS {
        bigint id PK
        string code UK
        string name
        string phone
        text address
        date birth_date
        text notes
        timestamp created_at
        timestamp updated_at
    }

    MEDICINES {
        bigint id PK
        bigint category_id FK
        string code UK
        string name
        string unit
        decimal purchase_price
        decimal selling_price
        string image
        text description
        timestamp created_at
        timestamp updated_at
    }

    STOCKS {
        bigint id PK
        bigint medicine_id FK,UK
        integer quantity
        integer min_stock
        timestamp created_at
        timestamp updated_at
    }

    MEDICINE_EXPIRATIONS {
        bigint id PK
        bigint medicine_id FK
        bigint purchase_item_id FK,UK
        string batch_number
        date expired_date
        integer initial_quantity
        integer remaining_quantity
        enum status
        timestamp created_at
        timestamp updated_at
    }

    PURCHASES {
        bigint id PK
        string invoice_number UK
        bigint supplier_id FK
        bigint user_id FK
        date purchase_date
        decimal total_amount
        enum status
        enum transaction_status
        timestamp cancelled_at
        bigint cancelled_by FK
        text cancellation_reason
        text notes
        timestamp created_at
        timestamp updated_at
    }

    PURCHASE_ITEMS {
        bigint id PK
        bigint purchase_id FK
        bigint medicine_id FK
        integer quantity
        decimal unit_price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    SALES {
        bigint id PK
        string invoice_number UK
        bigint customer_id FK
        bigint user_id FK
        datetime sale_date
        decimal subtotal
        decimal discount
        decimal total_amount
        decimal paid_amount
        decimal change_amount
        enum payment_method
        enum transaction_status
        timestamp cancelled_at
        bigint cancelled_by FK
        text cancellation_reason
        text notes
        timestamp created_at
        timestamp updated_at
    }

    SALE_ITEMS {
        bigint id PK
        bigint sale_id FK
        bigint medicine_id FK
        integer quantity
        decimal unit_price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    SALE_ITEM_BATCHES {
        bigint id PK
        bigint sale_item_id FK "Composite UK (sale_item_id, medicine_expiration_id)"
        bigint medicine_expiration_id FK "Composite UK (sale_item_id, medicine_expiration_id)"
        integer quantity
        timestamp created_at
        timestamp updated_at
    }

    STOCK_MUTATIONS {
        bigint id PK
        bigint medicine_id FK
        bigint user_id FK
        enum type
        integer quantity
        integer stock_before
        integer stock_after
        string reference_type
        bigint reference_id
        text notes
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES ||--o{ MEDICINES : "mengelompokkan"
    MEDICINES ||--|| STOCKS : "memiliki_stok"
    MEDICINES ||--o{ MEDICINE_EXPIRATIONS : "memiliki_batch"

    SUPPLIERS ||--o{ PURCHASES : "memasok"
    USERS ||--o{ PURCHASES : "mencatat"
    PURCHASES ||--|{ PURCHASE_ITEMS : "memiliki"
    MEDICINES ||--o{ PURCHASE_ITEMS : "dibeli_dalam"
    PURCHASE_ITEMS ||--o| MEDICINE_EXPIRATIONS : "menghasilkan_batch"

    CUSTOMERS ||--o{ SALES : "melakukan"
    USERS ||--o{ SALES : "melayani"
    SALES ||--|{ SALE_ITEMS : "memiliki"
    MEDICINES ||--o{ SALE_ITEMS : "dijual_dalam"
    SALE_ITEMS ||--|{ SALE_ITEM_BATCHES : "diambil_dari_batch"
    MEDICINE_EXPIRATIONS ||--o{ SALE_ITEM_BATCHES : "dialokasikan_ke"

    MEDICINES ||--o{ STOCK_MUTATIONS : "memiliki_riwayat"
    USERS ||--o{ STOCK_MUTATIONS : "mengeksekusi"
```

---

## 6. Rancangan Struktur Navigasi & Rute Utama

Menu sidebar pada `resources/views/layouts/app.blade.php` disusun secara terstruktur:

1. **Dashboard** (`/`) — Ringkasan KPI, grafik penjualan vs pembelian, dan daftar peringatan dini.
2. **Master Data**:
   - Kategori Obat (`/category`)
   - Data Obat (`/medicine`)
   - Data Supplier (`/supplier`)
   - Data Pelanggan (`/customer`)
3. **Transaksi**:
   - Pembelian Obat (`/purchase`)
   - Penjualan Obat / Kasir (`/sale`)
4. **Inventaris & Peringatan**:
   - Stok & Mutasi Obat (`/stock-mutation`)
   - Pemantauan Kedaluwarsa & Stok Minimum (`/inventory/alerts`)
5. **Laporan**:
   - Laporan Pembelian (`/report/purchase`)
   - Laporan Penjualan (`/report/sale`)
   - Laporan Stok Obat (`/report/stock`)
6. **Administrasi** *(bawaan template)*:
   - Manajemen User (`/user`, khusus `Superadmin`)
   - Pengaturan Aplikasi (`/setting`)

---

## 7. Kriteria Penerimaan & Rencana Pengujian

Pengujian otomatis menggunakan **Pest** (`php artisan test`) dan pengujian manual harus memenuhi seluruh kriteria berikut:

1. **Integritas Relasi `medicines` dan `stocks` (1-to-1)**:
   - Setiap pembuatan data obat baru wajib membuat tepat satu record pada `stocks` dengan `medicine_id` yang unik.
   - Tabel `medicines` tidak memiliki kolom `stock` dan `min_stock`.
2. **Alur Pembelian & Pencatatan Batch**:
   - Transaksi pembelian (`purchases` + `purchase_items`) menambah `stocks.quantity` sesuai `quantity`, membuat record batch pada `medicine_expirations` (`purchase_item_id` terisi, `remaining_quantity = quantity`), dan mencatat `stock_mutations` bertipe `in`.
   - Pembelian tidak menduplikasi informasi `batch_number` dan `expired_date` di tabel `purchase_items`.
3. **Alur Penjualan, Prinsip FEFO & `sale_item_batches`**:
   - Jika obat memiliki dua batch aktif (misal Batch A kedaluwarsa 10 hari lagi dengan sisa 5, Batch B kedaluwarsa 90 hari lagi dengan sisa 10) dan terjadi penjualan 7 unit, maka sistem **wajib** menghabiskan Batch A (sisa menjadi 0) terlebih dahulu lalu mengurangi Batch B sebesar 2 (sisa menjadi 8), mengurangi `stocks.quantity` sebesar 7, serta mencatat 2 baris di `sale_item_batches` (5 unit dari Batch A dan 2 unit dari Batch B).
   - Batch yang sudah kedaluwarsa (`expired_date < today()`) atau berstatus `cancelled` tidak boleh ikut terjual pada proses FEFO.
   - Penjualan gagal dengan pesan validasi Bahasa Indonesia apabila `quantity` melebihi stok layak jual atau melebihi `stocks.quantity`.
4. **Akurasi Peringatan Dini**:
   - Obat dengan `stocks.quantity <= stocks.min_stock` muncul pada daftar peringatan stok minimum dan KPI Dashboard.
   - Batch pada `medicine_expirations` dengan `status = 'active'`, `remaining_quantity > 0`, dan `expired_date` dalam rentang `<= 30 hari` atau sudah lewat tampil pada halaman pemantauan kedaluwarsa.
5. **Keamanan, Pembalikan Transaksi & Konsistensi Saldo**:
   - Tidak ada *race condition* atau stok negatif saat transaksi bersamaan berkat `DB::transaction(..., attempts: 3)`, validasi ulang stok di dalam transaksi, serta pembaruan bersyarat atomik (`WHERE quantity >= ?` / `WHERE remaining_quantity >= ?`) yang sesuai dengan karakteristik SQLite.
   - Transaksi pembelian maupun penjualan yang sudah memengaruhi stok tidak dapat dihapus langsung tanpa proses pembalikan atomik:
     - Pembatalan penjualan mengembalikan `remaining_quantity` tepat ke batch asal sesuai catatan `sale_item_batches`, mengubah `transaction_status = 'cancelled'`, serta mengisi `cancelled_at`, `cancelled_by`, dan `cancellation_reason`.
     - Pembatalan pembelian mempertahankan record `medicine_expirations` dengan menandai `status = 'cancelled'` dan `remaining_quantity = 0`, mengubah `transaction_status = 'cancelled'`, serta mengisi `cancelled_at`, `cancelled_by`, dan `cancellation_reason`.
     - Riwayat `stock_mutations` tidak pernah dihapus saat pembatalan; sistem wajib menambahkan mutasi pembalikan baru.
     - Satu `sale_items` tidak dapat memiliki dua baris `sale_item_batches` untuk `medicine_expiration_id` yang sama (*composite unique constraint*).
   - Pengguna `Admin` ditolak (`403`) saat mengakses fitur khusus `Superadmin` (`/user`, penyesuaian stok manual, atau pembatalan transaksi).
6. **Kesesuaian Laporan**:
   - Laporan pembelian, penjualan, dan dashboard hanya menghitung transaksi dengan `transaction_status = 'active'` (transaksi `cancelled` dikecualikan), dan menampilkan angka yang konsisten dengan akumulasi data di `purchases`, `sales`, `stocks`, dan `medicine_expirations`.
