@extends('layouts.guest')

@section('content')
<div class="container-fluid py-4" style="min-height: 100vh; background: #f5f7fa;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="text-center mb-4">
                <div class="d-flex justify-content-center align-items-center gap-3 mb-3">
                    @if(file_exists(public_path('images/jex-logo.png')))
                        <img src="{{ asset('images/jex-logo.png') }}" alt="Logo Perusahaan" style="width:64px; height:auto;" />
                    @endif
                    <h1 class="display-5 fw-bold text-dark mb-0">Tracking Pengiriman</h1>
                </div>
                <p class="text-secondary">Lacak status pengiriman Anda secara real-time</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @if(isset($shipment))
                        <!-- Header Resi -->
                        <div class="row g-3 align-items-center mb-4 pb-3 border-bottom">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="text-secondary me-2">Kode Resi:</span>
                                    <strong class="fs-5">{{ $shipment->kode_resi }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span class="badge {{ $shipment->status_tracking === 'selesai' ? 'bg-success' : 'bg-primary' }} px-4 py-2 fs-6">
                                    Status: {{ $statusLabels[$shipment->status_tracking] ?? ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}
                                </span>
                            </div>
                        </div>

                        <!-- Timeline & Details in Two Columns -->
                        <div class="row g-4">
                            <!-- Left Column: Timeline -->
                            <div class="col-lg-7">
                                <div class="tracking-timeline">
                                    <div class="timeline-item {{ in_array($shipment->status_tracking, ['pending', 'di_gudang', 'di_truk', 'dalam_perjalanan', 'tiba', 'selesai']) ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Pending</h6>
                                            <p class="text-muted small mb-0">Pesanan diterima</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item {{ in_array($shipment->status_tracking, ['di_gudang', 'di_truk', 'dalam_perjalanan', 'tiba', 'selesai']) ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Di Gudang</h6>
                                            <p class="text-muted small mb-0">Barang disiapkan di gudang</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item {{ in_array($shipment->status_tracking, ['di_truk', 'dalam_perjalanan', 'tiba', 'selesai']) ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Di Truk</h6>
                                            <p class="text-muted small mb-0">Barang diangkut ke kendaraan</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item {{ in_array($shipment->status_tracking, ['dalam_perjalanan', 'tiba', 'selesai']) ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Dalam Perjalanan</h6>
                                            <p class="text-muted small mb-0">Sedang dikirim ke Panggururan</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item {{ in_array($shipment->status_tracking, ['tiba', 'selesai']) ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Tiba di Tujuan</h6>
                                            <p class="text-muted small mb-0">Barang sampai di tempat tujuan</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item {{ $shipment->status_tracking === 'selesai' ? 'active' : '' }}">
                                        <div class="timeline-marker">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="fw-bold">Selesai</h6>
                                            <p class="text-muted small mb-0">Barang telah diterima</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Details -->
                            <div class="col-lg-5">
                                <!-- Shipment Details -->
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-secondary small">Pengirim</span>
                                            <span class="fw-bold">{{ $shipment->pengirim }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-secondary small">Penerima</span>
                                            <span class="fw-bold">{{ $shipment->penerima }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <span class="text-secondary small">Alamat Tujuan</span>
                                            <span class="fw-bold text-end">{{ $shipment->alamat_tujuan }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Items -->
                                @if($shipment->items->count())
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold mb-2">Daftar Barang</h6>
                                        @foreach($shipment->items as $item)
                                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                            <span>{{ $item->nama_item }}</span>
                                            <span class="text-secondary">
                                                {{ $item->jumlah }} x {{ $item->berat }} kg
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Tracking History -->
                                @if($shipment->trackingHistories->count())
                                <div class="card border-0 bg-light mt-3">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold mb-2">Riwayat Status</h6>
                                        @foreach($shipment->trackingHistories->take(3) as $history)
                                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                            <span class="small">{{ $statusLabels[$history->status] ?? $history->status }}</span>
                                            <span class="text-secondary small">{{ $history->waktu_perubahan->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @endforeach
                                        @if($shipment->trackingHistories->count() > 3)
                                        <div class="text-center mt-2">
                                            <small class="text-secondary">+ {{ $shipment->trackingHistories->count() - 3 }} riwayat lainnya</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                    @else
                        <!-- Form Pencarian -->
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <form action="{{ route('tracking.public', '') }}" method="GET" class="mb-4">
                                    <div class="input-group">
                                        <input type="text" name="kode_resi" class="form-control form-control-lg" placeholder="Masukkan Kode Resi..." required>
                                        <button class="btn btn-primary btn-lg px-4" type="submit">Cari</button>
                                    </div>
                                </form>

                                @if(isset($error))
                                    <div class="alert alert-danger">{{ $error }}</div>
                                @endif

                                <div class="alert alert-info">
                                    <h6 class="fw-bold">Cara Menggunakan:</h6>
                                    <ol class="mb-0">
                                        <li>Masukkan kode resi pengiriman Anda</li>
                                        <li>Klik tombol "Cari"</li>
                                        <li>Lihat status pengiriman Anda secara real-time</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="/" class="text-secondary text-decoration-none">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Global */
body {
    background: #f5f7fa !important;
}

/* Card */
.card {
    border-radius: 8px;
    background: #ffffff;
}

/* Timeline */
.tracking-timeline {
    position: relative;
    padding: 10px 0;
}

.timeline-item {
    display: flex;
    margin-bottom: 20px;
    opacity: 0.3;
    transition: opacity 0.3s ease;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-item.active {
    opacity: 1;
}

.timeline-marker {
    min-width: 32px;
    height: 32px;
    background: #dee2e6;
    border-radius: 50%;
    margin-right: 15px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 12px;
    transition: all 0.3s ease;
}

.timeline-item.active .timeline-marker {
    background: #28a745;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 16px;
    top: 32px;
    width: 2px;
    height: calc(100% - 10px);
    background: #dee2e6;
}

.timeline-item.active:not(:last-child)::before {
    background: #28a745;
}

.timeline-content {
    flex: 1;
    padding-top: 3px;
}

.timeline-content h6 {
    font-size: 0.9rem;
    margin-bottom: 2px;
    color: #212529;
}

.timeline-content p {
    font-size: 0.8rem;
    margin-bottom: 0;
    color: #6c757d;
}

/* Badge */
.badge {
    font-weight: 500;
    border-radius: 4px;
}

/* Responsive */
@media (max-width: 992px) {
    .timeline-item {
        margin-bottom: 15px;
    }
    
    .timeline-marker {
        min-width: 28px;
        height: 28px;
        font-size: 10px;
        margin-right: 12px;
    }
    
    .timeline-item:not(:last-child)::before {
        left: 14px;
        top: 28px;
    }
}

@media print {
    .container-fluid {
        background: white !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .btn {
        display: none !important;
    }
}

/* Font Awesome */
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection