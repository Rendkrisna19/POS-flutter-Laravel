<!-- resources/views/reports/index.blade.php -->
<x-app-layout>
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Laporan Penjualan</h2>

    <!-- Form Filter -->
    <div class="p-6 mb-6 bg-white rounded-lg shadow-md" x-data="{ filterType: '{{ request('filter_type', 'daily') }}' }">
        <form action="{{ route('reports.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Pilihan Tipe Filter -->
                <div>
                    <label for="filter_type" class="block text-sm font-medium text-gray-700">Filter Berdasarkan</label>
                    <select name="filter_type" id="filter_type" x-model="filterType" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="daily">Harian</option>
                        <option value="monthly">Bulanan</option>
                        <option value="yearly">Tahunan</option>
                        <option value="date_range">Rentang Tanggal</option>
                    </select>
                </div>

                <!-- Input Harian -->
                <div x-show="filterType === 'daily'">
                    <label for="date" class="block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Input Bulanan -->
                <div x-show="filterType === 'monthly'">
                    <label for="month" class="block text-sm font-medium text-gray-700">Bulan</label>
                    <input type="month" name="month" id="month" value="{{ request('month', date('Y-m')) }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Input Tahunan -->
                <div x-show="filterType === 'yearly'">
                    <label for="year" class="block text-sm font-medium text-gray-700">Tahun</label>
                    <input type="number" name="year" id="year" placeholder="Contoh: 2025" value="{{ request('year', date('Y')) }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Input Rentang Tanggal -->
                <div x-show="filterType === 'date_range'" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date', date('Y-m-d')) }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date', date('Y-m-d')) }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Tombol Filter -->
                <div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Terapkan Filter
                    </button>
                </div>
            </div>
            <div class="flex space-x-2 mt-4">
    <a href="{{ route('reports.pdf', request()->query()) }}" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
        Cetak PDF
    </a>
    {{-- <a href="{{ route('reports.excel', request()->query()) }}" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
        Ekspor Excel
    </a> --}}
</div>
        </form>
    </div>

    <!-- Rekapitulasi / Summary -->
    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Total Pendapatan</p>
                <p class="text-lg font-semibold text-gray-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Total Transaksi</p>
                <p class="text-lg font-semibold text-gray-700">{{ $totalTransactions }}</p>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">No. Invoice</th>
                        <th class="px-4 py-3">Kasir</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Metode Pembayaran</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($transactions as $transaction)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3 text-sm font-semibold">{{ $transaction->invoice_number }}</td>
                        <td class="px-4 py-3 text-sm">{{ $transaction->user->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-sm capitalize">{{ $transaction->payment_method }}</td>
                        <td class="px-4 py-3 text-sm text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                            Tidak ada data transaksi pada periode yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50">
            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>