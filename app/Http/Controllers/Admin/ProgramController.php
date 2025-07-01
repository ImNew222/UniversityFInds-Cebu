<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program; // Import the Program model
use App\Models\School;  // Import School model if needed elsewhere
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request; // Import View
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View // Add return type hint
    {
        // Fetch programs, eager-load the 'school' relationship to avoid many queries
        // Paginate the results
        $programs = Program::with('school')->latest()->paginate(15); // Get 15 per page

        // Return the index view, passing the programs data
        return view('admin.programs.index', compact('programs'));
    }

    // ... other methods (create, store, show, edit, update, destroy) ...
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'school_id' => 'required|exists:schools,id', // Ensure the selected school exists
            'icon_class' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        // 2. Create the Program record using mass assignment
        Program::create($validatedData);

        // 3. Redirect back to the program index page with a success message
        return redirect()->route('admin.programs.index')
            ->with('success', 'Program created successfully!');
    }

    public function create(): View
    {
        // Fetch all schools to populate the dropdown in the form
        $schools = School::orderBy('name')->get(); // Get schools ordered by name

        // Return the view for the create form, passing the schools data
        // Ensure view exists: resources/views/admin/programs/create.blade.php
        return view('admin.programs.create', compact('schools'));
    }

    public function show(Program $program)
    {
        // If you need a detail view, implement here
        return redirect()->route('admin.programs.index'); // Or redirect to index
    }

    /**
     * Show the form for editing the specified resource.
     * (We'll implement this later)
     */
    public function edit(Program $program): View // Add type hint
    {
        // Fetch schools for the dropdown
        $schools = School::orderBy('name')->get();

        // Ensure view exists: resources/views/admin/programs/edit.blade.php
        return view('admin.programs.edit', compact('program', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     * (We'll implement this later)
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        // 1. Validate the incoming data
        // Note: If program names should be unique PER SCHOOL, validation needs adjustment.
        // For now, assuming program names should be generally unique (or unique check not needed on update).
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'school_id' => 'required|exists:schools,id', // Ensure the selected school exists
            'icon_class' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        // 2. Update the Program record using mass assignment
        // $program is automatically fetched by Route Model Binding
        $program->update($validatedData);

        // 3. Redirect back to the program index page with a success message
        return redirect()->route('admin.programs.index')
            ->with('success', 'Program updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program): RedirectResponse // <<< ADD or REPLACE THIS METHOD
    {
        // The $program variable is automatically fetched by Route Model Binding

        // Delete the program record from the database
        $program->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('admin.programs.index')
            ->with('success', 'Program deleted successfully!');
    }
}
