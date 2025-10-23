<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expense;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the main financial dashboard view.
     */
    public function index(Request $request)
    {
        // 1. Define the period for calculations (Current Month)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 2. Fetch Aggregates (Totals for the Month)
        $totalIncome = Income::whereBetween('date', [$startOfMonth, $endOfMonth])->sum('amount');
        $totalExpense = Expense::whereBetween('date', [$startOfMonth, $endOfMonth])->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // 3. Fetch Recent Transactions
        // Eager load necessary relationships for display efficiency
        $recentIncomes = Income::with('category', 'collector')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        $recentExpenses = Expense::with('category', 'recipient')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'netProfit',
            'recentIncomes',
            'recentExpenses',
            'startOfMonth', // Used for display context in the view
            'endOfMonth'    // Used for display context in the view
        ));
    }
}
