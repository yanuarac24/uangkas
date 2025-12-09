<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use App\Http\Requests\TransactionRequest;
use App\Imports\TransactionsImport;
use App\Models\Category;
use App\Models\Person;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $search = trim((string) $request->input('search'));
        $categoryId = $request->input('category_id');
        $personId = $request->input('person_id');
        $type = $request->input('type');

        $baseQuery = $this->baseQuery($startDate, $endDate, $search, $categoryId, $personId, $type);

        $transactions = (clone $baseQuery)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $incomeTotal = (clone $baseQuery)->where('type', 'income')->sum('amount');
        $expenseTotal = (clone $baseQuery)->where('type', 'expense')->sum('amount');
        $balance = $incomeTotal - $expenseTotal;

        $monthly = (clone $baseQuery)
            ->selectRaw('DATE_FORMAT(date, "%Y-%m") as ym, type, SUM(amount) as total')
            ->groupBy('ym', 'type')
            ->orderBy('ym')
            ->get();

        $months = $monthly->pluck('ym')->unique()->values();
        $incomeByMonth = $monthly->where('type', 'income')->pluck('total', 'ym');
        $expenseByMonth = $monthly->where('type', 'expense')->pluck('total', 'ym');

        $chartIncome = $months->map(fn ($ym) => (int) ($incomeByMonth[$ym] ?? 0));
        $chartExpense = $months->map(fn ($ym) => (int) ($expenseByMonth[$ym] ?? 0));

        return view('transactions.index', [
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'search' => $search,
            'categoryId' => $categoryId,
            'personId' => $personId,
            'type' => $type,
            'incomeTotal' => $incomeTotal,
            'expenseTotal' => $expenseTotal,
            'balance' => $balance,
            'chartMonths' => $months,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
            'categories' => Category::orderBy('type')->orderBy('name')->get(),
            'people' => Person::orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('transactions.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransactionRequest $request)
    {
        $data = $request->validated();
        $person = Person::findOrFail($data['person_id']);
        $category = Category::findOrFail($data['category_id']);
        $data['name'] = $person->name;
        $data['type'] = $category->type;

        Transaction::create($data);

        return redirect()
            ->route('transactions.index', $request->only(['start_date', 'end_date', 'category_id', 'search', 'type']))
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', [
            'transaction' => $transaction,
            'startDate' => request()->input('start_date'),
            'endDate' => request()->input('end_date'),
            'categories' => Category::orderBy('type')->orderBy('name')->get(),
            'people' => Person::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $data = $request->validated();
        $person = Person::findOrFail($data['person_id']);
        $category = Category::findOrFail($data['category_id']);
        $data['name'] = $person->name;
        $data['type'] = $category->type;

        $transaction->update($data);

        return redirect()
            ->route('transactions.index', $request->only(['start_date', 'end_date', 'category_id', 'search', 'type']))
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index', $request->only(['start_date', 'end_date', 'category_id', 'search', 'type']))
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function export(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $search = trim((string) $request->input('search'));
        $categoryId = $request->input('category_id');
        $personId = $request->input('person_id');
        $type = $request->input('type');

        $filename = sprintf(
            'kas-%s-%s.xlsx',
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );

        return Excel::download(new TransactionsExport($startDate, $endDate, $categoryId, $search, $personId, $type), $filename);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,ods'],
        ]);

        Excel::import(new TransactionsImport(), $request->file('file'));

        return redirect()
            ->route('transactions.index', $request->only(['start_date', 'end_date', 'category_id', 'search', 'type']))
            ->with('success', 'Import transaksi selesai.');
    }

    /**
     * Ambil range tanggal, default ke bulan berjalan.
     */
    private function resolveDateRange(Request $request): array
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))
            : Carbon::now()->endOfMonth();

        if ($endDate->lt($startDate)) {
            $endDate = (clone $startDate);
        }

        return [$startDate, $endDate];
    }

    private function baseQuery(Carbon $startDate, Carbon $endDate, ?string $search, $categoryId, $personId, ?string $type)
    {
        $query = Transaction::query()
            ->with(['category', 'person'])
            ->whereBetween('date', [$startDate, $endDate]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($personId)) {
            $query->where('person_id', $personId);
        }

        if (in_array($type, ['income', 'expense'], true)) {
            $query->where('type', $type);
        }

        return $query;
    }
}
