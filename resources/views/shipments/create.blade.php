@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Tambah Pengiriman Baru</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('shipments.store') }}" method="POST" id="shipmentForm" class="row">
        @csrf
        
        <div class="col-md-6">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Barang</label>
                        <input type="text" name="jenis_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Kirim</label>
                        <input type="date" name="tanggal_kirim" class="form-control" required>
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
                        <input type="text" name="pengirim" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerima</label>
                        <input type="text" name="penerima" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Tujuan</label>
                        <textarea name="alamat_tujuan" class="form-control" rows="3" required></textarea>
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
                        <input type="number" name="harga_layanan" class="form-control" step="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" class="form-control" step="100" required>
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
                    <p><strong>Keuntungan:</strong> Rp <span id="keuntungan">0</span></p>
                    <p><strong>Total Item:</strong> <span id="totalItem">0</span></p>
                    <p><strong>Total Berat:</strong> <span id="totalBerat">0</span> kg</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Detail Barang</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <button type="button" class="btn btn-sm btn-success" id="addItemBtn">
                                <i class="bi bi-plus"></i> Tambah Item
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="itemsContainer">
                        <div class="item-row mb-3 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Nama Item</label>
                                    <input type="text" name="items[0][nama_item]" class="form-control" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Kategori</label>
                                    <select name="items[0][kategori]" class="form-control" required>
                                        <option value="spare_part">Spare Part</option>
                                        <option value="alat_bangunan">Alat Bangunan</option>
                                        <option value="bahan_bangunan">Bahan Bangunan</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" name="items[0][jumlah]" class="form-control item-jumlah" value="1" min="1" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Harga Satuan</label>
                                    <input type="number" name="items[0][harga_satuan]" class="form-control item-harga" step="100" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Berat (kg)</label>
                                    <input type="number" name="items[0][berat]" class="form-control item-berat" step="0.1" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-sm btn-danger w-100 removeItemBtn">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check"></i> Simpan Pengiriman
            </button>
            <a href="{{ route('shipments.index') }}" class="btn btn-secondary btn-lg">Batal</a>
        </div>
    </form>
</div>

<script>
let itemCount = 1;

document.getElementById('addItemBtn').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const newItem = document.querySelector('.item-row').cloneNode(true);
    
    // Update names
    newItem.querySelectorAll('input, select').forEach(el => {
        const name = el.getAttribute('name');
        if (name) {
            el.setAttribute('name', name.replace(/\[\d+\]/, `[${itemCount}]`));
        }
        el.value = '';
    });
    
    // Add remove listener
    newItem.querySelector('.removeItemBtn').addEventListener('click', function() {
        newItem.remove();
        updateSummary();
    });
    
    container.appendChild(newItem);
    itemCount++;
    updateSummary();
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('item-jumlah') || 
        e.target.classList.contains('item-harga') || 
        e.target.classList.contains('item-berat') ||
        e.target.name === 'harga_layanan' ||
        e.target.name === 'harga_beli') {
        updateSummary();
    }
});

function updateSummary() {
    let totalItem = 0;
    let totalBerat = 0;
    
    document.querySelectorAll('.item-jumlah').forEach(el => {
        totalItem += parseInt(el.value) || 0;
    });
    
    document.querySelectorAll('.item-berat').forEach(el => {
        totalBerat += parseFloat(el.value) || 0;
    });
    
    const hargaLayanan = parseFloat(document.querySelector('[name="harga_layanan"]').value) || 0;
    const hargaBeli = parseFloat(document.querySelector('[name="harga_beli"]').value) || 0;
    const keuntungan = hargaLayanan - hargaBeli;
    
    document.getElementById('totalItem').textContent = totalItem;
    document.getElementById('totalBerat').textContent = totalBerat.toFixed(1);
    document.getElementById('keuntungan').textContent = new Intl.NumberFormat('id-ID').format(Math.max(0, keuntungan));
}

// Remove button listener
document.querySelectorAll('.removeItemBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (document.querySelectorAll('.item-row').length > 1) {
            this.closest('.item-row').remove();
            updateSummary();
        }
    });
});
</script>

@endsection
