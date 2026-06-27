<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentTrackingHistory;
use App\Models\ShipmentStatusRequest;
use App\Models\MonthlyProfit;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Update shipment status
     */
    public function updateStatus(Request $request, Shipment $shipment)
    {
        // Only admin can update status
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengubah status');
        }

        $validated = $request->validate([
            'status_tracking' => 'required|in:pending,di_gudang,di_truk,dalam_perjalanan,tiba,selesai',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $shipment->updateStatus(
            $validated['status_tracking'],
            $validated['keterangan'] ?? null,
            auth()->id()
        );

        $processedRequests = ShipmentStatusRequest::where('shipment_id', $shipment->id)
            ->where('requested_status', $validated['status_tracking'])
            ->where('status', 'pending')
            ->get();

        if ($processedRequests->isNotEmpty()) {
            $processedRequests->each->update(['status' => 'processed']);
        }

        // If status changes to selesai, update monthly profit
        if ($validated['status_tracking'] === 'selesai') {
            $tahun = $shipment->tanggal_kirim->year;
            $bulan = $shipment->tanggal_kirim->month;
            MonthlyProfit::calculateForMonth($tahun, $bulan);
        }

        return back()->with('success', 'Status pengiriman berhasil diperbarui');
    }

    /**
     * Send a status request from kepala gudang to admin
     */
    public function requestStatus(Request $request, Shipment $shipment)
    {
        if (!auth()->user()->isKepalaGudang()) {
            return back()->with('error', 'Hanya kepala gudang yang dapat mengirim permintaan status');
        }

        $validated = $request->validate([
            'requested_status' => 'required|in:di_gudang,di_truk,dalam_perjalanan',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($shipment->status_tracking === 'selesai') {
            return back()->with('error', 'Status pengiriman sudah selesai dan tidak dapat diminta perubahan lagi');
        }

        $existingRequest = ShipmentStatusRequest::where('shipment_id', $shipment->id)
            ->where('requested_status', $validated['requested_status'])
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Permintaan perubahan status yang sama sudah dikirim dan menunggu konfirmasi admin');
        }

        ShipmentStatusRequest::create([
            'shipment_id' => $shipment->id,
            'requested_status' => $validated['requested_status'],
            'keterangan' => $validated['keterangan'] ?? 'Permintaan perubahan status oleh kepala gudang',
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan perubahan status telah dikirim ke admin');
    }

    /**
     * Get tracking history for a shipment
     */
    public function history(Shipment $shipment)
    {
        $histories = $shipment->trackingHistories()->paginate(10);
        $statusLabels = ShipmentTrackingHistory::getStatusLabels();

        return view('tracking.history', compact('shipment', 'histories', 'statusLabels'));
    }

    /**
     * Show pending status requests for admin
     */
    public function statusRequests()
    {
        $pendingRequests = ShipmentStatusRequest::with(['shipment', 'requestedBy'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $allRequests = ShipmentStatusRequest::with(['shipment', 'requestedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('tracking.status_requests', compact('pendingRequests', 'allRequests'));
    }

    public function approveStatusRequest(ShipmentStatusRequest $statusRequest)
    {
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk memproses permintaan ini');
        }

        if ($statusRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses');
        }

        $shipment = $statusRequest->shipment;
        $shipment->updateStatus(
            $statusRequest->requested_status,
            'Disetujui admin untuk: ' . $statusRequest->keterangan,
            auth()->id()
        );

        $statusRequest->update(['status' => 'processed']);

        if ($statusRequest->requested_status === 'selesai') {
            $tahun = $shipment->tanggal_kirim->year;
            $bulan = $shipment->tanggal_kirim->month;
            MonthlyProfit::calculateForMonth($tahun, $bulan);
        }

        return back()->with('success', 'Permintaan status berhasil disetujui');
    }

    public function rejectStatusRequest(ShipmentStatusRequest $statusRequest)
    {
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk memproses permintaan ini');
        }

        if ($statusRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses');
        }

        $statusRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Permintaan status berhasil ditolak');
    }

    /**
     * Show tracking info (public view)
     */
    public function showPublic($kodeResi)
    {
        $shipment = Shipment::where('kode_resi', $kodeResi)
            ->with('items', 'trackingHistories')
            ->first();

        if (!$shipment) {
            abort(404, 'Pengiriman tidak ditemukan');
        }

        $statusLabels = ShipmentTrackingHistory::getStatusLabels();
        $currentStatus = $shipment->status_tracking;

        return view('tracking.public', compact('shipment', 'statusLabels', 'currentStatus'));
    }
}
