@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Cari Pengiriman</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-body">
                    <form action="{{ route('shipments.search') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <input type="text" name="kode_resi" class="form-control" placeholder="Masukkan Kode Resi..." required>
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            @if(isset($shipment))
                <div class="card card-custom">
                    <div class="card-header">
                        <h5>Hasil Pencarian - {{ $shipment->kode_resi }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Pengirim:</strong> {{ $shipment->pengirim }}</p>
                                <p><strong>Penerima:</strong> {{ $shipment->penerima }}</p>
                                <p><strong>Alamat Tujuan:</strong> {{ $shipment->alamat_tujuan }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Nama Barang:</strong> {{ $shipment->nama_barang }}</p>
                                <p><strong>Jenis Barang:</strong> {{ $shipment->jenis_barang }}</p>
                                <p><strong>Tanggal Kirim:</strong> {{ $shipment->tanggal_kirim->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Status Saat Ini:</strong> {{ ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}
                        </div>

                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-primary">Lihat Detail Lengkap</a>
                    </div>
                </div>
            @endif

            @if(isset($error))
                <div class="alert alert-warning">
                    {{ $error }}
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
