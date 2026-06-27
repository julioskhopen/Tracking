# Diagram Kelas Sistem Tracking Ekspedisi

## 1. DASHBOARD

### Halaman: Dashboard Admin
**Route:** `GET /dashboard` (admin role)
**Controller:** `DashboardController@index`
**View:** `dashboard/admin.blade.php`

```mermaid
classDiagram
    class DashboardController {
        -Request request
        +index() : View
    }
    
    class User {
        -id: int
        -name: string
        -email: string
        -role: enum
        +isAdmin() : bool
        +isKepalaGudang() : bool
    }
    
    class Shipment {
        -id: int
        -kode_resi: string
        -status_tracking: enum
        -tanggal_kirim: date
        -harga_layanan: decimal
        -harga_beli: decimal
        +calculateProfit() : decimal
        +trackingHistories() : HasMany
    }
    
    class ShipmentStatusRequest {
        -id: int
        -shipment_id: int
        -requested_status: enum
        -status: enum
        -created_at: timestamp
        +shipment() : BelongsTo
    }
    
    class MonthlyProfit {
        -tahun: int
        -bulan: int
        -total_pendapatan: decimal
        -total_biaya: decimal
        -biaya_operasional: decimal
        -jumlah_trip: int
        -total_keuntungan: decimal
        +calculateForMonth() : void
    }
    
    DashboardController --> User
    DashboardController --> Shipment
    DashboardController --> ShipmentStatusRequest
    DashboardController --> MonthlyProfit
```

**Data yang Ditampilkan:**
- Total shipment selesai
- Total keuntungan bulan ini
- Jumlah request status pending
- Chart pendapatan vs keuntungan (6 bulan terakhir)
- Tabel shipment terakhir
- Informasi kontak support

---

### Halaman: Dashboard Kepala Gudang
**Route:** `GET /dashboard` (kepala_gudang role)
**Controller:** `DashboardController@index`
**View:** `dashboard/kepala_gudang.blade.php`

```mermaid
classDiagram
    class DashboardController {
        -Request request
        +index() : View
    }
    
    class Shipment {
        -id: int
        -kode_resi: string
        -status_tracking: enum
        -pengirim: string
        -penerima: string
        +status() : string
    }
    
    class ShipmentStatusRequest {
        -id: int
        -shipment_id: int
        -requested_status: enum
        -status: enum
    }
    
    class User {
        -id: int
        -role: enum
    }
    
    DashboardController --> Shipment
    DashboardController --> ShipmentStatusRequest
    Shipment --> ShipmentStatusRequest
    ShipmentStatusRequest --> User
```

**Data yang Ditampilkan:**
- Daftar pengiriman dengan status
- Tombol minta perubahan status (pending → di_gudang → di_truk → dalam_perjalanan)
- History request status yang sudah diproses

---

## 2. SHIPMENTS (Data Pengiriman)

### Halaman: Daftar Pengiriman
**Route:** `GET /shipments`
**Controller:** `ShipmentController@index`
**View:** `shipments/index.blade.php`

```mermaid
classDiagram
    class ShipmentController {
        -ShipmentService service
        +index() : View
        +create() : View
        +store(Request) : RedirectResponse
        +show(Shipment) : View
        +edit(Shipment) : View
        +update(Request, Shipment) : RedirectResponse
        +destroy(Shipment) : RedirectResponse
    }
    
    class Shipment {
        -id: int
        -kode_resi: string
        -nama_barang: string
        -jenis_barang: string
        -jumlah_barang: int
        -berat_barang: decimal
        -pengirim: string
        -penerima: string
        -alamat_tujuan: string
        -harga_layanan: decimal
        -harga_beli: decimal
        -status_tracking: enum
        -tanggal_kirim: date
        -tanggal_tiba: date
        +items() : HasMany
        +trackingHistories() : HasMany
        +statusRequests() : HasMany
        +calculateProfit() : decimal
        +updateStatus() : void
    }
    
    class ShipmentItem {
        -id: int
        -shipment_id: int
        -nama_item: string
        -berat: decimal
        -jumlah: int
        +shipment() : BelongsTo
    }
    
    class ShipmentTrackingHistory {
        -id: int
        -shipment_id: int
        -status_tracking: enum
        -keterangan: string
        -tanggal_update: timestamp
        +shipment() : BelongsTo
    }
    
    ShipmentController --> Shipment
    Shipment --> ShipmentItem
    Shipment --> ShipmentTrackingHistory
```

**Data yang Ditampilkan:**
- Tabel daftar pengiriman (kode_resi, barang, pengirim, penerima, status, aksi)
- Filter & pencarian
- Tombol: Detail, Edit, Hapus

---

### Halaman: Input Pengiriman Baru
**Route:** `GET /shipments/create`
**Controller:** `ShipmentController@create`
**View:** `shipments/create.blade.php`

```mermaid
classDiagram
    class ShipmentController {
        +create() : View
        +store(Request) : RedirectResponse
    }
    
    class ShipmentRequest {
        +authorize() : bool
        +rules() : array
        +messages() : array
    }
    
    class Shipment {
        +fillable : array
        +create(array) : Shipment
    }
    
    class ShipmentItem {
        +fillable : array
        +create(array) : ShipmentItem
    }
    
    class ShipmentTrackingHistory {
        +create(array) : ShipmentTrackingHistory
    }
    
    ShipmentController --> ShipmentRequest
    ShipmentController --> Shipment
    Shipment --> ShipmentItem
    Shipment --> ShipmentTrackingHistory
```

**Form Input:**
- Kode Resi (auto-generated)
- Data Pengirim (nama, alamat)
- Data Penerima (nama, alamat tujuan)
- Daftar Item Barang (nama, berat, jumlah)
- Harga Layanan
- Harga Beli
- Tanggal Kirim

---

### Halaman: Detail Pengiriman
**Route:** `GET /shipments/{id}`
**Controller:** `ShipmentController@show`
**View:** `shipments/show.blade.php`

```mermaid
classDiagram
    class ShipmentController {
        +show(Shipment) : View
    }
    
    class Shipment {
        -id: int
        -kode_resi: string
        -data_pengirim : json
        -data_penerima : json
        -items: array
        -trackingHistories: array
        -statusRequests: array
        +items() : HasMany
        +trackingHistories() : HasMany
        +statusRequests() : HasMany
    }
    
    class ShipmentItem {
        -nama_item: string
        -berat: decimal
        -jumlah: int
    }
    
    class ShipmentTrackingHistory {
        -status_tracking: enum
        -keterangan: string
        -tanggal_update: timestamp
    }
    
    class ShipmentStatusRequest {
        -requested_status: enum
        -status: enum
        -keterangan: string
    }
    
    ShipmentController --> Shipment
    Shipment --> ShipmentItem
    Shipment --> ShipmentTrackingHistory
    Shipment --> ShipmentStatusRequest
```

**Informasi Ditampilkan:**
- Kode Resi & Status
- Data Pengirim & Penerima
- Daftar Item dengan berat & jumlah
- Total berat & nilai
- Profit perhitungan
- Timeline tracking history
- Daftar request status (untuk admin)
- Tombol Edit/Hapus (admin), Minta Status (kepala_gudang)

---

## 3. TRACKING

### Halaman: Tracking Publik (Tanpa Login)
**Route:** `GET /tracking/{kodeResi}`
**Controller:** `TrackingController@showPublic`
**View:** `tracking/public.blade.php`

```mermaid
classDiagram
    class TrackingController {
        +showPublic(kodeResi) : View
    }
    
    class Shipment {
        -kode_resi: string
        -status_tracking: enum
        -items: array
        -trackingHistories: array
        +where(column, value) : Shipment
    }
    
    class ShipmentItem {
        -nama_item: string
        -berat: decimal
        -jumlah: int
    }
    
    class ShipmentTrackingHistory {
        -status_tracking: enum
        -keterangan: string
        -tanggal_update: timestamp
        +getStatusLabels() : array
    }
    
    TrackingController --> Shipment
    Shipment --> ShipmentItem
    Shipment --> ShipmentTrackingHistory
```

**Data Ditampilkan:**
- Kode Resi & Status Pengiriman
- Timeline status pengiriman (pending → di_gudang → di_truk → dalam_perjalanan → tiba → selesai)
- Detail item yang dikirim
- Riwayat update status dengan waktu

---

### Halaman: Permintaan Status (Admin Only)
**Route:** `GET /tracking/status-requests`
**Controller:** `TrackingController@statusRequests`
**View:** `tracking/status_requests.blade.php`

```mermaid
classDiagram
    class TrackingController {
        +statusRequests() : View
        +approveStatusRequest(ShipmentStatusRequest) : RedirectResponse
        +rejectStatusRequest(ShipmentStatusRequest) : RedirectResponse
    }
    
    class ShipmentStatusRequest {
        -id: int
        -shipment_id: int
        -requested_status: enum
        -status: enum
        -keterangan: string
        -requested_by: int
        -created_at: timestamp
        +shipment() : BelongsTo
        +requestedBy() : BelongsTo
        +update(array) : bool
    }
    
    class Shipment {
        -kode_resi: string
        -status_tracking: enum
        +updateStatus(status, keterangan, userId) : void
    }
    
    class User {
        -id: int
        -name: string
        -role: enum
    }
    
    class MonthlyProfit {
        +calculateForMonth(tahun, bulan) : void
    }
    
    TrackingController --> ShipmentStatusRequest
    ShipmentStatusRequest --> Shipment
    ShipmentStatusRequest --> User
    TrackingController --> MonthlyProfit
```

**Data Ditampilkan:**
- **Pending Requests:** Daftar permintaan status yang belum diproses
  - Kode Resi, Status yang diminta, Diminta oleh, Waktu
  - Tombol: Setujui, Tolak

- **History Requests:** Daftar semua request (processed & rejected)
  - Filter by status (pending, processed, rejected)
  - Pagination

**Aksi Admin:**
- Setujui: Update status pengiriman + mark request processed
- Tolak: Mark request rejected (status pengiriman tetap)

---

## 4. REVENUE (Laporan Keuntungan)

### Halaman: Daftar Laporan Keuntungan
**Route:** `GET /revenue`
**Controller:** `RevenueController@index`
**View:** `revenue/index.blade.php`

```mermaid
classDiagram
    class RevenueController {
        -Request request
        +index() : View
        +recalculate(tahun, bulan) : RedirectResponse
        +export(tahun) : Response
    }
    
    class MonthlyProfit {
        -tahun: int
        -bulan: int
        -total_pendapatan: decimal
        -total_biaya: decimal
        -biaya_operasional: decimal
        -jumlah_trip: int
        -total_keuntungan: decimal
        -jumlah_pengiriman: int
        +byYear(tahun) : Collection
        +byMonth(tahun, bulan) : MonthlyProfit
        +calculateForMonth(tahun, bulan) : void
        +getFormattedMonthYear() : string
    }
    
    class Shipment {
        -kode_resi: string
        -status_tracking: enum
        -harga_layanan: decimal
        -harga_beli: decimal
        -tanggal_kirim: date
        +where(status, value) : Collection
        +whereYear() : Collection
    }
    
    RevenueController --> MonthlyProfit
    RevenueController --> Shipment
```

**Data Ditampilkan:**
- **Filter:** Pilih tahun (dropdown)
- **Summary Tahunan:**
  - Total Pendapatan Tahun
  - Total Biaya Beli
  - Total Keuntungan
  - Total Pengiriman

- **Tabel Perincian Bulanan:**
  - Bulan | Pendapatan | Biaya Beli | Biaya Operasional | Keuntungan | Margin % | Jumlah Pengiriman | Jumlah Trip | Aksi

**Tombol Aksi:**
- Detail (per bulan)
- Hitung Ulang (recalculate profit)
- Export CSV

---

### Halaman: Detail Laporan Keuntungan (Per Bulan)
**Route:** `GET /revenue/{tahun}/{bulan}`
**Controller:** `RevenueController@detail`
**View:** `revenue/detail.blade.php`

```mermaid
classDiagram
    class RevenueController {
        +detail(tahun, bulan) : View
        +updateTrip(Request, tahun, bulan) : RedirectResponse
    }
    
    class MonthlyProfit {
        -tahun: int
        -bulan: int
        -total_pendapatan: decimal
        -total_biaya: decimal
        -biaya_operasional: decimal
        -jumlah_trip: int
        -total_keuntungan: decimal
        -jumlah_pengiriman: int
        +update(array) : bool
        +calculateForMonth(tahun, bulan) : void
    }
    
    class Shipment {
        -kode_resi: string
        -nama_barang: string
        -pengirim: string
        -penerima: string
        -harga_layanan: decimal
        -harga_beli: decimal
        -status_tracking: enum
        -tanggal_kirim: date
        +calculateProfit() : decimal
        +whereDate(column, operator, date) : Collection
    }
    
    class ShipmentItem {
        -nama_item: string
        -berat: decimal
    }
    
    RevenueController --> MonthlyProfit
    RevenueController --> Shipment
    Shipment --> ShipmentItem
```

**Data Ditampilkan:**

- **Tombol:** "Update Jumlah Trip" (Modal)
  - Input jumlah trip: `Jumlah Trip × Rp 1.500.000`
  - Automatic recalculate profit saat disimpan

- **Summary Cards:**
  - Total Pendapatan
  - Total Biaya Beli
  - Biaya Operasional (dengan label trip)
  - Total Keuntungan
  - Jumlah Pengiriman

- **Tabel Daftar Pengiriman Bulan Ini:**
  - Kode Resi | Barang | Pengirim | Penerima | Pendapatan | Biaya | Keuntungan | Detail

**Formula Perhitungan:**
```
Total Pendapatan = SUM(harga_layanan) dimana status_tracking = 'selesai'
Total Biaya = SUM(harga_beli) dimana status_tracking = 'selesai'
Biaya Operasional = jumlah_trip × Rp 1.500.000
Total Keuntungan = Total Pendapatan - Total Biaya - Biaya Operasional
Margin % = (Total Keuntungan / Total Pendapatan) × 100%
```

---

## 5. DATABASE SCHEMA

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "user_id"
    USERS ||--o{ SHIPMENT_STATUS_REQUESTS : "requested_by"
    USERS ||--o{ SHIPMENT_TRACKING_HISTORIES : "updated_by"
    
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "shipment_id"
    SHIPMENTS ||--o{ SHIPMENT_TRACKING_HISTORIES : "shipment_id"
    SHIPMENTS ||--o{ SHIPMENT_STATUS_REQUESTS : "shipment_id"
    
    MONTHLY_PROFITS : "Aggregated data per month"
    
    USERS {
        int id PK
        string name
        string email UK
        string password
        enum role "admin, kepala_gudang, user"
        timestamps
    }
    
    SHIPMENTS {
        int id PK
        int user_id FK
        string kode_resi UK
        string nama_barang
        string jenis_barang
        text deskripsi
        int jumlah_barang
        decimal berat_barang
        string pengirim
        string penerima
        string alamat_tujuan
        string ongkir
        decimal harga_layanan
        decimal harga_beli
        enum status_tracking
        date tanggal_kirim
        date tanggal_tiba
        text catatan
        timestamps
    }
    
    SHIPMENT_ITEMS {
        int id PK
        int shipment_id FK
        string nama_item
        decimal berat
        int jumlah
        timestamps
    }
    
    SHIPMENT_TRACKING_HISTORIES {
        int id PK
        int shipment_id FK
        enum status_tracking
        string keterangan
        int updated_by FK
        timestamp tanggal_update
        timestamps
    }
    
    SHIPMENT_STATUS_REQUESTS {
        int id PK
        int shipment_id FK
        enum requested_status
        string keterangan
        int requested_by FK
        enum status "pending, processed, rejected"
        timestamps
    }
    
    MONTHLY_PROFITS {
        int id PK
        int tahun
        int bulan
        decimal total_pendapatan
        decimal total_biaya
        decimal biaya_operasional
        int jumlah_trip
        decimal total_keuntungan
        int jumlah_pengiriman
        timestamps
    }
```

---

## 6. FLOW USER JOURNEY

### Admin Flow
```
Login 
  ↓
Dashboard Admin (metrics, pending requests, recent shipments)
  ├─→ Laporan Keuntungan
  │    ├─→ Lihat ringkasan tahunan
  │    ├─→ Detail per bulan
  │    ├─→ Update Jumlah Trip
  │    └─→ Export CSV
  ├─→ Permintaan Status
  │    ├─→ Lihat pending requests
  │    ├─→ Approve request (update status pengiriman + mark processed)
  │    ├─→ Reject request (mark rejected)
  │    └─→ View history
  ├─→ Data Pengiriman
  │    ├─→ Lihat semua pengiriman
  │    ├─→ Input pengiriman baru
  │    ├─→ Edit/Hapus pengiriman
  │    └─→ Lihat detail + tracking
  └─→ Logout
```

### Kepala Gudang Flow
```
Login
  ↓
Dashboard Kepala Gudang (daftar pengiriman, status, request form)
  ├─→ Minta Status (pending → di_gudang → di_truk → dalam_perjalanan)
  ├─→ View Request History
  └─→ Logout
```

### Public User Flow (Tanpa Login)
```
Halaman Utama
  ├─→ Input No. Resi di sidebar
  │    ↓
  │ Tracking Page (public)
  │    ├─→ Lihat status pengiriman
  │    ├─→ Lihat timeline tracking
  │    └─→ Lihat detail item
  └─→ Logout (jika sudah login)
```

---

## 7. API ENDPOINTS SUMMARY

| Method | Endpoint | Controller | Auth | Fungsi |
|--------|----------|-----------|------|--------|
| GET | /dashboard | DashboardController@index | Auth | Lihat dashboard sesuai role |
| GET | /shipments | ShipmentController@index | Auth | Daftar pengiriman |
| GET | /shipments/create | ShipmentController@create | Auth | Form input pengiriman |
| POST | /shipments | ShipmentController@store | Auth | Simpan pengiriman baru |
| GET | /shipments/{id} | ShipmentController@show | Auth | Detail pengiriman |
| GET | /shipments/{id}/edit | ShipmentController@edit | Auth | Form edit pengiriman |
| PUT | /shipments/{id} | ShipmentController@update | Auth | Update pengiriman |
| DELETE | /shipments/{id} | ShipmentController@destroy | Auth | Hapus pengiriman |
| GET | /tracking/{kodeResi} | TrackingController@showPublic | Public | Lihat tracking (publik) |
| GET | /tracking/status-requests | TrackingController@statusRequests | Admin | Daftar request status |
| POST | /tracking/{shipment}/request-status | TrackingController@requestStatus | KepalaGudang | Minta status |
| POST | /tracking/{shipment}/update-status | TrackingController@updateStatus | Admin | Update status |
| POST | /tracking/{statusRequest}/approve | TrackingController@approveStatusRequest | Admin | Setujui request |
| POST | /tracking/{statusRequest}/reject | TrackingController@rejectStatusRequest | Admin | Tolak request |
| GET | /revenue | RevenueController@index | Admin | Laporan keuntungan |
| GET | /revenue/{tahun}/{bulan} | RevenueController@detail | Admin | Detail laporan bulan |
| POST | /revenue/{tahun}/{bulan}/update-trip | RevenueController@updateTrip | Admin | Update jumlah trip |
| POST | /revenue/{tahun}/{bulan}/recalculate | RevenueController@recalculate | Admin | Recalculate profit |
| GET | /revenue/export/{tahun} | RevenueController@export | Admin | Export laporan CSV |

---

## 8. ROLE & PERMISSIONS MATRIX

| Fitur | Admin | Kepala Gudang | User |
|-------|-------|---------------|------|
| Dashboard | ✅ (metrics) | ✅ (daftar pengiriman) | ✅ (basic) |
| Lihat Pengiriman | ✅ | ✅ | ✅ |
| Input Pengiriman | ✅ | ❌ | ❌ |
| Edit/Hapus Pengiriman | ✅ | ❌ | ❌ |
| Update Status Pengiriman | ✅ | ❌ | ❌ |
| Minta Perubahan Status | ❌ | ✅ | ❌ |
| Approve Request Status | ✅ | ❌ | ❌ |
| Reject Request Status | ✅ | ❌ | ❌ |
| Laporan Keuntungan | ✅ | ❌ | ❌ |
| Update Jumlah Trip | ✅ | ❌ | ❌ |
| Tracking Publik | ✅ | ✅ | ✅ |

---

Generated: 2026-06-24
Version: 1.0
