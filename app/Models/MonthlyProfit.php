<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyProfit extends Model
{
    protected $table = 'monthly_profits';

    protected $fillable = [
        'tahun',
        'bulan',
        'total_pendapatan',
        'total_biaya',
        'biaya_operasional',
        'total_keuntungan',
        'jumlah_pengiriman',
        'jumlah_trip',
    ];

    protected $casts = [
        'total_pendapatan' => 'decimal:2',
        'total_biaya' => 'decimal:2',
        'biaya_operasional' => 'decimal:2',
        'total_keuntungan' => 'decimal:2',
    ];

    /**
     * Scopes
     */
    public function scopeByMonth($query, $tahun, $bulan)
    {
        return $query->where('tahun', $tahun)->where('bulan', $bulan);
    }

    public function scopeByYear($query, $tahun)
    {
        return $query->where('tahun', $tahun)->orderBy('bulan')->get();
    }

    /**
     * Static methods to calculate and update
     */
    public static function calculateForMonth($tahun, $bulan)
    {
        $startDate = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date('Y-m-t', strtotime($startDate));

        $shipments = Shipment::whereDate('tanggal_kirim', '>=', $startDate)
            ->whereDate('tanggal_kirim', '<=', $endDate)
            ->where('status_tracking', 'selesai')
            ->get();

        $totalPendapatan = $shipments->sum('harga_layanan') ?? 0;
        $totalBiaya = $shipments->sum('harga_beli') ?? 0;
        $jumlahPengiriman = $shipments->count();
        
        $monthlyProfit = self::query()->byMonth($tahun, $bulan)->first();
        
        // Get existing jumlah_trip if exists, otherwise 0
        $jumlahTrip = $monthlyProfit?->jumlah_trip ?? 0;
        
        // Biaya operasional: Rp 1.500.000 per trip
        $biayaOperasionalPerTrip = 1500000;
        $totalBiayaOperasional = $jumlahTrip * $biayaOperasionalPerTrip;
        
        // Keuntungan = Pendapatan - Biaya Beli - Biaya Operasional
        $totalKeuntungan = $totalPendapatan - $totalBiaya - $totalBiayaOperasional;
        
        if ($monthlyProfit) {
            $monthlyProfit->update([
                'total_pendapatan' => $totalPendapatan,
                'total_biaya' => $totalBiaya,
                'biaya_operasional' => $totalBiayaOperasional,
                'total_keuntungan' => $totalKeuntungan,
                'jumlah_pengiriman' => $jumlahPengiriman,
            ]);
        } else {
            $monthlyProfit = self::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'total_pendapatan' => $totalPendapatan,
                'total_biaya' => $totalBiaya,
                'biaya_operasional' => $totalBiayaOperasional,
                'total_keuntungan' => $totalKeuntungan,
                'jumlah_pengiriman' => $jumlahPengiriman,
                'jumlah_trip' => 0,
            ]);
        }

        return $monthlyProfit;
    }

    public static function getMonthName($bulan)
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        return $months[$bulan] ?? '';
    }

    public function getFormattedMonthYear()
    {
        return self::getMonthName($this->bulan) . ' ' . $this->tahun;
    }
}
