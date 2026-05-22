@extends('layouts.admin')

@section('title', 'Arsip Laporan Keuangan - Admin')
@section('active_arsip', 'sidebar-active')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Arsip Laporan Keuangan</h1>
                    <p class="text-gray-500 mt-1">Unggah laporan keuangan. Verifikasi dilakukan oleh superadmin.</p>
                </div>
                <a href="{{ route('admin.transactions.batch') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                    <i class="fas fa-file-import"></i>
                    <span>Input Batch Transaksi</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-800 mb-1">Unggahan Saya</h2>
            <p class="text-sm text-gray-500 mb-4">Status semua file yang Anda unggah.</p>
            <div class="space-y-3">
                @forelse($myUploads as $arc)
                    @php
                        $statusClass = match($arc->status) {
                            'uploaded' => 'bg-amber-100 text-amber-800',
                            'verified' => 'bg-blue-100 text-blue-800',
                            'approved' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                        $statusLabel = match($arc->status) {
                            'uploaded' => 'Menunggu Verifikasi Superadmin',
                            'verified' => 'Diverifikasi — Menunggu Persetujuan',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            default => $arc->status,
                        };
                    @endphp
                    <div class="border rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $arc->original_name }}</div>
                            @if($arc->description)
                                <div class="text-sm text-gray-500">{{ $arc->description }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $arc->created_at->format('d M Y H:i') }}
                                @if($arc->year) · Tahun {{ $arc->year }} @endif
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada unggahan. <a href="{{ route('admin.arsip.create') }}" class="text-blue-600 hover:underline">Unggah arsip pertama</a></p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="text-lg font-bold text-gray-800 mb-1">Arsip Diverifikasi & Disetujui</h2>
            <p class="text-sm text-gray-500 mb-4">File yang sudah diverifikasi superadmin dapat diunduh.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($verifiedArchives as $arc)
                    <div class="border rounded-xl p-4 hover:shadow-md transition">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-semibold text-gray-800 text-sm leading-snug">{{ $arc->original_name }}</div>
                            <span class="shrink-0 px-2 py-0.5 text-[10px] font-bold rounded-full {{ $arc->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $arc->status === 'approved' ? 'Disetujui' : 'Diverifikasi' }}
                            </span>
                        </div>
                        @if($arc->description)
                            <p class="text-xs text-gray-500 mt-2">{{ $arc->description }}</p>
                        @endif
                        <div class="text-xs text-gray-400 mt-2 space-y-0.5">
                            <div>Admin: {{ $arc->user->name ?? '-' }}</div>
                            @if($arc->year)<div>Tahun: {{ $arc->year }}</div>@endif
                            @if($arc->verified_at)<div>Diverifikasi: {{ $arc->verified_at->format('d M Y') }}</div>@endif
                        </div>
                        <a href="{{ route('admin.arsip.download', $arc) }}" class="inline-flex items-center gap-1 mt-3 text-sm font-semibold text-blue-600 hover:text-blue-800">
                            <i class="fas fa-download"></i> Unduh File
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-8 text-sm">Belum ada arsip yang diverifikasi superadmin.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
