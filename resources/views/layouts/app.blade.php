<!DOCTYPE html>
<html>
<head>
    <title>Tracking Ekspedisi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#ffffff;
            color:#0f172a;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:#f8fafc;
            position:fixed;
            padding:20px;
            border-right: 1px solid #e2e8f0;
        }

        .content{
            margin-left:270px;
            padding:20px;
            min-height:100vh;
        }

        .sidebar a{
            display:block;
            color:#0f172a;
            text-decoration:none;
            margin-bottom:15px;
            padding:10px;
            border-radius:10px;
            transition: background .2s ease;
        }

        .sidebar a:hover{
            background:#dcfce7;
        }

        .card-custom{
            background:#ffffff;
            border:1px solid #e2e8f0;
            border-radius:20px;
            color: #0f172a;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .sidebar label,
        .sidebar h3,
        .sidebar strong {
            color: #0f172a;
        }

        .sidebar p {
            color: #334155;
        }

        .sidebar .contact p {
            color: #334155;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .sidebar .form-control {
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
        }

        .btn-custom {
            background: #22c55e;
            border: none;
            color: white;
        }

        .btn-custom:hover,
        .btn-custom:focus {
            background: #16a34a;
        }

        .btn-green {
            background: #22c55e;
            border: none;
            color: white;
        }

        .btn-green:hover,
        .btn-green:focus {
            background: #16a34a;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 class="mb-4">EKSPEDISI</h3>
    <div class="mb-3">
        <label for="sidebarResi" class="form-label" style="font-size:13px;">Cari No. Resi</label>
        <div class="d-flex">
            <input id="sidebarResi" type="text" class="form-control form-control-sm me-2" placeholder="No. Resi">
            <button id="sidebarResiBtn" class="btn btn-sm btn-green">Go</button>
        </div>
    </div>

    <a href="/dashboard">Dashboard</a>
    <a href="/shipments">Data Pengiriman</a>
    <a href="/shipments/create">Input Barang</a>
    <a href="{{ route('shipments.search') }}">Cari Pengiriman</a>
    
    @if(auth()->user()->isAdmin())
    <hr style="border-color: #334155; margin: 20px 0;">
    <h6 style="color: #94a3b8; font-size: 12px; text-transform: uppercase; margin-bottom: 10px;">Admin</h6>
    <a href="{{ route('revenue.index') }}">Laporan Keuntungan</a>
    <a href="{{ route('tracking.status-requests') }}">
        Permintaan Status
        @if(isset($pendingRequestsCount) && $pendingRequestsCount > 0)
            <span class="badge bg-danger ms-2">{{ $pendingRequestsCount }}</span>
        @endif
    </a>
    @endif

    <hr style="border-color: #334155; margin: 20px 0;">
    <div class="mb-3 contact">
        <strong>Kontak</strong>
        <p class="mb-1">Admin: 0812-6313-4477</p>
        <p class="mb-0">jexekspedisi@gmail.com</p>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
<!-- content is rendered above; duplicate block removed to avoid rendering pages twice -->
<script>
    document.getElementById('sidebarResiBtn')?.addEventListener('click', function (e) {
        e.preventDefault();
        const kode = document.getElementById('sidebarResi').value.trim();
        if (!kode) return alert('Masukkan nomor resi terlebih dahulu');
        window.location.href = '/tracking/' + encodeURIComponent(kode);
    });
</script>

</body>
</html>