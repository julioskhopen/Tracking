@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Dashboard Kepala Gudang</h2>

    <!-- Status Summary -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Pending</h6>
                    <h3 class="text-secondary">{{ $shipmentsCount['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Di Gudang</h6>
                    <h3 class="text-info">{{ $shipmentsCount['di_gudang'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Di Truk</h6>
                    <h3 class="text-warning">{{ $shipmentsCount['di_truk'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Dalam Perjalanan</h6>
                    <h3 class="text-primary">{{ $shipmentsCount['dalam_perjalanan'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Tiba</h6>
                    <h3 class="text-success">{{ $shipmentsCount['tiba'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <h6 class="text-muted">Selesai</h6>
                    <h3 class="text-success">{{ $shipmentsCount['selesai'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <a href="{{ route('shipments.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Input Pengiriman Baru
                </a>
            </div>
        </div>
    </div>

    <!-- My Shipments -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Pengiriman Saya</h5>
                </div>
                <div class="card-body">
                    @if($myShipments->count())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Resi</th>
                                    <th>Barang</th>
                                    <th>Penerima</th>
                                    <th>Alamat Tujuan</th>
                                    <th>Status</th>
                                    <th>Tanggal Kirim</th>
                                    <th>Harga Layanan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myShipments as $shipment)
                                <tr>
                                    <td><strong>{{ $shipment->kode_resi }}</strong></td>
                                    <td>{{ $shipment->nama_barang }}</td>
                                    <td>{{ $shipment->penerima }}</td>
                                    <td>
                                        <small>{{ substr($shipment->alamat_tujuan, 0, 30) }}...</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $shipment->status_tracking === 'selesai' ? 'success' : ($shipment->status_tracking === 'pending' ? 'secondary' : ($shipment->status_tracking === 'di_gudang' ? 'info' : ($shipment->status_tracking === 'di_truk' ? 'warning' : 'primary'))) }}">
                                            {{ ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}
                                        </span>
                                    </td>
                                    <td>{{ $shipment->tanggal_kirim->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($shipment->harga_layanan, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-sm btn-info">Detail</a>
                                        @if($shipment->status_tracking === 'pending')
                                            <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('tracking.request-status', $shipment) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="requested_status" value="di_gudang">
                                                <button type="submit" class="btn btn-sm btn-success">Minta Masuk Gudang</button>
                                            </form>
                                        @elseif($shipment->status_tracking === 'di_gudang')
                                            <form action="{{ route('tracking.request-status', $shipment) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="requested_status" value="di_truk">
                                                <button type="submit" class="btn btn-sm btn-success">Minta Di Truk Pengangkut</button>
                                            </form>
                                        @elseif($shipment->status_tracking === 'di_truk')
                                            <form action="{{ route('tracking.request-status', $shipment) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="requested_status" value="dalam_perjalanan">
                                                <button type="submit" class="btn btn-sm btn-success">Minta Dalam Perjalanan</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $myShipments->links() }}
                    @else
                    <div class="alert alert-warning">
                        Anda belum memiliki pengiriman. <a href="{{ route('shipments.create') }}">Buat pengiriman baru</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
