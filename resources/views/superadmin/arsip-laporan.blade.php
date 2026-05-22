@extends('layouts.superadmin')

@section('title', 'Arsip Laporan Keuangan')
@section('active_arsip_laporan', 'sidebar-active')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Arsip Laporan Keuangan</h1>
            <p class="text-gray-500 mt-1">Verifikasi unggahan admin, setujui arsip resmi, dan lihat riwayat file</p>
        </div>
        <form method="GET" action="{{ route('superadmin.arsip.laporan') }}" class="flex items-center gap-2">
            <label class="text-sm font-semibold text-gray-600">Tahun:</label>
            <select name="tahun" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500 bg-white">
                <option value="">Semua tahun</option>
                @foreach($availableYears as $year)
                    <option value="{{ $year }}" {{ (int) $tahun === (int) $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
            @if($tahun)
                <a href="{{ route('superadmin.arsip.laporan') }}" class="text-sm text-red-600 hover:underline ml-2">Reset</a>
            @endif
        </form>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6">{{ session('error') }}</div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Verifikasi</p>
                    <h3 class="text-2xl font-bold text-yellow-600 mt-2">{{ $pendingVerification->count() }}</h3>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Persetujuan</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">{{ $pendingApproval->count() }}</h3>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Arsip Disetujui</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">{{ $approvedArchives->count() }}</h3>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-archive text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Ditolak</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2">{{ $rejectedArchives->count() }}</h3>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Archive Lists -->
    <div class="space-y-6">
        @include('superadmin.partials.arsip-laporan-list', [
            'title' => 'Menunggu Verifikasi',
            'subtitle' => 'File baru diunggah admin — verifikasi untuk dapat dilihat admin.',
            'items' => $pendingVerification,
            'empty' => 'Tidak ada arsip menunggu verifikasi.',
            'actions' => 'verify',
        ])

        @include('superadmin.partials.arsip-laporan-list', [
            'title' => 'Menunggu Persetujuan Akhir',
            'subtitle' => 'Sudah diverifikasi — setujui agar masuk arsip resmi.',
            'items' => $pendingApproval,
            'empty' => 'Tidak ada arsip menunggu persetujuan.',
            'actions' => 'approve',
        ])

        @include('superadmin.partials.arsip-laporan-list', [
            'title' => 'Arsip Disetujui',
            'subtitle' => 'Arsip resmi yang dapat diakses semua pihak.',
            'items' => $approvedArchives,
            'empty' => 'Belum ada arsip disetujui.',
            'actions' => 'view',
        ])

        @if($rejectedArchives->isNotEmpty())
            @include('superadmin.partials.arsip-laporan-list', [
                'title' => 'Arsip Ditolak',
                'subtitle' => 'Unggahan yang ditolak superadmin.',
                'items' => $rejectedArchives,
                'empty' => '',
                'actions' => 'view',
            ])
        @endif
    </div>
</div>
@endsection