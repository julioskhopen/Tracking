<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Ekspedisi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #ffffff;
            color: #0f172a;
        }

        .hero{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding: 40px 0;
        }

        .card-custom{
            background:#f8fafc;
            border:none;
            border-radius:20px;
            padding:40px;
            color: #0f172a;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .card-custom .muted-custom {
            color: #334155;
        }

        .btn-custom{
            background:#22c55e;
            border:none;
            padding:12px 25px;
            border-radius:10px;
            color:white;
        }

        .btn-custom:hover{
            background:#16a34a;
        }

        .form-control{
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
        }

        .form-label{
            color: #0f172a;
        }
    </style>
</head>
<body>

<div class="container hero">
    <div class="row align-items-center">

        <div class="col-md-6">
            <div class="d-flex align-items-center gap-3 mb-3">
                @if(file_exists(public_path('images/jex-logo.png')))
                    <img src="{{ asset('images/jex-logo.png') }}" alt="Logo Perusahaan" style="width:200px; height:auto;" />
                @endif
                <h1 class="fw-bold display-4 mb-0">
                    Sistem Tracking Ekspedisi
                </h1>
            </div>

            <p class="mt-4">
                Monitoring pengiriman barang rute Medan menuju Pangururan secara realtime.
            </p>

            <a href="/shipments" class="btn btn-custom mt-3">
                Masuk Sistem
            </a>
        </div>

        <div class="col-md-6">
            <div class="card card-custom shadow-lg">
                <h3 class="mb-3">Status Tracking</h3>

                <div class="mb-4">
                    <label for="resiInput" class="form-label">Cari berdasarkan No. Resi</label>
                    <div class="d-flex">
                        <input id="resiInput" type="text" class="form-control me-2" placeholder="Masukkan nomor resi...">
                        <button id="resiSearchBtn" class="btn btn-custom">Cari</button>
                    </div>
                    <small class="muted-custom">Customer dapat mencari pengiriman tanpa perlu login.</small>
                </div>

                <h5 class="mt-3">Alur Status</h5>
                <ul class="mt-2">
                    <li>Barang diterima di gudang</li>
                    <li>Barang sedang disusun</li>
                    <li>Barang dimuat ke truk</li>
                    <li>Barang dalam perjalanan</li>
                    <li>Barang tiba di tujuan</li>
                    <li>Barang diterima</li>
                </ul>

                <hr style="border-color: #334155; margin: 18px 0;">

                <h5>Kontak Person</h5>
                <p class="mb-1">Admin: <strong>0812-6313-4477</strong></p>
                <p class="mb-1">Kepala Gudang: <strong>0813-7062-6984</strong></p>
                <p class="mb-0">Email: <strong>jexekspedisi@gmail.com</strong></p>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('resiSearchBtn')?.addEventListener('click', function (e) {
        e.preventDefault();
        const kode = document.getElementById('resiInput').value.trim();
        if (!kode) return alert('Masukkan nomor resi terlebih dahulu');
        window.location.href = '/tracking/' + encodeURIComponent(kode);
    });
</script>

</body>
</html>