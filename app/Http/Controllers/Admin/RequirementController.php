<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// routes/web.php (Top of file)
// ... other use statements ...
use App\Http\Controllers\Admin\ProgramController;

use App\Models\Requirement;
use App\Models\School;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class RequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View // Add return type hint
    {
        // Fetch requirements, eager-load the 'school' relationship
        // Paginate the results
        $requirements = Requirement::with('school')->latest()->paginate(15); // Get 15 per page

        // Return the index view, passing the requirements data
        // Ensure view exists: resources/views/admin/requirements/index.blade.php
        return view('admin.requirements.index', compact('requirements'));
    }

    /**
     * Show the form for creating a new resource.
     */


    public function create(): View // Make sure return type hint is there
    {
        // Fetch all schools to populate the dropdown in the form
        $schools = School::orderBy('name')->get();

        // Return the view for the create form, passing the schools data
        // Ensure view exists: resources/views/admin/requirements/create.blade.php
        return view('admin.requirements.create', compact('schools'));
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'school_id' => 'required|exists:schools,id', // Ensure school exists
            'icon_class' => 'nullable|string|max:100',
        ]);

        // 2. Create the Requirement record
        Requirement::create($validatedData);

        // 3. Redirect back to the requirement index page with a success message
        return redirect()->route('admin.requirements.index')
            ->with('success', 'Requirement created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Requirement $requirement)
    {
        return redirect()->route('admin.requirements.index'); // Placeholder
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Requirement $requirement): View
    {
        $schools = School::orderBy('name')->get();
        // Ensure view exists: resources/views/admin/requirements/edit.blade.php
        return view('admin.requirements.edit', compact('requirement', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Requirement $requirement): RedirectResponse
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'school_id' => 'required|exists:schools,id', // Ensure school exists
            'icon_class' => 'nullable|string|max:100',
        ]);

        // 2. Update the Requirement record
        // $requirement is automatically fetched by Route Model Binding
        $requirement->update($validatedData);

        // 3. Redirect back to the requirement index page with a success message
        return redirect()->route('admin.requirements.index')
            ->with('success', 'Requirement updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Requirement $requirement): RedirectResponse
    {
        $requirement->delete();
        return redirect()->route('admin.requirements.index')
            ->with('success', 'Requirement deleted successfully!');
    }
}
