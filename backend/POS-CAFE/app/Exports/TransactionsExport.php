<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF
use App\Exports\TransactionsExport; // Import class Export Excel (akan kita buat)
use Maatwebsite\Excel\Facades\Excel; // Import Excel

class ReportController extends Controller
{
    /**
     * Method privat untuk mengambil dan memfilter data transaksi.
     */
    private function getFilteredTransactions(Request $request)
    {
        $query = Transaction::with('user')->where('status', 'paid')->latest();

        if ($request->filled('filter_type')) {
            switch ($request->filter_type) {
                case 'daily':
                    if ($request->filled('date')) {
                        $query->whereDate('created_at', $request->date);
                    }
                    break;
                case 'monthly':
                    if ($request->filled('month')) {
                        $date = Carbon::parse($request->month);
                        $query->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month);
                    }
                    break;
                case 'yearly':
                    if ($request->filled('year')) {
                        $query->whereYear('created_at', $request->year);
                    }
                    break;
                case 'date_range':
                    if ($request->filled('start_date') && $request->filled('end_date')) {
                        $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
                    }
                    break;
            }
        } else {
            $query->whereDate('created_at', Carbon::today());
        }

        return $query;
    }

    /**
     * Menampilkan halaman laporan.
     */
    public function index(Request $request)
    {
        $query = $this->getFilteredTransactions($request);

        $totalRevenue = (clone $query)->sum('total_amount');
        $totalTransactions = (clone $query)->count();
        $transactions = $query->paginate(15)->withQueryString();

        return view('reports.index', compact('transactions', 'totalRevenue', 'totalTransactions'));
    }

    /**
     * Mengekspor laporan ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = $this->getFilteredTransactions($request);
        $transactions = $query->get(); // Ambil semua data tanpa paginasi
        $totalRevenue = $transactions->sum('total_amount');

        $pdf = Pdf::loadView('reports.pdf', compact('transactions', 'totalRevenue'));
        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Mengekspor laporan ke Excel.
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(new TransactionsExport($request), 'laporan-penjualan-' . date('Y-m-d') . '.xlsx');
    }
}