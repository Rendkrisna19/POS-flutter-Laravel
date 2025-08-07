<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data untuk Kartu Rekapitulasi
        $revenueToday = Transaction::whereDate('created_at', Carbon::today())->where('status', 'paid')->sum('total_amount');
        $transactionsToday = Transaction::whereDate('created_at', Carbon::today())->where('status', 'paid')->count();
        $totalMenus = Menu::count();
        $totalCategories = \App\Models\Category::count();

        // 2. Data untuk Grafik Penjualan 7 Hari Terakhir
        $salesData = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as total')
        )
        ->where('status', 'paid')
        ->where('created_at', '>=', Carbon::now()->subDays(6))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Format data untuk Chart.js
        $chartLabels = [];
        $chartData = [];
        $period = Carbon::now()->subDays(6)->toPeriod(Carbon::now()); // Buat rentang 7 hari
        foreach ($period as $date) {
            $chartLabels[] = $date->format('d M');
            $dailySale = $salesData->firstWhere('date', $date->format('Y-m-d'));
            $chartData[] = $dailySale ? $dailySale->total : 0;
        }

        // 3. Data untuk Tabel Transaksi Terbaru
        $recentTransactions = Transaction::with('user')->where('status', 'paid')->latest()->take(5)->get();

        // Kirim semua data ke view
        return view('dashboard', [
            'revenueToday' => $revenueToday,
            'transactionsToday' => $transactionsToday,
            'totalMenus' => $totalMenus,
            'totalCategories' => $totalCategories,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}