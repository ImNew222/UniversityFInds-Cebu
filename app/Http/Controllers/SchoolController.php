<?php

namespace App\Http\Controllers;

use App\Models\School; // Import the School model
use Illuminate\Http\Request;
use Illuminate\View\View; // Import View

class SchoolController extends Controller
{
    /**
     * Display a listing of the schools.
     */
    public function index(Request $request): View // Type hint the return value
    {
        // Start building the query
        $query = School::query();

        // --- Filtering Logic ---
        // Check if 'type' filter is present in the request
        $types = [];
        if ($request->has('filter_public') && $request->get('filter_public') == 'on') {
            $types[] = 'public';
        }
        if ($request->has('filter_private') && $request->get('filter_private') == 'on') {
            $types[] = 'private';
        }

        // Apply type filter only if specific types are selected
        if (!empty($types)) {
            $query->whereIn('type', $types);
        }
        // Else, if neither checkbox is specifically 'on' but they exist (maybe defaulted), show all.
        // Or, if you want to show *nothing* if both are unchecked, keep the whereIn condition.

        // Check for search term
        if ($request->has('search') && $request->get('search') != '') {
            $searchTerm = $request->get('search');
            $query->where('name', 'LIKE', "%{$searchTerm}%"); // Simple name search
        }

        // --- Sorting Logic ---
        $sortBy = $request->input('sort', 'name'); // Default sort by name
        $sortDirection = $request->input('direction', 'asc'); // Default ascending

        // Validate sort parameters if necessary
        if (!in_array($sortBy, ['name', 'created_at'])) { // Add other valid sort columns if needed
            $sortBy = 'name';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortBy, $sortDirection);


        // Get the schools (consider pagination for many schools)
        $schools = $query->get(); // Or $query->paginate(10); for pagination

        // Pass schools data to the view
        return view('schools.index', compact('schools')); // Assuming your view is resources/views/schools/index.blade.php
    }
    

    /**
     * Display the specified school's details.
     * Use Route Model Binding: Laravel automatically finds the School by slug.
     */
    public function show(School $school): View // Type hint the parameters and return
    {
        // Eager load the relationships to avoid N+1 query problems
        $school->load('programs', 'requirements');

        // Pass the specific school data (with programs and requirements) to the detail view
        return view('schools.show', compact('school')); // Assuming view is resources/views/schools/show.blade.php
    
        
    }
}
