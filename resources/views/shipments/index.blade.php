@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Daftar Pengiriman</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('shipments.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Pengiriman
            </a>
        </div>
    </div>

    @if($shipments->count())
    <div class="card card-custom">
        <div class="card-body">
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
                        @foreach($shipments as $shipment)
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
                                <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-sm btn-info">View</a>
                                @if(auth()->user()->isKepalaGudang())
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
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $shipments->links() }}
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        Belum ada data pengiriman. <a href="{{ route('shipments.create') }}">Buat pengiriman baru</a>
    </div>
    @endif
</div>
@endsection