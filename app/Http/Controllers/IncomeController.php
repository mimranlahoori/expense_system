<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IncomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch incomes with their related category and collector, ordered by date.
        $incomes = Income::with(['category', 'collector'])
            ->latest('date') // Order by date descending
            ->paginate(15);

        return view('incomes.index', compact('incomes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Data needed for form select fields
        $categories = IncomeCategory::orderBy('name')->get(['id', 'name']);
        // Fetch staff members/users who can collect income
        $collectors = User::orderBy('name')->get(['id', 'name']);

        return view('incomes.create', compact('categories', 'collectors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'income_category_id' => 'required|exists:income_categories,id',
            'collected_by_user_id' => 'nullable|exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:99999999.99', // Max 10 digits total, 2 after decimal
            'date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Default the collector to the authenticated user if not provided in the form
        $validated['collected_by_user_id'] = $validated['collected_by_user_id'] ?? Auth::id();

        Income::create($validated);

        return redirect()->route('incomes.index')->with('status', 'Income record created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Income $income)
    {
        // Load relationships for the show view
        $income->load(['category', 'collector']);

        return view('incomes.show', compact('income'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Income $income)
    {
        // Data needed for form select fields
        $categories = IncomeCategory::orderBy('name')->get(['id', 'name']);
        $collectors = User::orderBy('name')->get(['id', 'name']); // Staff members

        return view('incomes.edit', compact('income', 'categories', 'collectors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Income $income)
    {
        $validated = $request->validate([
            'income_category_id' => 'required|exists:income_categories,id',
            'collected_by_user_id' => 'nullable|exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:99999999.99',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // If the ID isn't explicitly passed in the form, maintain the current collector.
        $validated['collected_by_user_id'] = $validated['collected_by_user_id'] ?? $income->collected_by_user_id;

        $income->update($validated);

        return redirect()->route('incomes.edit', $income)->with('status', 'income-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('incomes.index')->with('status', 'Income record deleted successfully!');
    }
}
