<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all classrooms, ordered by name
        $classrooms = Classroom::orderBy('name')->get();
        return view('classrooms.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:classrooms,name'],
        ]);

        // Create the new classroom
        Classroom::create([
            'name' => $request->name,
        ]);

        // Redirect with a success message
        return redirect()->route('classrooms.index')->with('status', 'Classroom created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        return view('classrooms.show', compact('classroom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', compact('classroom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        // Validation rules, excluding the current classroom's name from the unique check
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classrooms')->ignore($classroom->id),
            ],
        ]);

        // Update the classroom
        $classroom->update([
            'name' => $request->name,
        ]);

        // Redirect with a success message
        return redirect()->route('classrooms.index')->with('status', 'Classroom updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        // Redirect with a success message
        return redirect()->route('classrooms.index')->with('status', 'Classroom deleted successfully.');
    }
}
