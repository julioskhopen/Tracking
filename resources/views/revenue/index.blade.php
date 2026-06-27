@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Laporan Keuntungan</h2>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-4">
            <form action="{{ route('revenue.index') }}" method="GET" class="row g-2">
                <div class="col-md-6">
                    <select name="tahun" class="form-control" onchange="this.form.submit()">
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ $year == $tahun ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('revenue.export', $tahun) }}" class="btn btn-secondary w-100">Export CSV</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Yearly Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Pendapatan Tahun {{ $tahun }}</h6>
                    <h3 class="text-primary">Rp {{ number_format($totalPendapatanThisYear, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Biaya</h6>
                    <h3>Rp {{ number_format($totalBiayaThisYear, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Keuntungan</h6>
                    <h3 class="text-success">Rp {{ number_format($totalKeuntunganThisYear, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengiriman</h6>
                    <h3 class="text-info">{{ $totalPengirimanThisYear }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Breakdown -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Perincian Bulanan Tahun {{ $tahun }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th>Pendapatan</th>
                                    <th>Biaya Beli</th>
                                    <th>Biaya Operasional</th>
                                    <th>Keuntungan</th>
                                    <th>Margin %</th>
                                    <th>Jumlah Pengiriman</th>
                                    <th>Jumlah Trip</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyProfits as $profit)
                                <tr>
                                    <td><strong>{{ $profit->getFormattedMonthYear() }}</strong></td>
                                    <td>Rp {{ number_format($profit->total_pendapatan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($profit->total_biaya, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($profit->biaya_operasional, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="text-success">
                                            Rp {{ number_format($profit->total_keuntungan, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($profit->total_pendapatan > 0)
                                            {{ round(($profit->total_keuntungan / $profit->total_pendapatan) * 100, 2) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    <td>{{ $profit->jumlah_pengiriman }}</td>
                                    <td><strong>{{ $profit->jumlah_trip }}</strong></td>
                                    <td>
                                        <a href="{{ route('revenue.detail', [$profit->tahun, $profit->bulan]) }}" class="btn btn-sm btn-info">Detail</a>
                                        <form action="{{ route('revenue.recalculate', [$profit->tahun, $profit->bulan]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Hitung ulang keuntungan bulan ini?')">Hitung Ulang</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
