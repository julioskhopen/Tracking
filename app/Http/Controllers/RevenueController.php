<?php

namespace App\Http\Controllers;

use App\Models\MonthlyProfit;
use App\Models\Shipment;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    /**
     * Show monthly revenue report
     */
    public function index()
    {
        // Only admin can view revenue
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $tahun = request('tahun', date('Y'));
        $bulan = request('bulan', date('m'));

        $monthlyProfits = MonthlyProfit::byYear($tahun);
        $currentProfit = MonthlyProfit::query()->byMonth($tahun, $bulan)->first();

        // Ensure monthly profit data exists for completed shipments in the selected year/month
        if ($monthlyProfits->isEmpty()) {
            $completedMonths = Shipment::selectRaw('YEAR(tanggal_kirim) as tahun, MONTH(tanggal_kirim) as bulan')
                ->where('status_tracking', 'selesai')
                ->whereYear('tanggal_kirim', $tahun)
                ->groupBy('tahun', 'bulan')
                ->get();

            foreach ($completedMonths as $month) {
                MonthlyProfit::calculateForMonth($month->tahun, $month->bulan);
            }

            $monthlyProfits = MonthlyProfit::byYear($tahun);
            $currentProfit = MonthlyProfit::byMonth($tahun, $bulan);
        }

        if (!$currentProfit && Shipment::whereYear('tanggal_kirim', $tahun)
            ->whereMonth('tanggal_kirim', $bulan)
            ->where('status_tracking', 'selesai')
            ->exists()) {
            MonthlyProfit::calculateForMonth($tahun, $bulan);
            $currentProfit = MonthlyProfit::query()->byMonth($tahun, $bulan)->first();
            $monthlyProfits = MonthlyProfit::byYear($tahun);
        }

        // Get summary
        $totalPendapatanThisYear = MonthlyProfit::where('tahun', $tahun)->sum('total_pendapatan');
        $totalBiayaThisYear = MonthlyProfit::where('tahun', $tahun)->sum('total_biaya');
        $totalKeuntunganThisYear = MonthlyProfit::where('tahun', $tahun)->sum('total_keuntungan');
        $totalPengirimanThisYear = MonthlyProfit::where('tahun', $tahun)->sum('jumlah_pengiriman');

        $years = Shipment::selectRaw('YEAR(tanggal_kirim) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('revenue.index', compact(
            'monthlyProfits',
            'currentProfit',
            'tahun',
            'bulan',
            'totalPendapatanThisYear',
            'totalBiayaThisYear',
            'totalKeuntunganThisYear',
            'totalPengirimanThisYear',
            'years'
        ));
    }

    /**
     * Show revenue detail for a specific month
     */
    public function detail($tahun, $bulan)
    {
        // Only admin can view revenue
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $startDate = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date('Y-m-t', strtotime($startDate));

        $shipments = Shipment::whereDate('tanggal_kirim', '>=', $startDate)
            ->whereDate('tanggal_kirim', '<=', $endDate)
            ->with('items')
            ->orderBy('tanggal_kirim', 'desc')
            ->paginate(20);

        $monthlyProfit = MonthlyProfit::query()->byMonth($tahun, $bulan)->first();

        return view('revenue.detail', compact('shipments', 'monthlyProfit', 'tahun', 'bulan'));
    }

    /**
     * Update jumlah trip untuk satu bulan
     */
    public function updateTrip(Request $request, $tahun, $bulan)
    {
        // Only admin can update
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'jumlah_trip' => 'required|numeric|min:0',
        ]);

        $monthlyProfit = MonthlyProfit::query()->byMonth($tahun, $bulan)->firstOrFail();
        $monthlyProfit->update(['jumlah_trip' => $validated['jumlah_trip']]);

        // Recalculate keuntungan based on new trip count
        MonthlyProfit::calculateForMonth($tahun, $bulan);

        return back()->with('success', 'Jumlah trip berhasil diupdate dan keuntungan telah dihitung ulang');
    }

    /**
     * Recalculate revenue for a month (admin action)
     */
    public function recalculate($tahun, $bulan)
    {
        // Only admin can recalculate
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        MonthlyProfit::calculateForMonth($tahun, $bulan);

        return back()->with('success', 'Keuntungan bulan tersebut berhasil dihitung ulang');
    }

    /**
     * Export revenue report
     */
    public function export($tahun)
{
    // Only admin can export
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized');
    }

    $monthlyProfits = MonthlyProfit::byYear($tahun);

    $csv = "Bulan,Pendapatan,Biaya Beli,Biaya Operasional,Keuntungan,Jumlah Pengiriman,Jumlah Trip\n";

    foreach ($monthlyProfits as $profit) {
        $csv .= "{$profit->getFormattedMonthYear()},{$profit->total_pendapatan},{$profit->total_biaya},{$profit->biaya_operasional},{$profit->total_keuntungan},{$profit->jumlah_pengiriman},{$profit->jumlah_trip}\n";
    }

    return response($csv, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"revenue_$tahun.csv\"",
    ]);
}
}
