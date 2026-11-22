<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('periode', 'hari');

        if (! in_array($period, ['hari', 'minggu', 'bulan'], true)) {
            $period = 'hari';
        }

        $now = now();

        [$startDate, $endDate] = match ($period) {
            'minggu' => [
                $now->copy()->startOfWeek(Carbon::MONDAY),
                $now->copy()->endOfWeek(Carbon::SUNDAY),
            ],
            'bulan' => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ],
            default => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
            ],
        };

        /*
         * Laporan pendapatan hanya menghitung pesanan selesai.
         */
        $completedOrders = Order::query()
            ->where('status', 'Selesai')
            ->whereBetween('created_at', [$startDate, $endDate]);

        $totalPendapatan = (clone $completedOrders)->sum('total');

        $totalPesanan = (clone $completedOrders)->count();

        $rataRataPesanan = $totalPesanan > 0
            ? $totalPendapatan / $totalPesanan
            : 0;

        /*
         * Ringkasan pesanan online dan offline.
         */
        $pesananOnline = (clone $completedOrders)
            ->where('jenis_pesanan', 'online')
            ->count();

        $pesananOffline = (clone $completedOrders)
            ->whereIn('jenis_pesanan', ['dine in', 'takeaway'])
            ->count();

        $jumlahSemuaPesanan = $pesananOnline + $pesananOffline;

        $persentaseOnline = $jumlahSemuaPesanan > 0
            ? ($pesananOnline / $jumlahSemuaPesanan) * 100
            : 0;

        $persentaseOffline = $jumlahSemuaPesanan > 0
            ? ($pesananOffline / $jumlahSemuaPesanan) * 100
            : 0;

        /*
         * Lima menu terlaris berdasarkan kuantitas terjual.
         */
        $menuTerlaris = OrderDetail::query()
            ->join('orders', 'orders.id', '=', 'order_details.id_order')
            ->where('orders.status', 'Selesai')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'order_details.nama_menu',
                DB::raw('SUM(order_details.jumlah) as total_terjual'),
                DB::raw('SUM(order_details.subtotal) as total_pendapatan')
            )
            ->groupBy('order_details.nama_menu')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $penjualanMenuTerbanyak = (int) (
            $menuTerlaris->max('total_terjual') ?? 0
        );

        /*
         * Rincian pendapatan lima hari terakhir.
         */
        $dailyStart = now()->subDays(4)->startOfDay();
        $dailyEnd = now()->endOfDay();

        $dailyOrders = Order::query()
            ->where('status', 'Selesai')
            ->whereBetween('created_at', [$dailyStart, $dailyEnd])
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah_pesanan'),
                DB::raw('SUM(total) as pendapatan')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $rincianHarian = collect();

        for ($i = 4; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->toDateString();
            $daily = $dailyOrders->get($dateKey);

            $jumlah = (int) ($daily->jumlah_pesanan ?? 0);
            $pendapatan = (float) ($daily->pendapatan ?? 0);

            $rincianHarian->push([
                'tanggal' => $date->translatedFormat('d M Y'),
                'jumlah_pesanan' => $jumlah,
                'rata_rata' => $jumlah > 0
                    ? $pendapatan / $jumlah
                    : 0,
                'pendapatan' => $pendapatan,
            ]);
        }

        $totalPesananHarian = $rincianHarian->sum('jumlah_pesanan');
        $totalPendapatanHarian = $rincianHarian->sum('pendapatan');

        /*
         * Bahan yang stoknya sudah mencapai batas minimum.
         */
        $bahanMenipis = Ingredient::query()
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(8)
            ->get();

        return view('manager.laporan', compact(
            'period',
            'totalPendapatan',
            'totalPesanan',
            'rataRataPesanan',
            'pesananOnline',
            'pesananOffline',
            'persentaseOnline',
            'persentaseOffline',
            'menuTerlaris',
            'penjualanMenuTerbanyak',
            'rincianHarian',
            'totalPesananHarian',
            'totalPendapatanHarian',
            'bahanMenipis'
        ));
    }
}