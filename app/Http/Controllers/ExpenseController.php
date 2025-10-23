<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expenses = Expense::with(['category', 'recipient', 'recorder'])
            ->latest('date') // Sort by transaction date descending
            ->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get data needed for dropdowns
        $categories = ExpenseCategory::orderBy('name')->pluck('name', 'id');
        $recipients = User::orderBy('name')->pluck('name', 'id');
        // We will default the recorder to the current user in the store method

        return view('expenses.create', compact('categories', 'recipients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'date' => ['required', 'date'],
            'paid_to_user_id' => ['nullable', 'exists:users,id'],
            'vendor_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        // Default the recorder to the currently authenticated user
        $validated['recorded_by_user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('status', 'Expense recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        // Eager load relationships for the show view
        $expense->load(['category', 'recipient', 'recorder']);
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        // Get data needed for dropdowns
        $categories = ExpenseCategory::orderBy('name')->pluck('name', 'id');
        $recipients = User::orderBy('name')->pluck('name', 'id');

        return view('expenses.edit', compact('expense', 'categories', 'recipients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'date' => ['required', 'date'],
            'paid_to_user_id' => ['nullable', 'exists:users,id'],
            'vendor_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
            // recorded_by_user_id is generally not updated here, but if needed, add validation
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('status', 'Expense updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Expense deleted successfully.');
    }
}
