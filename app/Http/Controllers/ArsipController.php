<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Exports\ArsipExport;
use App\Models\Archive;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ArsipController extends Controller
{
    // Untuk Superadmin
    public function indexSuperadmin()
    {
        $transactions = Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
        
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        return view('superadmin.arsip', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }
    
    // Arsip laporan keuangan — superadmin (verifikasi & persetujuan)
    public function laporanKeuanganSuperadmin(Request $request)
    {
        $tahun = $request->integer('tahun') ?: null;

        $filterByYear = function ($query) use ($tahun) {
            if ($tahun) {
                $query->where('year', $tahun);
            }
        };

        $pendingVerification = Archive::with(['user', 'verifier', 'approver'])
            ->where('status', 'uploaded')
            ->tap($filterByYear)
            ->latest()
            ->get();

        $pendingApproval = Archive::with(['user', 'verifier', 'approver'])
            ->where('status', 'verified')
            ->tap($filterByYear)
            ->latest()
            ->get();

        $approvedArchives = Archive::with(['user', 'verifier', 'approver'])
            ->where('status', 'approved')
            ->tap($filterByYear)
            ->latest()
            ->get();

        $rejectedArchives = Archive::with(['user', 'verifier', 'approver'])
            ->where('status', 'rejected')
            ->tap($filterByYear)
            ->latest()
            ->get();

        $availableYears = Archive::whereNotNull('year')
            ->select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('superadmin.arsip-laporan', compact(
            'pendingVerification',
            'pendingApproval',
            'approvedArchives',
            'rejectedArchives',
            'availableYears',
            'tahun'
        ));
    }

    public function verifyArchiveSuperadmin(Archive $archive)
    {
        if ($archive->status !== 'uploaded') {
            return redirect()->route('superadmin.arsip.laporan')
                ->with('error', 'Arsip ini tidak dapat diverifikasi.');
        }

        $archive->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('superadmin.arsip.laporan')
            ->with('success', 'Arsip "' . $archive->original_name . '" berhasil diverifikasi. Admin dapat melihat file ini.');
    }

    public function approveArchiveSuperadmin(Archive $archive)
    {
        if ($archive->status !== 'verified') {
            return redirect()->route('superadmin.arsip.laporan')
                ->with('error', 'Arsip harus diverifikasi terlebih dahulu.');
        }

        $archive->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('superadmin.arsip.laporan')
            ->with('success', 'Arsip "' . $archive->original_name . '" disetujui dan masuk arsip resmi.');
    }

    public function rejectArchiveSuperadmin(Archive $archive)
    {
        if (!in_array($archive->status, ['uploaded', 'verified'], true)) {
            return redirect()->route('superadmin.arsip.laporan')
                ->with('error', 'Arsip ini tidak dapat ditolak.');
        }

        $archive->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('superadmin.arsip.laporan')
            ->with('error', 'Arsip "' . $archive->original_name . '" ditolak.');
    }

    public function downloadSuperadmin(Archive $archive)
    {
        return $this->downloadArchiveFile($archive);
    }

    // Untuk Admin — unggah & lihat arsip yang sudah diverifikasi
    public function index()
    {
        $myUploads = Archive::where('user_id', auth()->id())
            ->latest()
            ->get();

        $verifiedArchives = Archive::whereIn('status', ['verified', 'approved'])
            ->with(['user', 'verifier', 'approver'])
            ->latest()
            ->get();

        return view('admin.arsip', compact('myUploads', 'verifiedArchives'));
    }

    public function exportPDF()
    {
        $transactions = Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
        
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Pastikan ini menggunakan view yang benar
        if (auth()->user()->isSuperadmin()) {
            $pdf = Pdf::loadView('arsip.pdf-superadmin', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        } else {
            $pdf = Pdf::loadView('arsip.pdf-admin', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        }
        
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('arsip-keuangan-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $transactions = Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
        
        return Excel::download(new ArsipExport($transactions), 'arsip-keuangan-' . date('Y-m-d') . '.xlsx');
    }

    public function print()
    {
        $transactions = Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
        
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Tentukan view berdasarkan role
        if (auth()->user()->isSuperadmin()) {
            return view('superadmin.arsip', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        } else {
            return view('arsip.pdf-admin', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        }
    }

    public function download(Archive $archive)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if (!in_array($archive->status, ['verified', 'approved'], true)) {
            return redirect()->route('admin.arsip')
                ->with('error', 'File hanya dapat diunduh setelah diverifikasi superadmin.');
        }

        return $this->downloadArchiveFile($archive);
    }

    private function downloadArchiveFile(Archive $archive)
    {
        $path = storage_path('app/' . $archive->path);

        if (!file_exists($path)) {
            abort(404, 'File arsip tidak ditemukan.');
        }

        return response()->download($path, $archive->original_name);
    }
}
