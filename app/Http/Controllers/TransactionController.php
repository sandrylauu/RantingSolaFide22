<?php

namespace App\Http\Controllers;

use App\Exports\TransactionBatchTemplateExport;
use App\Imports\TransactionBatchImport;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function index()
    {
        // Admin melihat semua transaksi
        $transactions = Transaction::with('category', 'user')
            ->latest()
            ->paginate(10);
        
        // Hitung statistik untuk dashboard
        $stats = [
            'total' => Transaction::count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'approved' => Transaction::where('status', 'approved')->count(),
            'rejected' => Transaction::where('status', 'rejected')->count(),
            'total_pemasukan' => Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount'),
            'total_pengeluaran' => Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount'),
        ];
        
        return view('admin.transactions.index', compact('transactions', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('transaction_type')->orderBy('name')->get();

        return view('admin.transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|min:3',
            'amount' => 'required|numeric|min:1000',
            'type' => 'required|in:pemasukan,pengeluaran',
            'transaction_date' => 'required|date',
        ]);

        $categoryError = $this->validateCategoryMatchesType($request->category_id, $request->type);
        if ($categoryError) {
            return back()->withInput()->withErrors(['category_id' => $categoryError]);
        }

        Transaction::create([
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'description' => $request->description,
            'amount' => $request->amount,
            'type' => $request->type,
            'status' => 'pending', // Default pending
            'transaction_date' => $request->transaction_date
        ]);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan dan menunggu validasi.');
    }

    public function edit(Transaction $transaction)
    {
        $categories = Category::orderBy('transaction_type')->orderBy('name')->get();

        return view('admin.transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|min:3',
            'amount' => 'required|numeric|min:1000',
            'type' => 'required|in:pemasukan,pengeluaran',
            'transaction_date' => 'required|date',
        ]);

        $categoryError = $this->validateCategoryMatchesType($request->category_id, $request->type);
        if ($categoryError) {
            return back()->withInput()->withErrors(['category_id' => $categoryError]);
        }

        $needsReapproval = $transaction->status !== 'pending';

        $transaction->update([
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'type' => $request->type,
            'transaction_date' => $request->transaction_date,
            'status' => $needsReapproval ? 'pending' : $transaction->status,
            'approved_by' => $needsReapproval ? null : $transaction->approved_by,
        ]);

        $message = $needsReapproval
            ? 'Transaksi diupdate dan menunggu validasi ulang.'
            : 'Transaksi berhasil diupdate.';

        return redirect()->route('admin.transactions.index')
            ->with('success', $message);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function print(Transaction $transaction)
    {
        $transaction->load('category', 'user');

        return view('admin.transactions.print', compact('transaction'));
    }

    public function batchForm()
    {
        $categories = Category::whereNotNull('budget_item_code')
            ->orderBy('transaction_type')
            ->orderBy('budget_item_code')
            ->get();

        return view('admin.transactions.batch', compact('categories'));
    }

    public function batchImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $import = new TransactionBatchImport((int) Auth::id());
            Excel::import($import, $request->file('file'));

            $errors = $import->getErrors();
            $count = $import->getSuccessCount();

            if ($count === 0 && !empty($errors)) {
                return redirect()->route('admin.transactions.batch')
                    ->with('import_errors', $errors)
                    ->with('error', 'Import gagal. Periksa format file dan data.');
            }

            if (!empty($errors)) {
                return redirect()->route('admin.transactions.index')
                    ->with('import_errors', $errors)
                    ->with('warning', $count . ' transaksi berhasil diimport. Beberapa baris gagal.');
            }

            return redirect()->route('admin.transactions.index')
                ->with('success', $count . ' transaksi berhasil diimport dan menunggu validasi superadmin.');
        } catch (\Exception $e) {
            return redirect()->route('admin.transactions.batch')
                ->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    public function batchTemplate()
    {
        return Excel::download(
            new TransactionBatchTemplateExport,
            'template_input_transaksi_batch.xlsx'
        );
    }

    private function validateCategoryMatchesType(int $categoryId, string $type): ?string
    {
        $category = Category::find($categoryId);

        if ($category?->transaction_type && $category->transaction_type !== $type) {
            return 'Kategori tidak sesuai dengan tipe transaksi yang dipilih.';
        }

        return null;
    }
}