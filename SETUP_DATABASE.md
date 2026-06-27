# SETUP DATABASE - Sistem Tracking Ekspedisi

## Step-by-Step Setup untuk Windows

### Step 1: Jalankan Migrations
```powershell
php artisan migrate
```

### Step 2: Buat Users via Tinker

Jalankan tinker:
```powershell
php artisan tinker
```

#### Buat User Admin:
```php
$admin = new App\Models\User();
$admin->name = "Admin Ekspedisi";
$admin->email = "admin@exptrack.local";
$admin->password = bcrypt("admin123");
$admin->role = "admin";
$admin->no_telepon = "0812xxxxxxxx";
$admin->alamat = "Medan";
$admin->save();
```

#### Buat User Kepala Gudang:
```php
$gudang = new App\Models\User();
$gudang->name = "Kepala Gudang";
$gudang->email = "gudang@exptrack.local";
$gudang->password = bcrypt("gudang123");
$gudang->role = "kepala_gudang";
$gudang->no_telepon = "0813xxxxxxxx";
$gudang->alamat = "Gudang Medan";
$gudang->save();
```

#### Exit Tinker:
```php
exit
```

### Step 3: Jalankan Server

```powershell
php artisan serve
```

Server akan berjalan di: **http://localhost:8000**

---

## Quick Test

### Test 1: Login sebagai Admin
1. Buka http://localhost:8000
2. Login dengan:
   - Email: `admin@exptrack.local`
   - Password: `admin123`
3. Anda akan diarahkan ke Dashboard Admin

### Test 2: Login sebagai Kepala Gudang
1. Logout dari admin
2. Login dengan:
   - Email: `gudang@exptrack.local`
   - Password: `gudang123`
3. Anda akan diarahkan ke Dashboard Kepala Gudang

### Test 3: Input Pengiriman (Kepala Gudang)
1. Buka Menu: Input Barang
2. Isi form dengan:
   - Nama Barang: "Ban Mobil"
   - Jenis Barang: "Spare Part"
   - Pengirim: "Bengkel A"
   - Penerima: "Bengkel B"
   - Alamat Tujuan: "Panggururan"
   - Harga Layanan: 500000
   - Harga Beli: 400000
3. Tambah Item dengan klik "Tambah Item"
4. Submit

### Test 4: Update Status (Admin)
1. Login sebagai Admin
2. Buka Pengiriman yang baru dibuat
3. Update Status ke: "di_gudang"
4. Tambah catatan (optional)
5. Submit

### Test 5: Lihat Laporan Keuntungan (Admin)
1. Login sebagai Admin
2. Buka Menu: Laporan Keuntungan
3. Pilih tahun dan bulan
4. Lihat ringkasan dan detail pengiriman

### Test 6: Public Tracking
1. Ambil kode resi dari pengiriman
2. Akses: http://localhost:8000/tracking/{kodeResi}
3. Lihat status tracking tanpa login

---

## Troubleshooting

### Error: "Base table or view not found"
- Pastikan sudah jalankan: `php artisan migrate`
- Jika masih error, coba: `php artisan migrate:fresh`

### Error: "Column not found"
- Jalankan ulang migrations: `php artisan migrate:refresh`

### Error: "Class not found"
- Jalankan: `composer dump-autoload`

### Password tidak bisa decrypt
- Generate key baru: `php artisan key:generate`
- Jalankan ulang migrations

---

## Database Structure

Setelah migrations, database akan memiliki table:
- ✅ users
- ✅ shipments
- ✅ shipment_items
- ✅ shipment_tracking_histories
- ✅ monthly_profits
- ✅ dan tabel default Laravel lainnya

---

## File Dokumentasi

Baca juga file:
1. **README_TRACKING_SYSTEM.md** - Dokumentasi lengkap
2. **SISTEM_TRACKING_DOKUMENTASI.md** - Spesifikasi teknis
3. **CHECKLIST_SISTEM.md** - Checklist development

---

## Tips & Tricks

### Menghapus semua data dan reset
```powershell
php artisan migrate:refresh
```

### Seed demo data
Create seeder untuk demo data jika diperlukan

### Export revenue ke CSV
Dari admin dashboard, klik "Export CSV" di laporan keuntungan

---

**Created**: May 15, 2026  
**Last Updated**: May 15, 2026  
**Status**: Ready to Deploy ✅
