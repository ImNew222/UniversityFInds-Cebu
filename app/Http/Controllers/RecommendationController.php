<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\AcademicProgram; // Make sure this is imported
use Illuminate\Support\Facades\Log; // Make sure this is imported

class RecommendationController extends Controller
{
    // Your showForm method is likely already here...
    public function showForm(Request $request)
    {
        // Ensure $skills is always at least an empty collection
         // Force an empty collection for testing
    $skills = \App\Models\Skill::orderBy('name')->get();
    $selected_skills_input = $request->old('skills', session('selected_skills', []));


    $recommendations = [];
    $error = null;

    if (!empty($selected_skill_names)) {
        try {
            // --- Database Logic (Moved from fetchRecommendations) ---
            $selectedSkills = Skill::whereIn('name', $selected_skill_names)->get();
            $selectedSkillIds = $selectedSkills->pluck('id')->toArray();
            
            if ($selectedSkills->isEmpty()) {
                $error = 'Could not find the selected skills in the database.';
           } else {
               $matchingPrograms = AcademicProgram::whereHas('skills', function ($query) use ($selectedSkillIds) {
                   $query->whereIn('skills.id', $selectedSkillIds);
               })
               ->withCount(['skills' => function ($query) use ($selectedSkillIds) {
                   $query->whereIn('skills.id', $selectedSkillIds);
               }])
               ->orderBy('skills_count', 'desc')
               ->take(5)
               ->get();
               
               
               if ($matchingPrograms->isNotEmpty()) {
                foreach ($matchingPrograms as $program) {
                    $recommendations[] = [
                        'skills_chosen' => implode(', ', $selected_skill_names),
                        'recommended_course' => $program->name,
                        'why' => $program->description ?? 'No description available.',
                    ];
                }
            } else {
                $error = 'No specific program recommendations found matching the selected skills.';
           }
       }

    } catch (\Exception $e) {
        Log::error('Error fetching recommendations: ' . $e->getMessage());
        $error = 'An error occurred while fetching recommendations. Please try again.';
    }
} // --- End if skills were provided ---
    
    // Keep the simplified loop in the Blade file for now
    return view('recommendations.show', [
        'skills_list' => $skills, // Pass the empty collection
        'selected_skills' => $selected_skills_input ?? [],
        'recommendations' => session('recommendations'),
        'error' => session('error')
    ]);
    }


    
    public function fetchRecommendations(Request $request)
    {
        $selected_skill_names = $request->input('skills', []); // Get the array of selected skill names
        $error = null;
        $recommendations = [];

        if (empty($selected_skill_names)) {
            // Redirect back with an error message if no skills were selected
            return redirect()->route('recommendations.show')
                             ->with('error', 'Please select at least one skill.')
                             ->withInput(); // Keep old input
        }

        

        try {
            // --- Database Logic ---

            // 1. Find the database records (and IDs) for the selected skill names
            $selectedSkills = Skill::whereIn('name', $selected_skill_names)->get();
            $selectedSkillIds = $selectedSkills->pluck('id')->toArray();

            // Handle case where submitted skill names don't match any skills in the DB
            if ($selectedSkills->isEmpty()) {
                 return redirect()->route('recommendations.show')
                                 ->with('error', 'Could not find the selected skills in the database.')
                                 ->withInput();
            }

            // 2. Find Academic Programs that have *at least one* of the selected skills
            //    We also count *how many* of the selected skills each program matches.
            $matchingPrograms = AcademicProgram::whereHas('skills', function ($query) use ($selectedSkillIds) {
                $query->whereIn('skills.id', $selectedSkillIds); // Program must have at least one matching skill
            })
            ->withCount(['skills' => function ($query) use ($selectedSkillIds) {
                $query->whereIn('skills.id', $selectedSkillIds); // Count only skills from the selected list
            }])
            ->orderBy('skills_count', 'desc') // Order programs by the number of matching skills (best match first)
            ->take(5) // Limit the number of recommendations (e.g., top 5)
            ->get();

            // 3. Format the results for the view
            if ($matchingPrograms->isNotEmpty()) {
                foreach ($matchingPrograms as $program) {
                    $recommendations[] = [
                        // You can display the original selection, or list the skills ACTUALLY matched if preferred
                        'skills_chosen' => implode(', ', $selected_skill_names), // Show what user selected
                        'recommended_course' => $program->name, // Get program name from model
                        'why' => $program->description ?? 'No description available.', // Get description
                        // 'match_count' => $program->skills_count // Optional: could display this score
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
        }

        // Redirect back to the showForm route, flashing the results/error and input to the session
        return redirect()->route('recommendations.show' , ['_fragment' => 'results'])
                         ->with([
                             'recommendations' => $recommendations, // Pass results (or empty array)
                             'error' => $error,                     // Pass error (or null)
                             'selected_skills' => $selected_skill_names // Pass selected skills back
                             ])
                         ->withInput(); // Keeps the form input (like checkboxes) checked on reload
    }
    // --->>> END OF METHOD TO REPLACE/PASTE <<<---


} // End of RecommendationController class