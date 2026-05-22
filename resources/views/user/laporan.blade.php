@extends('layouts.user')

@section('title', 'Laporan Keuangan - Anggota')
@section('active_laporan', 'sidebar-active')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Laporan Keuangan</h1>
                    <p class="text-gray-500 mt-1">Daftar transaksi yang telah disetujui</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('user.laporan.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </a>
                    <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr class="border-b">
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-center">Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr class="border-b hover:bg-gray-50">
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-8 text-gray-500">
                            <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                            Belum ada transaksi yang disetujui
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            <a href="{{ route('user.dashboard') }}" class="text-green-600 hover:text-green-800">
                <i class="fas fa-arrow-left mr-1"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection