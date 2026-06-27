@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Permintaan Status Pengiriman</h2>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-body">
            <h5>Permintaan Status Pending</h5>
            @if($pendingRequests->count())
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Kode Resi</th>
                                <th>Requested Status</th>
                                <th>Dari</th>
                                <th>Keterangan</th>
                                <th>Dikirim</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingRequests as $request)
                                <tr>
                                    <td><strong>{{ $request->shipment->kode_resi }}</strong></td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $request->requested_status)) }}</td>
                                    <td>{{ $request->requestedBy?->name ?? 'Tidak diketahui' }}</td>
                                    <td>{{ $request->keterangan }}</td>
                                    <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <form action="{{ route('tracking.status-requests.approve', $request) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                        <form action="{{ route('tracking.status-requests.reject', $request) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning">Belum ada permintaan status pending.</div>
            @endif
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <h5>Riwayat Permintaan Status</h5>
            @if($allRequests->count())
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Kode Resi</th>
                                <th>Requested Status</th>
                                <th>Dari</th>
                                <th>Status Request</th>
                                <th>Dikirim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allRequests as $request)
                                <tr>
                                    <td><strong>{{ $request->shipment->kode_resi }}</strong></td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $request->requested_status)) }}</td>
                                    <td>{{ $request->requestedBy?->name ?? 'Tidak diketahui' }}</td>
                                    <td>{{ ucfirst($request->status) }}</td>
                                    <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $allRequests->links() }}
            @else
                <div class="alert alert-warning">Belum ada riwayat permintaan status.</div>
            @endif
        </div>
    </div>
</div>
@endsection
