<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\MonthlyProfit;
use App\Models\ShipmentStatusRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            // Admin dashboard
            $totalShipments = Shipment::count();
            $shipmentsInProgress = Shipment::whereIn('status_tracking', ['pending', 'di_gudang', 'di_truk', 'dalam_perjalanan'])->count();
            $shipmentsCompleted = Shipment::where('status_tracking', 'selesai')->count();
            
            $thisMonth = date('m');
            $thisYear = date('Y');
            $monthlyProfit = MonthlyProfit::query()->byMonth($thisYear, $thisMonth)->first();
            
            // Recent shipments
            $recentShipments = Shipment::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $pendingStatusRequests = ShipmentStatusRequest::with(['shipment', 'requestedBy'])
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $pendingRequestsCount = ShipmentStatusRequest::where('status', 'pending')->count();

            // Chart data - last 6 months
            $chartData = $this->getChartData();

            return view('dashboard.admin', compact(
                'totalShipments',
                'shipmentsInProgress',
                'shipmentsCompleted',
                'monthlyProfit',
                'recentShipments',
                'chartData',
                'pendingStatusRequests',
                'pendingRequestsCount'
            ));
        } else {
            // Kepala Gudang dashboard
            $myShipments = Shipment::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $shipmentsCount = [
                'pending' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'pending')->count(),
                'di_gudang' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'di_gudang')->count(),
                'di_truk' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'di_truk')->count(),
                'dalam_perjalanan' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'dalam_perjalanan')->count(),
                'tiba' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'tiba')->count(),
                'selesai' => Shipment::where('user_id', auth()->id())->where('status_tracking', 'selesai')->count(),
            ];

            return view('dashboard.kepala_gudang', compact('myShipments', 'shipmentsCount'));
        }
    }

    /**
     * Get chart data for last 6 months
     */
    private function getChartData()
    {
        $months = [];
        $revenues = [];
        $profits = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $tahun = $date->year;
            $bulan = $date->month;

            $months[] = MonthlyProfit::getMonthName($bulan);

            $profit = MonthlyProfit::query()->byMonth($tahun, $bulan)->first();
            $revenues[] = $profit ? $profit->total_pendapatan : 0;
            $profits[] = $profit ? $profit->total_keuntungan : 0;
        }

        return [
            'months' => $months,
            'revenues' => $revenues,
            'profits' => $profits,
        ];
    }
}
