@extends('layouts.superadmin')

@section('title', 'Arsip Keuangan - Superadmin')
@section('active_arsip', 'sidebar-active')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Arsip Keuangan</h1>
                    <p class="text-gray-500 mt-1">Daftar transaksi yang telah disetujui</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('superadmin.arsip.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center space-x-2">
                        <i class="fas fa-file-pdf"></i>
                        <span>Export PDF</span>
                    </a>
                    <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center space-x-2">
                        <i class="fas fa-print"></i>
                        <span>Cetak</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Total Pemasukan</p>
                <p class="text-xl font-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Total Pengeluaran</p>
                <p class="text-xl font-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Saldo Kas</p>
                <p class="text-xl font-bold">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-center">Tipe</th>
                        <th class="p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-center">{{ $index + 1 }}</td>
                        <td class="p-3">{{ $trx->transaction_date }}</td>
                        <td class="p-3">{{ $trx->description }}</td>
                        <td class="p-3">{{ $trx->category->name ?? '-' }}</td>
                        <td class="p-3 text-right font-semibold {{ $trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs {{ $trx->type == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="p-3 text-center">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ $trx->status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center p-8 text-gray-500">
                            <i class="fas fa-archive text-4xl mb-2 block"></i>
                            Belum ada arsip transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 font-semibold">
                    <tr>
                        <td colspan="4" class="p-3 text-right">Total Keseluruhan</td>
                        <td class="p-3 text-right">Rp {{ number_format($totalPemasukan + $totalPengeluaran, 0, ',', '.') }}</td>
                        <td colspan="2" class="p-3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Info Footer -->
        <div class="mt-6 bg-blue-50 rounded-xl p-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                <div>
                    <p class="text-sm text-blue-800">Total {{ $transactions->count() }} transaksi tercatat dalam arsip keuangan</p>
                    <p class="text-xs text-blue-600 mt-1">Data diperbarui secara otomatis saat transaksi disetujui</p>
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