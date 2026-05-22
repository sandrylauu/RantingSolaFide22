@extends('layouts.admin')

@section('title', 'Laporan Anggaran - Admin')
@section('active_budget', 'sidebar-active')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">LAPORAN ANGGARAN DAN REALISASI</h1>
                    <p class="text-gray-500 mt-1">ANGGARAN PENDAPATAN DAN BELANJA</p>
                    <p class="text-gray-500 text-sm">ANGKATAN MUDA GEREJA PROTESTAN MALUKU - RANTING TORSINA</p>
                    <p class="text-gray-400 text-xs mt-1">TAHUN ANGGARAN {{ $tahun }}</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <form method="GET" action="{{ route('admin.budget.report') }}" class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-gray-600">Tahun:</label>
                        <select name="tahun" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ (int) $tahun === (int) $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.budget.pdf', ['tahun' => $tahun]) }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </a>
                    <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-sm text-blue-800">
            <i class="fas fa-info-circle mr-1"></i>
            Kolom <strong>Realisasi</strong> dihitung otomatis dari transaksi berstatus <strong>Disetujui</strong> sesuai kategori dan tahun anggaran.
            Kelola kategori di menu <a href="{{ route('admin.categories.index') }}" class="font-semibold underline">Kategori Transaksi</a>.
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Anggaran Pendapatan</p>
                <p class="text-2xl font-bold">Rp {{ number_format($totalBudgetedIncome, 0, ',', '.') }}</p>
                <p class="text-xs opacity-75 mt-1">Target pendapatan tahun ini</p>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Realisasi Pendapatan</p>
                <p class="text-2xl font-bold">Rp {{ number_format($totalRealizedIncome, 0, ',', '.') }}</p>
                <p class="text-xs opacity-75 mt-1">{{ $totalBudgetedIncome > 0 ? round(($totalRealizedIncome / $totalBudgetedIncome) * 100) : 0 }}% dari target</p>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Anggaran Belanja</p>
                <p class="text-2xl font-bold">Rp {{ number_format($totalBudgetedExpense, 0, ',', '.') }}</p>
                <p class="text-xs opacity-75 mt-1">Rencana belanja tahun ini</p>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Realisasi Belanja</p>
                <p class="text-2xl font-bold">Rp {{ number_format($totalRealizedExpense, 0, ',', '.') }}</p>
                <p class="text-xs opacity-75 mt-1">{{ $totalBudgetedExpense > 0 ? round(($totalRealizedExpense / $totalBudgetedExpense) * 100) : 0 }}% dari rencana</p>
            </div>
        </div>

        <!-- Surplus / Defisit -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl p-5 mb-8 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-purple-200 text-sm">SISA LEBIH / (KEKURANGAN) ANGGARAN TAHUN {{ $tahun }}</p>
                    <p class="text-3xl font-bold mt-1 {{ $surplus >= 0 ? 'text-green-300' : 'text-red-300' }}">
                        Rp {{ number_format($surplus, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-purple-200 mt-1">
                        {{ $surplus >= 0 ? 'Surplus (Lebih)' : 'Defisit (Kurang)' }} dari anggaran
                    </p>
                </div>
                <i class="fas fa-chart-line text-5xl text-purple-300 opacity-50"></i>
            </div>
        </div>

        <!-- PENDAPATAN Section -->
        <div class="mb-8">
            <div class="bg-green-700 text-white px-4 py-3 rounded-t-xl">
                <h3 class="text-lg font-bold flex items-center">
                    <i class="fas fa-arrow-up mr-2"></i>
                    I. PENDAPATAN
                </h3>
            </div>
            <div class="border-x border-b border-gray-200 rounded-b-xl overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left w-24">Kode</th>
                            <th class="p-3 text-left">Uraian</th>
                            <th class="p-3 text-right w-36">Dianggarkan (Rp)</th>
                            <th class="p-3 text-right w-36">Realisasi (Rp)</th>
                            <th class="p-3 text-center w-20">%</th>
                            <th class="p-3 text-left w-32">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalB = 0; $totalR = 0; @endphp
                        @foreach($incomeCategories as $cat)
                            @php 
                                $catB = $cat->items->sum('budgeted'); 
                                $catR = $cat->items->sum('realized');
                                $totalB += $catB;
                                $totalR += $catR;
                            @endphp
                            <tr class="bg-green-50 font-semibold">
                                <td class="p-3">{{ $cat->code }}</td>
                                <td class="p-3">{{ $cat->name }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($catB, 0, ',', '.') }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($catR, 0, ',', '.') }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $catB > 0 && ($catR / $catB) >= 1 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $catB > 0 ? round(($catR / $catB) * 100) : 0 }}%
                                    </span>
                                </td>
                                <td class="p-3"></td>
                            </tr>
                            @foreach($cat->items as $item)
                            <tr class="border-t border-gray-100">
                                <td class="p-3 pl-8 text-gray-500">{{ $item->code }}</td>
                                <td class="p-3">{{ $item->name }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($item->budgeted, 0, ',', '.') }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($item->realized, 0, ',', '.') }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $item->percentage >= 100 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $item->percentage }}%
                                    </span>
                                </td>
                                <td class="p-3 text-gray-400 text-xs">{{ $item->description ?? '-' }}</td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-200 font-bold">
                        <tr>
                            <td colspan="2" class="p-3">TOTAL PENDAPATAN</td>
                            <td class="p-3 text-right">Rp {{ number_format($totalB, 0, ',', '.') }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($totalR, 0, ',', '.') }}</td>
                            <td class="p-3 text-center">{{ $totalB > 0 ? round(($totalR / $totalB) * 100) : 0 }}%</td>
                            <td class="p-3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- BELANJA Section -->
        <div>
            <div class="bg-red-700 text-white px-4 py-3 rounded-t-xl">
                <h3 class="text-lg font-bold flex items-center">
                    <i class="fas fa-arrow-down mr-2"></i>
                    II. BELANJA
                </h3>
            </div>
            <div class="border-x border-b border-gray-200 rounded-b-xl overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left w-24">Kode</th>
                            <th class="p-3 text-left">Uraian</th>
                            <th class="p-3 text-right w-36">Dianggarkan (Rp)</th>
                            <th class="p-3 text-right w-36">Realisasi (Rp)</th>
                            <th class="p-3 text-center w-20">%</th>
                            <th class="p-3 text-left w-32">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalBExp = 0; $totalRExp = 0; @endphp
                        @foreach($expenseCategories as $cat)
                            @php 
                                $catB = $cat->items->sum('budgeted'); 
                                $catR = $cat->items->sum('realized');
                                $totalBExp += $catB;
                                $totalRExp += $catR;
                            @endphp
                            <tr class="bg-red-50 font-semibold">
                                <td class="p-3">{{ $cat->code }}</td>
                                <td class="p-3">{{ $cat->name }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($catB, 0, ',', '.') }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($catR, 0, ',', '.') }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $catB > 0 && ($catR / $catB) <= 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $catB > 0 ? round(($catR / $catB) * 100) : 0 }}%
                                    </span>
                                </td>
                                <td class="p-3"></td>
                            </tr>
                            @foreach($cat->items as $item)
                            <tr class="border-t border-gray-100">
                                <td class="p-3 pl-8 text-gray-500">{{ $item->code }}</td>
                                <td class="p-3">{{ $item->name }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($item->budgeted, 0, ',', '.') }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($item->realized, 0, ',', '.') }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $item->percentage <= 100 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $item->percentage }}%
                                    </span>
                                </td>
                                <td class="p-3 text-gray-400 text-xs">{{ $item->description ?? '-' }}</td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-200 font-bold">
                        <tr>
                            <td colspan="2" class="p-3">TOTAL BELANJA</td>
                            <td class="p-3 text-right">Rp {{ number_format($totalBExp, 0, ',', '.') }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($totalRExp, 0, ',', '.') }}</td>
                            <td class="p-3 text-center">{{ $totalBExp > 0 ? round(($totalRExp / $totalBExp) * 100) : 0 }}%</td>
                            <td class="p-3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="mt-6 pt-4 border-t border-gray-200 text-center text-gray-400 text-xs">
            <p>Dicetak dari Sistem Informasi Keuangan Kas - {{ date('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-indigo-600, .bg-red-600, .flex.space-x-3 {
            display: none !important;
        }
        .ml-64 {
            margin-left: 0 !important;
        }
        body {
            background: white;
            padding: 0;
            margin: 0;
        }
        .rounded-2xl {
            box-shadow: none;
            border: 1px solid #ddd;
        }
        .bg-gradient-to-r {
            background: #f3f4f6 !important;
            color: #1f2937 !important;
        }
    }
</style>
@endsection