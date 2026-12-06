<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\TransaksiData;
use Carbon\Carbon;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = DB::table('v_ringkasan_penjualan')
            ->select('total_penjualan', 'total_pendapatan', 'penjualan_bulan_ini', 'pendapatan_hari_ini')
            ->first() ?? (object) [
                'total_penjualan' => 0,
                'total_pendapatan' => 0,
                'penjualan_bulan_ini' => 0,
                'pendapatan_hari_ini' => 0,
            ];

        $salesSeries = $this->dailySeries('transaksi_data', 'tanggal');
        $bookingSeries = $this->dailySeries('booking_data', 'created_at');
        $userSeries = $this->dailySeries('akun_data', 'created_at');

        $salesChart = $this->makeLineChart('Penjualan', $salesSeries, '#da4242', 'rgba(218, 66, 66, 0.14)');
        $bookingChart = $this->makeLineChart('Booking Reservasi', $bookingSeries, '#5c4950', 'rgba(92, 73, 80, 0.12)');
        $userChart = $this->makeLineChart('User Baru', $userSeries, '#2e9e5b', 'rgba(46, 158, 91, 0.12)');

        $chartTotals = [
            'sales' => array_sum($salesSeries['values']),
            'booking' => array_sum($bookingSeries['values']),
            'user' => array_sum($userSeries['values']),
        ];

        $adminProfile = AdminData::orderBy('id')->first() ?? (object) [
            'id' => 0,
            'nama_admin' => 'Admin Irish',
            'email_admin' => 'admin@irish.id',
        ];

        $transactions = TransaksiData::orderByDesc('tanggal')->get([
            'kode_transaksi',
            'nama_produk',
            'nama_pembeli',
            'email_pembeli',
            'jumlah',
            'total',
            'metode_pembayaran',
            'status',
            'tanggal',
        ]);

        return view('dashboard.admin', compact(
            'summary',
            'salesChart',
            'bookingChart',
            'userChart',
            'chartTotals',
            'adminProfile',
            'transactions'
        ));
    }

    private function dailySeries(string $table, string $column, int $days = 7): array
    {
        $start = Carbon::today()->subDays($days - 1);
        $buckets = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $buckets[$date->format('Y-m-d')] = [
                'label' => $date->format('d M'),
                'count' => 0,
            ];
        }

        $rows = DB::table($table)
            ->where($column, '>=', $start->startOfDay())
            ->pluck($column);

        foreach ($rows as $value) {
            $key = substr((string) $value, 0, 10);
            if (isset($buckets[$key])) {
                $buckets[$key]['count']++;
            }
        }

        return [
            'labels' => array_column($buckets, 'label'),
            'values' => array_column($buckets, 'count'),
        ];
    }

    private function makeLineChart(string $datasetLabel, array $series, string $stroke, string $fill): Chart
    {
        $chart = new Chart;
        $chart->labels($series['labels']);
        $chart->displayLegend(false);
        $chart->height(210);
        $chart->options([
            'maintainAspectRatio' => false,
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ]);
        $chart->dataset($datasetLabel, 'line', $series['values'])
            ->color($stroke)
            ->backgroundColor($fill)
            ->fill(true)
            ->lineTension(0.3);

        return $chart;
    }
}
