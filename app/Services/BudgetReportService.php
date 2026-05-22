<?php

namespace App\Services;

use App\Models\BudgetItem;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Collection;

class BudgetReportService
{
    /** @var array<string, string> Pemetaan nama kategori lama ke kode pos anggaran */
    private const LEGACY_CATEGORY_MAP = [
        'Belanja Bidang I' => ['pemasukan' => 'I.3.01', 'pengeluaran' => 'II.7.01'],
        'Belanja Bidang II' => ['pemasukan' => 'I.3.02', 'pengeluaran' => 'II.7.02'],
        'Belanja Bidang III' => ['pemasukan' => 'I.3.03', 'pengeluaran' => 'II.7.03'],
    ];

    public function buildReportData(?int $tahun = null): array
    {
        $tahun = $tahun ?? (int) date('Y');

        $availableYears = $this->availableYears($tahun);

        if (!$availableYears->contains($tahun)) {
            $tahun = (int) $availableYears->first();
        }

        $this->ensureBudgetItemsForYear($tahun);
        $realizations = $this->realizationsFromTransactionsWithLegacy($tahun);

        $incomeCategories = $this->groupCategoriesForReport('PENDAPATAN', $tahun, $realizations);
        $expenseCategories = $this->groupCategoriesForReport('BELANJA', $tahun, $realizations);

        $totalBudgetedIncome = $incomeCategories->sum(fn ($c) => $c->items->sum('budgeted'));
        $totalRealizedIncome = $incomeCategories->sum(fn ($c) => $c->items->sum('realized'));
        $totalBudgetedExpense = $expenseCategories->sum(fn ($c) => $c->items->sum('budgeted'));
        $totalRealizedExpense = $expenseCategories->sum(fn ($c) => $c->items->sum('realized'));
        $saldoAkhir = $totalRealizedIncome - $totalRealizedExpense;

        return [
            'incomeCategories' => $incomeCategories,
            'expenseCategories' => $expenseCategories,
            'totalBudgetedIncome' => $totalBudgetedIncome,
            'totalRealizedIncome' => $totalRealizedIncome,
            'totalBudgetedExpense' => $totalBudgetedExpense,
            'totalRealizedExpense' => $totalRealizedExpense,
            'saldoAkhir' => $saldoAkhir,
            'surplus' => $saldoAkhir,
            'tahun' => $tahun,
            'availableYears' => $availableYears,
        ];
    }

    public function syncCategoriesFromBudget(): int
    {
        $created = 0;
        $leafCategories = $this->leafTransactionCategories();

        foreach ($leafCategories as $tc) {
            $transactionType = $tc->type === 'PENDAPATAN' ? 'pemasukan' : 'pengeluaran';

            $category = Category::updateOrCreate(
                ['budget_item_code' => $tc->code],
                [
                    'name' => $tc->name,
                    'transaction_type' => $transactionType,
                ]
            );

            if ($category->wasRecentlyCreated) {
                $created++;
            }
        }

        foreach (self::LEGACY_CATEGORY_MAP as $name => $codes) {
            foreach ($codes as $type => $code) {
                $tc = TransactionCategory::where('code', $code)->first();
                if (!$tc) {
                    continue;
                }

                Category::updateOrCreate(
                    ['budget_item_code' => $code],
                    [
                        'name' => $tc->name,
                        'transaction_type' => $type,
                    ]
                );
            }
        }

        return $created;
    }

    public function ensureBudgetItemsForYear(int $tahun): void
    {
        foreach ($this->leafTransactionCategories() as $tc) {
            $existing = BudgetItem::where('code', $tc->code)->where('year', $tahun)->first();

            BudgetItem::updateOrCreate(
                ['code' => $tc->code, 'year' => $tahun],
                [
                    'budget_category_id' => $tc->id,
                    'name' => $tc->name,
                    'budgeted' => $existing?->budgeted ?? 0,
                    'realized' => 0,
                    'description' => $existing?->description ?? '',
                ]
            );
        }
    }

    private function availableYears(int $tahun): Collection
    {
        $years = BudgetItem::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');

        $txnYears = Transaction::where('status', 'approved')
            ->selectRaw('YEAR(transaction_date) as year')
            ->distinct()
            ->pluck('year');

        $merged = $years->merge($txnYears)->push($tahun)->unique()->sortDesc()->values();

        if ($merged->isEmpty()) {
            return collect([(int) date('Y') - 1, (int) date('Y')]);
        }

        return $merged;
    }

    private function leafTransactionCategories(): Collection
    {
        $all = TransactionCategory::orderBy('code')->get();

        return $all->filter(function (TransactionCategory $cat) use ($all) {
            return !$all->contains(function (TransactionCategory $other) use ($cat) {
                return $other->code !== $cat->code
                    && str_starts_with($other->code, $cat->code . '.');
            });
        });
    }

    private function headerCategories(string $type): Collection
    {
        $all = TransactionCategory::where('type', $type)->orderBy('code')->get();

        return $all->filter(function (TransactionCategory $cat) use ($all) {
            return $all->contains(function (TransactionCategory $other) use ($cat) {
                return $other->code !== $cat->code
                    && str_starts_with($other->code, $cat->code . '.');
            });
        });
    }

    private function groupCategoriesForReport(string $type, int $tahun, array $realizations): Collection
    {
        $headers = $this->headerCategories($type);

        return $headers->map(function (TransactionCategory $header) use ($tahun, $realizations) {
            $items = BudgetItem::where('year', $tahun)
                ->where('code', 'like', $header->code . '.%')
                ->orderBy('code')
                ->get()
                ->map(function (BudgetItem $item) use ($realizations) {
                    $item->realized = (float) ($realizations[$item->code] ?? $item->realized ?? 0);

                    return $item;
                });

            $header->setRelation('items', $items);

            return $header;
        });
    }

    private function categoryBudgetCodeMap(): array
    {
        $map = [];

        foreach (Category::all() as $category) {
            $code = $category->budget_item_code;

            if (!$code && isset(self::LEGACY_CATEGORY_MAP[$category->name])) {
                // Dipetakan per transaksi saat agregasi
                continue;
            }

            if ($code) {
                $map[$category->id] = $code;
            }
        }

        return $map;
    }

    public function realizationsFromTransactionsWithLegacy(int $tahun): array
    {
        $totals = [];
        $map = $this->categoryBudgetCodeMap();

        $transactions = Transaction::with('category')
            ->where('status', 'approved')
            ->whereYear('transaction_date', $tahun)
            ->get();

        foreach ($transactions as $txn) {
            $code = $map[$txn->category_id] ?? null;

            if (!$code && $txn->category) {
                $legacy = self::LEGACY_CATEGORY_MAP[$txn->category->name] ?? null;
                $code = $legacy[$txn->type] ?? null;
            }

            if (!$code) {
                continue;
            }

            $totals[$code] = ($totals[$code] ?? 0) + (float) $txn->amount;
        }

        return $totals;
    }
}
