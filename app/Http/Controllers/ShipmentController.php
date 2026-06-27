<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentTrackingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shipments = Shipment::with('user', 'items', 'trackingHistories')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('shipments.index', compact('shipments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('shipments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jenis_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'alamat_tujuan' => 'required|string',
            'harga_layanan' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_kirim' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.nama_item' => 'required|string|max:255',
            'items.*.kategori' => 'required|string|max:255',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|numeric|min:0',
            'items.*.berat' => 'required|numeric|min:0',
        ]);

        try {
            $kodeResi = 'RES-' . date('YmdHis') . '-' . strtoupper(Str::random(4));

            $shipment = Shipment::create([
                'user_id' => auth()->id(),
                'kode_resi' => $kodeResi,
                'nama_barang' => $validated['nama_barang'],
                'jenis_barang' => $validated['jenis_barang'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'pengirim' => $validated['pengirim'],
                'penerima' => $validated['penerima'],
                'alamat_tujuan' => $validated['alamat_tujuan'],
                'harga_layanan' => $validated['harga_layanan'],
                'harga_beli' => $validated['harga_beli'],
                'tanggal_kirim' => $validated['tanggal_kirim'],
                'status' => 'pending',
                'status_tracking' => 'pending',
                'jumlah_barang' => array_sum(array_column($validated['items'], 'jumlah')),
                'berat_barang' => array_sum(array_column($validated['items'], 'berat')),
                'ongkir' => $validated['harga_layanan'],
            ]);

            // Create shipment items
            foreach ($validated['items'] as $item) {
                ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'nama_item' => $item['nama_item'],
                    'kategori' => $item['kategori'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total_harga' => $item['harga_satuan'] * $item['jumlah'],
                    'berat' => $item['berat'],
                ]);
            }

            // Create initial tracking history
            ShipmentTrackingHistory::create([
                'shipment_id' => $shipment->id,
                'status' => 'pending',
                'keterangan' => 'Pengiriman baru dibuat',
                'updated_by' => auth()->id(),
            ]);

            return redirect()->route('shipments.show', $shipment)
                ->with('success', 'Pengiriman berhasil dibuat dengan kode resi: ' . $kodeResi);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Shipment $shipment)
    {
        $shipment->load('user', 'items', 'trackingHistories');
        $statusLabels = ShipmentTrackingHistory::getStatusLabels();
        
        return view('shipments.show', compact('shipment', 'statusLabels'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shipment $shipment)
    {
        $shipment->load('items');
        return view('shipments.edit', compact('shipment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shipment $shipment)
    {
        // Only allow editing if status is still pending
        if ($shipment->status_tracking !== 'pending') {
            return back()->with('error', 'Hanya pengiriman dengan status pending yang dapat diedit');
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jenis_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'pengirim' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'alamat_tujuan' => 'required|string',
            'harga_layanan' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_kirim' => 'required|date',
        ]);

        $shipment->update($validated);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Pengiriman berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shipment $shipment)
    {
        if ($shipment->status_tracking !== 'pending') {
            return back()->with('error', 'Hanya pengiriman dengan status pending yang dapat dihapus');
        }

        $shipment->delete();

        return redirect()->route('shipments.index')
            ->with('success', 'Pengiriman berhasil dihapus');
    }

    /**
     * Search shipment by kode_resi
     */
    public function search(Request $request)
    {
        $kodeResi = $request->query('kode_resi');
        
        if (!$kodeResi) {
            return view('shipments.search');
        }

        $shipment = Shipment::where('kode_resi', $kodeResi)
            ->with('items', 'trackingHistories')
            ->first();

        if (!$shipment) {
            return view('shipments.search')
                ->with('error', 'Pengiriman tidak ditemukan');
        }

        return view('shipments.search', compact('shipment'));
    }
}