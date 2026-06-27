# Sistem Tracking Ekspedisi Medan - Panggururan

## Deskripsi Sistem
Sistem web untuk melacak pengiriman barang (spare part, alat/bahan bangunan, dll) dari Medan ke Panggururan dengan fitur monitoring keuntungan bulanan.

## Fitur Utama

### 1. **Tracking Barang Real-Time**
- Pelacakan status pengiriman di 6 tahap:
  - Pending: Pesanan baru diterima
  - Di Gudang: Barang disiapkan di gudang
  - Di Truk: Barang sedang diangkut ke kendaraan
  - Dalam Perjalanan: Dalam perjalanan ke Panggururan
  - Tiba: Barang tiba di tujuan
  - Selesai: Barang telah diterima
- Public tracking dengan kode resi
- Riwayat perubahan status dengan timestamp dan catatan

### 2. **Manajemen Pengiriman**
- **Kepala Gudang** dapat:
  - Membuat pengiriman baru dengan detail item
  - Mengedit pengiriman (status pending)
  - Melihat daftar pengiriman mereka
  - Tracking berdasarkan status
  
- **Admin** dapat:
  - Melihat semua pengiriman
  - Update status pengiriman
  - Menambah catatan tracking
  - Menghapus pengiriman (status pending)

### 3. **Monitoring Keuntungan**
- Laporan keuntungan per bulan
- Ringkasan:
  - Total Pendapatan (dari harga_layanan)
  - Total Biaya (dari harga_beli)
  - Total Keuntungan
  - Margin keuntungan %
- Export laporan ke CSV
- Grafik trend 6 bulan terakhir
- Hitung ulang keuntungan otomatis saat pengiriman selesai

### 4. **Dashboard**
- **Dashboard Admin**:
  - Total pengiriman, sedang diproses, selesai
  - Keuntungan bulan berjalan
  - Grafik pendapatan dan keuntungan
  - Daftar pengiriman terbaru
  
- **Dashboard Kepala Gudang**:
  - Status pengiriman mereka
  - Akses cepat input barang
  - Daftar pengiriman dengan filter status

## Database Structure

### Tables
1. **users** - Users dengan role (admin/kepala_gudang)
2. **shipments** - Data pengiriman utama
3. **shipment_items** - Detail item dalam pengiriman
4. **shipment_tracking_histories** - Riwayat perubahan status
5. **monthly_profits** - Ringkasan keuntungan per bulan

## API Routes

### Public
- `GET /tracking/{kodeResi}` - Tracking publik dengan kode resi

### Protected (Authenticated)
- `GET /dashboard` - Dashboard berdasarkan role
- `GET /shipments` - List pengiriman
- `GET /shipments/create` - Form tambah pengiriman
- `POST /shipments` - Store pengiriman baru
- `GET /shipments/{shipment}` - Detail pengiriman
- `GET /shipments/{shipment}/edit` - Form edit
- `PUT /shipments/{shipment}` - Update pengiriman
- `DELETE /shipments/{shipment}` - Hapus pengiriman
- `GET /shipments-search` - Cari pengiriman

### Tracking Routes (Protected)
- `POST /tracking/{shipment}/update-status` - Update status
- `GET /tracking/{shipment}/history` - Riwayat tracking

### Revenue Routes (Admin Only)
- `GET /revenue` - Laporan keuntungan
- `GET /revenue/{tahun}/{bulan}` - Detail bulan
- `POST /revenue/{tahun}/{bulan}/recalculate` - Hitung ulang
- `GET /revenue/export/{tahun}` - Export CSV

## File Structure

### Migrations
- `2026_05_15_000001_update_users_table_add_role.php` - Add role, no_telepon, alamat
- `2026_05_15_000002_update_shipments_table.php` - Add harga_layanan, harga_beli, dll
- `2026_05_15_000003_create_shipment_items_table.php` - Detail item
- `2026_05_15_000004_create_shipment_tracking_histories_table.php` - History tracking
- `2026_05_15_000005_create_monthly_profits_table.php` - Keuntungan per bulan

### Models
- `app/Models/User.php` - With role methods
- `app/Models/Shipment.php` - Main shipment
- `app/Models/ShipmentItem.php` - Items in shipment
- `app/Models/ShipmentTrackingHistory.php` - Status history
- `app/Models/MonthlyProfit.php` - Revenue calculation

### Controllers
- `ShipmentController` - CRUD shipments
- `TrackingController` - Status updates dan tracking
- `RevenueController` - Laporan keuntungan
- `DashboardController` - Dashboard based on role

### Views
- `shipments/index.blade.php` - List pengiriman
- `shipments/create.blade.php` - Form buat pengiriman
- `shipments/show.blade.php` - Detail pengiriman
- `shipments/edit.blade.php` - Form edit
- `shipments/search.blade.php` - Cari pengiriman
- `tracking/public.blade.php` - Public tracking
- `dashboard/admin.blade.php` - Admin dashboard
- `dashboard/kepala_gudang.blade.php` - Gudang dashboard
- `revenue/index.blade.php` - Laporan keuntungan
- `revenue/detail.blade.php` - Detail bulanan

### Middleware
- `app/Http/Middleware/IsAdmin.php` - Admin check

## Cara Menggunakan

### 1. Jalankan Migrations
```bash
php artisan migrate
```

### 2. Buat Admin User (Manual atau via Tinker)
```bash
php artisan tinker
```

```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@example.com';
$user->password = bcrypt('password');
$user->role = 'admin';
$user->save();
```

### 3. Buat Kepala Gudang User
```php
$user = new App\Models\User();
$user->name = 'Kepala Gudang';
$user->email = 'gudang@example.com';
$user->password = bcrypt('password');
$user->role = 'kepala_gudang';
$user->save();
```

### 4. Akses Website
- Login dengan user sesuai role
- Kepala Gudang: Input pengiriman di `/shipments/create`
- Admin: Manage status dan laporan keuntungan

### 5. Public Tracking
- Akses `/tracking/{kodeResi}` untuk tracking publik
- Tidak perlu login

## Workflow

### Kepala Gudang
1. Input pengiriman baru → status 'pending'
2. Barang disiapkan → admin update ke 'di_gudang'
3. Barang diangkut → admin update ke 'di_truk'
4. Dalam perjalanan → admin update ke 'dalam_perjalanan'
5. Tiba → admin update ke 'tiba'
6. Diterima → admin update ke 'selesai' → otomatis hitung keuntungan

### Admin
1. Monitor semua pengiriman di dashboard
2. Update status pengiriman sesuai progress
3. Lihat laporan keuntungan bulanan
4. Export data untuk analisis lebih lanjut

### Customer
1. Cari tracking dengan kode resi
2. Lihat status real-time pengiriman

## Tech Stack
- Laravel 11
- Bootstrap 5.3
- Chart.js (untuk grafik)
- MySQL/Database

## Status Fitur
✅ Database & Models
✅ Controllers
✅ Routes
✅ Views
✅ Authentication
✅ Role-based access
✅ Tracking system
✅ Revenue calculation
✅ Dashboard
✅ Public tracking

## Next Steps (Optional)
- [ ] Email notification saat status berubah
- [ ] SMS notification
- [ ] Mobile app
- [ ] Advanced analytics
- [ ] Integration dengan payment gateway
- [ ] API untuk third-party integration
- [ ] Multi-location support
- [ ] Advanced reporting
