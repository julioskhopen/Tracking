@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Dashboard Admin</h2>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengiriman</h6>
                    <h3 class="text-primary">{{ $totalShipments }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Sedang Diproses</h6>
                    <h3 class="text-warning">{{ $shipmentsInProgress }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Selesai</h6>
                    <h3 class="text-success">{{ $shipmentsCompleted }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Request Status Pending</h6>
                    <h3 class="text-danger">{{ $pendingRequestsCount ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Keuntungan Bulan Ini</h6>
                    <h3 class="text-success">
                        @if($monthlyProfit)
                            Rp {{ number_format($monthlyProfit->total_keuntungan, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Summary -->
    @if($monthlyProfit)
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Ringkasan Keuangan Bulan Ini</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h6 class="text-muted">Total Pendapatan</h6>
                            <h4>Rp {{ number_format($monthlyProfit->total_pendapatan, 0, ',', '.') }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Total Biaya</h6>
                            <h4>Rp {{ number_format($monthlyProfit->total_biaya, 0, ',', '.') }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Total Keuntungan</h6>
                            <h4 class="text-success">Rp {{ number_format($monthlyProfit->total_keuntungan, 0, ',', '.') }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Jumlah Pengiriman</h6>
                            <h4>{{ $monthlyProfit->jumlah_pengiriman }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Pendapatan 6 Bulan Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Keuntungan 6 Bulan Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="profitChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Shipments -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Permintaan Status dari Kepala Gudang</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($pendingStatusRequests->count())
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Resi</th>
                                        <th>Requested Status</th>
                                        <th>Dari</th>
                                        <th>Keterangan</th>
                                        <th>Dikirim</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingStatusRequests as $request)
                                        <tr>
                                            <td><strong>{{ $request->shipment->kode_resi }}</strong></td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $request->requested_status)) }}</td>
                                            <td>{{ $request->requestedBy?->name ?? 'Tidak diketahui' }}</td>
                                            <td>{{ Str::limit($request->keterangan, 60) }}</td>
                                            <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Belum ada permintaan status pending.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Pengiriman Terbaru</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-info">Lihat Semua</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentShipments->count())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Resi</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Status</th>
                                    <th>Tanggal Kirim</th>
                                    <th>Harga Layanan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentShipments as $shipment)
                                <tr>
                                    <td><strong>{{ $shipment->kode_resi }}</strong></td>
                                    <td>{{ $shipment->pengirim }}</td>
                                    <td>{{ $shipment->penerima }}</td>
                                    <td>
                                        <span class="badge bg-{{ $shipment->status_tracking === 'selesai' ? 'success' : ($shipment->status_tracking === 'pending' ? 'secondary' : 'info') }}">
                                            {{ ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}
                                        </span>
                                    </td>
                                    <td>{{ $shipment->tanggal_kirim->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($shipment->harga_layanan, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Belum ada pengiriman</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12 text-end">
            <a href="{{ route('revenue.index') }}" class="btn btn-lg btn-primary">
                Lihat Laporan Keuntungan Lengkap
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['months']) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartData['revenues']) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: 'white' }
                }
            },
            scales: {
                y: {
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: {
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });

    // Profit Chart
    const profitCtx = document.getElementById('profitChart').getContext('2d');
    new Chart(profitCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['months']) !!},
            datasets: [{
                label: 'Keuntungan',
                data: {!! json_encode($chartData['profits']) !!},
                backgroundColor: '#198754'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: 'white' }
                }
            },
            scales: {
                y: {
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: {
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });
</script>

@endsection
