@extends('layouts.admin')

@section('title', 'Dashboard - Admin')
@section('active_dashboard', 'sidebar-active')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Good morning, {{ Auth::user()->name }}</h1>
            <p class="text-gray-500 mt-1">Kelola keuangan kas dengan mudah dan transparan</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="bg-white rounded-full p-2 shadow-md">
                <i class="fas fa-bell text-gray-500 text-xl"></i>
            </div>
            <div class="bg-white rounded-full p-2 shadow-md">
                <i class="fas fa-user-circle text-gray-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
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
                    <h3 class="text-2xl font-bold text-yellow-600 mt-2">Rp {{ number_format($saldo, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-wallet text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Validasi</p>
                    <h3 class="text-2xl font-bold text-purple-600 mt-2">{{ $pendingCount }}</h3>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Menu -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Menu Cepat</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="{{ route('admin.transactions.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-plus-circle text-3xl mb-2 block"></i>
                <span class="text-sm">Tambah Transaksi</span>
            </a>
            <a href="{{ route('admin.transactions.index') }}" class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-exchange-alt text-3xl mb-2 block"></i>
                <span class="text-sm">Kelola Transaksi</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-tags text-3xl mb-2 block"></i>
                <span class="text-sm">Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-chart-line text-3xl mb-2 block"></i>
                <span class="text-sm">Laporan Keuangan</span>
            </a>
            <a href="{{ route('admin.budget.report') }}" class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-chart-bar text-3xl mb-2 block"></i>
                <span class="text-sm">Laporan Anggaran</span>
            </a>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">Transaksi Terbaru</h3>
            <div class="flex space-x-3">
                <a href="{{ route('admin.transactions.index') }}" class="text-blue-600 text-sm hover:underline">Lihat semua →</a>
                <a href="{{ route('admin.arsip') }}" class="text-gray-600 text-sm hover:underline">Arsip →</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Tanggal</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Deskripsi</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Kategori</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">Jumlah</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions ?? [] as $trx)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm">{{ $trx->transaction_date }}</td>
                        <td class="py-3 text-sm">{{ $trx->description }}</td>
                        <td class="py-3 text-sm">{{ $trx->category->name ?? '-' }}</td>
                        <td class="py-3 text-sm text-right font-semibold {{ $trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 text-center">
                            @if($trx->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Pending</span>
                            @elseif($trx->status == 'approved')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Disetujui</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Arsip & Laporan Anggaran Quick Link -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-archive text-3xl text-blue-600 mb-2"></i>
                    <h3 class="font-bold text-gray-800 text-lg">Arsip Keuangan</h3>
                    <p class="text-gray-500 text-sm mt-1">Lihat arsip transaksi yang telah disetujui</p>
                    <a href="{{ route('admin.arsip') }}" class="inline-block mt-3 text-blue-600 hover:text-blue-800">
                        Lihat Arsip → 
                    </a>
                </div>
                <i class="fas fa-folder-open text-6xl text-blue-200"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 border border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-chart-bar text-3xl text-purple-600 mb-2"></i>
                    <h3 class="font-bold text-gray-800 text-lg">Laporan Anggaran</h3>
                    <p class="text-gray-500 text-sm mt-1">Lihat laporan anggaran vs realisasi 2025</p>
                    <a href="{{ route('admin.budget.report') }}" class="inline-block mt-3 text-purple-600 hover:text-purple-800">
                        Lihat Laporan → 
                    </a>
                </div>
                <i class="fas fa-chart-pie text-6xl text-purple-200"></i>
            </div>
        </div>
    </div>
</div>
@endsection