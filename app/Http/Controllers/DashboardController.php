<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $base = Transaction::query()->whereBetween('date', [$startDate, $endDate]);
        $income = (clone $base)->where('type', 'income')->sum('amount');
        $expense = (clone $base)->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        $latest = Transaction::with(['category', 'person'])
            ->orderByDesc('date')->orderByDesc('id')->limit(5)->get();

        $monthly = Transaction::selectRaw('DATE_FORMAT(date, "%Y-%m") as ym, type, SUM(amount) as total')
            ->groupBy('ym', 'type')->orderBy('ym')->get();
        $months = $monthly->pluck('ym')->unique()->values();
        $incomeByMonth = $monthly->where('type', 'income')->pluck('total', 'ym');
        $expenseByMonth = $monthly->where('type', 'expense')->pluck('total', 'ym');

        $chartIncome = $months->map(fn ($ym) => (int) ($incomeByMonth[$ym] ?? 0));
        $chartExpense = $months->map(fn ($ym) => (int) ($expenseByMonth[$ym] ?? 0));

        return view('dashboard', compact(
            'income',
            'expense',
            'balance',
            'latest',
            'months',
            'chartIncome',
            'chartExpense'
        ));
    }
}
