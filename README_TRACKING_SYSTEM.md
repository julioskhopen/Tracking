# 🚚 Sistem Tracking Ekspedisi Medan-Panggururan

Aplikasi web untuk tracking pengiriman barang dan monitoring keuntungan ekspedisi dari Medan ke Panggururan.

## 📋 Fitur Utama

### 🔍 Tracking Barang Real-Time
- **6 Status Pengiriman**:
  1. **Pending** - Pesanan baru diterima
  2. **Di Gudang** - Barang sedang disiapkan
  3. **Di Truk** - Barang sedang diangkut
  4. **Dalam Perjalanan** - Perjalanan ke Panggururan
  5. **Tiba** - Barang tiba di tujuan
  6. **Selesai** - Barang diterima penerima

- **Fitur Tracking**:
  - Status real-time per pengiriman
  - Riwayat perubahan status dengan timestamp
  - Catatan perubahan status dari admin
  - Public tracking dengan kode resi (tanpa login)

### 👥 Manajemen Berbasis Role

#### Role: Kepala Gudang
- ✅ Membuat pengiriman baru
- ✅ Menambah detail item barang
- ✅ Mengedit pengiriman (status pending)
- ✅ Melihat daftar pengiriman mereka
- ✅ Tracking pengiriman mereka

#### Role: Admin
- ✅ Melihat semua pengiriman
- ✅ Update status pengiriman
- ✅ Tambah catatan tracking
- ✅ Laporan keuntungan bulanan
- ✅ Monitoring dashboard keseluruhan
- ✅ Export data keuntungan

### 💰 Monitoring Keuntungan
- Laporan keuntungan **per bulan**
- Kalkulasi otomatis:
  - Total Pendapatan = Σ harga_layanan
  - Total Biaya = Σ harga_beli
  - Keuntungan = Pendapatan - Biaya
  - Margin % = (Keuntungan / Pendapatan) × 100
- Grafik 6 bulan terakhir
- Hitung ulang keuntungan manual
- Export ke CSV

### 📊 Dashboard
- **Admin Dashboard**: Overview keseluruhan + grafik
- **Gudang Dashboard**: Daftar pengiriman per person
- Status summary cards
- Pengiriman terbaru

## 🗄️ Struktur Database

### Tabel Utama

#### `users`
```sql
- id, name, email, password
- role: 'admin' | 'kepala_gudang'
- no_telepon, alamat
```

#### `shipments`
```sql
- kode_resi (unique)
- user_id (kepala gudang yang input)
- nama_barang, jenis_barang, deskripsi
- pengirim, penerima, alamat_tujuan
- harga_layanan, harga_beli, ongkir
- status_tracking (pending/di_gudang/di_truk/dalam_perjalanan/tiba/selesai)
- tanggal_kirim, tanggal_tiba, catatan
- timestamps
```

#### `shipment_items`
```sql
- shipment_id (FK)
- nama_item, kategori, jumlah
- harga_satuan, total_harga, berat
- timestamps
```

#### `shipment_tracking_histories`
```sql
- shipment_id (FK)
- status, keterangan
- waktu_perubahan
- updated_by (FK users)
- timestamps
```

#### `monthly_profits`
```sql
- tahun, bulan (unique)
- total_pendapatan, total_biaya
- total_keuntungan, jumlah_pengiriman
- timestamps
```

## 🚀 Setup & Installation

### 1. Jalankan Migrations
```bash
php artisan migrate
```

### 2. Buat User (via Tinker)
```bash
php artisan tinker
```

**Buat Admin:**
```php
$admin = new App\Models\User();
$admin->name = 'Admin Ekspedisi';
$admin->email = 'admin@exptrack.local';
$admin->password = bcrypt('admin123');
$admin->role = 'admin';
$admin->no_telepon = '0812xxxx';
$admin->alamat = 'Medan';
$admin->save();
```

**Buat Kepala Gudang:**
```php
$gudang = new App\Models\User();
$gudang->name = 'Kepala Gudang';
$gudang->email = 'gudang@exptrack.local';
$gudang->password = bcrypt('gudang123');
$gudang->role = 'kepala_gudang';
$gudang->no_telepon = '0813xxxx';
$gudang->alamat = 'Gudang Medan';
$gudang->save();
```

### 3. Start Server
```bash
php artisan serve
```

### 4. Akses Website
- URL: `http://localhost:8000`
- Login dengan credentials di atas

## 📌 Workflow Pengiriman

### Alur 1: Input Pengiriman (Kepala Gudang)
```
1. Login sebagai Kepala Gudang
2. Dashboard → Input Barang / /shipments/create
3. Isi form pengiriman + detail items
4. Submit → Pengiriman dibuat (status: pending)
5. Auto generate kode resi: RES-YYYYMMDDHHmmss-XXXX
```

### Alur 2: Update Status (Admin)
```
1. Login sebagai Admin
2. Dashboard / /shipments
3. Lihat pengiriman → Buka detail
4. Update Status → Pilih status baru
5. Tambah catatan (optional)
6. Submit → History terrecord dengan timestamp
```

### Alur 3: Monitoring Keuntungan (Admin)
```
1. Login sebagai Admin
2. Menu → Laporan Keuntungan / /revenue
3. Pilih tahun
4. Lihat summary bulanan
5. Klik "Detail" untuk melihat pengiriman per bulan
6. Bisa export ke CSV
```

### Alur 4: Tracking Publik (Customer)
```
1. Akses /tracking/{kodeResi}
2. Input kode resi pengiriman
3. Lihat status real-time + timeline
4. Lihat detail barang + riwayat perubahan
```

## 🔗 API Routes

### Public Routes
```
GET  /                          - Landing page
GET  /tracking/{kodeResi}       - Public tracking
```

### Protected Routes (Authenticated)
```
GET  /dashboard                 - Dashboard (role-based)
GET  /shipments                 - List pengiriman
POST /shipments                 - Create pengiriman
GET  /shipments/create          - Form create
GET  /shipments/{id}            - Detail pengiriman
GET  /shipments/{id}/edit       - Form edit
PUT  /shipments/{id}            - Update pengiriman
DELETE /shipments/{id}          - Delete pengiriman
GET  /shipments-search          - Cari pengiriman
```

### Tracking Routes (Protected)
```
POST /tracking/{shipment}/update-status - Update status
GET  /tracking/{shipment}/history       - Riwayat tracking
```

### Revenue Routes (Admin Only)
```
GET    /revenue                         - Laporan keuntungan
GET    /revenue/{tahun}/{bulan}         - Detail bulan
POST   /revenue/{tahun}/{bulan}/recalculate - Hitung ulang
GET    /revenue/export/{tahun}          - Export CSV
```

## 📁 Project Structure

```
app/
├── Models/
│   ├── User.php (updated)
│   ├── Shipment.php (updated)
│   ├── ShipmentItem.php (new)
│   ├── ShipmentTrackingHistory.php (new)
│   └── MonthlyProfit.php (new)
├── Http/
│   ├── Controllers/
│   │   ├── ShipmentController.php (updated)
│   │   ├── TrackingController.php (new)
│   │   ├── RevenueController.php (new)
│   │   └── DashboardController.php (new)
│   └── Middleware/
│       └── IsAdmin.php (new)

database/
├── migrations/
│   ├── 2026_05_15_000001_update_users_table_add_role.php
│   ├── 2026_05_15_000002_update_shipments_table.php
│   ├── 2026_05_15_000003_create_shipment_items_table.php
│   ├── 2026_05_15_000004_create_shipment_tracking_histories_table.php
│   └── 2026_05_15_000005_create_monthly_profits_table.php

resources/
└── views/
    ├── shipments/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── show.blade.php
    │   ├── edit.blade.php
    │   └── search.blade.php
    ├── tracking/
    │   └── public.blade.php
    ├── dashboard/
    │   ├── admin.blade.php
    │   └── kepala_gudang.blade.php
    ├── revenue/
    │   ├── index.blade.php
    │   └── detail.blade.php
    └── layouts/
        └── app.blade.php (updated)

routes/
└── web.php (updated)

bootstrap/
└── app.php (updated - middleware alias)
```

## 🎨 UI/UX Features

- Dark theme (slate/blue colors)
- Bootstrap 5.3 responsive design
- Sidebar navigation
- Badge status colors
- Timeline tracking history
- Charts (Chart.js) untuk revenue trends
- Responsive tables

## 🔐 Security Features

- Role-based access control (RBAC)
- Middleware `is.admin` untuk admin-only routes
- Authentication check di semua protected routes
- CSRF protection (via Laravel)
- Mass assignment protection

## 📝 Kode Resi Format

`RES-YYYYMMDDHHmmss-XXXX`

Contoh: `RES-20260515143022-ABCD`

## ⚙️ Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Database**: MySQL/MariaDB
- **Frontend**: Blade, Bootstrap 5.3, Chart.js
- **Authentication**: Laravel Fortify
- **ORM**: Eloquent

## 🐛 Troubleshooting

### Kolom 'status' conflict dengan 'status_tracking'
Jika ada error terkait kolom 'status':
```bash
php artisan migrate:refresh
```

### Role tidak tersimpan
Pastikan sudah jalankan migration dan set role saat create user

### Keuntungan tidak terhitung
- Pastikan pengiriman status = 'selesai'
- Manual recalculate via admin panel

## 📞 Support

Untuk pertanyaan atau issue, hubungi developer backend.

## 📄 Dokumentasi Lengkap

Lihat file:
- `SISTEM_TRACKING_DOKUMENTASI.md` - Dokumentasi teknis
- `CHECKLIST_SISTEM.md` - Checklist development

---

**Created**: May 15, 2026  
**Status**: Ready to Deploy ✅
