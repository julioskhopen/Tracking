@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Edit Pengiriman</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('shipments.update', $shipment) }}" method="POST" class="row">
        @csrf
        @method('PUT')
        
        <div class="col-md-6">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ $shipment->nama_barang }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Barang</label>
                        <input type="text" name="jenis_barang" class="form-control" value="{{ $shipment->jenis_barang }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ $shipment->deskripsi }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Kirim</label>
                        <input type="date" name="tanggal_kirim" class="form-control" value="{{ $shipment->tanggal_kirim }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Pengirim & Penerima</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Pengirim</label>
                        <input type="text" name="pengirim" class="form-control" value="{{ $shipment->pengirim }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerima</label>
                        <input type="text" name="penerima" class="form-control" value="{{ $shipment->penerima }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Tujuan</label>
                        <textarea name="alamat_tujuan" class="form-control" rows="3" required>{{ $shipment->alamat_tujuan }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Harga</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Harga Layanan (Rp)</label>
                        <input type="number" name="harga_layanan" class="form-control" step="100" value="{{ $shipment->harga_layanan }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" class="form-control" step="100" value="{{ $shipment->harga_beli }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Ringkasan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}</p>
                    <p><strong>Total Item:</strong> {{ $shipment->jumlah_barang }}</p>
                    <p><strong>Total Berat:</strong> {{ $shipment->berat_barang }} kg</p>
                    <p><strong>Keuntungan:</strong> Rp {{ number_format($shipment->calculateProfit(), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check"></i> Simpan Perubahan
            </button>
            <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-secondary btn-lg">Batal</a>
        </div>
    </form>
</div>

@endsection
