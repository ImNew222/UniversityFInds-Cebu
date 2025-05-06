<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\AcademicProgram; // Make sure this is imported
use Illuminate\Support\Facades\Log; // Make sure this is imported
// No need to 'use App\Models\School;' unless you query the School model directly here

class RecommendationController extends Controller
{
    /**
     * Display the skill selection form and potentially show results from session.
     */
    public function showForm(Request $request)
    {
        // Fetch all skills for the form checkboxes
        $skills = \App\Models\Skill::orderBy('name')->get();

        // Get selected skills from old input or session (if redirected back)
        $selected_skills_input = $request->old('skills', session('selected_skills', []));

        // Get recommendations and error from session (flashed from fetchRecommendations)
        $recommendations_from_session = session('recommendations');
        $error_from_session = session('error');

        // Pass data to the view
        return view('recommendations.show', [
            'skills_list' => $skills,
            'selected_skills' => $selected_skills_input ?? [], // Ensure it's an array
            'recommendations' => $recommendations_from_session, // Pass recommendations from session
            'error' => $error_from_session // Pass error from session
        ]);
    }


    /**
     * Fetch recommendations based on submitted skills and redirect back with results.
     */
    public function fetchRecommendations(Request $request)
    {
        // Validate and get the array of selected skill names from the form input
        $validated = $request->validate([
            'skills' => 'required|array|min:1', // Ensure 'skills' is present, is an array, and has at least one item
            'skills.*' => 'string|exists:skills,name' // Ensure each item in the array is a string and exists in the 'skills' table 'name' column
        ]);
        $selected_skill_names = $validated['skills'];

        $error = null;
        $recommendations = []; // Initialize recommendations array

        try {
            // --- Database Logic ---

            // 1. Find the database IDs for the validated selected skill names
            $selectedSkillIds = Skill::whereIn('name', $selected_skill_names)->pluck('id')->toArray();

            // This check should be redundant due to validation, but kept for safety
            if (empty($selectedSkillIds)) {
                 return redirect()->route('recommendations.show')
                                 ->with('error', 'Could not find the selected skills in the database.')
                                 ->withInput();
            }

            // 2. Find Matching Academic Programs based on skills
            $matchingAcademicPrograms = AcademicProgram::whereHas('skills', function ($query) use ($selectedSkillIds) {
                $query->whereIn('skills.id', $selectedSkillIds);
            })
            ->withCount(['skills' => function ($query) use ($selectedSkillIds) {
                $query->whereIn('skills.id', $selectedSkillIds);
            }])
            // *** MODIFIED: Eager load schools and select specific columns (id, name, slug) ***
            ->with(['schools' => function ($query) {
                $query->select('schools.id', 'schools.name', 'schools.slug'); // Select only needed columns
            }])
            ->orderBy('skills_count', 'desc') // Order by most matching skills
            ->take(5) // Limit results
            ->get();

            // 3. Format the results for the view
            if ($matchingAcademicPrograms->isNotEmpty()) {
                foreach ($matchingAcademicPrograms as $program) {
                    // *** MODIFIED: Extract school name and slug into an array of associative arrays ***
                    $schoolsData = $program->schools->map(function ($school) {
                        return ['name' => $school->name, 'slug' => $school->slug];
                    })->toArray();

                    $recommendations[] = [
                        'skills_chosen' => implode(', ', $selected_skill_names), // Show what user selected
                        'recommended_course' => $program->name, // Get program name from model
                        'why' => $program->description ?? 'No description available.', // Get description
                        'schools' => $schoolsData // <-- *** PASS ARRAY OF SCHOOL OBJECTS (NAME & SLUG) ***
                    ];
                }
            } else {
                // No programs found matching any of the selected skills
                 $error = 'No specific program recommendations found matching the selected skills.';
            }

        } catch (\Exception $e) {
            // Log any database or other errors
            Log::error('Error fetching recommendations: ' . $e->getMessage());
            $error = 'An unexpected error occurred while fetching recommendations. Please try again.';
            $recommendations = []; // Clear recommendations on error
        }

        // Redirect back to the showForm route, flashing the results/error and input to the session
        // Ensure the fragment ID matches the ID of your results section in the Blade file
        return redirect()->route('recommendations.show' , ['_fragment' => 'results-section'])
                         ->with([
                             'recommendations' => $recommendations, // Pass results (or empty array)
                             'error' => $error,                   // Pass error (or null)
                             'selected_skills' => $selected_skill_names // Pass selected skills back
                             ])
                         ->withInput(); // Keeps the form input (like checkboxes) checked on reload
    }

} // End of RecommendationController class
