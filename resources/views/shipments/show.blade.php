@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Detail Pengiriman - {{ $shipment->kode_resi }}</h2>
        </div>
        <div class="col-md-4 text-end">
            @if($shipment->status_tracking === 'pending' && auth()->user()->isAdmin())
                <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-warning">Edit</a>
            @endif
            @if(auth()->user()->isAdmin())
                <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Kode Resi:</strong> {{ $shipment->kode_resi }}</p>
                            <p><strong>Nama Barang:</strong> {{ $shipment->nama_barang }}</p>
                            <p><strong>Jenis Barang:</strong> {{ $shipment->jenis_barang }}</p>
                            <p><strong>Jumlah Barang:</strong> {{ $shipment->jumlah_barang }} item</p>
                            <p><strong>Berat Total:</strong> {{ $shipment->berat_barang }} kg</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pengirim:</strong> {{ $shipment->pengirim }}</p>
                            <p><strong>Penerima:</strong> {{ $shipment->penerima }}</p>
                            <p><strong>Alamat Tujuan:</strong> {{ $shipment->alamat_tujuan }}</p>
                            <p><strong>Tanggal Kirim:</strong> {{ $shipment->tanggal_kirim->format('d/m/Y') }}</p>
                            @if($shipment->tanggal_tiba)
                                <p><strong>Tanggal Tiba:</strong> {{ $shipment->tanggal_tiba->format('d/m/Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Status Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6>Status Saat Ini:</h6>
                        <span class="badge bg-{{ $shipment->status_tracking === 'selesai' ? 'success' : ($shipment->status_tracking === 'pending' ? 'secondary' : 'info') }} fs-6">
                            {{ $statusLabels[$shipment->status_tracking] ?? ucfirst(str_replace('_', ' ', $shipment->status_tracking)) }}
                        </span>
                    </div>

                    @if(auth()->user()->isAdmin())
                    <form action="{{ route('tracking.update-status', $shipment) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label">Ubah Status</label>
                                <select name="status_tracking" class="form-control" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="pending" {{ $shipment->status_tracking === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="di_gudang" {{ $shipment->status_tracking === 'di_gudang' ? 'selected' : '' }}>Di Gudang</option>
                                    <option value="di_truk" {{ $shipment->status_tracking === 'di_truk' ? 'selected' : '' }}>Di Truk Pengangkut</option>
                                    <option value="dalam_perjalanan" {{ $shipment->status_tracking === 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                                    <option value="tiba" {{ $shipment->status_tracking === 'tiba' ? 'selected' : '' }}>Tiba di Tujuan</option>
                                    <option value="selesai" {{ $shipment->status_tracking === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">Update Status</button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan perubahan status..."></textarea>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Detail Item</h5>
                </div>
                <div class="card-body">
                    @if($shipment->items->count())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Item</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Total</th>
                                    <th>Berat (kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shipment->items as $item)
                                <tr>
                                    <td>{{ $item->nama_item }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $item->kategori)) }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->berat }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Tidak ada item</p>
                    @endif
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header">
                    <h5>Riwayat Tracking</h5>
                </div>
                <div class="card-body">
                    @if($shipment->trackingHistories->count())
                    <div class="timeline">
                        @foreach($shipment->trackingHistories as $history)
                        <div class="timeline-item mb-4">
                            <div class="row">
                                <div class="col-md-2">
                                    <span class="badge bg-info d-block mb-2">{{ $statusLabels[$history->status] ?? $history->status }}</span>
                                    <small class="text-muted">{{ $history->waktu_perubahan->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="col-md-10">
                                    @if($history->keterangan)
                                        <p>{{ $history->keterangan }}</p>
                                    @endif
                                    @if($history->updatedBy)
                                        <small class="text-muted">Diperbarui oleh: {{ $history->updatedBy->name }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">Belum ada riwayat tracking</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Ringkasan Biaya</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Harga Layanan:</strong><br>
                        Rp {{ number_format($shipment->harga_layanan, 0, ',', '.') }}
                    </div>
                    <div class="mb-3">
                        <strong>Harga Beli:</strong><br>
                        Rp {{ number_format($shipment->harga_beli, 0, ',', '.') }}
                    </div>
                    <hr>
                    <div>
                        <strong>Keuntungan:</strong><br>
                        <span class="text-success fs-5">
                            Rp {{ number_format($shipment->calculateProfit(), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header">
                    <h5>Informasi Lainnya</h5>
                </div>
                <div class="card-body">
                    @if($shipment->user)
                        <p><strong>Input oleh:</strong> {{ $shipment->user->name }}</p>
                    @endif
                    <p><strong>Dibuat pada:</strong> {{ $shipment->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Diperbarui:</strong> {{ $shipment->updated_at->format('d/m/Y H:i') }}</p>
                    @if($shipment->catatan)
                        <p><strong>Catatan:</strong> {{ $shipment->catatan }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    padding-left: 20px;
    border-left: 2px solid #334155;
    position: relative;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -8px;
    top: 0;
    width: 14px;
    height: 14px;
    background: #0f172a;
    border: 2px solid #334155;
    border-radius: 50%;
}
</style>

@endsection
