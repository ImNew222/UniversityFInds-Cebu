<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;

class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $query = University::query();

        // Ensure 'type' is an array to prevent errors
        if ($request->has('type')) {
            $query->whereIn('school_type', (array) $request->type);
        }

        if ($request->has('sort')) {
            $query->orderBy('name', $request->sort);
        }

        $universities = $query->get();

        // Return JSON if requested (for AJAX filtering)
        if ($request->wantsJson()) {
            return response()->json($universities);
        }

        // Load school.blade.php with universities data
        return view('school', compact('universities'));
    }


}