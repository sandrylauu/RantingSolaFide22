@extends('layouts.admin')

@section('title', 'Kelola Transaksi - Admin')
@section('active_transactions', 'sidebar-active')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Transaksi</h1>
                <p class="text-gray-500 mt-1">Tambah, edit, atau hapus transaksi keuangan</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.transactions.batch') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center space-x-2">
                    <i class="fas fa-file-import"></i>
                    <span>Input Batch</span>
                </a>
                <a href="{{ route('admin.transactions.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Satuan</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 px-4 py-3 rounded mb-6">{{ session('warning') }}</div>
        @endif
        @if(session('import_errors'))
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-6 text-sm max-h-40 overflow-y-auto">
                <p class="font-semibold mb-1">Baris yang gagal diimport:</p>
                <ul class="list-disc list-inside">
                    @foreach(session('import_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr class="border-b">
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-center">Tipe</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-center">{{ $transactions->firstItem() + $index }}</td>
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
                            @if($trx->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Pending</span>
                            @elseif($trx->status == 'approved')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Disetujui</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Ditolak</span>
                            @endif
                        </td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.transactions.edit', $trx) }}" class="text-blue-600 hover:text-blue-800 mx-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 mx-1" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center p-8 text-gray-500">
                            <i class="fas fa-exchange-alt text-4xl mb-2 block"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection