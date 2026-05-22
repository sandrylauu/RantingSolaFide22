@extends('layouts.superadmin')

@section('title', 'Arsip Keuangan - Superadmin')
@section('active_arsip', 'sidebar-active')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Keuangan Harian</h1>
            <p class="text-gray-500 mt-1">Daftar transaksi yang telah disetujui</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('superadmin.arsip.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center space-x-2 shadow-md">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
            <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center space-x-2 shadow-md">
                <i class="fas fa-print"></i>
                <span>Cetak</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pemasukan</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pengeluaran</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Saldo Kas</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">Rp {{ number_format($saldo, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">No</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Tanggal</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Deskripsi</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Kategori</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">Jumlah</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">Tipe</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm text-center text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3 text-sm">{{ $trx->transaction_date }}</td>
                        <td class="py-3 text-sm">{{ $trx->description }}</td>
                        <td class="py-3 text-sm">{{ $trx->category->name ?? '-' }}</td>
                        <td class="py-3 text-sm text-right font-semibold {{ $trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 text-center">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $trx->type == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $trx->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-500">
                            <i class="fas fa-archive text-4xl mb-3 block text-gray-300"></i>
                            <p class="text-sm">Belum ada arsip transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="p-3 text-right font-semibold text-gray-700">Total Keseluruhan</td>
                        <td class="p-3 text-right font-bold text-gray-800">Rp {{ number_format($totalPemasukan + $totalPengeluaran, 0, ',', '.') }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Info Footer -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5"></i>
                <div>
                    <p class="text-sm text-blue-800 font-semibold">Informasi</p>
                    <p class="text-xs text-blue-600 mt-1">Total {{ $transactions->count() }} transaksi tercatat dalam arsip keuangan. Data diperbarui secara otomatis saat transaksi disetujui.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-indigo-600, .bg-red-600, .flex.gap-3, .bg-blue-50 {
            display: none !important;
        }
        .ml-64 {
            margin-left: 0 !important;
        }
        body {
            background: white;
        }
        .rounded-2xl {
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }
</style>
@endsection