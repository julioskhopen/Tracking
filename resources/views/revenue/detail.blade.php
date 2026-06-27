@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Detail Keuntungan {{ $monthlyProfit->getFormattedMonthYear() }}</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('revenue.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <!-- Update Trip Modal Toggle -->
    <div class="row mb-4">
        <div class="col-md-12">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateTripModal">
                Update Jumlah Trip
            </button>
        </div>
    </div>

    <!-- Update Trip Modal -->
    <div class="modal fade" id="updateTripModal" tabindex="-1" aria-labelledby="updateTripModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateTripModalLabel">Update Jumlah Trip - {{ $monthlyProfit->getFormattedMonthYear() }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('revenue.update-trip', [$monthlyProfit->tahun, $monthlyProfit->bulan]) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="jumlah_trip" class="form-label">Jumlah Trip (1 trip = Rp 1.500.000)</label>
                            <input type="number" class="form-control" id="jumlah_trip" name="jumlah_trip" value="{{ $monthlyProfit->jumlah_trip }}" min="0" required>
                            <small class="form-text text-muted">Masukkan jumlah trip truk yang dilakukan bulan ini</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Hitung Ulang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Pendapatan</h6>
                    <h3 class="text-primary">Rp {{ number_format($monthlyProfit->total_pendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Biaya Beli</h6>
                    <h3>Rp {{ number_format($monthlyProfit->total_biaya, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Biaya Operasional</h6>
                    <h3 class="text-warning">Rp {{ number_format($monthlyProfit->biaya_operasional, 0, ',', '.') }}</h3>
                    <small class="text-muted">{{ $monthlyProfit->jumlah_trip }} trip</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Keuntungan</h6>
                    <h3 class="text-success">Rp {{ number_format($monthlyProfit->total_keuntungan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Jumlah Pengiriman</h6>
                    <h3 class="text-info">{{ $monthlyProfit->jumlah_pengiriman }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipments Detail -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Daftar Pengiriman Bulan {{ $monthlyProfit->getFormattedMonthYear() }}</h5>
                </div>
                <div class="card-body">
                    @if($shipments->count())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Resi</th>
                                    <th>Barang</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Pendapatan</th>
                                    <th>Biaya</th>
                                    <th>Keuntungan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shipments as $shipment)
                                <tr>
                                    <td><strong>{{ $shipment->kode_resi }}</strong></td>
                                    <td>{{ $shipment->nama_barang }}</td>
                                    <td>{{ $shipment->pengirim }}</td>
                                    <td>{{ $shipment->penerima }}</td>
                                    <td>Rp {{ number_format($shipment->harga_layanan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($shipment->harga_beli, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="text-success">
                                            Rp {{ number_format($shipment->calculateProfit(), 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $shipments->links() }}
                    @else
                    <p class="text-muted">Tidak ada pengiriman pada bulan ini</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
