<?php

namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncomeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch categories, paginated, for the index view
        $incomeCategories = IncomeCategory::latest()->paginate(10);
        return view('categories.income.index', compact('incomeCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.income.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:income_categories,name|max:255',
            'description' => 'nullable|string',
        ]);

        IncomeCategory::create($validated);

        return redirect()->route('income_categories.index')->with('status', 'Income Category created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(IncomeCategory $incomeCategory)
    {
        return view('categories.income.show', compact('incomeCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IncomeCategory $incomeCategory)
    {
        return view('categories.income.edit', compact('incomeCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IncomeCategory $incomeCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('income_categories', 'name')->ignore($incomeCategory->id)],
            'description' => 'nullable|string',
        ]);

        $incomeCategory->update($validated);

        return redirect()->route('income_categories.edit', $incomeCategory)->with('status', 'income-category-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncomeCategory $incomeCategory)
    {
        $incomeCategory->delete();

        return redirect()->route('income_categories.index')->with('status', 'Income Category deleted successfully!');
    }
}
